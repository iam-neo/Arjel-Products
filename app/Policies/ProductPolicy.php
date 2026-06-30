<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        // Owner and Content Manager can manage. Order/Support staff don't have write access, but can support staff view products?
        // Wait, support staff and fulfillment need read-only access to view catalogs if needed, or we can restrict view access.
        // Usually, any panel user should be able to view products in the admin panel.
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function view(User $user, Product $product): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasPermissionTo('manage_products');
    }
}
