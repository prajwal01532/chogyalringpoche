<?php

return [

    // Local admin -> live site sync for blog posts and courses (App\Services\SiteSync\SiteSync).
    // Local: set both. Production: set only SYNC_TOKEN (same value).
    'site_sync' => [
        'remote_url' => env('SYNC_REMOTE_URL'),
        'token' => env('SYNC_TOKEN'),
    ],

    // Course purchases (see App\Services\Dodo\DodoPayments). Anything but "live_mode" means test mode,
    // so a missing setting can never take real money.
    'dodo' => [
        'api_key' => env('DODO_PAYMENTS_API_KEY'),
        'webhook_key' => env('DODO_PAYMENTS_WEBHOOK_KEY'),
        'environment' => env('DODO_PAYMENTS_ENVIRONMENT') === 'live_mode' ? 'live_mode' : 'test_mode',
    ],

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

];
