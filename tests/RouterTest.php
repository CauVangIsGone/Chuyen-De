<?php
declare(strict_types=1);

use App\Core\HttpException;
use App\Core\Router;

test('router matches numeric path params', function () {
    $r = new Router();
    $r->get('/product/{id}', fn () => 'x');
    $m = $r->match('GET', '/product/12');
    assert_same(['id' => '12'], $m['params']);
});

test('router rejects non-numeric params', function () {
    $r = new Router();
    $r->get('/product/{id}', fn () => 'x');
    assert_same(null, $r->match('GET', '/product/abc'));
});

test('router respects http method', function () {
    $r = new Router();
    $r->get('/product/{id}', fn () => 'x');
    assert_same(null, $r->match('POST', '/product/12'));
});

test('router group applies prefix and middleware', function () {
    $mw = fn () => null;
    $r = new Router();
    $r->group('/admin', [$mw], function (Router $r) {
        $r->get('/orders', fn () => 'x');
    });
    assert_same([$mw], $r->match('GET', '/admin/orders')['middleware']);
});

test('router ignores trailing slash', function () {
    $r = new Router();
    $r->get('/menu', fn () => 'x');
    assert_true($r->match('GET', '/menu/') !== null);
});

test('router dispatch echoes handler output and strips query', function () {
    $r = new Router();
    $r->get('/menu', fn () => 'menu!');
    ob_start();
    $r->dispatch('GET', '/menu?category=2');
    assert_same('menu!', ob_get_clean());
});

test('router dispatch throws 404 when unmatched', function () {
    $r = new Router();
    try {
        $r->dispatch('GET', '/nope');
    } catch (HttpException $e) {
        assert_same(404, $e->status);
        return;
    }
    throw new RuntimeException('expected HttpException');
});
