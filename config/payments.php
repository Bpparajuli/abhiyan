<?php

return [
    'default_gateway' => env('PAYMENT_DEFAULT_GATEWAY', 'manual'),

    'gateways' => [
        'manual' => [
            'label' => 'Manual / Cash / Bank Transfer',
            'enabled' => true,
            'currency' => 'USD',
        ],
        'esewa' => [
            'label' => 'eSewa (NPR)',
            'enabled' => (bool) env('ESEWA_ENABLED', false),
            'merchant_code' => env('ESEWA_MERCHANT_CODE', 'EPAYTEST'),
            'secret_key' => env('ESEWA_SECRET_KEY', ''),
            'sandbox' => (bool) env('ESEWA_SANDBOX', true),
            'endpoint' => env('ESEWA_SANDBOX', true)
                ? 'https://rc-epay.esewa.com.np/api/epay/main/v2/form'
                : 'https://epay.esewa.com.np/api/epay/main/v2/form',
            'currency' => 'NPR',
        ],
        'khalti' => [
            'label' => 'Khalti (NPR)',
            'enabled' => (bool) env('KHALTI_ENABLED', false),
            'secret_key' => env('KHALTI_SECRET_KEY', ''),
            'sandbox' => (bool) env('KHALTI_SANDBOX', true),
            'endpoint' => env('KHALTI_SANDBOX', true)
                ? 'https://a.khalti.com/api/v2/epayment/initiate/'
                : 'https://khalti.com/api/v2/epayment/initiate/',
            'currency' => 'NPR',
        ],
        'stripe' => [
            'label' => 'Stripe (Card / Global)',
            'enabled' => (bool) env('STRIPE_ENABLED', false),
            'public_key' => env('STRIPE_KEY', ''),
            'secret_key' => env('STRIPE_SECRET', ''),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
            'currency' => env('STRIPE_CURRENCY', 'USD'),
        ],
    ],
];
