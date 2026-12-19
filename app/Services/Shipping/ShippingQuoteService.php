<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;
use LogicException;

class ShippingQuoteService
{
    public function quote(ShippingRate $rate, int $weightGrams): int
    {
        $adapter = match ($rate->provider) {
            'database' => new DatabaseShippingAdapter,
            'rajaongkir' => new RajaOngkirAdapter,
            'biteship' => new BiteshipAdapter,
            default => throw new LogicException('Provider ongkir tidak dikenali.'),
        };

        return $adapter->quote($rate, $weightGrams);
    }
}
