<?php

namespace App\Enums;

enum AssessmentType: string
{
    /** Online multiple-choice quiz, graded automatically. */
    case Quiz = 'quiz';
    /** In-person practical exam, graded by a trainer. */
    case Practical = 'practical';

    public static function options(): array
    {
        return ['quiz' => 'Online quiz', 'practical' => 'Practical exam'];
    }
}
