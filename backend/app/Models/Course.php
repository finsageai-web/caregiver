<?php

namespace App\Models;

use App\Enums\AssessmentType;
use App\Enums\CourseLevel;
use App\Models\Concerns\HasTranslations;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    protected $fillable = [
        'slug', 'title', 'description', 'level', 'fee_amount', 'fee_currency', 'duration_hours',
        'requires_practical', 'certificate_validity_months', 'retake_wait_days', 'cover_image_path',
        'is_published', 'position',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'level' => CourseLevel::class,
            'requires_practical' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('position');
    }

    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(Lesson::class, CourseModule::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class)->orderBy('position');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(TrainingBatch::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function isFree(): bool
    {
        return (int) $this->fee_amount === 0;
    }

    public function practicalAssessment(): ?Assessment
    {
        return $this->assessments->firstWhere('type', AssessmentType::Practical);
    }
}
