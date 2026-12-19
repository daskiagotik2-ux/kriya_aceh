<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'order_code', 'user_id', 'buyer_name', 'buyer_email', 'buyer_whatsapp', 'seller_profile_id', 'total', 'shipping_cost',
        'status', 'payment_method', 'payment_proof', 'shipping_address', 'gift_packaging',
        'courier', 'tracking_number', 'payment_deadline_at', 'payment_rejection_reason',
        'shipping_rate_id', 'shipping_city', 'shipping_weight_grams', 'shipping_first_kg_fee', 'shipping_additional_kg_fee',
        'shipping_province', 'shipping_district', 'shipping_village', 'shipping_postal_code', 'shipping_method',
        'shipping_fee', 'seller_note', 'payment_paid_at',
    ];

    protected function casts(): array
    {
        return [
            'gift_packaging' => 'boolean',
            'payment_deadline_at' => 'datetime',
            'payment_paid_at' => 'datetime',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => __('ui.status_pending'),
            'payment_rejected' => __('ui.status_payment_rejected'),
            'paid' => __('ui.status_paid'),
            'processed' => __('ui.status_processed'),
            'shipped' => $this->shipping_method === 'pickup' ? 'Siap diambil' : __('ui.status_shipped'),
            'completed' => __('ui.status_completed'),
            'expired' => __('ui.status_expired'),
            'cancelled' => __('ui.status_cancelled'),
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getFullShippingAddressAttribute(): string
    {
        return collect([
            $this->shipping_address,
            $this->shipping_village,
            $this->shipping_district,
            $this->shipping_city,
            $this->shipping_province,
            $this->shipping_postal_code,
        ])->filter(fn ($part) => filled($part))->unique()->implode(', ');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class, 'seller_profile_id');
    }

    public function shippingRate(): BelongsTo
    {
        return $this->belongsTo(ShippingRate::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function promoRedemptions(): HasMany
    {
        return $this->hasMany(PromoRedemption::class);
    }
}
