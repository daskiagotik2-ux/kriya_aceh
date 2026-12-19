<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\PromoRedemption;

class OrderReservationService
{
    public function release(Order $order): void
    {
        $items = $order->items()->orderBy('product_id')->get();
        $redemptions = PromoRedemption::query()
            ->where('order_id', $order->id)
            ->orderBy('campaign_key')
            ->get();
        $campaignKeys = $items->where('promo_quota_units', '>', 0)
            ->pluck('promo_campaign_key')
            ->merge($redemptions->pluck('campaign_key'))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $campaigns = PromoCampaign::query()
            ->whereIn('key', $campaignKeys)
            ->orderBy('key')
            ->lockForUpdate()
            ->get()
            ->keyBy('key');
        $productIds = $items->pluck('product_id')->filter()->unique()->sort()->values();
        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
            }

            if ($item->promo_quota_units < 1 || ! $item->promo_campaign_key) {
                continue;
            }

            $campaign = $campaigns->get($item->promo_campaign_key);
            if (! $campaign) {
                throw new \RuntimeException("Promo {$item->promo_campaign_key} tidak ditemukan saat melepas reservasi.");
            }

            if ($campaign->quota_remaining !== null) {
                $restoredQuota = $campaign->quota_remaining + $item->promo_quota_units;
                $campaign->quota_remaining = $campaign->quota_total === null
                    ? $restoredQuota
                    : min($campaign->quota_total, $restoredQuota);
                $campaign->save();
            }
        }

        foreach ($redemptions as $redemption) {
            $campaign = $campaigns->get($redemption->campaign_key);
            if (! $campaign) {
                throw new \RuntimeException("Promo {$redemption->campaign_key} tidak ditemukan saat melepas reservasi.");
            }

            if ($campaign->quota_remaining !== null) {
                $restoredQuota = $campaign->quota_remaining + 1;
                $campaign->quota_remaining = $campaign->quota_total === null
                    ? $restoredQuota
                    : min($campaign->quota_total, $restoredQuota);
                $campaign->save();
            }

            $redemption->delete();
        }
    }
}
