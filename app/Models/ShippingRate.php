<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingRate extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'destination_city',
        'courier',
        'first_kg_fee',
        'additional_kg_fee',
        'provider',
        'provider_destination_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function quote(int $weightGrams): int
    {
        $additionalKilograms = max(0, intdiv(max(0, $weightGrams - 1000) + 999, 1000));

        return $this->first_kg_fee + ($additionalKilograms * $this->additional_kg_fee);
    }
}
