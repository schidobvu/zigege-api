<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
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

    'paychangu' => [
        'base_url' => env('PAYCHANGU_BASE_URL', 'https://api.paychangu.com'),
        'secret_key' => env('PAYCHANGU_SECRET_KEY', ''),
        'webhook_secret' => env('PAYCHANGU_WEBHOOK_SECRET', ''),
    ],

    'turn' => [
        'secret' => env('COTURN_AUTH_SECRET', ''),
        'urls' => array_filter(explode(',', (string) env('COTURN_URLS', ''))),
        'ttl' => (int) env('COTURN_TTL_SECONDS', 3600),
    ],

    'signaling' => [
        'internal_secret' => env('SIGNALING_INTERNAL_SECRET', ''),
    ],


];
