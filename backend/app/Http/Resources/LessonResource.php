<?php

namespace App\Http\Resources;

use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Lesson */
class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->tr('title'),
            'type' => $this->type->value,
            'body' => $this->tr('body'),
            'media_url' => $this->tr('media_url'),
            'duration_minutes' => $this->duration_minutes,
            'downloadable' => $this->downloadable,
        ];
    }
}
