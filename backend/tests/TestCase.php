<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\DocumentTypeSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (in_array(RefreshDatabase::class, class_uses_recursive($this), true)) {
            $this->seed([RolesAndPermissionsSeeder::class, DocumentTypeSeeder::class]);
        }
        Storage::fake('documents');
    }

    protected function actingAsCaregiver(?User $user = null): User
    {
        $user ??= User::factory()->caregiver()->create();
        Sanctum::actingAs($user);

        return $user;
    }

    /** Fill the profile and upload every document required for verification. */
    protected function completeProfile(User $user): void
    {
        $user->caregiverProfile->update([
            'full_name_en' => 'Ayesha Akter',
            'gender' => 'female',
            'date_of_birth' => '1995-04-01',
            'district' => 'Dhaka',
            'nid_number' => '1234567890',
        ]);

        foreach (['nid_front', 'nid_back', 'selfie'] as $code) {
            $this->postJson('/api/v1/caregiver/documents', [
                'type' => $code,
                'file' => UploadedFile::fake()->image($code.'.jpg'),
            ])->assertCreated();
        }
    }
}
