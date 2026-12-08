<?php

namespace Database\Seeders;

use App\Enums\AssessmentType;
use App\Enums\CourseLevel;
use App\Enums\LessonType;
use App\Models\Course;
use Illuminate\Database\Seeder;

/** Sample courses, one per level, so the apps have something realistic to show in development. */
class DemoTrainingSeeder extends Seeder
{
    public function run(): void
    {
        $this->foundation();
        $this->elderlyCare();
        $this->japanReady();
    }

    private function foundation(): void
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

    private function elderlyCare(): void
    {
        $course = Course::updateOrCreate(['slug' => 'elderly-dementia-care'], [
            'title' => ['en' => 'Elderly and dementia care', 'bn' => 'বয়স্ক ও ডিমেনশিয়া সেবা'],
            'description' => [
                'en' => 'Safe moving and positioning, daily personal care, nutrition, and calm, respectful care for people living with dementia.',
                'bn' => 'নিরাপদে ওঠানো-বসানো, দৈনন্দিন ব্যক্তিগত যত্ন, পুষ্টি, এবং ডিমেনশিয়া আক্রান্ত মানুষের প্রতি শান্ত ও সম্মানজনক সেবা।',
            ],
            'level' => CourseLevel::Specialised,
            'fee_amount' => 250000,
            'duration_hours' => 40,
            'requires_practical' => true,
            'certificate_validity_months' => 24,
            'is_published' => true,
            'position' => 2,
        ]);

        if ($course->modules()->exists()) {
            return;
        }

        $modules = [
            [['en' => 'Moving and positioning', 'bn' => 'ওঠানো-বসানো ও শোয়ানো'], [
                [['en' => 'Helping someone stand and walk', 'bn' => 'দাঁড়াতে ও হাঁটতে সাহায্য করা'], LessonType::Video, 14],
                [['en' => 'Preventing pressure sores', 'bn' => 'বেডসোর প্রতিরোধ'], LessonType::Video, 11],
            ]],
            [['en' => 'Daily personal care', 'bn' => 'দৈনন্দিন ব্যক্তিগত যত্ন'], [
                [['en' => 'Bathing and oral care with dignity', 'bn' => 'মর্যাদা রেখে গোসল ও মুখের যত্ন'], LessonType::Video, 16],
                [['en' => 'Eating, drinking and swallowing safely', 'bn' => 'নিরাপদে খাওয়া, পান করা ও গেলা'], LessonType::Text, 8],
            ]],
            [['en' => 'Living with dementia', 'bn' => 'ডিমেনশিয়া নিয়ে জীবন'], [
                [['en' => 'Understanding memory loss', 'bn' => 'স্মৃতিভ্রংশ বোঝা'], LessonType::Video, 12],
                [['en' => 'Calming distress without force', 'bn' => 'জোর না করে অস্থিরতা শান্ত করা'], LessonType::Video, 13],
            ]],
        ];
        $this->createModules($course, $modules);

        $course->assessments()->createMany([
            ['title' => ['en' => 'Elderly care theory quiz', 'bn' => 'বয়স্ক সেবা তত্ত্ব কুইজ'], 'type' => AssessmentType::Quiz, 'pass_mark' => 70, 'questions' => [], 'position' => 1],
            ['title' => ['en' => 'Practical exam: transfers and personal care', 'bn' => 'প্র্যাকটিক্যাল পরীক্ষা: ওঠানো-বসানো ও ব্যক্তিগত যত্ন'], 'type' => AssessmentType::Practical, 'pass_mark' => 70, 'position' => 2],
        ]);
    }

    private function japanReady(): void
    {
        $course = Course::updateOrCreate(['slug' => 'japan-care-worker-ready'], [
            'title' => ['en' => 'Japan care worker preparation', 'bn' => 'জাপানে কেয়ার কর্মী হওয়ার প্রস্তুতি'],
            'description' => [
                'en' => 'Japanese care standards, workplace culture and care vocabulary, preparing for the Nursing Care Skills test and the Nursing Care Japanese Language test.',
                'bn' => 'জাপানের সেবার মান, কর্মসংস্কৃতি ও সেবার শব্দভান্ডার, নার্সিং কেয়ার দক্ষতা পরীক্ষা এবং নার্সিং কেয়ার জাপানি ভাষা পরীক্ষার প্রস্তুতি।',
            ],
            'level' => CourseLevel::OverseasReady,
            'fee_amount' => 600000,
            'duration_hours' => 120,
            'requires_practical' => true,
            'certificate_validity_months' => 24,
            'is_published' => true,
            'position' => 3,
        ]);

        if ($course->modules()->exists()) {
            return;
        }

        $modules = [
            [['en' => 'Care in Japan', 'bn' => 'জাপানে সেবা'], [
                [['en' => 'How Japanese care homes work', 'bn' => 'জাপানের কেয়ার হোম যেভাবে চলে'], LessonType::Video, 18],
                [['en' => 'Respect, punctuality and teamwork', 'bn' => 'সম্মান, সময়ানুবর্তিতা ও দলগত কাজ'], LessonType::Video, 15],
            ]],
            [['en' => 'Care Japanese', 'bn' => 'সেবার জাপানি ভাষা'], [
                [['en' => 'Body parts and daily care words', 'bn' => 'শরীরের অঙ্গ ও দৈনন্দিন সেবার শব্দ'], LessonType::Pdf, 20],
                [['en' => 'Talking with residents and families', 'bn' => 'বাসিন্দা ও পরিবারের সঙ্গে কথা বলা'], LessonType::Video, 17],
            ]],
            [['en' => 'Test preparation', 'bn' => 'পরীক্ষার প্রস্তুতি'], [
                [['en' => 'Nursing Care Skills test: what to expect', 'bn' => 'নার্সিং কেয়ার দক্ষতা পরীক্ষা: কী থাকে'], LessonType::Text, 10],
            ]],
        ];
        $this->createModules($course, $modules);

        $course->assessments()->createMany([
            ['title' => ['en' => 'Care Japanese mock test', 'bn' => 'সেবার জাপানি মক টেস্ট'], 'type' => AssessmentType::Quiz, 'pass_mark' => 70, 'questions' => [], 'position' => 1],
            ['title' => ['en' => 'Practical exam: care in a Japanese setting', 'bn' => 'প্র্যাকটিক্যাল পরীক্ষা: জাপানি পরিবেশে সেবা'], 'type' => AssessmentType::Practical, 'pass_mark' => 70, 'position' => 2],
        ]);
    }

    /** @param  array<int, array{0: array<string, string>, 1: array<int, array{0: array<string, string>, 1: LessonType, 2: int}>}>  $modules */
    private function createModules(Course $course, array $modules): void
    {
        foreach ($modules as $m => [$title, $lessons]) {
            $module = $course->modules()->create(['title' => $title, 'position' => $m + 1]);
            foreach ($lessons as $l => [$lessonTitle, $type, $minutes]) {
                $module->lessons()->create(['title' => $lessonTitle, 'type' => $type, 'duration_minutes' => $minutes, 'position' => $l + 1]);
            }
        }
    }
}
