<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\CaregiverStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CaregiverProfileResource;
use App\Models\CaregiverLanguage;
use App\Models\CaregiverProfile;
use App\Models\CaregiverSkill;
use App\Services\CaregiverVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CaregiverProfileController extends Controller
{
    public function show(Request $request): CaregiverProfileResource
    {
        return $this->resource($this->profile($request));
    }

    public function update(Request $request): CaregiverProfileResource
    {
        $profile = $this->editableProfile($request);

        $data = $request->validate([
            'full_name_en' => ['sometimes', 'nullable', 'string', 'max:120', 'regex:/^[A-Za-z .\'-]+$/'],
            'full_name_bn' => ['sometimes', 'nullable', 'string', 'max:120'],
            'gender' => ['sometimes', 'nullable', Rule::in(['female', 'male', 'other'])],
            'date_of_birth' => ['sometimes', 'nullable', 'date', 'before:-18 years', 'after:-70 years'],
            'nid_number' => ['sometimes', 'nullable', 'regex:/^(\d{10}|\d{13}|\d{17})$/'],
            'passport_number' => ['sometimes', 'nullable', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/'],
            'district' => ['sometimes', 'nullable', 'string', 'max:60'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'height_cm' => ['sometimes', 'nullable', 'integer', 'between:100,230'],
            'weight_kg' => ['sometimes', 'nullable', 'integer', 'between:30,200'],
            'years_experience' => ['sometimes', 'integer', 'between:0,60'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'expected_salary_amount' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'expected_salary_currency' => ['sometimes', 'string', 'size:3'],
            'preferred_countries' => ['sometimes', 'array', 'max:10'],
            'preferred_countries.*' => ['string', 'size:2', 'alpha'],
            'available_for_local' => ['sometimes', 'boolean'],
            'available_for_overseas' => ['sometimes', 'boolean'],
        ]);

        if (isset($data['preferred_countries'])) {
            $data['preferred_countries'] = array_values(array_unique(array_map('strtoupper', $data['preferred_countries'])));
        }

        $profile->update($data);
        if (! empty($data['full_name_en'])) {
            $profile->user->update(['name' => $data['full_name_en']]);
        }

        return $this->resource($profile);
    }

    public function updateSkills(Request $request): CaregiverProfileResource
    {
        $profile = $this->editableProfile($request);
        $data = $request->validate([
            'skills' => ['present', 'array', 'max:20'],
            'skills.*' => ['string', Rule::in(CaregiverSkill::ALLOWED)],
        ]);

        DB::transaction(function () use ($profile, $data) {
            $profile->skills()->delete();
            $profile->skills()->createMany(array_map(fn ($s) => ['skill' => $s], array_unique($data['skills'])));
        });

        return $this->resource($profile);
    }

    public function updateLanguages(Request $request): CaregiverProfileResource
    {
        $profile = $this->editableProfile($request);
        $data = $request->validate([
            'languages' => ['present', 'array', 'max:10'],
            'languages.*.language' => ['required', 'string', 'size:2', 'distinct'],
            'languages.*.proficiency' => ['required', Rule::in(CaregiverLanguage::PROFICIENCIES)],
            'languages.*.test_name' => ['nullable', 'string', 'max:60'],
            'languages.*.test_score' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($profile, $data) {
            $profile->languages()->delete();
            $profile->languages()->createMany(array_map(
                fn ($l) => ['language' => strtolower($l['language'])] + $l,
                $data['languages'],
            ));
        });

        return $this->resource($profile);
    }

    public function updateExperiences(Request $request): CaregiverProfileResource
    {
        $profile = $this->editableProfile($request);
        $data = $request->validate([
            'work_experiences' => ['present', 'array', 'max:20'],
            'work_experiences.*.employer_name' => ['required', 'string', 'max:150'],
            'work_experiences.*.role' => ['required', 'string', 'max:100'],
            'work_experiences.*.country' => ['nullable', 'string', 'size:2'],
            'work_experiences.*.started_on' => ['nullable', 'date'],
            'work_experiences.*.ended_on' => ['nullable', 'date'],
            'work_experiences.*.description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($profile, $data) {
            $profile->workExperiences()->delete();
            $profile->workExperiences()->createMany($data['work_experiences']);
        });

        return $this->resource($profile);
    }

    public function updateEducation(Request $request): CaregiverProfileResource
    {
        $profile = $this->editableProfile($request);
        $data = $request->validate([
            'education' => ['present', 'array', 'max:10'],
            'education.*.level' => ['required', Rule::in(['primary', 'jsc', 'ssc', 'hsc', 'diploma', 'nursing_diploma', 'bachelor', 'master', 'other'])],
            'education.*.institution' => ['required', 'string', 'max:150'],
            'education.*.passing_year' => ['nullable', 'integer', 'between:1960,'.now()->year],
            'education.*.result' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($profile, $data) {
            $profile->education()->delete();
            $profile->education()->createMany($data['education']);
        });

        return $this->resource($profile);
    }

    public function submit(Request $request, CaregiverVerificationService $verification): JsonResponse
    {
        $profile = $verification->submit($this->profile($request));

        return response()->json([
            'message' => __('caregiver.submitted'),
            'data' => $this->resource($profile),
        ]);
    }

    private function profile(Request $request): CaregiverProfile
    {
        return $request->user()->caregiverProfile()->firstOrFail();
    }

    /** Profiles under review are locked; a verified caregiver editing key fields goes back to review later. */
    private function editableProfile(Request $request): CaregiverProfile
    {
        $profile = $this->profile($request);
        if (in_array($profile->status, [CaregiverStatus::PendingReview, CaregiverStatus::Suspended], true)) {
            throw ValidationException::withMessages(['status' => __('caregiver.profile_locked')]);
        }

        return $profile;
    }

    private function resource(CaregiverProfile $profile): CaregiverProfileResource
    {
        return new CaregiverProfileResource($profile->fresh()->load(['skills', 'languages', 'workExperiences', 'education']));
    }
}
