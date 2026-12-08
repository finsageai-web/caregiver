<?php

namespace App\Enums;

enum CourseLevel: string
{
    case Foundation = 'foundation';
    case Specialised = 'specialised';
    case OverseasReady = 'overseas_ready';

    public static function options(): array
    {
        return ['foundation' => 'Foundation', 'specialised' => 'Specialised', 'overseas_ready' => 'Overseas ready'];
    }
}
