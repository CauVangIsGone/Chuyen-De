<?php
declare(strict_types=1);

// Sandbox credentials (kept in code by the owner's choice).
return [
    'endpoint' => 'https://test-payment.momo.vn/v2/gateway/api/create',
    'partner_code' => 'MOMOBKUN20180529',
    'access_key' => 'klm05TvNBzhg7h7j',
    'secret_key' => 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa',
    'redirect_url' => 'http://localhost:8000/checkout/result',
    'ipn_url' => 'http://localhost:8000/checkout/result',
];
