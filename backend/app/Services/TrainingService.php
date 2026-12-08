<?php

namespace App\Services;

use App\Enums\AssessmentType;
use App\Enums\EnrollmentStatus;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\CaregiverProfile;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Blended training: online lessons and quizzes, an optional in-person practical graded by a trainer,
 * and a certificate once every assessment is passed.
 */
class TrainingService
{
    public function __construct(private AuditLogger $audit) {}

    public function enroll(CaregiverProfile $profile, Course $course, ?int $batchId = null): Enrollment
    {
        if (! $course->is_published) {
            throw ValidationException::withMessages(['course' => __('training.not_available')]);
        }

        $existing = $profile->enrollments()->where('course_id', $course->id)->first();
        if ($existing && $existing->status !== EnrollmentStatus::Cancelled) {
            throw ValidationException::withMessages(['course' => __('training.already_enrolled')]);
        }

        if ($batchId !== null) {
            $batch = $course->batches()->whereKey($batchId)->first();
            if (! $batch || $batch->starts_at->isPast() || $batch->seatsLeft() === 0) {
                throw ValidationException::withMessages(['training_batch_id' => __('training.batch_unavailable')]);
            }
        }

        $attributes = [
            'training_batch_id' => $batchId,
            // Paid courses wait for payment; the payment gateway lands in a later PR.
            'status' => $course->isFree() ? EnrollmentStatus::Active : EnrollmentStatus::PendingPayment,
            'paid_at' => null,
            'completed_at' => null,
        ];

        if ($existing) {
            $existing->update($attributes);

            return $existing->refresh();
        }

        return $profile->enrollments()->create(['course_id' => $course->id] + $attributes);
    }

    public function markPaid(Enrollment $enrollment, User $staff): Enrollment
    {
        if ($enrollment->status !== EnrollmentStatus::PendingPayment) {
            throw ValidationException::withMessages(['status' => __('training.not_pending_payment')]);
        }
        $enrollment->update(['status' => EnrollmentStatus::Active, 'paid_at' => now()]);
        $this->audit->log('enrollment.marked_paid', $enrollment, [], $staff->id);

        return $enrollment;
    }

    public function completeLesson(Enrollment $enrollment, Lesson $lesson): void
    {
        $this->assertActive($enrollment);
        if ($lesson->module->course_id !== $enrollment->course_id) {
            abort(404);
        }

        $enrollment->lessonProgress()->firstOrCreate(['lesson_id' => $lesson->id], ['completed_at' => now()]);
    }

    /**
     * Grade a quiz. $answers maps question index => chosen option index.
     */
    public function submitQuiz(Enrollment $enrollment, Assessment $assessment, array $answers): AssessmentAttempt
    {
        $this->assertActive($enrollment);
        $this->assertBelongs($enrollment, $assessment);
        if ($assessment->type !== AssessmentType::Quiz) {
            throw ValidationException::withMessages(['assessment' => __('training.not_a_quiz')]);
        }
        $this->assertCanAttempt($enrollment, $assessment);

        $questions = array_values($assessment->questions ?? []);
        if ($questions === []) {
            throw ValidationException::withMessages(['assessment' => __('training.not_available')]);
        }

        $correct = 0;
        foreach ($questions as $i => $q) {
            if (array_key_exists($i, $answers) && (int) $answers[$i] === (int) ($q['answer'] ?? -1)) {
                $correct++;
            }
        }
        $score = (int) round($correct / count($questions) * 100);

        return DB::transaction(function () use ($enrollment, $assessment, $answers, $score) {
            $attempt = $enrollment->attempts()->create([
                'assessment_id' => $assessment->id,
                'answers' => $answers,
                'score' => $score,
                'passed' => $score >= $assessment->pass_mark,
                'submitted_at' => now(),
            ]);
            $this->maybeComplete($enrollment);

            return $attempt;
        });
    }

    /** A trainer records the result of the in-person practical exam. */
    public function gradePractical(Enrollment $enrollment, Assessment $assessment, int $score, User $trainer, ?string $feedback = null): AssessmentAttempt
    {
        $this->assertActive($enrollment);
        $this->assertBelongs($enrollment, $assessment);
        if ($assessment->type !== AssessmentType::Practical) {
            throw ValidationException::withMessages(['assessment' => __('training.not_practical')]);
        }
        if ($score < 0 || $score > 100) {
            throw ValidationException::withMessages(['score' => __('validation.between.numeric', ['attribute' => 'score', 'min' => 0, 'max' => 100])]);
        }

        return DB::transaction(function () use ($enrollment, $assessment, $score, $trainer, $feedback) {
            $attempt = $enrollment->attempts()->create([
                'assessment_id' => $assessment->id,
                'score' => $score,
                'passed' => $score >= $assessment->pass_mark,
                'feedback' => $feedback,
                'graded_by' => $trainer->id,
                'submitted_at' => now(),
            ]);
            $this->audit->log('assessment.graded', $attempt, ['score' => $score], $trainer->id);
            $this->maybeComplete($enrollment, $trainer);

            return $attempt;
        });
    }

    /**
     * When every lesson is done and every assessment has a passing attempt, the enrollment is
     * completed and a certificate is issued.
     */
    public function maybeComplete(Enrollment $enrollment, ?User $issuer = null): ?Certificate
    {
        $enrollment->refresh();
        $course = $enrollment->course;

        $lessonIds = $course->lessons()->pluck('lessons.id');
        $done = $enrollment->lessonProgress()->whereIn('lesson_id', $lessonIds)->count();
        if ($done < $lessonIds->count()) {
            return null;
        }

        $assessments = $course->assessments()->get();
        if ($course->requires_practical && ! $assessments->contains('type', AssessmentType::Practical)) {
            return null; // practical exam not configured yet
        }
        foreach ($assessments as $assessment) {
            if (! $enrollment->attempts()->where('assessment_id', $assessment->id)->where('passed', true)->exists()) {
                return null;
            }
        }

        $enrollment->update(['status' => EnrollmentStatus::Completed, 'completed_at' => now()]);

        return $this->issueCertificate($enrollment, $issuer);
    }

    public function issueCertificate(Enrollment $enrollment, ?User $issuer = null): Certificate
    {
        if ($enrollment->certificate) {
            return $enrollment->certificate;
        }

        $months = $enrollment->course->certificate_validity_months;
        $certificate = $enrollment->certificate()->create([
            'caregiver_profile_id' => $enrollment->caregiver_profile_id,
            'course_id' => $enrollment->course_id,
            'code' => $this->newCode(),
            'issued_at' => now(),
            'expires_at' => $months ? now()->addMonths($months) : null,
            'issued_by' => $issuer?->id,
        ]);
        $this->audit->log('certificate.issued', $certificate, ['code' => $certificate->code], $issuer?->id);

        return $certificate;
    }

    public function revokeCertificate(Certificate $certificate, User $staff, string $reason): Certificate
    {
        $certificate->update(['revoked_at' => now(), 'revoked_reason' => $reason]);
        $this->audit->log('certificate.revoked', $certificate, ['reason' => $reason], $staff->id);

        return $certificate;
    }

    private function newCode(): string
    {
        do {
            // Unambiguous characters only, easy to read out on the phone: CG-XXXX-XXXX.
            $code = 'CG-'.$this->randomChunk().'-'.$this->randomChunk();
        } while (Certificate::where('code', $code)->exists());

        return $code;
    }

    private function randomChunk(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        return implode('', array_map(fn () => $alphabet[random_int(0, strlen($alphabet) - 1)], range(1, 4)));
    }

    private function assertActive(Enrollment $enrollment): void
    {
        if ($enrollment->status !== EnrollmentStatus::Active) {
            throw ValidationException::withMessages(['enrollment' => __('training.enrollment_not_active')]);
        }
    }

    private function assertBelongs(Enrollment $enrollment, Assessment $assessment): void
    {
        if ($assessment->course_id !== $enrollment->course_id) {
            abort(404);
        }
    }

    private function assertCanAttempt(Enrollment $enrollment, Assessment $assessment): void
    {
        $attempts = $enrollment->attempts()->where('assessment_id', $assessment->id)->latest('id')->get();
        if ($attempts->contains('passed', true)) {
            throw ValidationException::withMessages(['assessment' => __('training.already_passed')]);
        }

        $lastFail = $attempts->first();
        $wait = $enrollment->course->retake_wait_days;
        if ($lastFail && $wait > 0 && $lastFail->submitted_at->copy()->addDays($wait)->isFuture()) {
            throw ValidationException::withMessages(['assessment' => __('training.retake_wait', [
                'date' => $lastFail->submitted_at->copy()->addDays($wait)->toDateString(),
            ])]);
        }
    }
}
