<?php

// Owner / admin settings. Set them in .env, never here.
return [
    'name' => env('ADMIN_NAME', 'Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),

    // Where new contact-form inquiries are emailed. Leave empty to turn emails off.
    'notify_email' => env('INQUIRY_NOTIFY_EMAIL'),
];
