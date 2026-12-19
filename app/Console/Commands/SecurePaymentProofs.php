<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SecurePaymentProofs extends Command
{
    protected $signature = 'orders:secure-payment-proofs';

    protected $description = 'Pindahkan bukti pembayaran lama dari disk publik ke penyimpanan privat.';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('private');
        $movedCount = 0;
        $skippedCount = 0;

        Order::query()
            ->whereNotNull('payment_proof')
            ->orderBy('id')
            ->cursor()
            ->each(function (Order $order) use ($public, $private, &$movedCount, &$skippedCount): void {
                $path = $order->payment_proof;

                if (! str_starts_with($path, 'payment-proofs/')) {
                    $this->warn("Path bukti pesanan {$order->order_code} tidak dikenali.");
                    $skippedCount++;

                    return;
                }

                if ($private->exists($path)) {
                    if ($public->exists($path)) {
                        $public->delete($path);
                    }

                    return;
                }

                if (! $public->exists($path)) {
                    $this->warn("Bukti pembayaran pesanan {$order->order_code} tidak ditemukan pada disk publik maupun privat.");
                    $skippedCount++;

                    return;
                }

                $private->put($path, $public->get($path));
                $public->delete($path);
                $movedCount++;
            });

        $this->info("{$movedCount} bukti pembayaran dipindahkan ke penyimpanan privat.");

        return $skippedCount === 0 ? self::SUCCESS : self::FAILURE;
    }
}
