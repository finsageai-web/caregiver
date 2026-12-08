<?php

namespace App\Http\Resources;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Course */
class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $detail = $this->relationLoaded('modules');

        return [
            'slug' => $this->slug,
            'title' => $this->tr('title'),
            'description' => $this->tr('description'),
            'level' => $this->level->value,
            'fee' => ['amount' => (int) $this->fee_amount, 'currency' => $this->fee_currency],
            'duration_hours' => $this->duration_hours,
            'requires_practical' => $this->requires_practical,
            'certificate_validity_months' => $this->certificate_validity_months,
            'modules' => $this->when($detail, fn () => $this->modules->map(fn ($m) => [
                'id' => $m->id,
                'title' => $m->tr('title'),
                'lessons' => $m->lessons->map(fn ($l) => [
                    'id' => $l->id,
                    'title' => $l->tr('title'),
                    'type' => $l->type->value,
                    'duration_minutes' => $l->duration_minutes,
                ]),
            ])),
            'assessments' => $this->when($detail, fn () => $this->assessments->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->tr('title'),
                'type' => $a->type->value,
                'pass_mark' => $a->pass_mark,
                'question_count' => count($a->questions ?? []),
            ])),
            'upcoming_batches' => $this->when($detail && $this->relationLoaded('batches'), fn () => $this->batches->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'venue' => $b->venue,
                'district' => $b->district,
                'starts_at' => $b->starts_at,
                'seats_left' => $b->seatsLeft(),
            ])),
        ];
    }
}
