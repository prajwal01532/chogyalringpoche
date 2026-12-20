<?php

// The React frontend (frontend/, e.g. on Vercel) calls /api/* from another domain.
// FRONTEND_URL may list several origins, separated by commas.
$origins = array_values(array_filter(array_map('trim', explode(',', (string) env('FRONTEND_URL', '')))));

return [
    'paths' => ['api/*', 'storage/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => array_merge($origins, ['http://localhost:5173', 'http://127.0.0.1:5173']),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => ['Content-Disposition'],
    'max_age' => 3600,
    // Sign-in uses Sanctum tokens in the Authorization header, not cookies
    'supports_credentials' => false,
];
