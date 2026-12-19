<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\ReplacementPaymentRequest;
use App\Models\Order;
use App\Services\OrderReservationService;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function trackForm(): View
    {
        return view('orders.track', ['order' => null, 'searched' => false]);
    }

    public function track(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'order_code' => ['required', 'string', 'max:80'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^(?:\+?62|0|8)[\d\s\-()]{8,16}$/'],
        ]);

        try {
            $whatsapp = WhatsApp::normalize($data['whatsapp']);
        } catch (InvalidArgumentException) {
            return back()->withErrors(['whatsapp' => 'Masukkan nomor WhatsApp Indonesia yang valid.'])->withInput();
        }

        $order = Order::with('seller', 'items')
            ->where('order_code', strtoupper(trim($data['order_code'])))
            ->where('buyer_whatsapp', $whatsapp)
            ->first();

        if ($order && $order->user_id === null) {
            $request->session()->put('guest_order_codes', array_values(array_unique([
                ...$request->session()->get('guest_order_codes', []),
                $order->order_code,
            ])));
        }

        return view('orders.track', ['order' => $order, 'searched' => true]);
    }

    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => Order::with('seller', 'items')->where('user_id', $request->user()->id)->latest()->paginate(12),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        Gate::authorize('view', [$order, $request]);
        $order->load('seller', 'items.product.reviews');

        return view('orders.show', compact('order'));
    }

    public function cancel(CancelOrderRequest $request, Order $order, OrderReservationService $reservations): RedirectResponse
    {
        $proofPath = DB::transaction(function () use ($request, $order, $reservations) {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            Gate::authorize('cancelPayment', [$lockedOrder, $request]);

            $proofPath = $lockedOrder->payment_proof;
            $reservations->release($lockedOrder);
            $lockedOrder->update(['status' => 'cancelled']);

            return $proofPath;
        });

        if ($proofPath) {
            Storage::disk('private')->delete($proofPath);
        }

        return back()->with('success', 'Pesanan dibatalkan dan stok serta kuota promo dikembalikan.');
    }

    public function replacePayment(ReplacementPaymentRequest $request, Order $order): RedirectResponse
    {
        $newProofPath = $request->file('payment_proof')->store('payment-proofs', 'private');
        $replacementSaved = false;

        try {
            $oldProofPath = DB::transaction(function () use ($request, $order, $newProofPath) {
                $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
                Gate::authorize('replacePayment', [$lockedOrder, $request]);

                $oldProofPath = $lockedOrder->payment_proof;
                $lockedOrder->update([
                    'status' => 'pending',
                    'payment_proof' => $newProofPath,
                    'payment_rejection_reason' => null,
                ]);

                return $oldProofPath;
            });
            $replacementSaved = true;
        } finally {
            if (! $replacementSaved) {
                Storage::disk('private')->delete($newProofPath);
            }
        }

        if ($oldProofPath) {
            Storage::disk('private')->delete($oldProofPath);
        }

        return back()->with(
            'success',
            $oldProofPath
                ? 'Bukti pembayaran baru berhasil dikirim untuk diperiksa admin.'
                : 'Bukti pembayaran berhasil dikirim untuk diperiksa admin.',
        );
    }

    public function paymentProof(Request $request, Order $order): StreamedResponse
    {
        Gate::authorize('viewPaymentProof', [$order, $request]);

        return Storage::disk('private')->response(
            $order->payment_proof,
            basename($order->payment_proof),
            ['Cache-Control' => 'private, no-store'],
            'inline',
        );
    }

    public function complete(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id && $order->status === 'shipped', 403);
        $order->update([
            'status' => 'completed',
            ...($order->payment_method === 'cod' ? ['payment_paid_at' => now()] : []),
        ]);

        return back()->with('success', 'Pesanan ditandai selesai. Silakan berikan ulasan produk.');
    }
}
