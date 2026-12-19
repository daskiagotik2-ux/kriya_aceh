<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\User;

class AddressPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['buyer', 'seller'], true);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Address $address): bool
    {
        return $this->viewAny($user) && $address->user_id === $user->id;
    }

    public function delete(User $user, Address $address): bool
    {
        return $this->update($user, $address);
    }
}
