<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\StatusNotificationService;

class OrderObserver
{
    public function created(Order $order): void
    {
        app(StatusNotificationService::class)->orderStatusChanged($order);
    }

    public function updated(Order $order): void
    {
        if ($order->wasChanged('status')) {
            app(StatusNotificationService::class)->orderStatusChanged($order);
        }
    }
}
