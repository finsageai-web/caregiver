<?php

namespace Tests\Feature;

use App\Enums\CaregiverStatus;
use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\DocumentType;
use App\Models\User;
use App\Services\CaregiverVerificationService;
use App\Services\DocumentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CaregiverRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_caregiver_fills_profile_and_sees_completion(): void
    {
        $this->actingAsCaregiver();

        $this->getJson('/api/v1/caregiver/profile')
            ->assertOk()->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.completion.missing_documents', ['nid_front', 'nid_back', 'selfie']);

        $this->patchJson('/api/v1/caregiver/profile', [
            'full_name_en' => 'Ayesha Akter',
            'full_name_bn' => 'আয়েশা আক্তার',
            'gender' => 'female',
            'date_of_birth' => '1995-04-01',
            'district' => 'Dhaka',
            'nid_number' => '1234567890',
            'preferred_countries' => ['jp', 'SA'],
        ])->assertOk()
            ->assertJsonPath('data.preferred_countries', ['JP', 'SA'])
            ->assertJsonPath('data.completion.missing_fields', []);

        $this->putJson('/api/v1/caregiver/profile/skills', ['skills' => ['elderly_care', 'first_aid']])
            ->assertOk()->assertJsonPath('data.skills', ['elderly_care', 'first_aid']);
        $this->putJson('/api/v1/caregiver/profile/skills', ['skills' => ['juggling']])->assertUnprocessable();

        $this->putJson('/api/v1/caregiver/profile/languages', ['languages' => [
            ['language' => 'bn', 'proficiency' => 'native'],
            ['language' => 'ja', 'proficiency' => 'basic', 'test_name' => 'JLPT', 'test_score' => 'N5'],
        ]])->assertOk()->assertJsonCount(2, 'data.languages');
    }

    public function test_nid_is_stored_encrypted(): void
    {
        $user = $this->actingAsCaregiver();
        $this->patchJson('/api/v1/caregiver/profile', ['nid_number' => '1234567890123'])->assertOk();

        $raw = \DB::table('caregiver_profiles')->where('id', $user->caregiverProfile->id)->value('nid_number');
        $this->assertNotSame('1234567890123', $raw);
        $this->assertSame('1234567890123', $user->caregiverProfile->fresh()->nid_number);
    }

    public function test_submission_requires_fields_and_documents(): void
    {
        $this->actingAsCaregiver();

        $this->postJson('/api/v1/caregiver/profile/submit')
            ->assertUnprocessable()->assertJsonValidationErrors(['fields', 'documents']);
    }

    public function test_full_verification_flow(): void
    {
        $user = $this->actingAsCaregiver();
        $this->completeProfile($user);

        $this->postJson('/api/v1/caregiver/profile/submit')->assertOk()->assertJsonPath('data.status', 'pending_review');

        // Locked while under review.
        $this->patchJson('/api/v1/caregiver/profile', ['district' => 'Sylhet'])->assertUnprocessable();
        $this->postJson('/api/v1/caregiver/profile/submit')->assertUnprocessable();

        $officer = User::factory()->role(Role::VerificationOfficer)->create();
        $service = app(CaregiverVerificationService::class);
        $profile = $user->caregiverProfile->fresh();

        $service->reject($profile, $officer, 'NID photo is blurred');
        $this->getJson('/api/v1/caregiver/profile')
            ->assertJsonPath('data.status', 'rejected')
            ->assertJsonPath('data.status_reason', 'NID photo is blurred');

        // Fix and resubmit, then approve.
        $this->postJson('/api/v1/caregiver/profile/submit')->assertOk();
        $service->approve($profile->fresh(), $officer);

        $profile->refresh();
        $this->assertSame(CaregiverStatus::Verified, $profile->status);
        $this->assertSame($officer->id, $profile->verified_by);
        $this->assertSame(
            ['pending_review', 'rejected', 'pending_review', 'verified'],
            $profile->statusHistory()->reorder('id')->get()->map(fn ($h) => $h->to_status->value)->all(),
        );
        $this->assertTrue(AuditLog::where('action', 'caregiver.status.verified')->where('user_id', $officer->id)->exists());
    }

    public function test_cannot_approve_a_draft(): void
    {
        $user = User::factory()->caregiver()->create();
        $officer = User::factory()->role(Role::VerificationOfficer)->create();

        $this->expectException(ValidationException::class);
        app(CaregiverVerificationService::class)->approve($user->caregiverProfile, $officer);
    }

    public function test_document_upload_list_link_and_delete(): void
    {
        $user = $this->actingAsCaregiver();

        $id = $this->postJson('/api/v1/caregiver/documents', [
            'type' => 'nid_front',
            'file' => UploadedFile::fake()->image('nid.jpg'),
        ])->assertCreated()->assertJsonPath('data.status', 'pending')->json('data.id');

        $doc = $user->caregiverProfile->documents()->first();
        Storage::disk('documents')->assertExists($doc->path);

        $this->getJson('/api/v1/caregiver/documents')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonMissingPath('data.0.path');

        $this->getJson("/api/v1/caregiver/documents/{$id}/link")->assertOk()->assertJsonStructure(['url', 'expires_in']);
        $this->assertTrue(AuditLog::where('action', 'document.viewed')->where('subject_id', $id)->exists());

        $this->deleteJson("/api/v1/caregiver/documents/{$id}")->assertNoContent();
        Storage::disk('documents')->assertMissing($doc->path);
    }

    public function test_documents_with_expiry_need_a_date_and_bad_files_are_rejected(): void
    {
        $this->actingAsCaregiver();

        $this->postJson('/api/v1/caregiver/documents', ['type' => 'passport', 'file' => UploadedFile::fake()->image('p.jpg')])
            ->assertUnprocessable()->assertJsonValidationErrors('expires_on');

        $this->postJson('/api/v1/caregiver/documents', [
            'type' => 'passport', 'file' => UploadedFile::fake()->image('p.jpg'), 'expires_on' => now()->addYears(3)->toDateString(),
        ])->assertCreated();

        $this->postJson('/api/v1/caregiver/documents', ['type' => 'nid_front', 'file' => UploadedFile::fake()->create('x.exe', 10)])
            ->assertUnprocessable()->assertJsonValidationErrors('file');
    }

    public function test_caregiver_cannot_see_or_delete_another_caregivers_document(): void
    {
        $other = User::factory()->caregiver()->create();
        $type = DocumentType::where('code', 'nid_front')->first();
        $doc = app(DocumentService::class)->upload($other->caregiverProfile, $type, UploadedFile::fake()->image('n.jpg'));

        $this->actingAsCaregiver();
        $this->getJson("/api/v1/caregiver/documents/{$doc->id}/link")->assertNotFound();
        $this->deleteJson("/api/v1/caregiver/documents/{$doc->id}")->assertNotFound();
    }

    public function test_reviewed_documents_cannot_be_deleted(): void
    {
        $user = $this->actingAsCaregiver();
        $id = $this->postJson('/api/v1/caregiver/documents', ['type' => 'selfie', 'file' => UploadedFile::fake()->image('s.jpg')])->json('data.id');

        $officer = User::factory()->role(Role::VerificationOfficer)->create();
        app(DocumentService::class)->approve($user->caregiverProfile->documents()->find($id), $officer);

        $this->deleteJson("/api/v1/caregiver/documents/{$id}")->assertUnprocessable();
    }

    public function test_staff_cannot_use_caregiver_endpoints(): void
    {
        Sanctum::actingAs(User::factory()->role(Role::Trainer)->create());
        $this->getJson('/api/v1/caregiver/profile')->assertForbidden();
    }

    public function test_guest_is_unauthorised(): void
    {
        $this->getJson('/api/v1/caregiver/profile')->assertUnauthorized();
    }
}
