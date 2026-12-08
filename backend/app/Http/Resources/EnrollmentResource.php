<?php

namespace App\Http\Resources;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Enrollment */
class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course' => new CourseResource($this->whenLoaded('course')),
            'status' => $this->status->value,
            'progress_percent' => $this->progressPercent(),
            'completed_lesson_ids' => $this->lessonProgress()->pluck('lesson_id'),
            'attempts' => $this->attempts()->latest('id')->get()->map(fn ($a) => [
                'assessment_id' => $a->assessment_id,
                'score' => $a->score,
                'passed' => $a->passed,
                'feedback' => $a->feedback,
                'submitted_at' => $a->submitted_at,
            ]),
            'batch' => $this->batch ? [
                'id' => $this->batch->id,
                'name' => $this->batch->name,
                'venue' => $this->batch->venue,
                'starts_at' => $this->batch->starts_at,
            ] : null,
            'certificate' => $this->certificate ? new CertificateResource($this->certificate) : null,
            'paid_at' => $this->paid_at,
            'completed_at' => $this->completed_at,
            'enrolled_at' => $this->created_at,
        ];
    }
}
