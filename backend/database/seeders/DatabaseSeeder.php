<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([RolesAndPermissionsSeeder::class, DocumentTypeSeeder::class]);

        if (app()->environment(['local', 'testing'])) {
            $this->call(DemoTrainingSeeder::class);

            $admin = User::firstOrCreate(
                ['email' => 'admin@caregiver.test'],
                ['name' => 'Super Admin', 'password' => 'password', 'locale' => 'en', 'email_verified_at' => now()],
            );
            $admin->syncRoles([Role::SuperAdmin->value]);
        }
    }
}
