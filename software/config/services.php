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

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'feedsense' => [
        'device_id' => env('FEEDSENSE_DEVICE_ID', 'pond-feeder-01'),
        'default_passcode' => env('FEEDSENSE_DEFAULT_PASSCODE', '123456'),
        'mqtt_host' => env('MQTT_HOST', 'g34c039c.ala.asia-southeast1.emqxsl.com'),
        'mqtt_port' => env('MQTT_PORT', 8883),
        'mqtt_username' => env('MQTT_USERNAME'),
        'mqtt_password' => env('MQTT_PASSWORD'),
        'milliseconds_per_gram' => (float) env('FEED_MILLISECONDS_PER_GRAM', 28.22),
    ],

];
