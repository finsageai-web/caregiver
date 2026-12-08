<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Admin panel access. Super admins pass every check through Gate::before. */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::ManageStaff->value);
    }

    public function view(User $user, Model $record): bool
    {
        return $user->can(Permission::ManageStaff->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::ManageStaff->value);
    }

    public function update(User $user, Model $record): bool
    {
        return $user->can(Permission::ManageStaff->value);
    }

    public function delete(User $user, Model $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
