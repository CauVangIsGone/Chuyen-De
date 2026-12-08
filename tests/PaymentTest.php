<?php
declare(strict_types=1);

use App\Services\MoMo;
use App\Services\VnPay;

function vnpay_cfg(): array
{
    return [
        'tmn_code' => 'TMN', 'hash_secret' => 'SECRET', 'url' => 'https://pay.test/vpcpay.html',
        'api_url' => 'https://pay.test/api', 'return_url' => 'http://localhost:8000/checkout/result',
        'expire_minutes' => 15, 'bank_code' => 'NCB', 'locale' => 'vn',
    ];
}

function momo_cfg(): array
{
    return [
        'endpoint' => 'https://momo.test/create', 'partner_code' => 'P', 'access_key' => 'A', 'secret_key' => 'S',
        'redirect_url' => 'http://localhost:8000/checkout/result', 'ipn_url' => 'http://localhost:8000/checkout/result',
    ];
}

test('vnpay: payment url carries amount, ref, return url and a valid hash', function () {
    $cfg = vnpay_cfg();
    $url = (new VnPay($cfg))->paymentUrl(42, 90000, '127.0.0.1', new DateTimeImmutable('2026-12-08 15:30:00'));
    assert_true(str_starts_with($url, 'https://pay.test/vpcpay.html?'));
    parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
    assert_same('9000000', $q['vnp_Amount']);
    assert_same('42', $q['vnp_TxnRef']);
    assert_same($cfg['return_url'], $q['vnp_ReturnUrl']);
    assert_same('20261208153000', $q['vnp_CreateDate']);
    assert_same('20261208154500', $q['vnp_ExpireDate']);
    $hash = $q['vnp_SecureHash'];
    unset($q['vnp_SecureHash']);
    ksort($q);
    $pairs = [];
    foreach ($q as $k => $v) {
        $pairs[] = urlencode((string) $k) . '=' . urlencode((string) $v);
    }
    assert_same(hash_hmac('sha512', implode('&', $pairs), 'SECRET'), $hash);
});

test('vnpay: isSuccess and orderId', function () {
    assert_true(VnPay::isSuccess(['vnp_ResponseCode' => '00']));
    assert_true(!VnPay::isSuccess(['vnp_ResponseCode' => '24']));
    assert_true(!VnPay::isSuccess([]));
    assert_same(42, VnPay::orderId(['vnp_TxnRef' => '42']));
    assert_same(null, VnPay::orderId(['vnp_TxnRef' => 'abc']));
    assert_same(null, VnPay::orderId([]));
});

test('momo: createPayment returns payUrl or null', function () {
    $ok = new MoMo(momo_cfg(), fn (string $u, string $j): ?string => '{"payUrl":"https://momo.test/pay"}');
    assert_same('https://momo.test/pay', $ok->createPayment(42, 90000));
    assert_same(null, (new MoMo(momo_cfg(), fn (string $u, string $j): ?string => null))->createPayment(42, 90000));
    assert_same(null, (new MoMo(momo_cfg(), fn (string $u, string $j): ?string => '{}'))->createPayment(42, 90000));
    assert_same(null, (new MoMo(momo_cfg(), fn (string $u, string $j): ?string => 'garbage'))->createPayment(42, 90000));
});

test('momo: request is signed and carries the amount', function () {
    $sent = null;
    $m = new MoMo(momo_cfg(), function (string $u, string $j) use (&$sent): ?string {
        $sent = json_decode($j, true);
        return null;
    });
    $m->createPayment(42, 90000);
    assert_same(90000, $sent['amount']);
    assert_same('captureWallet', $sent['requestType']);
    assert_true(str_starts_with($sent['orderId'], '42-'));
    $raw = 'accessKey=A&amount=90000&extraData=&ipnUrl=' . momo_cfg()['ipn_url'] . '&orderId=' . $sent['orderId']
        . '&orderInfo=' . $sent['orderInfo'] . '&partnerCode=P&redirectUrl=' . momo_cfg()['redirect_url']
        . '&requestId=' . $sent['requestId'] . '&requestType=captureWallet';
    assert_same(hash_hmac('sha256', $raw, 'S'), $sent['signature']);
});

test('momo: isSuccess and orderId', function () {
    assert_same(42, MoMo::orderId(['orderId' => '42-1700000000']));
    assert_same(null, MoMo::orderId(['orderId' => 'x']));
    assert_same(null, MoMo::orderId([]));
    assert_true(MoMo::isSuccess(['resultCode' => '0']));
    assert_true(!MoMo::isSuccess(['resultCode' => '1006']));
    assert_true(!MoMo::isSuccess([]));
});
