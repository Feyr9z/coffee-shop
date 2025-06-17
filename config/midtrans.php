<?php

return [
    'merchant_id' => env('MIDTRANS_MERCHANT_ID', 'G430423405'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-AsmtsY0cHqyxP9Pm'),
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server--wHIu0KuQMjW_ldTKr8P49vU'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
