<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function view(User $user, Category $category): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_categories');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->hasPermissionTo('manage_categories');
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->hasPermissionTo('manage_categories');
    }
}
