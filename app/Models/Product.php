<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use AuditsAdminChanges;
    use HasFactory;

    protected $fillable = [
        'seller_profile_id', 'category_id', 'name', 'slug', 'description',
        'material', 'dimension', 'price', 'stock', 'weight', 'is_active', 'is_demo',
        'discount_percent', 'discount_starts_at', 'discount_ends_at', 'moderation_note',
        'name_translations', 'description_translations',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_demo' => 'boolean',
            'discount_starts_at' => 'datetime',
            'discount_ends_at' => 'datetime',
            'name_translations' => 'array',
            'description_translations' => 'array',
        ];
    }

    public function getNameAttribute(?string $value): string
    {
        return $this->translatedValue('name', $value);
    }

    public function getDescriptionAttribute(?string $value): string
    {
        return $this->translatedValue('description', $value);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class, 'seller_profile_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_visible', true);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function productViews(): HasMany
    {
        return $this->hasMany(ProductView::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function currentDiscountPercent(): int
    {
        if (! $this->discount_percent) {
            return 0;
        }

        $now = now();
        if (($this->discount_starts_at && $now->lt($this->discount_starts_at))
            || ($this->discount_ends_at && $now->gt($this->discount_ends_at))) {
            return 0;
        }

        return (int) $this->discount_percent;
    }

    public function discountedPrice(): int
    {
        return intdiv((int) $this->price * (100 - $this->currentDiscountPercent()), 100);
    }

    private function translatedValue(string $attribute, ?string $fallback): string
    {
        $translations = $this->getAttribute($attribute.'_translations') ?? [];
        $locale = app()->getLocale();

        return $translations[$locale] ?? $translations['id'] ?? $fallback ?? '';
    }
}
