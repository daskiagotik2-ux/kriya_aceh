<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartMergeService
{
    /**
     * @return array{merged: int, adjusted: int}
     */
    public function merge(string $sessionId, User $user): array
    {
        return DB::transaction(function () use ($sessionId, $user): array {
            User::query()->lockForUpdate()->findOrFail($user->id);
            $guestCart = Cart::query()->where('session_id', $sessionId)->lockForUpdate()->first();

            if (! $guestCart) {
                return ['merged' => 0, 'adjusted' => 0];
            }

            $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
            $merged = 0;
            $adjusted = 0;
            $guestItems = $guestCart->items()
                ->with('product.seller', 'product.variants', 'productVariant')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($guestItems as $guestItem) {
                $product = $guestItem->product;
                if (! $product || ! $product->is_active || $product->seller?->status !== 'approved') {
                    $guestItem->delete();
                    $adjusted++;

                    continue;
                }

                if ($product->variants->isNotEmpty()
                    && (! $guestItem->productVariant || $guestItem->productVariant->product_id !== $product->id)) {
                    $guestItem->delete();
                    $adjusted++;

                    continue;
                }

                $userItems = CartItem::query()
                    ->where('cart_id', $userCart->id)
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->get();
                $userItem = $userItems->first(fn (CartItem $item) => $item->product_variant_id === $guestItem->product_variant_id);
                $requestedQuantity = $guestItem->quantity + ($userItem?->quantity ?? 0);
                $otherQuantity = $userItems->reject(fn (CartItem $item) => $item->id === $userItem?->id)->sum('quantity');
                $quantity = min($requestedQuantity, max(0, $product->stock - $otherQuantity));

                if ($quantity < 1) {
                    $userItem?->delete();
                    $guestItem->delete();
                    $adjusted++;

                    continue;
                }

                if ($userItem) {
                    $userItem->update(['quantity' => $quantity]);
                    $guestItem->delete();
                } else {
                    $guestItem->update([
                        'cart_id' => $userCart->id,
                        'quantity' => $quantity,
                    ]);
                }

                $merged++;
                if ($quantity < $requestedQuantity) {
                    $adjusted++;
                }
            }

            $guestCart->delete();

            return ['merged' => $merged, 'adjusted' => $adjusted];
        });
    }
}
