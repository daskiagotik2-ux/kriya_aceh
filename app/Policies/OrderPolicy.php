<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderPolicy
{
    public function view(?User $user, Order $order, Request $request): bool
    {
        return $this->isOwnerOrGuest($user, $order, $request);
    }

    public function cancelPayment(?User $user, Order $order, Request $request): bool
    {
        return $this->isOwnerOrGuest($user, $order, $request)
            && in_array($order->status, ['pending', 'payment_rejected'], true)
            && ($order->payment_method === 'cod'
                ? $order->status === 'pending'
                : (bool) $order->payment_deadline_at?->isFuture());
    }

    public function replacePayment(?User $user, Order $order, Request $request): bool
    {
        return $this->isOwnerOrGuest($user, $order, $request)
            && in_array($order->payment_method, ['transfer_bank', 'qris'], true)
            && ($order->status === 'payment_rejected'
                || ($order->status === 'pending' && $order->payment_proof === null))
            && $order->payment_deadline_at?->isFuture();
    }

    public function verifyPayment(User $user, Order $order): bool
    {
        return $user->role === 'admin'
            && in_array($order->payment_method, ['transfer_bank', 'qris'], true)
            && $order->status === 'pending'
            && $order->payment_proof !== null
            && (! $order->payment_deadline_at || $order->payment_deadline_at->isFuture());
    }

    public function rejectPayment(User $user, Order $order): bool
    {
        return $user->role === 'admin'
            && in_array($order->payment_method, ['transfer_bank', 'qris'], true)
            && $order->status === 'pending'
            && $order->payment_proof !== null
            && (! $order->payment_deadline_at || $order->payment_deadline_at->isFuture());
    }

    public function viewPaymentProof(?User $user, Order $order, ?Request $request = null): bool
    {
        if ($order->payment_proof === null || in_array($order->status, ['expired', 'cancelled'], true)) {
            return false;
        }

        return $user?->role === 'admin'
            || ($request !== null && $this->isOwnerOrGuest($user, $order, $request));
    }

    public function printShippingLabel(User $user, Order $order): bool
    {
        return $user->role === 'seller'
            && $user->sellerProfile?->status === 'approved'
            && $order->seller_profile_id === $user->sellerProfile?->id
            && in_array($order->status, ['processed', 'shipped'], true);
    }

    private function isOwnerOrGuest(?User $user, Order $order, Request $request): bool
    {
        if ($order->user_id !== null) {
            return $user !== null
                && in_array($user->role, ['buyer', 'seller'], true)
                && $order->user_id === $user->id;
        }

        return in_array($order->order_code, $request->session()->get('guest_order_codes', []), true);
    }
}
