<?php

return [

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'anthropic' => [
        'key' => env('ANTHROPIC_API_KEY'),
    ],

    'mpesa' => [
        'env'            => env('MPESA_ENV', 'sandbox'),
        'consumer_key'   => env('MPESA_CONSUMER_KEY'),
        'consumer_secret'=> env('MPESA_CONSUMER_SECRET'),
        'shortcode'      => env('MPESA_SHORTCODE'),
        'passkey'        => env('MPESA_PASSKEY'),
        'callback_url'   => env('MPESA_CALLBACK_URL'),
        'type'           => env('MPESA_TYPE', 'paybill'),
    ],

    'paypal' => [
        'mode'          => env('PAYPAL_MODE', 'sandbox'),
        'client_id'     => env('PAYPAL_CLIENT_ID'),
        'client_secret' => env('PAYPAL_CLIENT_SECRET'),
        'return_url'    => env('PAYPAL_RETURN_URL'),
        'cancel_url'    => env('PAYPAL_CANCEL_URL'),
    ],

];
