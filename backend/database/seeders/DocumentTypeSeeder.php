<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nid_front', 'National ID (front)', 'জাতীয় পরিচয়পত্র (সামনে)', true, false, false],
            ['nid_back', 'National ID (back)', 'জাতীয় পরিচয়পত্র (পেছনে)', true, false, false],
            ['selfie', 'Selfie photo', 'সেলফি ছবি', true, false, false],
            ['education_certificate', 'Education certificate', 'শিক্ষাগত সনদ', false, false, false],
            ['care_certificate', 'Previous care training certificate', 'পূর্ববর্তী কেয়ার প্রশিক্ষণ সনদ', false, false, false],
            ['passport', 'Passport', 'পাসপোর্ট', false, true, true],
            ['police_clearance', 'Police clearance certificate', 'পুলিশ ক্লিয়ারেন্স সার্টিফিকেট', false, true, true],
            ['medical_fitness', 'Medical fitness report', 'মেডিকেল ফিটনেস রিপোর্ট', false, true, true],
            ['language_certificate', 'Language test certificate', 'ভাষা পরীক্ষার সনদ', false, false, true],
        ];

        foreach ($types as $i => [$code, $en, $bn, $verification, $overseas, $expiry]) {
            DocumentType::updateOrCreate(['code' => $code], [
                'name' => ['en' => $en, 'bn' => $bn],
                'required_for_verification' => $verification,
                'required_for_overseas' => $overseas,
                'has_expiry' => $expiry,
                'is_sensitive' => $code !== 'selfie' ? true : false,
                'position' => $i,
            ]);
        }
    }
}
