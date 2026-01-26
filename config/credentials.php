<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'admin'),
        'email' => env('ADMIN_EMAIL', 'example@email.com'),
        'password' => env('ADMIN_PASSWORD', 'password123'),
        'image' => env('ADMIN_IMAGE'),
        'website' => env('ADMIN_WEBSITE'),
        'bio' => env('ADMIN_BIO', 'Admin Bio'),
    ],
];
