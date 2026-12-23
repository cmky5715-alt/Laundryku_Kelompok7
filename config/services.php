
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | Konfigurasi layanan pihak ketiga seperti Resend, Postmark,
    | AWS, Geoapify, dan Fonnte.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'geoapify' => [
        'browser_key' => env('GEOAPIFY_BROWSER_KEY'),
        'server_key' => env('GEOAPIFY_SERVER_KEY'),
        'travel_mode' => env('GEOAPIFY_ROUTE_MODE', 'drive'),
        'tarif_per_km' => env('ONGKIR_PER_KM', 3000),
        'maks_km' => env('ONGKIR_MAKS_KM', 30),
    ],

    'fonnte' => [
        'token' => env('FONNTE_TOKEN'),
    ],

];
