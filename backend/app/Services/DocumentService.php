<?php

namespace App\Services;

use App\Enums\DocumentStatus;
use App\Models\CaregiverProfile;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DocumentService
{
    public function __construct(private AuditLogger $audit) {}

    public function upload(CaregiverProfile $profile, DocumentType $type, UploadedFile $file, array $meta = []): Document
    {
        if ($type->has_expiry && empty($meta['expires_on'])) {
            throw ValidationException::withMessages(['expires_on' => __('validation.required', ['attribute' => 'expires on'])]);
        }

        $disk = config('caregiver.documents.disk');
        $path = $file->storeAs(
            'caregivers/'.$profile->id.'/'.$type->code,
            Str::uuid().'.'.$file->extension(),
            $disk,
        );

        $document = $profile->documents()->create([
            'document_type_id' => $type->id,
            'disk' => $disk,
            'path' => $path,
            'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'document_number' => $meta['document_number'] ?? null,
            'issued_on' => $meta['issued_on'] ?? null,
            'expires_on' => $meta['expires_on'] ?? null,
        ]);

        $this->audit->log('document.uploaded', $document, ['type' => $type->code]);

        return $document->refresh();
    }

    public function approve(Document $document, User $reviewer): Document
    {
        return $this->review($document, $reviewer, DocumentStatus::Approved, null);
    }

    public function reject(Document $document, User $reviewer, string $reason): Document
    {
        return $this->review($document, $reviewer, DocumentStatus::Rejected, $reason);
    }

    /** Returns a short-lived link and records who asked for it. */
    public function linkFor(Document $document, User $viewer): string
    {
        $this->audit->log('document.viewed', $document, [
            'type' => $document->type?->code,
            'caregiver_profile_id' => $document->caregiver_profile_id,
        ], $viewer->id);

        return $document->temporaryUrl(config('caregiver.documents.link_minutes'));
    }

    private function review(Document $document, User $reviewer, DocumentStatus $decision, ?string $reason): Document
    {
        return DB::transaction(function () use ($document, $reviewer, $decision, $reason) {
            $document->status = $decision;
            $document->rejection_reason = $reason;
            $document->reviewed_by = $reviewer->id;
            $document->reviewed_at = now();
            $document->save();

            $document->reviews()->create([
                'reviewer_id' => $reviewer->id,
                'decision' => $decision->value,
                'reason' => $reason,
            ]);

            $this->audit->log('document.'.$decision->value, $document, array_filter(['reason' => $reason]), $reviewer->id);

            return $document;
        });
    }
}
