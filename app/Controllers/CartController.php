<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\ProductRepository;
use App\Services\Cart;

final class CartController
{
    public function index(): string
    {
        $cart = Cart::fromCookie($_COOKIE['cart'] ?? null);
        $data = $cart->lines(new ProductRepository(Database::connection()));
        return View::render('site/cart', ['lines' => $data['lines'], 'total' => $data['total']]);
    }

    public function add(): never
    {
        $raw = (string) ($_POST['id'] ?? '');
        $id = ctype_digit($raw) ? (int) $raw : 0;
        if ($id < 1 || (new ProductRepository(Database::connection()))->find($id) === null) {
            throw new HttpException(404, 'Product not found');
        }
        $numRaw = (string) ($_POST['num'] ?? '1');
        $num = ctype_digit($numRaw) ? min(99, max(1, (int) $numRaw)) : 1;

        $cart = Cart::fromCookie($_COOKIE['cart'] ?? null);
        $cart->add($id, $num);
        Cart::save($cart);
        flash('success', 'Added to cart.');
        redirect('/product/' . $id);
    }

    public function remove(): never
    {
        $raw = (string) ($_POST['id'] ?? '');
        if (ctype_digit($raw)) {
            $cart = Cart::fromCookie($_COOKIE['cart'] ?? null);
            $cart->remove((int) $raw);
            Cart::save($cart);
        }
        redirect('/cart');
    }
}
