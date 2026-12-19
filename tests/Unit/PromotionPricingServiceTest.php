<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Services\PromotionPricingService;
use Tests\TestCase;

uses(TestCase::class);

function promoProduct(string $categorySlug, int $price): Product
{
    $product = new Product(['price' => $price]);
    $product->setRelation('category', new Category(['slug' => $categorySlug]));

    return $product;
}

function promoRecord(?int $quota, ?string $endsAt = null): PromoCampaign
{
    return new PromoCampaign([
        'quota_total' => $quota,
        'quota_remaining' => $quota,
        'ends_at' => $endsAt ?? now()->addDay(),
        'is_active' => true,
    ]);
}

it('applies category discounts only to available promotional units', function () {
    $service = new PromotionPricingService;
    $campaign = ['key' => 'songket'] + config('promotions.campaigns.songket');
    $record = promoRecord(1);

    $breakdown = $service->breakdown(promoProduct('tenun-songket', 100000), 2, $campaign, $record);

    expect($breakdown['promo_units'])->toBe(1)
        ->and($breakdown['total'])->toBe(170000)
        ->and($breakdown['savings'])->toBe(30000);
});

it('applies the fixed price without increasing cheaper products', function () {
    $service = new PromotionPricingService;
    $campaign = ['key' => 'anyaman'] + config('promotions.campaigns.anyaman');

    $discounted = $service->breakdown(promoProduct('anyaman', 100000), 1, $campaign, promoRecord(null));
    $unchanged = $service->breakdown(promoProduct('anyaman', 30000), 1, $campaign, promoRecord(null));

    expect($discounted['total'])->toBe(49000)
        ->and($unchanged['total'])->toBe(30000);
});

it('does not apply an expired promotion', function () {
    $service = new PromotionPricingService;
    $campaign = ['key' => 'souvenir'] + config('promotions.campaigns.souvenir');
    $record = promoRecord(50, now()->subSecond()->toDateTimeString());

    $breakdown = $service->breakdown(promoProduct('gerabah', 100000), 1, $campaign, $record);

    expect($breakdown['active'])->toBeFalse()
        ->and($breakdown['total'])->toBe(100000)
        ->and($breakdown['savings'])->toBe(0);
});
