<?php

namespace Tests\Feature;

use App\Enums\AssessmentType;
use App\Enums\EnrollmentStatus;
use App\Enums\LessonType;
use App\Enums\Role;
use App\Models\Course;
use App\Models\User;
use App\Services\TrainingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingTest extends TestCase
{
    use RefreshDatabase;

    private function courseWithContent(array $attributes = []): Course
    {
        $course = Course::factory()->create($attributes);
        $module = $course->modules()->create(['title' => ['en' => 'M1'], 'position' => 1]);
        $module->lessons()->create(['title' => ['en' => 'L1', 'bn' => 'পাঠ ১'], 'type' => LessonType::Text, 'body' => ['en' => 'Body', 'bn' => 'বিষয়'], 'position' => 1]);
        $module->lessons()->create(['title' => ['en' => 'L2'], 'type' => LessonType::Video, 'media_url' => ['en' => 'https://v/x'], 'position' => 2]);
        $course->assessments()->create([
            'title' => ['en' => 'Quiz'],
            'type' => AssessmentType::Quiz,
            'pass_mark' => 70,
            'questions' => [
                ['question' => ['en' => 'Q1'], 'options' => [['en' => 'a'], ['en' => 'b']], 'answer' => 1],
                ['question' => ['en' => 'Q2'], 'options' => [['en' => 'a'], ['en' => 'b']], 'answer' => 0],
            ],
        ]);

        return $course;
    }

    public function test_course_catalogue_shows_only_published_courses_in_the_users_language(): void
    {
        $this->courseWithContent(['title' => ['en' => 'Basics', 'bn' => 'মৌলিক']]);
        Course::factory()->create(['is_published' => false]);

        $this->withHeader('Accept-Language', 'bn')->getJson('/api/v1/courses')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title', 'মৌলিক');
    }

    public function test_course_detail_never_leaks_quiz_answers(): void
    {
        $course = $this->courseWithContent();

        $response = $this->getJson("/api/v1/courses/{$course->slug}")->assertOk()
            ->assertJsonCount(2, 'data.modules.0.lessons')
            ->assertJsonPath('data.assessments.0.question_count', 2);
        $this->assertStringNotContainsString('"answer"', $response->getContent());
    }

    public function test_full_online_course_issues_a_verifiable_certificate(): void
    {
        $course = $this->courseWithContent();
        $this->actingAsCaregiver();

        $enrollmentId = $this->postJson("/api/v1/caregiver/courses/{$course->slug}/enroll")
            ->assertCreated()->assertJsonPath('data.status', 'active')->json('data.id');

        $this->postJson("/api/v1/caregiver/courses/{$course->slug}/enroll")->assertUnprocessable();

        $lessons = $course->lessons()->orderBy('lessons.position')->get();
        $this->getJson("/api/v1/caregiver/enrollments/{$enrollmentId}/lessons/{$lessons[0]->id}")
            ->assertOk()->assertJsonPath('data.body', 'বিষয়'); // caregiver's language is Bangla

        foreach ($lessons as $lesson) {
            $this->postJson("/api/v1/caregiver/enrollments/{$enrollmentId}/lessons/{$lesson->id}/complete")->assertOk();
        }

        $quiz = $course->assessments()->first();
        $questions = $this->getJson("/api/v1/caregiver/enrollments/{$enrollmentId}/quizzes/{$quiz->id}")
            ->assertOk()->json('data.questions');
        $this->assertArrayNotHasKey('answer', $questions[0]);

        $result = $this->postJson("/api/v1/caregiver/enrollments/{$enrollmentId}/quizzes/{$quiz->id}/attempts", ['answers' => [1, 0]])
            ->assertCreated()->assertJsonPath('data.score', 100)->assertJsonPath('data.passed', true)
            ->assertJsonPath('data.enrollment.status', 'completed');

        $code = $result->json('data.enrollment.certificate.code');
        $this->assertMatchesRegularExpression('/^CG-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $code);

        $this->getJson('/api/v1/caregiver/certificates')->assertOk()->assertJsonPath('data.0.code', $code);
        $this->getJson('/api/v1/certificates/verify/'.strtolower($code))
            ->assertOk()->assertJsonPath('data.status', 'valid')
            ->assertJsonMissingPath('data.nid_number');
        $this->getJson('/api/v1/certificates/verify/CG-NOPE-NOPE')->assertNotFound();
    }

    public function test_failed_quiz_must_wait_before_retake(): void
    {
        $course = $this->courseWithContent();
        $this->actingAsCaregiver();
        $id = $this->postJson("/api/v1/caregiver/courses/{$course->slug}/enroll")->json('data.id');
        $quiz = $course->assessments()->first();

        $this->postJson("/api/v1/caregiver/enrollments/{$id}/quizzes/{$quiz->id}/attempts", ['answers' => [0, 1]])
            ->assertCreated()->assertJsonPath('data.passed', false);
        $this->postJson("/api/v1/caregiver/enrollments/{$id}/quizzes/{$quiz->id}/attempts", ['answers' => [1, 0]])
            ->assertUnprocessable();

        $this->travel(15)->days();
        $this->postJson("/api/v1/caregiver/enrollments/{$id}/quizzes/{$quiz->id}/attempts", ['answers' => [1, 0]])
            ->assertCreated()->assertJsonPath('data.passed', true);
    }

    public function test_paid_course_waits_for_payment(): void
    {
        $course = $this->courseWithContent(['fee_amount' => 150000]);
        $user = $this->actingAsCaregiver();

        $id = $this->postJson("/api/v1/caregiver/courses/{$course->slug}/enroll")
            ->assertCreated()->assertJsonPath('data.status', 'pending_payment')->json('data.id');

        $lesson = $course->lessons()->first();
        $this->getJson("/api/v1/caregiver/enrollments/{$id}/lessons/{$lesson->id}")->assertForbidden();

        $finance = User::factory()->role(Role::Finance)->create();
        app(TrainingService::class)->markPaid($user->caregiverProfile->enrollments()->find($id), $finance);

        $this->getJson("/api/v1/caregiver/enrollments/{$id}/lessons/{$lesson->id}")->assertOk();
    }

    public function test_practical_course_needs_trainer_grade_before_certificate(): void
    {
        $course = $this->courseWithContent(['requires_practical' => true]);
        $practical = $course->assessments()->create(['title' => ['en' => 'Practical'], 'type' => AssessmentType::Practical, 'pass_mark' => 60]);
        $user = $this->actingAsCaregiver();

        $id = $this->postJson("/api/v1/caregiver/courses/{$course->slug}/enroll")->json('data.id');
        foreach ($course->lessons as $lesson) {
            $this->postJson("/api/v1/caregiver/enrollments/{$id}/lessons/{$lesson->id}/complete");
        }
        $quiz = $course->assessments()->where('type', 'quiz')->first();
        $this->postJson("/api/v1/caregiver/enrollments/{$id}/quizzes/{$quiz->id}/attempts", ['answers' => [1, 0]])
            ->assertJsonPath('data.enrollment.status', 'active')
            ->assertJsonPath('data.enrollment.certificate', null);

        // Caregivers cannot submit a practical through the quiz endpoint.
        $this->postJson("/api/v1/caregiver/enrollments/{$id}/quizzes/{$practical->id}/attempts", ['answers' => [0]])
            ->assertUnprocessable();

        $trainer = User::factory()->role(Role::Trainer)->create();
        $enrollment = $user->caregiverProfile->enrollments()->find($id);
        app(TrainingService::class)->gradePractical($enrollment, $practical, 80, $trainer, 'Good transfer technique');

        $enrollment->refresh();
        $this->assertSame(EnrollmentStatus::Completed, $enrollment->status);
        $this->assertNotNull($enrollment->certificate);
        $this->assertSame($trainer->id, $enrollment->certificate->issued_by);
    }

    public function test_caregiver_cannot_touch_someone_elses_enrollment(): void
    {
        $course = $this->courseWithContent();
        $other = User::factory()->caregiver()->create();
        $enrollment = app(TrainingService::class)->enroll($other->caregiverProfile, $course);

        $this->actingAsCaregiver();
        $this->getJson("/api/v1/caregiver/enrollments/{$enrollment->id}")->assertNotFound();
    }

    public function test_revoked_certificate_shows_as_revoked(): void
    {
        $course = $this->courseWithContent();
        $user = User::factory()->caregiver()->create();
        $service = app(TrainingService::class);
        $certificate = $service->issueCertificate($service->enroll($user->caregiverProfile, $course));

        $service->revokeCertificate($certificate, User::factory()->role(Role::SuperAdmin)->create(), 'Fraud');

        $this->getJson('/api/v1/certificates/verify/'.$certificate->code)->assertJsonPath('data.status', 'revoked');
    }
}
