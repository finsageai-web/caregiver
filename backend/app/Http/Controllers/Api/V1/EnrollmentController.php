<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\AssessmentType;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Http\Resources\LessonResource;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Services\TrainingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EnrollmentController extends Controller
{
    public function __construct(private TrainingService $training) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return EnrollmentResource::collection(
            $request->user()->caregiverProfile->enrollments()->with(['course', 'batch', 'certificate'])->latest('id')->get()
        );
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        $data = $request->validate(['training_batch_id' => ['nullable', 'integer']]);
        $enrollment = $this->training->enroll($request->user()->caregiverProfile, $course, $data['training_batch_id'] ?? null);

        return (new EnrollmentResource($enrollment->load('course')))->response()->setStatusCode(201);
    }

    public function show(Request $request, Enrollment $enrollment): EnrollmentResource
    {
        $this->authorizeOwner($request, $enrollment);

        return new EnrollmentResource($enrollment->load(['course.modules.lessons', 'course.assessments', 'batch', 'certificate']));
    }

    /** Lesson content (video/PDF link or text) is only served to enrolled caregivers with an active enrollment. */
    public function lesson(Request $request, Enrollment $enrollment, Lesson $lesson): LessonResource
    {
        $this->authorizeOwner($request, $enrollment);
        abort_unless($lesson->module->course_id === $enrollment->course_id, 404);
        abort_unless(in_array($enrollment->status, [EnrollmentStatus::Active, EnrollmentStatus::Completed], true), 403);

        return new LessonResource($lesson);
    }

    public function completeLesson(Request $request, Enrollment $enrollment, Lesson $lesson): EnrollmentResource
    {
        $this->authorizeOwner($request, $enrollment);
        $this->training->completeLesson($enrollment, $lesson);
        $this->training->maybeComplete($enrollment);

        return new EnrollmentResource($enrollment->fresh()->load(['course', 'certificate']));
    }

    /** Quiz questions without answers. */
    public function quiz(Request $request, Enrollment $enrollment, Assessment $assessment): JsonResponse
    {
        $this->authorizeOwner($request, $enrollment);
        abort_unless($assessment->course_id === $enrollment->course_id && $assessment->type === AssessmentType::Quiz, 404);
        abort_unless($enrollment->status === EnrollmentStatus::Active, 403);

        return response()->json(['data' => [
            'id' => $assessment->id,
            'title' => $assessment->tr('title'),
            'pass_mark' => $assessment->pass_mark,
            'questions' => $assessment->questionsForLearner(),
        ]]);
    }

    public function submitQuiz(Request $request, Enrollment $enrollment, Assessment $assessment): JsonResponse
    {
        $this->authorizeOwner($request, $enrollment);
        $data = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['integer', 'min:0'],
        ]);

        $attempt = $this->training->submitQuiz($enrollment, $assessment, $data['answers']);
        $enrollment->refresh();

        return response()->json(['data' => [
            'score' => $attempt->score,
            'passed' => $attempt->passed,
            'pass_mark' => $assessment->pass_mark,
            'enrollment' => new EnrollmentResource($enrollment->load(['course', 'certificate'])),
        ]], 201);
    }

    private function authorizeOwner(Request $request, Enrollment $enrollment): void
    {
        abort_unless($enrollment->caregiver_profile_id === $request->user()->caregiverProfile->id, 404);
    }
}
