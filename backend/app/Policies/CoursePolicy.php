<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Admin panel access. Super admins pass every check through Gate::before. */
class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }

    public function view(User $user, Model $record): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }

    public function update(User $user, Model $record): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }

    public function deleteAny(User $user): bool
    {
        return $user->can(Permission::ManageCourses->value);
    }
}
