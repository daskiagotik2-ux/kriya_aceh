<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;

class DatabaseShippingAdapter implements ShippingProviderAdapter
{
    public function quote(ShippingRate $rate, int $weightGrams): int
    {
        return $rate->quote($weightGrams);
    }
}
