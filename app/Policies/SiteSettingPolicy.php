<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SiteSetting;

class SiteSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('edit_settings');
    }

    public function view(User $user, SiteSetting $siteSetting): bool
    {
        return $user->hasPermissionTo('edit_settings');
    }

    public function create(User $user): bool
    {
        // Settings are seeded, not added dynamically from panel
        return false;
    }

    public function update(User $user, SiteSetting $siteSetting): bool
    {
        return $user->hasPermissionTo('edit_settings');
    }

    public function delete(User $user, SiteSetting $siteSetting): bool
    {
        // Settings should not be deleted
        return false;
    }
}
