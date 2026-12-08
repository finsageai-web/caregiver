<?php

namespace App\Services;

use App\Enums\CaregiverStatus;
use App\Models\CaregiverProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Moves a caregiver profile through Draft -> Pending review -> Verified / Rejected (-> Suspended),
 * writing a status history row and an audit log entry for every change.
 */
class CaregiverVerificationService
{
    public function __construct(private AuditLogger $audit) {}

    public function submit(CaregiverProfile $profile): CaregiverProfile
    {
        if (! $profile->status->canSubmit()) {
            throw ValidationException::withMessages(['status' => __('caregiver.cannot_submit')]);
        }

        $errors = [];
        if ($missing = $profile->missingFields()) {
            $errors['fields'] = __('caregiver.missing_fields', ['fields' => implode(', ', $missing)]);
        }
        if ($missingDocs = $profile->missingDocumentTypes()) {
            $errors['documents'] = __('caregiver.missing_documents', ['documents' => implode(', ', $missingDocs)]);
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return $this->transition($profile, CaregiverStatus::PendingReview, null, $profile->user, function () use ($profile) {
            $profile->submitted_at = now();
        });
    }

    public function approve(CaregiverProfile $profile, User $officer): CaregiverProfile
    {
        $this->assertStatus($profile, [CaregiverStatus::PendingReview, CaregiverStatus::Suspended]);

        return $this->transition($profile, CaregiverStatus::Verified, null, $officer, function () use ($profile, $officer) {
            $profile->verified_at = now();
            $profile->verified_by = $officer->id;
            $profile->status_reason = null;
        });
    }

    public function reject(CaregiverProfile $profile, User $officer, string $reason): CaregiverProfile
    {
        $this->assertStatus($profile, [CaregiverStatus::PendingReview]);

        return $this->transition($profile, CaregiverStatus::Rejected, $reason, $officer, function () use ($profile, $reason) {
            $profile->status_reason = $reason;
        });
    }

    public function suspend(CaregiverProfile $profile, User $officer, string $reason): CaregiverProfile
    {
        $this->assertStatus($profile, [CaregiverStatus::Verified, CaregiverStatus::PendingReview]);

        return $this->transition($profile, CaregiverStatus::Suspended, $reason, $officer, function () use ($profile, $reason) {
            $profile->status_reason = $reason;
        });
    }

    private function assertStatus(CaregiverProfile $profile, array $allowed): void
    {
        if (! in_array($profile->status, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => __('caregiver.invalid_transition', ['status' => $profile->status->label()]),
            ]);
        }
    }

    private function transition(CaregiverProfile $profile, CaregiverStatus $to, ?string $reason, ?User $actor, ?callable $mutate = null): CaregiverProfile
    {
        return DB::transaction(function () use ($profile, $to, $reason, $actor, $mutate) {
            $from = $profile->status;
            $profile->status = $to;
            if ($mutate) {
                $mutate();
            }
            $profile->save();

            $profile->statusHistory()->create([
                'from_status' => $from,
                'to_status' => $to,
                'reason' => $reason,
                'changed_by' => $actor?->id,
            ]);

            $this->audit->log('caregiver.status.'.$to->value, $profile, array_filter([
                'from' => $from?->value,
                'reason' => $reason,
            ]), $actor?->id);

            return $profile->refresh();
        });
    }
}
