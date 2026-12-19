<?php

namespace App\Observers;

use App\Models\SellerProfile;
use App\Services\StatusNotificationService;

class SellerProfileObserver
{
    public function created(SellerProfile $seller): void
    {
        app(StatusNotificationService::class)->sellerStatusChanged($seller);
    }

    public function updated(SellerProfile $seller): void
    {
        if ($seller->wasChanged('status')) {
            app(StatusNotificationService::class)->sellerStatusChanged($seller);
        }
    }
}
