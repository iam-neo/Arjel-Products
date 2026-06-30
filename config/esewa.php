<?php

return [
    'merchant_code' => env('ESEWA_MERCHANT_CODE', 'EPAYTEST'),
    'secret_key' => env('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'),
    'environment' => env('ESEWA_ENVIRONMENT', 'sandbox'),

    'urls' => [
        'sandbox' => env('ESEWA_SANDBOX_URL', 'https://rc-epay.esewa.com.np'),
        'production' => env('ESEWA_PRODUCTION_URL', 'https://epay.esewa.com.np'),
    ],

    'status_check' => [
        'sandbox' => 'https://uat.esewa.com.np/api/epay/transaction/status/',
        'production' => 'https://epay.esewa.com.np/api/epay/transaction/status/',
    ],
];
