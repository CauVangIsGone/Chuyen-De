<?php
declare(strict_types=1);

use App\Repositories\ProductRepository;
use App\Services\Cart;

test('cart: malformed or non-list cookie is empty', function () {
    assert_true(Cart::fromCookie('not json')->isEmpty());
    assert_true(Cart::fromCookie(null)->isEmpty());
    assert_true(Cart::fromCookie('{"id":1,"num":2}')->isEmpty());
    assert_true(Cart::fromCookie('"x"')->isEmpty());
    assert_true(Cart::fromCookie('[1,"a",null,{"id":"x","num":1},{"id":0,"num":1},{"id":3,"num":0},{"id":4,"num":-2}]')->isEmpty());
});

test('cart: duplicate ids are merged', function () {
    assert_same([2 => 4], Cart::fromCookie('[{"id":2,"num":1},{"id":2,"num":3}]')->items());
});

test('cart: add, remove, count, toCookie', function () {
    $cart = new Cart();
    $cart->add(5);
    $cart->add(5, 2);
    assert_same([5 => 3], $cart->items());
    assert_same(3, $cart->count());
    $cart->add(7, 0);
    assert_same([5 => 3, 7 => 1], $cart->items(), 'num clamps to 1');
    $cart->remove(7);
    $cart->remove(5);
    assert_true($cart->isEmpty());
    $one = new Cart();
    $one->add(2);
    assert_same('[{"id":2,"num":1}]', $one->toCookie());
});

test('cart: lines skips unknown ids and totals by discount price', function () {
    $repo = new ProductRepository(test_db());
    $product = $repo->allWithCategory()[0];
    $cart = new Cart();
    $cart->add((int) $product['id'], 2);
    $cart->add(999999);
    $res = $cart->lines($repo);
    assert_same(1, count($res['lines']));
    assert_same(2 * (int) $product['discount'], $res['lines'][0]['total']);
    assert_same(2 * (int) $product['discount'], $res['total']);
    assert_same(2, $res['lines'][0]['num']);
});

test('cart: huge quantities are capped, no int overflow', function () {
    $cart = Cart::fromCookie('[{"id":1,"num":9223372036854775807},{"id":1,"num":1}]');
    assert_same(99, $cart->count());
    assert_same([1 => 99], $cart->items());
    $cart->add(1, PHP_INT_MAX);
    assert_same(99, $cart->count());
    $res = $cart->lines(new ProductRepository(test_db()));
    assert_true(is_int($res['total']), 'total stays int');
});

test('cart: non-string cookie values are ignored', function () {
    assert_true(Cart::fromCookie(['a' => '1'])->isEmpty());
    assert_true(Cart::fromCookie(123)->isEmpty());
    assert_true(Cart::fromCookie('[{"id":"3","num":1},{"id":3,"num":"2"},{"id":[1],"num":1},{"id":2.5,"num":1}]')->isEmpty());
    assert_same([3 => 1], Cart::fromCookie('[{"id":"3","num":1},{"id":3,"num":1}]')->items());
});
