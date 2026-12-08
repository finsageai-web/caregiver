<?php

namespace Tests\Feature;

use App\Enums\CaregiverStatus;
use App\Enums\DocumentStatus;
use App\Enums\Role;
use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\CaregiverProfiles\Pages\ListCaregiverProfiles;
use App\Filament\Resources\CaregiverProfiles\Pages\ViewCaregiverProfile;
use App\Filament\Resources\CaregiverProfiles\RelationManagers\DocumentsRelationManager;
use App\Filament\Resources\Certificates\Pages\ListCertificates;
use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Courses\Pages\ListCourses;
use App\Filament\Resources\Courses\RelationManagers\AssessmentsRelationManager;
use App\Filament\Resources\DocumentTypes\Pages\ListDocumentTypes;
use App\Filament\Resources\Enrollments\Pages\ListEnrollments;
use App\Filament\Resources\TrainingBatches\Pages\CreateTrainingBatch;
use App\Filament\Resources\TrainingBatches\Pages\ListTrainingBatches;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\User;
use App\Services\TrainingService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function staff(Role $role): User
    {
        $user = User::factory()->role($role)->create();
        // Earlier API calls in a test switch the default guard to Sanctum; the admin uses the web session.
        $this->app['auth']->forgetGuards();
        $this->app['auth']->shouldUse('web');
        $this->actingAs($user, 'web');
        Filament::setCurrentPanel('admin');

        return $user;
    }

    private function pendingCaregiver(): User
    {
        $caregiver = $this->actingAsCaregiver();
        $this->completeProfile($caregiver);
        $this->postJson('/api/v1/caregiver/profile/submit')->assertOk();
        $this->app['auth']->forgetGuards();

        return $caregiver;
    }

    public function test_caregivers_and_outsiders_cannot_open_the_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->caregiver()->create())->get('/admin')->assertForbidden();
    }

    public static function staffRoles(): array
    {
        return array_map(fn (Role $r) => [$r], array_combine(Role::staffValues(), Role::staff()));
    }

    #[DataProvider('staffRoles')]
    public function test_every_staff_role_can_open_the_dashboard(Role $role): void
    {
        $this->actingAs(User::factory()->role($role)->create())->get('/admin')->assertOk();
    }

    public function test_super_admin_can_open_every_list_page(): void
    {
        $this->staff(Role::SuperAdmin);
        foreach (['caregiver-profiles', 'courses', 'training-batches', 'enrollments', 'certificates', 'document-types', 'users', 'audit-logs'] as $slug) {
            $this->assertSame(200, $this->get("/admin/{$slug}")->status(), $slug);
        }
    }

    public function test_trainer_cannot_see_the_verification_tools_or_staff(): void
    {
        $this->staff(Role::Trainer);
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/audit-logs')->assertForbidden();
        $this->get('/admin/courses')->assertOk();
    }

    public function test_officer_reviews_documents_and_approves_caregiver(): void
    {
        $caregiver = $this->pendingCaregiver();
        $profile = $caregiver->caregiverProfile->fresh();
        $officer = $this->staff(Role::VerificationOfficer);

        Livewire::test(ListCaregiverProfiles::class)->assertCanSeeTableRecords([$profile]);

        $doc = $profile->documents()->first();
        Livewire::test(DocumentsRelationManager::class, ['ownerRecord' => $profile, 'pageClass' => ViewCaregiverProfile::class])
            ->callTableAction('open', $doc)
            ->callTableAction('reject', $doc, data: ['reason' => 'Blurry'])
            ->assertHasNoTableActionErrors();
        $this->assertSame(DocumentStatus::Rejected, $doc->fresh()->status);
        $this->assertTrue(AuditLog::where('action', 'document.viewed')->where('user_id', $officer->id)->exists());

        Livewire::test(ViewCaregiverProfile::class, ['record' => $profile->getRouteKey()])
            ->assertActionHidden('suspend') // officers cannot suspend
            ->callAction('approve');

        $this->assertSame(CaregiverStatus::Verified, $profile->fresh()->status);
    }

    public function test_officer_rejects_with_reason(): void
    {
        $profile = $this->pendingCaregiver()->caregiverProfile->fresh();
        $this->staff(Role::VerificationOfficer);

        Livewire::test(ViewCaregiverProfile::class, ['record' => $profile->getRouteKey()])
            ->callAction('reject', data: ['reason' => 'Name does not match NID']);

        $this->assertSame(CaregiverStatus::Rejected, $profile->fresh()->status);
        $this->assertSame('Name does not match NID', $profile->fresh()->status_reason);
    }

    public function test_trainer_builds_a_course_with_a_quiz(): void
    {
        $this->staff(Role::Trainer);

        Livewire::test(CreateCourse::class)
            ->fillForm([
                'title' => ['en' => 'Dementia care', 'bn' => 'ডিমেনশিয়া কেয়ার'],
                'slug' => 'dementia-care',
                'level' => 'specialised',
                'fee_amount' => 1500,
                'retake_wait_days' => 14,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $course = Course::where('slug', 'dementia-care')->firstOrFail();
        $this->assertSame(150000, (int) $course->fee_amount); // stored in poisha
        $this->assertSame('ডিমেনশিয়া কেয়ার', $course->tr('title', 'bn'));

        Livewire::test(AssessmentsRelationManager::class, ['ownerRecord' => $course, 'pageClass' => EditCourse::class])
            ->callTableAction('create', data: [
                'title' => ['en' => 'Quiz 1', 'bn' => 'কুইজ ১'],
                'type' => 'quiz',
                'pass_mark' => 70,
                'questions' => [[
                    'question' => ['en' => 'Q?', 'bn' => 'প্রশ্ন?'],
                    'options' => [['en' => 'A', 'bn' => 'ক'], ['en' => 'B', 'bn' => 'খ']],
                    'answer' => 2,
                ]],
            ])
            ->assertHasNoTableActionErrors();

        $questions = $course->assessments()->first()->questions;
        $this->assertSame(1, array_values($questions)[0]['answer']); // second option, stored 0-based
    }

    public function test_trainer_schedules_a_batch(): void
    {
        $trainer = $this->staff(Role::Trainer);
        $course = Course::factory()->create();

        Livewire::test(CreateTrainingBatch::class)
            ->fillForm([
                'course_id' => $course->id,
                'name' => 'Dhaka Jan',
                'trainer_id' => $trainer->id,
                'capacity' => 15,
                'starts_at' => now()->addWeek()->format('Y-m-d H:i'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(1, $course->batches()->count());
        Livewire::test(ListTrainingBatches::class)->assertCanSeeTableRecords($course->batches);
    }

    public function test_finance_marks_a_paid_enrollment(): void
    {
        $course = Course::factory()->create(['fee_amount' => 50000]);
        $caregiver = User::factory()->caregiver()->create();
        $enrollment = app(TrainingService::class)->enroll($caregiver->caregiverProfile, $course);
        $this->staff(Role::Finance);

        Livewire::test(ListEnrollments::class)->callTableAction('markPaid', $enrollment);

        $this->assertNotNull($enrollment->fresh()->paid_at);
    }

    public function test_certificate_can_be_revoked(): void
    {
        $course = Course::factory()->create();
        $caregiver = User::factory()->caregiver()->create();
        $service = app(TrainingService::class);
        $certificate = $service->issueCertificate($service->enroll($caregiver->caregiverProfile, $course));
        $this->staff(Role::Trainer);

        Livewire::test(ListCertificates::class)->callTableAction('revoke', $certificate, data: ['reason' => 'Issued in error']);

        $this->assertSame('revoked', $certificate->fresh()->status());
    }

    public function test_super_admin_creates_staff_and_lists_only_staff(): void
    {
        $this->staff(Role::SuperAdmin);
        $caregiver = User::factory()->caregiver()->create();
        $trainerRoleId = \Spatie\Permission\Models\Role::findByName('trainer')->id;

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'New Trainer',
                'email' => 'trainer@example.com',
                'password' => 'a-long-password',
                'roles' => [$trainerRoleId],
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertTrue(User::where('email', 'trainer@example.com')->first()->hasRole('trainer'));
        Livewire::test(ListUsers::class)->assertCanNotSeeTableRecords([$caregiver]);
    }

    public function test_misc_pages_render(): void
    {
        $this->staff(Role::SuperAdmin);
        Livewire::test(ListDocumentTypes::class)->assertSuccessful();
        Livewire::test(ListCourses::class)->assertSuccessful();
        Livewire::test(ListAuditLogs::class)->assertSuccessful();
    }
}
