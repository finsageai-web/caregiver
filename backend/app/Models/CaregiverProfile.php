<?php

namespace App\Models;

use App\Enums\CaregiverStatus;
use Database\Factories\CaregiverProfileFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaregiverProfile extends Model
{
    /** @use HasFactory<CaregiverProfileFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'full_name_en', 'full_name_bn', 'gender', 'date_of_birth', 'nid_number', 'passport_number',
        'district', 'address', 'height_cm', 'weight_kg', 'years_experience', 'bio',
        'expected_salary_amount', 'expected_salary_currency', 'preferred_countries',
        'available_for_local', 'available_for_overseas', 'photo_path',
    ];

    /** Fields required before a profile can be submitted for review (spec step 2). */
    public const REQUIRED_FOR_SUBMISSION = ['full_name_en', 'gender', 'date_of_birth', 'district', 'nid_number'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'nid_number' => 'encrypted',
            'passport_number' => 'encrypted',
            'preferred_countries' => 'array',
            'available_for_local' => 'boolean',
            'available_for_overseas' => 'boolean',
            'status' => CaregiverStatus::class,
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(CaregiverStatusHistory::class)->latest('id');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(CaregiverSkill::class);
    }

    public function languages(): HasMany
    {
        return $this->hasMany(CaregiverLanguage::class);
    }

    public function workExperiences(): HasMany
    {
        return $this->hasMany(WorkExperience::class);
    }

    public function education(): HasMany
    {
        return $this->hasMany(Education::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status', CaregiverStatus::Verified);
    }

    /** @return list<string> */
    public function missingFields(): array
    {
        return array_values(array_filter(self::REQUIRED_FOR_SUBMISSION, fn ($f) => blank($this->{$f})));
    }

    /**
     * Document type codes required for verification that have no pending or approved upload.
     *
     * @return list<string>
     */
    public function missingDocumentTypes(): array
    {
        $required = DocumentType::query()->where('is_active', true)->where('required_for_verification', true)->pluck('id', 'code');
        $uploaded = $this->documents()->whereIn('status', ['pending', 'approved'])->pluck('document_type_id')->unique();

        return $required->reject(fn ($id) => $uploaded->contains($id))->keys()->values()->all();
    }

    /** Profile completion in percent, used for the app's progress bar. */
    public function completion(): int
    {
        $fields = count(self::REQUIRED_FOR_SUBMISSION);
        $docs = DocumentType::query()->where('is_active', true)->where('required_for_verification', true)->count();
        $total = $fields + $docs + 2; // + skills + languages
        $done = ($fields - count($this->missingFields()))
            + ($docs - count($this->missingDocumentTypes()))
            + ($this->skills()->exists() ? 1 : 0)
            + ($this->languages()->exists() ? 1 : 0);

        return (int) round($done / max($total, 1) * 100);
    }
}
