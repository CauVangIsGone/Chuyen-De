<?php
declare(strict_types=1);

use App\Core\Csrf;

test('Csrf token is 64 hex chars and stable', function () {
    $_SESSION = [];
    $t = Csrf::token();
    assert_true((bool) preg_match('/^[0-9a-f]{64}$/', $t), 'token format');
    assert_same($t, Csrf::token());
});

test('Csrf check accepts only the current token', function () {
    $_SESSION = [];
    assert_true(Csrf::check(Csrf::token()));
    assert_true(!Csrf::check(''));
    assert_true(!Csrf::check('x'));
});

test('Csrf rotate invalidates the old token', function () {
    $_SESSION = [];
    $old = Csrf::token();
    Csrf::rotate();
    assert_true(!Csrf::check($old));
    assert_true(Csrf::check(Csrf::token()));
});

test('csrf_field renders the hidden token input', function () {
    $_SESSION = [];
    $html = csrf_field();
    assert_true(str_contains($html, 'name="_token"') && str_contains($html, 'type="hidden"'));
    assert_true(str_contains($html, 'value="' . Csrf::token() . '"'));
});
