<?php

namespace App\Services\Shipping;

use App\Models\ShippingRate;
use LogicException;

class BiteshipAdapter implements ShippingProviderAdapter
{
    public function quote(ShippingRate $rate, int $weightGrams): int
    {
        throw new LogicException('Adapter Biteship belum diaktifkan. Lengkapi pemetaan area, detail paket, dan API sesuai akun Biteship.');
    }
}
