<?php
declare(strict_types=1);

use App\Core\Auth;

test('isAdmin is true only for role 1', function () {
    assert_true(Auth::isAdmin(['role_id' => 1]));
    assert_true(Auth::isAdmin(['role_id' => '1']));
    assert_true(!Auth::isAdmin(['role_id' => '2']));
    assert_true(!Auth::isAdmin(null));
});
