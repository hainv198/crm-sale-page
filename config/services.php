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

    'payment' => [
        'bank_id' => env('BANK_ID', 'MB'),
        'bank_account' => env('BANK_ACCOUNT', ''),
        'bank_account_name' => env('BANK_ACCOUNT_NAME', ''),
        'sepay_api_key' => env('SEPAY_API_KEY', ''),
    ],

    'dify' => [
        'enabled' => env('DIFY_CHATBOT_ENABLED', false),
        'token' => env('DIFY_CHATBOT_TOKEN', ''),
        'id' => env('DIFY_CHATBOT_ID', ''),
        'base_url' => env('DIFY_CHATBOT_BASE_URL', 'https://api.dify.ai'),
    ],

    'custom_chatbot' => [
        'enabled' => env('CUSTOM_CHATBOT_ENABLED', false),
    ],


];

