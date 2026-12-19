<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\PromoRedemption;
use Illuminate\Support\Collection;

class PromotionPricingService
{
    private ?Collection $campaigns = null;

    public function campaignFor(Product $product): ?array
    {
        $product->loadMissing('category');
        $categorySlug = $product->category?->slug;

        foreach ($this->campaigns() as $campaign) {
            if (in_array($categorySlug, $campaign->category_slugs ?? [], true)) {
                return $campaign->toPricingArray();
            }
        }

        return null;
    }

    public function campaignRecord(string $key): ?PromoCampaign
    {
        return $this->campaigns()->get($key);
    }

    public function isActive(?PromoCampaign $record): bool
    {
        return $record !== null && $record->is_active
            && (! $record->ends_at || $record->ends_at->isFuture())
            && ($record->quota_remaining === null || $record->quota_remaining > 0);
    }

    public function breakdown(
        Product $product,
        int $quantity,
        ?array $campaign = null,
        ?PromoCampaign $record = null,
    ): array {
        $campaign ??= $this->campaignFor($product);
        $record ??= $campaign ? $this->campaignRecord($campaign['key']) : null;
        $active = $campaign !== null && $this->isActive($record);
        $listPrice = (int) $product->price;
        $discountPercent = $product->currentDiscountPercent();
        $basePrice = intdiv($listPrice * (100 - $discountPercent), 100);
        $promoUnits = 0;

        if ($active && $campaign['quota_mode'] !== 'buyers' && $campaign['type'] !== 'free_shipping') {
            $promoUnits = $campaign['quota_mode'] === 'units'
                ? min($quantity, (int) $record->quota_remaining)
                : $quantity;
        }

        $promoPrice = $active ? $this->promoPrice($basePrice, $campaign) : $basePrice;
        $sellerDiscountSavings = ($listPrice - $basePrice) * $quantity;
        $campaignSavings = max(0, $basePrice - $promoPrice) * $promoUnits;
        $savings = $sellerDiscountSavings + $campaignSavings;
        $total = ($basePrice * ($quantity - $promoUnits)) + ($promoPrice * $promoUnits);

        return [
            'campaign' => $campaign,
            'active' => $active,
            'list_price' => $listPrice,
            'discount_percent' => $discountPercent,
            'base_price' => $basePrice,
            'promo_price' => $promoPrice,
            'promo_units' => $promoUnits,
            'regular_units' => $quantity - $promoUnits,
            'savings' => $savings,
            'total' => $total,
        ];
    }

    public function priceCart(Collection $items): array
    {
        $records = PromoCampaign::query()->get()->keyBy('key');
        $quotaUsed = [];
        $subtotal = 0;
        $savings = 0;

        foreach ($items as $item) {
            $campaign = $this->campaignFor($item->product);
            $record = $campaign ? $records->get($campaign['key']) : null;

            if ($campaign && $campaign['quota_mode'] === 'units' && $record) {
                $record = clone $record;
                $record->quota_remaining = max(
                    0,
                    $record->quota_remaining - ($quotaUsed[$campaign['key']] ?? 0),
                );
            }

            $breakdown = $this->breakdown($item->product, $item->quantity, $campaign, $record);
            $item->setAttribute('promo_breakdown', $breakdown);
            $subtotal += $breakdown['total'];
            $savings += $breakdown['savings'];

            if ($campaign && $campaign['quota_mode'] === 'units') {
                $quotaUsed[$campaign['key']] = ($quotaUsed[$campaign['key']] ?? 0) + $breakdown['promo_units'];
            }
        }

        return [
            'records' => $records,
            'subtotal' => $subtotal,
            'savings' => $savings,
        ];
    }

    public function priceSegments(array $breakdown): array
    {
        $segments = [];
        $campaign = $breakdown['campaign'];
        $promoCampaignKey = $campaign
            && ($campaign['quota_mode'] ?? null) === 'units'
            && $breakdown['promo_units'] > 0
                ? $campaign['key']
                : null;

        if ($breakdown['promo_units'] > 0) {
            $segments[] = [
                'quantity' => $breakdown['promo_units'],
                'price' => $breakdown['promo_price'],
                'promo_campaign_key' => $promoCampaignKey,
                'promo_quota_units' => $promoCampaignKey ? $breakdown['promo_units'] : 0,
            ];
        }

        if ($breakdown['regular_units'] > 0) {
            $segments[] = [
                'quantity' => $breakdown['regular_units'],
                'price' => $breakdown['base_price'],
                'promo_campaign_key' => null,
                'promo_quota_units' => 0,
            ];
        }

        if (count($segments) === 2 && $segments[0]['price'] === $segments[1]['price']) {
            $segments[0]['quantity'] += $segments[1]['quantity'];
            $segments[0]['promo_quota_units'] += $segments[1]['promo_quota_units'];
            array_pop($segments);
        }

        return $segments;
    }

    public function freeShippingCampaign(
        Collection $items,
        ?int $userId,
        ?Collection $records = null,
        ?string $guestSessionId = null,
    ): ?array {
        $record = $records?->firstWhere('key', 'bordir') ?? $this->campaignRecord('bordir');
        if (! $this->isActive($record)) {
            return null;
        }

        $campaign = $record->toPricingArray();
        $redemptions = PromoRedemption::where('campaign_key', 'bordir');
        if ($userId !== null) {
            $redemptions->where('user_id', $userId);
        } elseif ($guestSessionId !== null) {
            $redemptions->where('guest_session_id', $guestSessionId);
        }
        $hasRedeemed = ($userId !== null || $guestSessionId !== null) && $redemptions->exists();

        if ($hasRedeemed || $record->quota_remaining < 1) {
            return null;
        }

        $qualifyingQuantity = $items->sum(function (CartItem $item) use ($campaign) {
            $item->product->loadMissing('category');

            return in_array($item->product->category?->slug, $campaign['category_slugs'], true)
                ? $item->quantity
                : 0;
        });

        return $qualifyingQuantity >= $campaign['minimum_quantity']
            ? $campaign + ['record' => $record]
            : null;
    }

    private function promoPrice(int $basePrice, array $campaign): int
    {
        return match ($campaign['type']) {
            'percent' => intdiv($basePrice * (100 - $campaign['value']), 100),
            'fixed' => min($basePrice, $campaign['value']),
            default => $basePrice,
        };
    }

    private function campaigns(): Collection
    {
        return $this->campaigns ??= PromoCampaign::query()->orderBy('id')->get()->keyBy('key');
    }
}
