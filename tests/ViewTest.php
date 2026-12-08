<?php
declare(strict_types=1);

use App\Core\View;

test('view renders template with escaped data and no layout', function () {
    assert_same('Hello &lt;x&gt;', View::render('../tests/fixtures/hello', ['name' => '<x>'], null));
});
