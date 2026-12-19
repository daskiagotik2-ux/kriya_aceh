<?php

namespace App\Notifications\Channels;

use App\Support\WhatsApp;
use Illuminate\Http\Client\Response;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class WhatsAppGatewayChannel
{
    public function send(object $notifiable, Notification $notification): Response
    {
        $provider = config('kriya.whatsapp_api_provider');
        if ($provider !== 'fonnte') {
            throw new RuntimeException('Provider WhatsApp tidak didukung. Pilih fonnte atau kosongkan WA_API_PROVIDER.');
        }

        $token = config('kriya.whatsapp_api_token');
        if (! is_string($token) || $token === '') {
            throw new RuntimeException('WA_API_TOKEN wajib diatur untuk mengirim notifikasi WhatsApp.');
        }

        $url = config('kriya.whatsapp_api_url');
        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new RuntimeException('WA_API_URL tidak valid.');
        }

        $number = $notifiable->routeNotificationFor('whatsapp', $notification);
        if (! is_string($number) || $number === '') {
            throw new RuntimeException('Nomor WhatsApp penerima tidak tersedia.');
        }

        $response = Http::timeout((int) config('kriya.whatsapp_api_timeout', 15))
            ->withHeaders(['Authorization' => $token])
            ->asForm()
            ->post($url, [
                'target' => WhatsApp::normalize($number),
                'message' => $notification->toWhatsApp($notifiable),
            ])
            ->throw();

        if ($response->json('status') !== true) {
            throw new RuntimeException('Gateway Fonnte menolak pengiriman notifikasi WhatsApp.');
        }

        return $response;
    }
}
