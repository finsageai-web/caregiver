<?php

namespace Database\Factories;

use App\Enums\CourseLevel;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $title = fake()->words(3, true);

        return [
            'slug' => Str::slug($title).'-'.Str::random(4),
            'title' => ['en' => ucfirst($title), 'bn' => 'কোর্স'],
            'description' => ['en' => 'About the course'],
            'level' => CourseLevel::Foundation,
            'fee_amount' => 0,
            'is_published' => true,
            'retake_wait_days' => 14,
            'certificate_validity_months' => 24,
        ];
    }
}
