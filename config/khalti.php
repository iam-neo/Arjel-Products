<?php

return [
    'secret_key' => env('KHALTI_SECRET_KEY', ''),
    'public_key' => env('KHALTI_PUBLIC_KEY', ''),
    'environment' => env('KHALTI_ENVIRONMENT', 'sandbox'),

    'urls' => [
        'sandbox' => env('KHALTI_SANDBOX_URL', 'https://a.khalti.com'),
        'production' => env('KHALTI_PRODUCTION_URL', 'https://a.khalti.com'),
    ],
];
