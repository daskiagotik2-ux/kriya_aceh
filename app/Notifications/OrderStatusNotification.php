<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class OrderStatusNotification extends QueuedStatusNotification
{
    public function __construct(
        public string $orderCode,
        public string $shopName,
        public string $statusLabel,
        public int $total,
        public string $audience,
        public ?string $detail = null,
    ) {
        $this->afterCommit();
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject("Pembaruan pesanan {$this->orderCode}")
            ->greeting('Halo,')
            ->line("Status pesanan {$this->orderCode} berubah menjadi: {$this->statusLabel}.");

        if ($this->audience === 'buyer') {
            $message->line("Toko yang menangani pesanan: {$this->shopName}.");
        }

        if ($this->detail) {
            $message->line($this->detail);
        }

        return $message
            ->line('Total pesanan: Rp'.number_format($this->total, 0, ',', '.'))
            ->line('Simpan kode pesanan ini untuk melihat perkembangannya.');
    }

    public function toWhatsApp(object $notifiable): string
    {
        $audienceMessage = $this->audience === 'buyer'
            ? "Toko: {$this->shopName}\n"
            : '';

        $detail = $this->detail ? "\n{$this->detail}" : '';

        return "Pembaruan pesanan {$this->orderCode}\n{$audienceMessage}Status: {$this->statusLabel}{$detail}\nTotal: Rp".number_format($this->total, 0, ',', '.');
    }
}
