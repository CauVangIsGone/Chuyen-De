<?php
declare(strict_types=1);

test('money formats VND with dot separators', function () {
    assert_same('35.000đ', money(35000));
    assert_same('0đ', money(0));
    assert_same('1.250.000đ', money(1250000));
});

test('e escapes html and null', function () {
    assert_same('&lt;b&gt;&quot;Bánh&quot;&lt;/b&gt;', e('<b>"Bánh"</b>'));
    assert_same('', e(null));
});

test('asset builds /assets path', function () {
    assert_same('/assets/css/bakery.css', asset('css/bakery.css'));
});

test('flash is consumed once', function () {
    flash('success', 'Saved');
    assert_same([['type' => 'success', 'message' => 'Saved']], take_flashes());
    assert_same([], take_flashes());
});

test('plain_text strips tags and decodes entities', function () {
    assert_same('Bánh ngon', plain_text('<p>B&aacute;nh <b>ngon</b></p>'));
    assert_same('', plain_text('  '));
});

test('plain_text keeps paragraph and line breaks', function () {
    $out = plain_text('<p>Fresh choux.</p><p>Best served cold.<br>Keeps 2 days.</p>');
    assert_same("Fresh choux.\nBest served cold.\nKeeps 2 days.", $out);
    assert_same("A\n\nB", plain_text("<div class=\"x\">A</div>\n\n\n\n<DIV>B</DIV>"));
});

test('plain_text drops script and style with their contents', function () {
    assert_same('Hi', plain_text('<script>alert(1)</script>Hi'));
    assert_same('Hi', plain_text("<style type=\"text/css\">p{color:red}</style>Hi<SCRIPT>\nx()\n</SCRIPT>"));
});

test('input returns strings only', function () {
    assert_same('a', input(['k' => 'a'], 'k'));
    assert_same('', input(['k' => ['x']], 'k'));
    assert_same('d', input([], 'k', 'd'));
    assert_same('d', input(['k' => ['x']], 'k', 'd'));
});
