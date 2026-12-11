<?php
declare(strict_types=1);

// VNPay settings. Keys come from .env (see .env.example) — never commit real values here.
return [
    'tmn_code' => env('VNPAY_TMN_CODE'),
    'hash_secret' => env('VNPAY_HASH_SECRET'),
    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'api_url' => env('VNPAY_API_URL', 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction'),
    'return_url' => ($GLOBALS['config']['app_url'] ?? 'http://localhost:8000') . '/checkout/result',
    'expire_minutes' => 15,
    'bank_code' => 'NCB',
    'locale' => 'vn',
];
