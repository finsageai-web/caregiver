<?php

namespace App\Http\Resources;

use App\Models\CaregiverProfile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CaregiverProfile */
class CaregiverProfileResource extends JsonResource
{
    /** Shown to the caregiver who owns the profile. */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name_en' => $this->full_name_en,
            'full_name_bn' => $this->full_name_bn,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'nid_number' => $this->nid_number,
            'passport_number' => $this->passport_number,
            'district' => $this->district,
            'address' => $this->address,
            'height_cm' => $this->height_cm,
            'weight_kg' => $this->weight_kg,
            'years_experience' => $this->years_experience,
            'bio' => $this->bio,
            'expected_salary' => $this->expected_salary_amount === null ? null : [
                'amount' => $this->expected_salary_amount,
                'currency' => $this->expected_salary_currency,
            ],
            'preferred_countries' => $this->preferred_countries ?? [],
            'available_for_local' => $this->available_for_local,
            'available_for_overseas' => $this->available_for_overseas,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_reason' => $this->status_reason,
            'submitted_at' => $this->submitted_at,
            'verified_at' => $this->verified_at,
            'skills' => $this->whenLoaded('skills', fn () => $this->skills->pluck('skill')),
            'languages' => $this->whenLoaded('languages', fn () => $this->languages->map->only(['language', 'proficiency', 'test_name', 'test_score'])),
            'work_experiences' => $this->whenLoaded('workExperiences'),
            'education' => $this->whenLoaded('education'),
            'completion' => [
                'percent' => $this->completion(),
                'missing_fields' => $this->missingFields(),
                'missing_documents' => $this->missingDocumentTypes(),
            ],
        ];
    }
}
