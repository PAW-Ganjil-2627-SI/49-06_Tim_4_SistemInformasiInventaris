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
<<<<<<< HEAD
<<<<<<< HEAD
        'token' => env('POSTMARK_TOKEN'),
=======
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
<<<<<<< HEAD
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

<<<<<<< HEAD
<<<<<<< HEAD
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
