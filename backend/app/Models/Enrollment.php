<?php

namespace App\Models;

use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    protected $fillable = ['caregiver_profile_id', 'course_id', 'training_batch_id', 'status', 'paid_at', 'completed_at'];

    protected function casts(): array
    {
        return ['status' => EnrollmentStatus::class, 'paid_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function caregiverProfile(): BelongsTo
    {
        return $this->belongsTo(CaregiverProfile::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'training_batch_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(BatchAttendance::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function progressPercent(): int
    {
        $total = $this->course->lessons()->count();
        if ($total === 0) {
            return 0;
        }

        return (int) round($this->lessonProgress()->count() / $total * 100);
    }
}
