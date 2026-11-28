<?php

// Only the React frontend may call the API from a browser.
// Add more origins (comma separated) in FRONTEND_URL, e.g. when you deploy.
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('FRONTEND_URL', 'http://localhost:5173').',http://127.0.0.1:5173'),
    ))),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => ['Retry-After'],
    'max_age' => 3600, // browsers cache the preflight for an hour (fewer OPTIONS requests)
    'supports_credentials' => false,
];
