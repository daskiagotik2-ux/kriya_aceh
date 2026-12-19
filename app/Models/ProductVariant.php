<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'size', 'color'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getLabelAttribute(): string
    {
        return collect([
            $this->size ? 'Ukuran: '.$this->size : null,
            $this->color ? 'Warna: '.$this->color : null,
        ])->filter()->implode(' · ');
    }
}
