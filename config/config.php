<?php
declare(strict_types=1);

return [
    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => (int) env('DB_PORT', '3306'),
        'name' => getenv('BAKERY_DB') ?: env('DB_NAME', 'bakery'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],
    'base_url' => '',
    'app_url' => rtrim(env('APP_URL', 'http://localhost:8000'), '/'),
    'debug' => env('APP_DEBUG') === 'true',
];
