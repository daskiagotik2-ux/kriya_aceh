<?php

namespace App\Policies;

use App\Models\HomepageBanner;
use App\Models\User;

class HomepageBannerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, HomepageBanner $banner): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, HomepageBanner $banner): bool
    {
        return $user->role === 'admin';
    }
}
