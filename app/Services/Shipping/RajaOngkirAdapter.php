<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;
use LogicException;

class RajaOngkirAdapter implements ShippingProviderAdapter
{
    public function quote(ShippingRate $rate, int $weightGrams): int
    {
        throw new LogicException('Adapter RajaOngkir belum diaktifkan. Lengkapi pemetaan origin, destination, dan API sesuai akun RajaOngkir.');
    }
}
