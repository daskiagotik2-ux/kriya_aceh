<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function bulkUpdateStocks(User $user): bool
    {
        return $user->role === 'seller' && $user->sellerProfile?->status === 'approved';
    }

    public function update(User $user, Product $product): bool
    {
        return $this->bulkUpdateStocks($user)
            && $user->sellerProfile?->id === $product->seller_profile_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    public function moderate(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }
}
