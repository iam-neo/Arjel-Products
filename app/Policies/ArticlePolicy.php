<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function view(User $user, Article $article): bool
    {
        return $user->hasAnyRole(['owner', 'content_manager', 'order_fulfillment', 'support_staff']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage_articles');
    }

    public function update(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('manage_articles');
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('manage_articles');
    }
}
