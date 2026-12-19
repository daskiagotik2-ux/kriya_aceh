<?php

namespace App\Policies;

use App\Models\ShippingRate;
use App\Models\User;

class ShippingRatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, ShippingRate $shippingRate): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, ShippingRate $shippingRate): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, ShippingRate $shippingRate): bool
    {
        return $user->role === 'admin';
    }
}
