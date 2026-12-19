<?php

namespace App\Policies;

use App\Models\User;

class ProductViewPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['buyer', 'seller'], true);
    }
}
