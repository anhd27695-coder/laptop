<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URL'),
],

    'locationiq' => [
        'api_key' => env('LOCATIONIQ_API_KEY'),
        'api_url' => env('LOCATIONIQ_API_URL', 'https://us1.locationiq.com/v1'),
        'timeout' => env('LOCATIONIQ_TIMEOUT', 30),
        'shop_location' => [
            'address' => env('SHOP_ADDRESS', 'Cầu Giấy, Hà Nội, Việt Nam'),
            'lat' => env('SHOP_LATITUDE', 21.0472188),
            'lon' => env('SHOP_LONGITUDE', 105.7624800),
        ],
    ],

];
