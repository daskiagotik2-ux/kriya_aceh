<?php

namespace App\Notifications;

use App\Notifications\Channels\WhatsAppGatewayChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

abstract class QueuedStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = [30, 120];

    public function via(object $notifiable): array
    {
        $channels = [];

        if ($notifiable->routeNotificationFor('mail', $this)) {
            $channels[] = 'mail';
        }

        if (
            $notifiable->routeNotificationFor('whatsapp', $this)
            && config('kriya.whatsapp_api_provider')
        ) {
            $channels[] = WhatsAppGatewayChannel::class;
        }

        return $channels;
    }

    abstract public function toWhatsApp(object $notifiable): string;
}
