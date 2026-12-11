<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Services\Cart;
use App\Services\FormValidator;
use App\Services\MoMo;
use App\Services\VnPay;
use DateTimeImmutable;

final class CheckoutController
{
    private const FIELDS = [
        'fullname' => ['Name', 50],
        'email' => ['Email', 150],
        'phone_number' => ['Phone Number', 20],
        'address' => ['Address', 200],
        'note' => ['Note', 1000, false],
    ];
    private const PAYMENTS = ['cod', 'vnpay', 'momo'];

    public function show(): string
    {
        $data = $this->cartData();
        $user = session_user();
        if ($user !== null) {
            $_SESSION['old'] = [
                'fullname' => (string) $user['name'],
                'email' => (string) $user['email'],
                'phone_number' => (string) $user['phone_number'],
                'address' => (string) $user['address'],
            ];
        }
        try {
            return $this->form($data);
        } finally {
            unset($_SESSION['old']);
        }
    }

    public function submit(): string
    {
        $data = $this->cartData();

        $input = [];
        foreach ([...array_keys(self::FIELDS), 'payment'] as $k) {
            $input[$k] = trim(input($_POST, $k));
        }

        $errors = FormValidator::errors($input, self::FIELDS);
        if (!in_array($input['payment'], self::PAYMENTS, true)) {
            $errors[] = 'Please choose a payment method.';
        }
        if ($errors !== []) {
            foreach ($errors as $msg) {
                flash('error', $msg);
            }
            $_SESSION['old'] = $input;
            try {
                return $this->form($data);
            } finally {
                unset($_SESSION['old']);
            }
        }

        $root = dirname(__DIR__, 2);
        $gateway = null;
        if ($input['payment'] === 'vnpay') {
            $gateway = require $root . '/config/vnpay.php';
            $ready = payment_configured(['tmn_code' => $gateway['tmn_code'], 'hash_secret' => $gateway['hash_secret']]);
        } elseif ($input['payment'] === 'momo') {
            $gateway = require $root . '/config/momo.php';
            $ready = payment_configured(['partner_code' => $gateway['partner_code'], 'access_key' => $gateway['access_key'], 'secret_key' => $gateway['secret_key']]);
        } else {
            $ready = true;
        }
        if (!$ready) {
            flash('error', 'Online payment is not configured.');
            redirect('/checkout');
        }

        $lines = [];
        foreach ($data['lines'] as $l) {
            $lines[] = ['product_id' => (int) $l['product']['id'], 'num' => (int) $l['num'], 'price' => (int) $l['product']['discount']];
        }
        $user = session_user();
        $orders = new OrderRepository(Database::connection());
        $id = $orders->create([
            'user_id' => $user === null ? null : (int) $user['id'],
            'fullname' => $input['fullname'],
            'email' => $input['email'],
            'phone_number' => $input['phone_number'],
            'address' => $input['address'],
            'note' => $input['note'],
        ], $lines);
        Cart::clear();

        $amount = $data['total'];

        if ($input['payment'] === 'vnpay') {
            $vnpay = new VnPay($gateway);
            $target = $vnpay->paymentUrl($id, $amount, (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), new DateTimeImmutable());
            header('Location: ' . $target);
            exit;
        }
        if ($input['payment'] === 'momo') {
            $payUrl = (new MoMo($gateway))->createPayment($id, $amount);
            if ($payUrl === null) {
                redirect('/checkout/result?status=failed&order=' . $id);
            }
            header('Location: ' . $payUrl);
            exit;
        }
        flash('success', 'Thank you! Your order #' . $id . ' has been placed.');
        redirect('/orders/' . $id);
    }

    public function result(): string
    {
        $q = array_filter($_GET, 'is_string');
        if (isset($q['vnp_ResponseCode'])) {
            $ok = VnPay::isSuccess($q);
            $id = VnPay::orderId($q);
        } elseif (isset($q['resultCode'])) {
            $ok = MoMo::isSuccess($q);
            $id = MoMo::orderId($q);
        } else {
            $ok = false;
            $raw = input($q, 'order');
            $id = ctype_digit($raw) ? (int) $raw : null;
        }
        if ($id !== null && (new OrderRepository(Database::connection()))->find($id) === null) {
            $id = null;
        }
        return View::render('site/checkout-result', ['title' => 'Payment Result - CauVang Bakery', 'ok' => $ok, 'orderId' => $id]);
    }

    /** @return array{lines: list<array{product: array, num: int, total: int}>, total: int} */
    private function cartData(): array
    {
        $cart = Cart::fromCookie($_COOKIE['cart'] ?? null);
        $data = $cart->lines(new ProductRepository(Database::connection()));
        if ($data['lines'] === []) {
            flash('error', 'Your cart is empty.');
            redirect('/cart');
        }
        return $data;
    }

    private function form(array $data): string
    {
        return View::render('site/checkout', ['title' => 'Checkout - CauVang Bakery', 'lines' => $data['lines'], 'total' => $data['total']]);
    }
}
