<?php

namespace App\Enums;

enum LessonType: string
{
    case Video = 'video';
    case Pdf = 'pdf';
    case Text = 'text';

    public static function options(): array
    {
        return ['video' => 'Video', 'pdf' => 'PDF', 'text' => 'Text'];
    }
}
