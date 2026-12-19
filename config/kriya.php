<?php

return [
    'whatsapp_admin' => env('WA_ADMIN_NUMBER', ''),
    'whatsapp_api_provider' => env('WA_API_PROVIDER'),
    'whatsapp_api_token' => env('WA_API_TOKEN'),
    'whatsapp_api_url' => env('WA_API_URL', 'https://api.fonnte.com/send'),
    'whatsapp_api_timeout' => (int) env('WA_API_TIMEOUT', 15),
    'shipping_methods' => [
        'regular' => [
            'label' => 'Reguler',
            'fee' => (int) env('SHIPPING_REGULAR_FEE', 15000),
            'description' => 'Estimasi pengiriman tersedia setelah pesanan diproses',
            'requires_courier' => true,
        ],
        'express' => [
            'label' => 'Express',
            'fee' => (int) env('SHIPPING_EXPRESS_FEE', 25000),
            'description' => 'Pengiriman lebih cepat',
            'requires_courier' => true,
        ],
        'pickup' => [
            'label' => 'Ambil di Toko',
            'fee' => 0,
            'description' => 'Gratis ongkos kirim',
            'requires_courier' => false,
        ],
    ],
];
