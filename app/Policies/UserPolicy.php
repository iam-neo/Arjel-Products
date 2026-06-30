<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('manage_admins');
    }

    public function view(User $user, User $model): bool
    {
        return $user->hasPermissionTo('manage_admins');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_admins');
    }

    public function update(User $user, User $model): bool
    {
        return $user->hasPermissionTo('manage_admins');
    }

    public function delete(User $user, User $model): bool
    {
        return $user->hasPermissionTo('manage_admins') && $user->id !== $model->id; // Cannot delete self
    }
}
