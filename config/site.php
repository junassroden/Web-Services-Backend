<?php

// Public business details used in emails. Change them in .env.
return [
    'name' => env('APP_NAME', 'JR Web Services'),
    'url' => rtrim(env('SITE_URL', 'https://jr-web-services.onrender.com'), '/'),
    'email' => env('SITE_EMAIL', 'cabanerojhoas@gmail.com'),
    'messenger' => env('SITE_MESSENGER', 'https://m.me/jrwebservice'),
    'facebook' => env('SITE_FACEBOOK', 'https://facebook.com/jrwebservice'),
];
