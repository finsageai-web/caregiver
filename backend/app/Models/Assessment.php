<?php

namespace App\Models;

use App\Enums\AssessmentType;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    use HasTranslations;

    protected $fillable = ['course_id', 'title', 'type', 'pass_mark', 'questions', 'position'];

    protected $hidden = ['questions'];

    protected function casts(): array
    {
        return ['title' => 'array', 'type' => AssessmentType::class, 'questions' => 'array'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    /** Questions for the app, in the given locale, without the answers. */
    public function questionsForLearner(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $pick = fn ($v) => is_array($v) ? ($v[$locale] ?? $v['en'] ?? reset($v)) : $v;

        return collect($this->questions ?? [])->values()->map(fn ($q, $i) => [
            'index' => $i,
            'question' => $pick($q['question'] ?? ''),
            'options' => array_map($pick, $q['options'] ?? []),
        ])->all();
    }
}
