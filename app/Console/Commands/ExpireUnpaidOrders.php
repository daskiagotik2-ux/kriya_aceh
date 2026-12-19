<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrderReservationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Tandai pesanan belum dibayar yang melewati batas waktu sebagai kedaluwarsa.';

    public function handle(OrderReservationService $reservations): int
    {
        $expiredCount = 0;

        Order::query()
            ->whereIn('status', ['pending', 'payment_rejected'])
            ->whereNotNull('payment_deadline_at')
            ->where('payment_deadline_at', '<=', now())
            ->select('id')
            ->chunkById(100, function ($orders) use ($reservations, &$expiredCount): void {
                foreach ($orders as $candidate) {
                    $proofPath = DB::transaction(function () use ($candidate, $reservations) {
                        $order = Order::query()->lockForUpdate()->find($candidate->id);

                        if (
                            ! $order
                            || ! in_array($order->status, ['pending', 'payment_rejected'], true)
                            || ! $order->payment_deadline_at
                            || $order->payment_deadline_at->isFuture()
                        ) {
                            return false;
                        }

                        $proofPath = $order->payment_proof;
                        $reservations->release($order);
                        $order->update(['status' => 'expired']);

                        return $proofPath;
                    });

                    if ($proofPath !== false) {
                        $expiredCount++;
                        if ($proofPath) {
                            Storage::disk('private')->delete($proofPath);
                        }
                    }
                }
            });

        $this->info("{$expiredCount} pesanan kedaluwarsa diproses.");

        return self::SUCCESS;
    }
}
