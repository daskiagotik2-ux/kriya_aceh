<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class SellerStatusNotification extends QueuedStatusNotification
{
    public function __construct(
        public string $shopName,
        public string $statusLabel,
    ) {
        $this->afterCommit();
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pembaruan status toko {$this->shopName}")
            ->greeting('Halo,')
            ->line("Status pendaftaran toko {$this->shopName}: {$this->statusLabel}.")
            ->line('Silakan masuk ke Kriya Aceh untuk melihat informasi terbaru.');
    }

    public function toWhatsApp(object $notifiable): string
    {
        return "Pembaruan status toko {$this->shopName}\nStatus: {$this->statusLabel}\nSilakan masuk ke Kriya Aceh untuk melihat informasi terbaru.";
    }
}
