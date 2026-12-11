<?php
declare(strict_types=1);

// MoMo settings. Keys come from .env (see .env.example) — never commit real values here.
$result = ($GLOBALS['config']['app_url'] ?? 'http://localhost:8000') . '/checkout/result';

return [
    'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
    'partner_code' => env('MOMO_PARTNER_CODE'),
    'access_key' => env('MOMO_ACCESS_KEY'),
    'secret_key' => env('MOMO_SECRET_KEY'),
    'redirect_url' => $result,
    'ipn_url' => $result,
];
