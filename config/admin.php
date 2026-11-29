<?php

// Owner / admin settings. Set them in .env, never here.
return [
    'name' => env('ADMIN_NAME', 'JR Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    // Where new inquiries are emailed. Leave empty to turn emails off.
    'notify_email' => env('INQUIRY_NOTIFY_EMAIL'),

    // Send a short "thanks, we got your message" email to the visitor.
    'autoreply' => (bool) env('INQUIRY_AUTOREPLY', false),
];
