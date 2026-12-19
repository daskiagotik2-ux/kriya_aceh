<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;

class PromoCampaign extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'key', 'name', 'category', 'category_slugs', 'badge', 'description',
        'limit_label', 'type', 'value', 'quota_mode', 'minimum_quantity',
        'image', 'theme', 'is_active', 'quota_total', 'quota_remaining', 'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'ends_at' => 'datetime',
            'quota_total' => 'integer',
            'quota_remaining' => 'integer',
            'minimum_quantity' => 'integer',
            'category_slugs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function toPricingArray(): array
    {
        return [
            'key' => $this->key,
            'name' => $this->name,
            'category' => $this->category,
            'category_slugs' => $this->category_slugs ?? [],
            'badge' => $this->badge,
            'description' => $this->description,
            'limit_label' => $this->limit_label,
            'type' => $this->type,
            'value' => $this->value,
            'quota_mode' => $this->quota_mode,
            'minimum_quantity' => $this->minimum_quantity,
            'image' => $this->image,
            'theme' => $this->theme,
        ];
    }
}
