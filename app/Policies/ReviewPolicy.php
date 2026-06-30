<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Review;

class ReviewPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function view(User $user, Review $review): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function create(User $user): bool
    {
        // Reviews are created by customers on the public frontend
        return false;
    }

    public function update(User $user, Review $review): bool
    {
        // Owner and Content Manager can approve/moderate reviews
        return $user->hasAnyRole(['owner', 'content_manager']);
    }

    public function delete(User $user, Review $review): bool
    {
        // Only Owner can delete reviews
        return $user->hasRole('owner');
    }
}
