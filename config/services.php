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

    'vending' => [
        'base_url' => env('API_BASE_URL'),
        'timeout' => (int) env('API_TIMEOUT', 15),
        'token' => env('API_TOKEN'),
    ],

    'payment' => [
        'base_url' => env('PAYMENT_API_BASE_URL', 'http://localhost:8080/api/v1'),
        'timeout' => (int) env('PAYMENT_API_TIMEOUT', 15),
    ],

'nutrirec_ai' => [
    'base_url' => env(
        'NUTRIREC_AI_API_URL',
        'https://nutrirec-ai-hybrid-api-production.up.railway.app'
    ),

    'access_token' => env('NUTRIREC_AI_API_ACCESS_TOKEN'),

    'connect_timeout' => (int) env(
        'NUTRIREC_AI_CONNECT_TIMEOUT',
        5
    ),

    'timeout' => (int) env(
        'NUTRIREC_AI_TIMEOUT',
        30
    ),
],
];