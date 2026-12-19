<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Str;

class ProductImageUrl
{
    private const SAMPLE_IMAGE_URL = 'photo-1490312278390-ab64016e0aa9';

    private const SAMPLE_IMAGE_OVERRIDES = [
        'songket-aceh-motif-pintu-aceh' => 'images/kriya-aceh-hero.jpg',
        'selendang-tenun-pidie' => 'images/categories/tenun-songket.jpg',
    ];

    private const CATEGORY_FALLBACKS = [
        'aksesoris' => 'images/categories/aksesoris.jpg',
        'anyaman' => 'images/categories/anyaman.jpg',
        'bordir' => 'images/categories/bordir.svg',
        'gerabah' => 'images/categories/gerabah.jpg',
        'rencong-logam' => 'images/categories/rencong-logam.svg',
        'souvenir' => 'images/categories/souvenir.svg',
        'tenun-songket' => 'images/categories/tenun-songket.jpg',
        'ukiran-kayu' => 'images/categories/ukiran-kayu.jpg',
    ];

    public static function for(Product $product, ?ProductImage $image = null, bool $thumbnail = true): string
    {
        $image ??= $product->images->firstWhere('is_primary', true) ?? $product->images->first();
        $path = $thumbnail
            ? ($image?->thumbnail_path ?: $image?->path)
            : $image?->path;

        if (! $path) {
            return asset(self::fallbackPath($product));
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            if (Str::contains($path, self::SAMPLE_IMAGE_URL)) {
                return asset(self::fallbackPath($product));
            }

            return $path;
        }

        return asset('storage/'.$path);
    }

    private static function fallbackPath(Product $product): string
    {
        return self::SAMPLE_IMAGE_OVERRIDES[$product->slug]
            ?? self::CATEGORY_FALLBACKS[$product->category?->slug ?? '']
            ?? 'images/motif-aceh.svg';
    }
}
