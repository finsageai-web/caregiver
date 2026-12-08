<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'caregiver_profile_id', 'document_type_id', 'disk', 'path', 'original_name', 'mime_type',
        'size_bytes', 'document_number', 'issued_on', 'expires_on',
    ];

    protected $hidden = ['disk', 'path'];

    protected function casts(): array
    {
        return [
            'document_number' => 'encrypted',
            'issued_on' => 'date',
            'expires_on' => 'date',
            'status' => DocumentStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function caregiverProfile(): BelongsTo
    {
        return $this->belongsTo(CaregiverProfile::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(DocumentReview::class)->latest('id');
    }

    /**
     * A short-lived link to the file. Callers must write an audit log entry
     * (see DocumentAccess) before handing this to anyone.
     */
    public function temporaryUrl(int $minutes = 5): string
    {
        return Storage::disk($this->disk)->temporaryUrl($this->path, now()->addMinutes($minutes));
    }
}
