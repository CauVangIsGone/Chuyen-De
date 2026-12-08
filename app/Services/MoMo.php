<?php
declare(strict_types=1);

namespace App\Services;

final class MoMo
{
    /** @var callable(string,string):?string */
    private $httpPost;

    /** @param array<string,mixed> $config */
    public function __construct(private array $config, ?callable $httpPost = null)
    {
        $this->httpPost = $httpPost ?? [self::class, 'curlPost'];
    }

    public function createPayment(int $orderId, int $amountVnd): ?string
    {
        $c = $this->config;
        $momoOrderId = $orderId . '-' . time();
        $requestId = $momoOrderId;
        $orderInfo = 'Thanh toán qua mã QR MoMo';
        $extraData = '';
        $requestType = 'captureWallet';

        $raw = 'accessKey=' . $c['access_key'] . '&amount=' . $amountVnd . '&extraData=' . $extraData
            . '&ipnUrl=' . $c['ipn_url'] . '&orderId=' . $momoOrderId . '&orderInfo=' . $orderInfo
            . '&partnerCode=' . $c['partner_code'] . '&redirectUrl=' . $c['redirect_url']
            . '&requestId=' . $requestId . '&requestType=' . $requestType;

        $json = json_encode([
            'partnerCode' => $c['partner_code'],
            'partnerName' => 'Test',
            'storeId' => 'MomoTestStore',
            'requestId' => $requestId,
            'amount' => $amountVnd,
            'orderId' => $momoOrderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $c['redirect_url'],
            'ipnUrl' => $c['ipn_url'],
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => hash_hmac('sha256', $raw, (string) $c['secret_key']),
        ], JSON_UNESCAPED_UNICODE);

        $body = ($this->httpPost)((string) $c['endpoint'], (string) $json);
        if ($body === null) {
            return null;
        }
        $data = json_decode($body, true);
        $payUrl = is_array($data) ? ($data['payUrl'] ?? null) : null;
        return is_string($payUrl) && $payUrl !== '' ? $payUrl : null;
    }

    /** @param array<string,mixed> $query */
    public static function isSuccess(array $query): bool
    {
        return (string) ($query['resultCode'] ?? '') === '0';
    }

    /** @param array<string,mixed> $query */
    public static function orderId(array $query): ?int
    {
        $ref = $query['orderId'] ?? null;
        return is_string($ref) && preg_match('/^(\d+)(?:-|$)/', $ref, $m) === 1 ? (int) $m[1] : null;
    }

    private static function curlPost(string $url, string $json): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Content-Length: ' . strlen($json)],
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $result = curl_exec($ch);
        curl_close($ch);
        return is_string($result) ? $result : null;
    }
}
