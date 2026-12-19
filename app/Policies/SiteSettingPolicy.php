<?php

namespace App\Policies;

use App\Models\SiteSetting;
use App\Models\User;

class SiteSettingPolicy
{
    public function update(User $user, SiteSetting $settings): bool
    {
        return $user->role === 'admin';
    }
}
