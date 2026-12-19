<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function moderate(User $user, Review $review): bool
    {
        return $user->role === 'admin';
    }

    public function reply(User $user, Review $review): bool
    {
        return $user->role === 'seller'
            && $user->sellerProfile?->status === 'approved'
            && $user->sellerProfile?->id === $review->product->seller_profile_id;
    }
}
