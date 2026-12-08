<?php
declare(strict_types=1);

// Usage: php tools/smoke.php [base_url]. Does not follow redirects.
$base = rtrim($argv[1] ?? 'http://localhost:8000', '/');

// [path, expected status, expected text, optional expected Location suffix]
$rows = [
    ['/', 200, 'CauVang Bakery'],
    ['/menu', 200, 'All Products'],
    ['/menu?category=1', 200, 'Choux Category'],
    ['/menu?category=999', 404, 'Page not found'],
    ['/product/1', 200, 'Add to cart'],
    ['/product/999999', 404, 'Page not found'],
    ['/product/abc', 404, 'Page not found'],
    ['/cart', 200, 'Your cart is empty'],
    ['/checkout', 302, '', '/cart'],
    ['/orders/999999', 404, 'Page not found'],
    ['/_styleguide', 200, 'Send Us'],
    ['/checkout/result?vnp_ResponseCode=00&vnp_TxnRef=1', 200, 'Payment successful'],
    ['/checkout/result?status=failed&order=1', 200, 'Payment failed'],
    ['/login', 200, 'Sign In'],
    ['/signup', 200, 'Sign Up'],
    ['/feedback', 200, 'Send Us'],
    ['/account', 302, '', '/login'],
    ['/admin', 200, 'Dashboard'],
    ['/admin/chart-data?range=7d', 200, '['],
    ['/admin/categories', 200, 'Choux'],
    ['/admin/categories/999999/edit', 404, 'Page not found'],
    ['/does-not-exist', 404, 'Page not found'],
];

/**
 * One request, no redirect following. $cookies is a name=>value jar updated from Set-Cookie.
 * @return array{status:int, body:string, location:string}
 */
function http(string $method, string $url, array $form = [], array &$cookies = []): array
{
    $headers = '';
    if ($cookies) {
        $headers .= 'Cookie: ' . implode('; ', array_map(fn ($k, $v) => $k . '=' . $v, array_keys($cookies), $cookies)) . "\r\n";
    }
    $opts = ['method' => $method, 'ignore_errors' => true, 'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 15];
    if ($method === 'POST') {
        $headers .= "Content-Type: application/x-www-form-urlencoded\r\n";
        $opts['content'] = http_build_query($form);
    }
    $opts['header'] = $headers;
    $http_response_header = null;
    $body = @file_get_contents($url, false, stream_context_create(['http' => $opts]));
    $status = 0;
    $location = '';
    foreach ($http_response_header ?? [] as $h) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) {
            $status = (int) $m[1];
        } elseif (stripos($h, 'Location:') === 0) {
            $location = trim(substr($h, 9));
        } elseif (stripos($h, 'Set-Cookie:') === 0 && preg_match('/^Set-Cookie:\s*([^=;\s]+)=([^;]*)/i', $h, $m)) {
            $cookies[$m[1]] = $m[2];
        }
    }
    return ['status' => $status, 'body' => $body === false ? '' : $body, 'location' => $location];
}

/** @return list<string> */
function check(array $r, int $status, string $text, string $location = ''): array
{
    $errors = [];
    if ($r['status'] === 0) {
        $errors[] = 'no response';
    }
    if ($r['status'] !== $status) {
        $errors[] = "status {$r['status']} != $status";
    }
    if ($text !== '' && !str_contains($r['body'], $text)) {
        $errors[] = "missing text '$text'";
    }
    if ($location !== '' && !str_ends_with($r['location'], $location)) {
        $errors[] = "location '{$r['location']}' does not end with '$location'";
    }
    foreach (['Warning:', 'Notice:', 'Fatal error', 'Deprecated:'] as $bad) {
        if (str_contains($r['body'], $bad)) {
            $errors[] = "body contains '$bad'";
        }
    }
    return $errors;
}

$failures = 0;
$report = function (string $label, array $errors) use (&$failures): void {
    if ($errors) {
        $failures++;
        echo "FAIL $label: " . implode('; ', $errors) . "\n";
    } else {
        echo "PASS $label\n";
    }
};

foreach ($rows as $row) {
    [$path, $status, $text] = $row;
    $location = $row[3] ?? '';
    $none = [];
    $report($path . " ($status)", check(http('GET', $base . $path, [], $none), $status, $text, $location));
}

// Flow with a cookie jar: add to cart -> COD checkout -> order page -> checkout again is an empty cart.
$jar = [];
$r = http('POST', $base . '/cart/add', ['id' => 1, 'num' => 2], $jar);
$report('flow: POST /cart/add', check($r, 302, '', '/product/1'));
$r = http('POST', $base . '/checkout', [
    'fullname' => 'Nguyễn Văn Á', 'email' => 'smoke@example.com', 'phone_number' => '0900000000',
    'address' => '1 Smoke St', 'note' => '', 'payment' => 'cod',
], $jar);
$errors = check($r, 302, '', '');
if (!preg_match('#/orders/(\d+)$#', $r['location'], $m)) {
    $errors[] = "location '{$r['location']}' is not /orders/{id}";
}
$report('flow: POST /checkout (cod)', $errors);
if (isset($m[1])) {
    $r = http('GET', $base . '/orders/' . $m[1], [], $jar);
    $report('flow: GET /orders/' . $m[1], check($r, 200, 'Thank you'));
    $report('flow: order shows Vietnamese name', str_contains($r['body'], 'Nguyễn Văn Á') ? [] : ['name missing']);
}
$r = http('GET', $base . '/checkout', [], $jar);
$report('flow: GET /checkout after order', check($r, 302, '', '/cart'));
$r = http('POST', $base . '/checkout', ['fullname' => 'x', 'email' => 'x@example.com', 'phone_number' => '1', 'address' => 'y', 'payment' => 'cod'], $jar);
$report('flow: POST /checkout with empty cart', check($r, 302, '', '/cart'));

// Accounts: signup (random user) -> wrong password -> login -> header shows name -> checkout prefill -> logout.
$user = 'smoke_' . bin2hex(random_bytes(4));
$jar = [];
$r = http('POST', $base . '/signup', ['name' => $user, 'password' => 'pw1', 'email' => 'bad', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: signup with invalid email', check($r, 200, 'Email is not valid.'));
$r = http('POST', $base . '/signup', ['name' => $user, 'password' => 'pw1', 'email' => $user . '@example.com', 'phone_number' => '0911111111', 'address' => '3 Smoke St'], $jar);
$report('flow: POST /signup', check($r, 302, '', '/login'));
$r = http('GET', $base . '/login', [], $jar);
$report('flow: login shows account created', check($r, 200, 'Account created. Please sign in.'));
$r = http('POST', $base . '/login', ['name' => $user, 'password' => 'wrong'], $jar);
$report('flow: wrong password', check($r, 200, 'Wrong username or password.'));
$r = http('POST', $base . '/signup', ['name' => $user, 'password' => 'pw1', 'email' => $user . '@example.com', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: duplicate signup', check($r, 200, 'already taken'));
$r = http('POST', $base . '/login', ['name' => $user, 'password' => 'pw1'], $jar);
$report('flow: POST /login', check($r, 302, '', '/'));
$r = http('GET', $base . '/menu', [], $jar);
$report('flow: header shows user name + Logout', check($r, 200, $user) ?: (str_contains($r['body'], 'Logout') ? [] : ['no Logout']));
http('POST', $base . '/cart/add', ['id' => 1, 'num' => 1], $jar);
$r = http('GET', $base . '/checkout', [], $jar);
$report('flow: checkout prefilled', check($r, 200, $user . '@example.com'));
$r = http('GET', $base . '/account', [], $jar);
$report('flow: GET /account shows Your Orders', check($r, 200, 'Your Orders'));
$r = http('POST', $base . '/account', ['name' => $user . '_x', 'password' => '', 'email' => $user . '@example.com', 'phone_number' => '0922222222', 'address' => '4 Smoke St'], $jar);
$report('flow: POST /account', check($r, 302, '', '/account'));
$r = http('GET', $base . '/account', [], $jar);
$report('flow: account updated + header name synced', check($r, 200, 'Your information has been updated.') ?: (str_contains($r['body'], $user . '_x') ? [] : ['name not synced']));
$r = http('POST', $base . '/account', ['name' => $user . '_x', 'password' => '', 'email' => 'bad', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: account invalid email', check($r, 200, 'Email is not valid.'));
$r = http('POST', $base . '/logout', [], $jar);
$report('flow: POST /logout', check($r, 302, '', '/'));
$r = http('GET', $base . '/menu', [], $jar);
$report('flow: after logout shows Login', check($r, 200, 'Login') ?: (str_contains($r['body'], 'Logout') ? ['still logged in'] : []));

// Feedback: Vietnamese text round trip, then validation.
$jar = [];
$r = http('POST', $base . '/feedback', ['firstname' => 'Lê', 'lastname' => 'Bánh', 'email' => 'fb@example.com', 'phone_number' => '0900000003', 'subject_name' => 'Bánh su kem', 'note' => 'Bánh ngon quá!'], $jar);
$report('flow: POST /feedback', check($r, 302, '', '/feedback'));
$r = http('GET', $base . '/feedback', [], $jar);
$report('flow: feedback thank-you flash', check($r, 200, 'Thank you for your feedback!'));
$r = http('POST', $base . '/feedback', ['firstname' => 'Lê', 'lastname' => 'Bánh', 'email' => 'bad', 'phone_number' => '1', 'subject_name' => 'Bánh su kem', 'note' => 'x'], $jar);
$report('flow: feedback invalid email keeps old values', check($r, 200, 'Email is not valid.') ?: (str_contains($r['body'], 'Bánh su kem') ? [] : ['old() lost']));

// Admin categories: create -> edit -> delete; deleting a category with products keeps it and flashes an error.
$jar = [];
$r = http('POST', $base . '/admin/categories', ['name' => 'Test Cat'], $jar);
$report('flow: POST /admin/categories', check($r, 302, '', '/admin/categories'));
$r = http('GET', $base . '/admin/categories', [], $jar);
$errors = check($r, 200, 'Test Cat');
preg_match_all('#/admin/categories/(\d+)/edit#', $r['body'], $ids);
$catId = $ids[1] ? max(array_map('intval', $ids[1])) : 0;
$report('flow: category created and listed', $errors ?: ($catId > 0 ? [] : ['no id']));
if ($catId > 0) {
    $r = http('GET', $base . "/admin/categories/$catId/edit", [], $jar);
    $report('flow: GET category edit form', check($r, 200, 'Test Cat'));
    $r = http('POST', $base . "/admin/categories/$catId", ['name' => 'Test Cat 2'], $jar);
    $report('flow: POST category update', check($r, 302, '', '/admin/categories'));
    $r = http('GET', $base . '/admin/categories', [], $jar);
    $report('flow: category renamed', check($r, 200, 'Test Cat 2'));
    $r = http('POST', $base . "/admin/categories/$catId/delete", [], $jar);
    $report('flow: POST category delete', check($r, 302, '', '/admin/categories'));
    $r = http('GET', $base . '/admin/categories', [], $jar);
    $report('flow: category gone', str_contains($r['body'], 'Test Cat 2') ? ['still listed'] : check($r, 200, 'Category deleted.'));
}
$r = http('POST', $base . '/admin/categories/1/delete', [], $jar);
$report('flow: POST delete category with products', check($r, 302, '', '/admin/categories'));
$r = http('GET', $base . '/admin/categories', [], $jar);
$report('flow: delete refused, category 1 still listed', check($r, 200, 'This category still has products.') ?: (str_contains($r['body'], 'Choux') ? [] : ['Choux missing']));

exit($failures > 0 ? 1 : 0);
