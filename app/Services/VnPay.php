<?php
declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;

final class VnPay
{
    /** @param array<string,mixed> $config */
    public function __construct(private array $config)
    {
    }

    public function paymentUrl(int $orderId, int $amountVnd, string $ip, DateTimeImmutable $now): string
    {
        $c = $this->config;
        $input = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $c['tmn_code'],
            'vnp_Amount' => $amountVnd * 100,
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $ip,
            'vnp_Locale' => $c['locale'],
            'vnp_OrderInfo' => 'Thanh toán đơn hàng #' . $orderId,
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $c['return_url'],
            'vnp_TxnRef' => (string) $orderId,
            'vnp_ExpireDate' => $now->modify('+' . (int) $c['expire_minutes'] . ' minutes')->format('YmdHis'),
        ];
        if (($c['bank_code'] ?? '') !== '') {
            $input['vnp_BankCode'] = $c['bank_code'];
        }
        ksort($input);
        $pairs = [];
        foreach ($input as $k => $v) {
            $pairs[] = urlencode((string) $k) . '=' . urlencode((string) $v);
        }
        $hashData = implode('&', $pairs);
        $hash = hash_hmac('sha512', $hashData, (string) $c['hash_secret']);
        return $c['url'] . '?' . $hashData . '&vnp_SecureHash=' . $hash;
    }

    /** @param array<string,mixed> $query */
    public static function isSuccess(array $query): bool
    {
        return ($query['vnp_ResponseCode'] ?? '') === '00';
    }

    /** @param array<string,mixed> $query */
    public static function orderId(array $query): ?int
    {
        $ref = $query['vnp_TxnRef'] ?? null;
        return is_string($ref) && ctype_digit($ref) ? (int) $ref : null;
    }
}
