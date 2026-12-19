<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;

class WishlistPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['buyer', 'seller'], true);
    }

    public function create(User $user, Product $product): bool
    {
        return $this->viewAny($user)
            && $product->is_active
            && $product->seller()->where('status', 'approved')->exists();
    }

    public function delete(User $user, Wishlist $wishlist): bool
    {
        return $this->viewAny($user) && $wishlist->user_id === $user->id;
    }
}
