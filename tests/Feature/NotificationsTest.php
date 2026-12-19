<?php

use App\Models\Order;
use App\Models\SellerProfile;
use App\Models\User;
use App\Notifications\Channels\WhatsAppGatewayChannel;
use App\Notifications\OrderStatusNotification;
use App\Notifications\SellerStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->buyer = User::factory()->create(['role' => 'buyer']);
});

it('notifies the buyer and seller when an order is created or its status changes', function () {
    $sellerUser = User::factory()->create(['role' => 'seller']);
    $seller = SellerProfile::create([
        'user_id' => $sellerUser->id,
        'shop_name' => 'Toko Uji Notifikasi',
        'slug' => 'toko-uji-notifikasi',
        'description' => 'Toko untuk pengujian notifikasi.',
        'city' => 'Banda Aceh',
        'whatsapp' => '6281234567890',
        'status' => 'approved',
    ]);

    $order = Order::create([
        'order_code' => 'KA-261211-NTF001',
        'user_id' => $this->buyer->id,
        'buyer_name' => $this->buyer->name,
        'buyer_email' => $this->buyer->email,
        'buyer_whatsapp' => '6281234567891',
        'seller_profile_id' => $seller->id,
        'total' => 115000,
        'shipping_cost' => 15000,
        'status' => 'pending',
        'payment_method' => 'transfer_bank',
        'payment_proof' => 'payment-proofs/proof.jpg',
        'shipping_address' => 'Jalan Uji, Banda Aceh',
        'courier' => 'JNE',
    ]);

    Notification::assertSentOnDemandTimes(OrderStatusNotification::class, 2);
    Notification::assertSentOnDemand(
        OrderStatusNotification::class,
        fn (OrderStatusNotification $notification, array $channels) => $notification instanceof ShouldQueue
            && $notification->statusLabel === 'Menunggu pembayaran'
            && $notification->afterCommit === true
            && in_array('mail', $channels, true),
    );

    $order->update(['status' => 'paid']);
    Notification::assertSentOnDemandTimes(OrderStatusNotification::class, 4);

    $order->update(['tracking_number' => 'RESI-123']);
    Notification::assertSentOnDemandTimes(OrderStatusNotification::class, 4);
});

it('notifies the applicant when a shop is submitted and its status changes', function () {
    $seller = SellerProfile::create([
        'user_id' => $this->buyer->id,
        'shop_name' => 'Karya Baru',
        'slug' => 'karya-baru',
        'description' => 'Pendaftaran toko baru.',
        'city' => 'Aceh Besar',
        'whatsapp' => '6281234567892',
        'status' => 'pending',
    ]);

    Notification::assertSentOnDemandTimes(SellerStatusNotification::class, 1);

    $seller->update(['status' => 'approved']);
    Notification::assertSentOnDemandTimes(SellerStatusNotification::class, 2);
});

it('sends WhatsApp status messages through the configured Fonnte gateway', function () {
    config([
        'kriya.whatsapp_api_provider' => 'fonnte',
        'kriya.whatsapp_api_token' => 'test-token',
        'kriya.whatsapp_api_url' => 'https://fonnte.example.test/send',
    ]);
    Http::fake([
        'https://fonnte.example.test/send' => Http::response(['status' => true], 200),
    ]);

    $notifiable = Notification::route('whatsapp', '081234567890');
    $notification = new OrderStatusNotification(
        'KA-261211-NTF002',
        'Toko Uji Notifikasi',
        'Pembayaran terverifikasi',
        115000,
        'buyer',
    );

    app(WhatsAppGatewayChannel::class)->send($notifiable, $notification);

    Http::assertSent(fn (ClientRequest $request) => $request->url() === 'https://fonnte.example.test/send'
        && $request->hasHeader('Authorization', 'test-token')
        && $request->data()['target'] === '6281234567890'
        && str_contains($request->data()['message'], 'Pembayaran terverifikasi'));
});

it('fails the queued WhatsApp delivery when the gateway rejects the message', function () {
    config([
        'kriya.whatsapp_api_provider' => 'fonnte',
        'kriya.whatsapp_api_token' => 'test-token',
        'kriya.whatsapp_api_url' => 'https://fonnte.example.test/send',
    ]);
    Http::fake([
        'https://fonnte.example.test/send' => Http::response(['status' => false], 200),
    ]);
    $notifiable = Notification::route('whatsapp', '6281234567890');
    $notification = new OrderStatusNotification(
        'KA-261211-NTF003',
        'Toko Uji Notifikasi',
        'Dikirim',
        115000,
        'buyer',
    );

    expect(fn () => app(WhatsAppGatewayChannel::class)->send($notifiable, $notification))
        ->toThrow(RuntimeException::class, 'Gateway Fonnte menolak pengiriman notifikasi WhatsApp.');
});
