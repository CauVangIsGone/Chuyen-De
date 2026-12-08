<?php
declare(strict_types=1);

use App\Core\View;

test('view renders template with escaped data and no layout', function () {
    assert_same('Hello &lt;x&gt;', View::render('../tests/fixtures/hello', ['name' => '<x>'], null));
});

test('site layout emits exactly one closing body and html tag', function () {
    $html = View::render('errors/404');
    assert_same(1, substr_count($html, '</html>'));
    assert_same(1, substr_count($html, '</body>'));
});
