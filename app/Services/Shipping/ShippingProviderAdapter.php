<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;

interface ShippingProviderAdapter
{
    public function quote(ShippingRate $rate, int $weightGrams): int;
}
