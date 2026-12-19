<?php

namespace App\Support;

class Money
{
    public static function format(int|float $amount): string
    {
        $formatted = 'Rp '.number_format($amount, 0, ',', '.');

        if (session('display_currency', 'IDR') === 'USD') {
            $rate = (float) config('currency.usd_idr');
            if ($rate <= 0) {
                throw new \LogicException('The configured USD/IDR exchange rate must be greater than zero.');
            }

            $formatted .= ' (~$'.number_format($amount / $rate, 2, '.', ',').')';
        }

        return $formatted;
    }
}
