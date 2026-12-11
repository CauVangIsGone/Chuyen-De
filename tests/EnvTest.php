<?php
declare(strict_types=1);

use App\Core\Env;

test('Env::load parses KEY=VALUE lines and strips quotes', function () {
    $file = tempnam(sys_get_temp_dir(), 'env');
    file_put_contents($file, "ENVT_A=1\n# comment\n\nENVT_B=\"two words\"\nENVT_C='x'\n");
    Env::load($file);
    unlink($file);
    assert_same('1', env('ENVT_A'));
    assert_same('two words', env('ENVT_B'));
    assert_same('x', env('ENVT_C'));
    assert_same('d', env('ENVT_MISSING', 'd'));
});

test('Env::load never overrides an existing variable', function () {
    putenv('ENVT_KEEP=keep');
    $file = tempnam(sys_get_temp_dir(), 'env');
    file_put_contents($file, "ENVT_KEEP=other\n");
    Env::load($file);
    unlink($file);
    assert_same('keep', env('ENVT_KEEP'));
});

test('Env::load ignores a missing file', function () {
    Env::load(sys_get_temp_dir() . '/definitely-missing.env');
    assert_true(true);
});

test('payment_configured is false when any value is empty or there are none', function () {
    assert_true(payment_configured(['tmn_code' => 'a', 'hash_secret' => 'b']));
    assert_true(!payment_configured(['tmn_code' => 'a', 'hash_secret' => '']));
    assert_true(!payment_configured([]));
});
