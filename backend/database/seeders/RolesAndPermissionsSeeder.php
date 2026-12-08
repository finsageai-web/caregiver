<?php

namespace Database\Seeders;

use App\Enums\Permission as P;
use App\Enums\Role as R;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /** Role => permissions. Super admin gets everything through Gate::before. */
    public const MATRIX = [
        'verification_officer' => [
            P::ViewCaregivers, P::VerifyCaregivers, P::ViewSensitiveDocuments, P::ReviewDocuments,
        ],
        'recruiter' => [
            P::ViewCaregivers, P::VerifyCaregivers, P::SuspendCaregivers, P::ViewSensitiveDocuments, P::ReviewDocuments,
        ],
        'trainer' => [
            P::ViewCaregivers, P::ManageCourses, P::ManageBatches, P::GradeAssessments, P::ManageEnrollments, P::IssueCertificates,
        ],
        'finance' => [
            P::ViewCaregivers, P::ManageEnrollments,
        ],
        'super_admin' => [],
        'caregiver' => [],
        'employer' => [],
        'local_client' => [],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (P::cases() as $permission) {
            Permission::findOrCreate($permission->value, 'web');
        }

        foreach (R::cases() as $role) {
            $model = Role::findOrCreate($role->value, 'web');
            $model->syncPermissions(array_map(fn (P $p) => $p->value, self::MATRIX[$role->value] ?? []));
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
