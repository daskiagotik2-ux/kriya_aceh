<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'user_id', 'product_id', 'order_id', 'rating', 'comment',
        'seller_reply', 'seller_replied_at', 'is_visible', 'moderation_note',
    ];

    protected function casts(): array
    {
        return ['seller_replied_at' => 'datetime', 'is_visible' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
