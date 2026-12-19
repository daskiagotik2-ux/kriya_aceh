<?php

namespace App\Support;

use InvalidArgumentException;

class WhatsApp
{
    public static function normalize(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (! str_starts_with($digits, '628') || strlen($digits) < 10 || strlen($digits) > 15) {
            throw new InvalidArgumentException('Nomor WhatsApp Indonesia tidak valid.');
        }

        return $digits;
    }

    public static function link(string $number, string $message): string
    {
        return 'https://wa.me/'.self::normalize($number).'?text='.urlencode($message);
    }
}
