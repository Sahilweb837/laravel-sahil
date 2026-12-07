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

    'razorpay' => [
        'key' => env('RAZORPAY_KEY', env('RAZORPAY_KEY_ID', 'rzp_live_RemqBc7DHJSmfa')),
        'key_id' => env('RAZORPAY_KEY_ID', env('RAZORPAY_KEY', 'rzp_live_RemqBc7DHJSmfa')),
        'key_secret' => env('RAZORPAY_KEY_SECRET', env('RAZORPAY_SECRET', '')),
    ],

    'emailjs' => [
        'training_service_id' => env('EMAILJS_TRAINING_SERVICE_ID', 'service_lerzdx6'),
        'training_template_id' => env('EMAILJS_TRAINING_TEMPLATE_ID', 'template_7o533bo'),
        'brochure_template_id' => env('EMAILJS_BROCHURE_TEMPLATE_ID', 'template_tobyepw'),
        'public_key' => env('EMAILJS_PUBLIC_KEY', 'Ljkb416M26fW2j4GE'),
        'private_key' => env('EMAILJS_PRIVATE_KEY', ''),
    ],

];
