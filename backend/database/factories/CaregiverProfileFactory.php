<?php

namespace Database\Factories;

use App\Models\CaregiverProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CaregiverProfile> */
class CaregiverProfileFactory extends Factory
{
    protected $model = CaregiverProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name_en' => 'Ayesha Akter',
            'gender' => 'female',
            'date_of_birth' => now()->subYears(28)->toDateString(),
            'nid_number' => '1234567890',
            'district' => 'Dhaka',
        ];
    }
}
