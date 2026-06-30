<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_orders');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->hasPermissionTo('view_orders');
    }

    public function create(User $user): bool
    {
        // Orders are created via public checkout, not the admin panel
        return false;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasPermissionTo('update_order_status');
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->hasPermissionTo('issue_refunds_cancellations');
    }
}
