<?php

namespace Database\Seeders;

use App\Enums\AssessmentType;
use App\Enums\CourseLevel;
use App\Enums\LessonType;
use App\Models\Course;
use Illuminate\Database\Seeder;

/** A sample Foundation course so the apps have something to show in development. */
class DemoTrainingSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'foundation-care'], [
            'title' => ['en' => 'Foundation caregiving', 'bn' => 'মৌলিক সেবাদান প্রশিক্ষণ'],
            'description' => [
                'en' => 'Hygiene, safety, first aid, patient dignity and communication.',
                'bn' => 'পরিচ্ছন্নতা, নিরাপত্তা, প্রাথমিক চিকিৎসা, রোগীর মর্যাদা ও যোগাযোগ।',
            ],
            'level' => CourseLevel::Foundation,
            'fee_amount' => 0,
            'duration_hours' => 12,
            'requires_practical' => false,
            'is_published' => true,
        ]);

        if ($course->modules()->exists()) {
            return;
        }

        $module = $course->modules()->create(['title' => ['en' => 'Hygiene and safety', 'bn' => 'পরিচ্ছন্নতা ও নিরাপত্তা'], 'position' => 1]);
        $module->lessons()->createMany([
            [
                'title' => ['en' => 'Hand washing', 'bn' => 'হাত ধোয়া'],
                'type' => LessonType::Text,
                'body' => ['en' => 'Wash hands for at least 20 seconds before and after care.', 'bn' => 'সেবার আগে ও পরে অন্তত ২০ সেকেন্ড হাত ধুয়ে নিন।'],
                'duration_minutes' => 5,
                'position' => 1,
            ],
            [
                'title' => ['en' => 'Preventing falls', 'bn' => 'পড়ে যাওয়া প্রতিরোধ'],
                'type' => LessonType::Video,
                'media_url' => ['en' => 'https://example.com/videos/falls-en', 'bn' => 'https://example.com/videos/falls-bn'],
                'duration_minutes' => 12,
                'position' => 2,
            ],
        ]);

        $course->assessments()->create([
            'title' => ['en' => 'Hygiene and safety quiz', 'bn' => 'পরিচ্ছন্নতা ও নিরাপত্তা কুইজ'],
            'type' => AssessmentType::Quiz,
            'pass_mark' => 70,
            'questions' => [
                [
                    'question' => ['en' => 'How long should you wash your hands?', 'bn' => 'কতক্ষণ হাত ধোয়া উচিত?'],
                    'options' => [['en' => '5 seconds', 'bn' => '৫ সেকেন্ড'], ['en' => '20 seconds', 'bn' => '২০ সেকেন্ড']],
                    'answer' => 1,
                ],
                [
                    'question' => ['en' => 'A wet floor should be…', 'bn' => 'ভেজা মেঝে…'],
                    'options' => [['en' => 'Dried straight away', 'bn' => 'সঙ্গে সঙ্গে শুকিয়ে ফেলতে হবে'], ['en' => 'Left to dry', 'bn' => 'নিজে শুকাতে দিতে হবে']],
                    'answer' => 0,
                ],
            ],
            'position' => 1,
        ]);
    }
}
