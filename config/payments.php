<?php

return [
    'deadline_minutes' => (int) env('PAYMENT_DEADLINE_MINUTES', 1440),
    'deadline_hours' => (int) env('PAYMENT_DEADLINE_HOURS', 24),
    'replacement_deadline_minutes' => (int) env('PAYMENT_REPLACEMENT_DEADLINE_MINUTES', 1440),
    'bank' => [
        'name' => env('PAYMENT_BANK_NAME', ''),
        'account_name' => env('PAYMENT_BANK_ACCOUNT_NAME', ''),
        'account_number' => env('PAYMENT_BANK_ACCOUNT_NUMBER', ''),
    ],
    'qris_image_url' => env('PAYMENT_QRIS_IMAGE_URL', ''),
];
