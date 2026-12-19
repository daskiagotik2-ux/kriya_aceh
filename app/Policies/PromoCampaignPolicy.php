<?php

namespace App\Policies;

use App\Models\PromoCampaign;
use App\Models\User;

class PromoCampaignPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, PromoCampaign $promoCampaign): bool
    {
        return $user->role === 'admin';
    }
}
