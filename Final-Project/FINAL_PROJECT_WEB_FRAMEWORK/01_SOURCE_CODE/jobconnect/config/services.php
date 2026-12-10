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

    // Neo4j untuk Modul B (RSBP) — koneksi lewat HTTP Query API
    'neo4j' => [
        'url'            => env('NEO4J_URL', 'http://localhost:7474'),
        'database'       => env('NEO4J_DATABASE', 'neo4j'),
        'username'       => env('NEO4J_USERNAME', 'neo4j'),
        'password'       => env('NEO4J_PASSWORD', 'password'),
        'timeout'        => env('NEO4J_TIMEOUT', 5),
        'sync_on_change' => env('NEO4J_SYNC_ON_CHANGE', true),
        'browser_url'    => env('NEO4J_BROWSER_URL', 'http://localhost:7474/browser/'),
    ],

];
