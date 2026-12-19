<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SellerProfile;
use App\Notifications\OrderStatusNotification;
use App\Notifications\SellerStatusNotification;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class StatusNotificationService
{
    public function orderStatusChanged(Order $order): void
    {
        $seller = $order->seller()->with('user')->first();
        $detail = match ($order->status) {
            'payment_rejected' => $order->payment_rejection_reason
                ? 'Alasan penolakan: '.$order->payment_rejection_reason
                : null,
            'shipped' => $order->tracking_number
                ? 'Nomor resi: '.$order->tracking_number
                : null,
            default => null,
        };
        $notification = new OrderStatusNotification(
            orderCode: $order->order_code,
            shopName: $seller?->shop_name ?? 'Toko Kriya Aceh',
            statusLabel: $order->status_label,
            total: (int) $order->total,
            audience: 'buyer',
            detail: $detail,
        );

        $this->send(
            $order->buyer_email,
            $order->buyer_whatsapp,
            $notification,
            'buyer-order-status',
        );

        if ($seller) {
            $sellerNotification = new OrderStatusNotification(
                orderCode: $order->order_code,
                shopName: $seller->shop_name,
                statusLabel: $order->status_label,
                total: (int) $order->total,
                audience: 'seller',
                detail: $detail,
            );

            $this->send(
                $seller->user?->email,
                $seller->whatsapp,
                $sellerNotification,
                'seller-order-status',
            );
        }
    }

    public function sellerStatusChanged(SellerProfile $seller): void
    {
        $seller->loadMissing('user');
        $statusLabel = match ($seller->status) {
            'pending' => 'Menunggu verifikasi admin',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => ucfirst(str_replace('_', ' ', $seller->status)),
        };

        $this->send(
            $seller->user?->email,
            $seller->whatsapp,
            new SellerStatusNotification($seller->shop_name, $statusLabel),
            'seller-profile-status',
        );
    }

    private function send(
        ?string $email,
        ?string $whatsapp,
        BaseNotification $notification,
        string $notificationType,
    ): void {
        $routes = [];

        if ($email) {
            $routes['mail'] = $email;
        }

        if ($whatsapp && config('kriya.whatsapp_api_provider')) {
            $routes['whatsapp'] = $whatsapp;
        } elseif ($whatsapp) {
            Log::notice('Notifikasi WhatsApp tidak dijadwalkan karena WA_API_PROVIDER belum diatur.', [
                'notification_type' => $notificationType,
            ]);
        }

        if ($routes === []) {
            Log::warning('Notifikasi status tidak dijadwalkan karena penerima tidak memiliki kanal aktif.', [
                'notification_type' => $notificationType,
            ]);

            return;
        }

        $notifiable = null;
        foreach ($routes as $channel => $route) {
            if ($notifiable === null) {
                $notifiable = Notification::route($channel, $route);
            } else {
                $notifiable->route($channel, $route);
            }
        }

        $notifiable->notify($notification);
    }
}
