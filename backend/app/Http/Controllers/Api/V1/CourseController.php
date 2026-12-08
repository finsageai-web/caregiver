<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['level' => ['nullable', 'in:foundation,specialised,overseas_ready']]);

        return CourseResource::collection(
            Course::published()
                ->when($request->input('level'), fn ($q, $level) => $q->where('level', $level))
                ->orderBy('position')->orderBy('id')
                ->paginate(20)
        );
    }

    public function show(Course $course): CourseResource
    {
        abort_unless($course->is_published, 404);

        return new CourseResource($course->load([
            'modules.lessons',
            'assessments',
            'batches' => fn ($q) => $q->where('starts_at', '>', now())->orderBy('starts_at'),
        ]));
    }
}
