<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use App\Services\Cart;

final class CheckoutController
{
    private const REQUIRED = ['fullname' => 'Name', 'email' => 'Email', 'phone_number' => 'Phone Number', 'address' => 'Address'];
    private const PAYMENTS = ['cod', 'vnpay', 'momo'];

    public function show(): string
    {
        $data = $this->cartData();
        return $this->form($data);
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
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
        $id = (new OrderRepository(Database::connection()))->create([
            'user_id' => $userId,
            'fullname' => $input['fullname'],
            'email' => $input['email'],
            'phone_number' => $input['phone_number'],
            'address' => $input['address'],
            'note' => $input['note'],
        ], $lines);
        Cart::clear();

        // Task 7 replaces the vnpay/momo branch with the gateway redirects.
        switch ($input['payment']) {
            case 'vnpay':
            case 'momo':
                flash('success', 'Online payment will be available soon.');
                redirect('/orders/' . $id);
            case 'cod':
            default:
                flash('success', 'Thank you! Your order #' . $id . ' has been placed.');
                redirect('/orders/' . $id);
        }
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
