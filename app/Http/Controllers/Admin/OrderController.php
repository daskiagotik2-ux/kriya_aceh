<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectPaymentRequest;
use App\Http\Requests\VerifyPaymentRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', ['orders' => Order::with('buyer', 'seller')->latest()->paginate(20)]);
    }

    public function verifyPayment(VerifyPaymentRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            Gate::authorize('verifyPayment', $lockedOrder);
            $lockedOrder->update([
                'status' => 'paid',
                'payment_rejection_reason' => null,
                'payment_paid_at' => now(),
            ]);
        });

        return back()->with('success', 'Pembayaran diverifikasi dan pesanan diteruskan ke penjual.');
    }

    public function rejectPayment(RejectPaymentRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            Gate::authorize('rejectPayment', $lockedOrder);
            $lockedOrder->update([
                'status' => 'payment_rejected',
                'payment_rejection_reason' => $request->validated('payment_rejection_reason'),
                'payment_deadline_at' => now()->addMinutes(
                    max(1, (int) config('payments.replacement_deadline_minutes', 1440)),
                ),
            ]);
        });

        return back()->with('success', 'Bukti ditolak. Pembeli dapat mengunggah bukti baru sebelum tenggat.');
    }

    public function paymentProof(Request $request, Order $order): StreamedResponse
    {
        Gate::authorize('viewPaymentProof', $order);

        return Storage::disk('private')->response(
            $order->payment_proof,
            basename($order->payment_proof),
            ['Cache-Control' => 'private, no-store'],
            'inline',
        );
    }
}
