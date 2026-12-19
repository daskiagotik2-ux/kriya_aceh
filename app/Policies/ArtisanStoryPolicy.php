<?php

namespace App\Policies;

use App\Models\ArtisanStory;
use App\Models\User;

class ArtisanStoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, ArtisanStory $story): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, ArtisanStory $story): bool
    {
        return $user->role === 'admin';
    }
}
