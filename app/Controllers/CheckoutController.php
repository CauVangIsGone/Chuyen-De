<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use App\Services\Cart;
use App\Services\MoMo;
use App\Services\VnPay;
use DateTimeImmutable;

final class CheckoutController
{
    private const REQUIRED = ['fullname' => 'Name', 'email' => 'Email', 'phone_number' => 'Phone Number', 'address' => 'Address'];
    private const PAYMENTS = ['cod', 'vnpay', 'momo'];

    public function show(): string
    {
        $data = $this->cartData();
        $userId = current_user_id();
        $user = $userId === null ? null : (new UserRepository(Database::connection()))->find($userId);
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
        foreach (['fullname', 'email', 'phone_number', 'address', 'note', 'payment'] as $k) {
            $input[$k] = trim((string) ($_POST[$k] ?? ''));
        }

        $errors = [];
        foreach (self::REQUIRED as $k => $label) {
            if ($input[$k] === '') {
                $errors[] = $label . ' is required.';
            }
        }
        if ($input['email'] !== '' && filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email is not valid.';
        }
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

        $lines = [];
        foreach ($data['lines'] as $l) {
            $lines[] = ['product_id' => (int) $l['product']['id'], 'num' => (int) $l['num'], 'price' => (int) $l['product']['discount']];
        }
        $userId = current_user_id();
        $id = (new OrderRepository(Database::connection()))->create([
            'user_id' => $userId,
            'fullname' => $input['fullname'],
            'email' => $input['email'],
            'phone_number' => $input['phone_number'],
            'address' => $input['address'],
            'note' => $input['note'],
        ], $lines);
        Cart::clear();

        $repo = new OrderRepository(Database::connection());
        $amount = (int) ($repo->find($id)['total_money'] ?? 0);
        $root = dirname(__DIR__, 2);

        switch ($input['payment']) {
            case 'vnpay':
                $vnpay = new VnPay(require $root . '/config/vnpay.php');
                $target = $vnpay->paymentUrl($id, $amount, (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), new DateTimeImmutable());
                header('Location: ' . $target);
                exit;
            case 'momo':
                $payUrl = (new MoMo(require $root . '/config/momo.php'))->createPayment($id, $amount);
                if ($payUrl === null) {
                    redirect('/checkout/result?status=failed&order=' . $id);
                }
                header('Location: ' . $payUrl);
                exit;
            case 'cod':
            default:
                flash('success', 'Thank you! Your order #' . $id . ' has been placed.');
                redirect('/orders/' . $id);
        }
    }

    public function result(): string
    {
        $q = $_GET;
        if (isset($q['vnp_ResponseCode'])) {
            $ok = VnPay::isSuccess($q);
            $id = VnPay::orderId($q);
        } elseif (isset($q['resultCode'])) {
            $ok = MoMo::isSuccess($q);
            $id = MoMo::orderId($q);
        } else {
            $ok = false;
            $raw = $q['order'] ?? null;
            $id = is_string($raw) && ctype_digit($raw) ? (int) $raw : null;
        }
        if ($id !== null && (new OrderRepository(Database::connection()))->find($id) === null) {
            $id = null;
        }
        return View::render('site/checkout-result', ['ok' => $ok, 'orderId' => $id]);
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
        return View::render('site/checkout', ['lines' => $data['lines'], 'total' => $data['total']]);
    }
}
