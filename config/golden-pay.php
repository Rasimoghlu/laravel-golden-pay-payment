<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    | TEST: https://rest-newpgtest.goldenpay.az
    | PROD: https://rest-pg.goldenpay.az
    */
    'base_url' => env('GOLDEN_PAY_BASE_URL', 'https://rest-newpgtest.goldenpay.az'),

    /*
    |--------------------------------------------------------------------------
    | Auth Key
    |--------------------------------------------------------------------------
    | Authentication key obtained from the Golden Pay merchant portal.
    | Used for generating MD5 hashCode signatures on payment requests.
    */
    'auth_key' => env('GOLDEN_PAY_AUTH_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Merchant Name
    |--------------------------------------------------------------------------
    | Merchant identifier provided by Golden Pay.
    */
    'merchant_name' => env('GOLDEN_PAY_MERCHANT_NAME'),

    /*
    |--------------------------------------------------------------------------
    | Basic Auth Credentials
    |--------------------------------------------------------------------------
    | Used for Card Save and Subscription API endpoints.
    */
    'basic_auth' => [
        'username' => env('GOLDEN_PAY_BASIC_USERNAME'),
        'password' => env('GOLDEN_PAY_BASIC_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Language
    |--------------------------------------------------------------------------
    | Language for the payment page: az, en, ru
    */
    'language' => env('GOLDEN_PAY_LANGUAGE', 'az'),

    /*
    |--------------------------------------------------------------------------
    | Redirect URL
    |--------------------------------------------------------------------------
    | URL where Golden Pay redirects the user after payment completion.
    | The paymentKey is appended to this URL automatically by Golden Pay.
    */
    'redirect_url' => env('GOLDEN_PAY_REDIRECT_URL'),

    /*
    |--------------------------------------------------------------------------
    | Application Return URLs
    |--------------------------------------------------------------------------
    | After verifying the payment result, the user is redirected to one
    | of these URLs by the package's return controller.
    */
    'success_url' => env('GOLDEN_PAY_SUCCESS_URL'),
    'error_url' => env('GOLDEN_PAY_ERROR_URL'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Settings
    |--------------------------------------------------------------------------
    */
    'timeout' => env('GOLDEN_PAY_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'channel' => env('GOLDEN_PAY_LOG_CHANNEL', 'stack'),
        'level' => env('GOLDEN_PAY_LOG_LEVEL', 'info'),
    ],
];
