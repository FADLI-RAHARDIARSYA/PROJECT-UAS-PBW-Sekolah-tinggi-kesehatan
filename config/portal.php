<?php

return [
    'media_disk' => env('MEDIA_DISK', 'public'),

    'admin' => [
        'name' => 'Administrator Portal',
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => 'Editor Portal',
        'email' => env('EDITOR_EMAIL'),
        'password' => env('EDITOR_PASSWORD'),
    ],
];
