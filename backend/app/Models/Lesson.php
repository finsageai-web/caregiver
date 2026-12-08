<?php

namespace App\Models;

use App\Enums\LessonType;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasTranslations;

    protected $fillable = ['course_module_id', 'title', 'type', 'body', 'media_url', 'duration_minutes', 'downloadable', 'position'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'body' => 'array',
            'media_url' => 'array',
            'type' => LessonType::class,
            'downloadable' => 'boolean',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }
}
