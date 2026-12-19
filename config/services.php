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

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'chariow' => [
        'base_url' => env('CHARIOW_API_BASE_URL', 'https://api.chariow.com/v1'),
        'api_key' => env('CHARIOW_API_KEY'),
        'pulse_secret' => env('CHARIOW_PULSE_SECRET', env('CHARIOW_SECRET_KEY')),
        'products' => [
            'starter' => ['mensuel' => env('CHARIOW_PRODUCT_STARTER_MENSUEL'), 'annuel' => env('CHARIOW_PRODUCT_STARTER_ANNUEL')],
            'pro' => ['mensuel' => env('CHARIOW_PRODUCT_PRO_MENSUEL'), 'annuel' => env('CHARIOW_PRODUCT_PRO_ANNUEL')],
            'premium' => ['mensuel' => env('CHARIOW_PRODUCT_PREMIUM_MENSUEL'), 'annuel' => env('CHARIOW_PRODUCT_PREMIUM_ANNUEL')],
        ],
    ],

];
