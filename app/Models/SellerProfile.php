<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerProfile extends Model
{
    use AuditsAdminChanges;
    use HasFactory;

    protected $fillable = [
        'user_id', 'shop_name', 'slug', 'description', 'story', 'city', 'logo', 'whatsapp', 'status',
        'rejection_reason', 'is_demo',
    ];

    protected function casts(): array
    {
        return ['is_demo' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(ArtisanStory::class);
    }
}
