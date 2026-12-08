<?php

namespace App\Models\Concerns;

/**
 * Bilingual content columns stored as JSON: {"bn": "...", "en": "..."}.
 * Cast the column to 'array' on the model and call $model->tr('title').
 */
trait HasTranslations
{
    public function tr(string $attribute, ?string $locale = null): ?string
    {
        $value = $this->getAttribute($attribute);
        if (! is_array($value)) {
            return $value;
        }

        $locale ??= app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        return $value[$locale] ?? $value[$fallback] ?? (reset($value) ?: null);
    }
}
