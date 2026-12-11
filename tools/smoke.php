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
    ['/menu?category[]=1', 200, 'All Products'],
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
    ['/admin/chart-data?range[]=x', 200, '['],
    ['/admin/statistics?range=7d', 200, 'Last 7 Days'],
    ['/admin/statistics?range=30d', 200, 'Last 30 Days'],
    ['/admin/statistics?range=90d', 200, 'Last 90 Days'],
    ['/admin/statistics?range=1y', 200, 'Last 365 Days'],
    ['/admin/statistics?range=bogus', 200, 'Last 7 Days'],
    ['/admin/categories', 200, 'Choux'],
    ['/admin/categories/999999/edit', 404, 'Page not found'],
    ['/admin/products', 200, 'Choux Basic'],
    ['/admin/products/create', 200, 'Add And Update Products'],
    ['/admin/products/999999/edit', 404, 'Page not found'],
    ['/admin/orders', 200, 'Orders'],
    ['/admin/orders/999999/edit', 404, 'Page not found'],
    ['/admin/users', 200, 'admin'],
    ['/admin/users/999999/edit', 404, 'Page not found'],
    ['/admin/feedback', 200, 'Feedback'],
    ['/does-not-exist', 404, 'Page not found'],
];

/**
 * One request, no redirect following. $cookies is a name=>value jar updated from Set-Cookie.
 * @return array{status:int, body:string, location:string, headers:list<string>}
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
    return ['status' => $status, 'body' => $body === false ? '' : $body, 'location' => $location, 'headers' => array_values($http_response_header ?? [])];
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

/** Seed credentials are read from db/bakery.sql at run time and never printed. */
function seed_password(string $name): string
{
    $sql = (string) file_get_contents(__DIR__ . '/../db/bakery.sql');
    if (preg_match("/\\(\\d+,'" . preg_quote($name, '/') . "','[^']*','[^']*','[^']*','([^']*)'/", $sql, $m)) {
        return $m[1];
    }
    fwrite(STDERR, "seed account '$name' not found in db/bakery.sql\n");
    exit(2);
}

/** CSRF token of the session in $jar: read from /feedback, which always shows a form. Fetch it again after login/logout (it rotates). */
function csrf_token(string $base, array &$cookies): string
{
    $r = http('GET', $base . '/feedback', [], $cookies);
    if (!preg_match('/<form\b[^>]*method="post"[^>]*>\s*<input type="hidden" name="_token" value="([0-9a-f]{64})">/i', $r['body'], $m)) {
        fwrite(STDERR, "no CSRF token directly inside a POST form on /feedback (status {$r['status']})\n");
        exit(2);
    }
    return $m[1];
}

/** Parses $html as a browser would; returns [forms with method=post, those whose first element child is the hidden _token input]. */
function csrf_form_counts(string $html): array
{
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    $total = $ok = 0;
    foreach ($dom->getElementsByTagName('form') as $form) {
        if (strtolower($form->getAttribute('method')) !== 'post') {
            continue;
        }
        $total++;
        foreach ($form->childNodes as $child) {
            if ($child instanceof DOMElement) {
                if ($child->tagName === 'input' && $child->getAttribute('name') === '_token' && $child->getAttribute('type') === 'hidden'
                    && preg_match('/^[0-9a-f]{64}$/', $child->getAttribute('value'))) {
                    $ok++;
                }
                break;
            }
        }
    }
    return [$total, $ok];
}
/** POST with a fresh CSRF token for the session in $cookies. */
function post(string $base, string $path, array $form, array &$cookies): array
{
    $form['_token'] = csrf_token($base, $cookies);
    return http('POST', $base . $path, $form, $cookies);
}

/** @return array<string,string> cookie jar of a logged-in session; exits if the login did not succeed */
function login_as(string $base, string $name): array
{
    $jar = [];
    $r = post($base, '/login', ['name' => $name, 'password' => seed_password($name)], $jar);
    $expect = $name === 'admin' ? '/admin' : '/';
    if ($r['status'] !== 302 || !str_ends_with($r['location'], $expect) || !isset($jar['PHPSESSID'])) {
        fwrite(STDERR, "login as '$name' failed (status {$r['status']}, location '{$r['location']}')\n");
        exit(2);
    }
    return $jar;
}

$adminJar = login_as($base, 'admin');

foreach ($rows as $row) {
    [$path, $status, $text] = $row;
    $location = $row[3] ?? '';
    $j = str_starts_with($path, '/admin') ? $adminJar : [];
    $report($path . " ($status)", check(http('GET', $base . $path, [], $j), $status, $text, $location));
}

// Security headers on every page.
$none = [];
$r = http('GET', $base . '/', [], $none);
$hdrs = implode("\n", $r['headers']);
foreach (['X-Frame-Options: SAMEORIGIN', 'X-Content-Type-Options: nosniff', 'Referrer-Policy: strict-origin-when-cross-origin'] as $want) {
    $report("headers: / sends $want", stripos($hdrs, $want) !== false ? [] : ['header missing']);
}

// A tampered array cookie (cart[a]=1) must not break any page.
$jar = ['cart[a]' => '1'];
$r = http('GET', $base . '/', [], $jar);
$report('flow: array cart cookie on /', check($r, 200, 'CauVang Bakery'));

// Flow with a cookie jar: add to cart -> COD checkout -> order page -> checkout again is an empty cart.
$jar = [];
$r = post($base, '/cart/add', ['id' => 1, 'num' => 2], $jar);
$report('flow: POST /cart/add', check($r, 302, '', '/product/1'));
$cartCookie = '';
foreach ($r['headers'] as $h) {
    if (stripos($h, 'Set-Cookie: cart=') === 0) {
        $cartCookie = $h;
    }
}
$report('flow: cart cookie is HttpOnly + SameSite=Lax', $cartCookie !== '' && stripos($cartCookie, 'HttpOnly') !== false && stripos($cartCookie, 'SameSite=Lax') !== false ? [] : ["cart cookie: '$cartCookie'"]);
$r = post($base, '/checkout', [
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
$r = post($base, '/checkout', ['fullname' => 'x', 'email' => 'x@example.com', 'phone_number' => '1', 'address' => 'y', 'payment' => 'cod'], $jar);
$report('flow: POST /checkout with empty cart', check($r, 302, '', '/cart'));

// Accounts: signup (random user) -> wrong password -> login -> header shows name -> checkout prefill -> logout.
$user = 'smoke_' . bin2hex(random_bytes(4));
$jar = [];
$r = post($base, '/signup', ['name' => $user, 'password' => 'pw1', 'email' => 'bad', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: signup with invalid email', check($r, 200, 'Email is not valid.'));
$r = post($base, '/signup', ['name' => $user, 'password' => 'pw1', 'email' => $user . '@example.com', 'phone_number' => '0911111111', 'address' => '3 Smoke St'], $jar);
$report('flow: POST /signup', check($r, 302, '', '/login'));
$r = http('GET', $base . '/login', [], $jar);
$report('flow: login shows account created', check($r, 200, 'Account created. Please sign in.'));
$r = post($base, '/login', ['name' => $user, 'password' => 'wrong'], $jar);
$report('flow: wrong password', check($r, 200, 'Wrong username or password.'));
$r = post($base, '/signup', ['name' => $user, 'password' => 'pw1', 'email' => $user . '@example.com', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: duplicate signup', check($r, 200, 'already taken'));
$r = post($base, '/login', ['name' => $user, 'password' => 'pw1'], $jar);
$report('flow: POST /login', check($r, 302, '', '/'));
$r = http('GET', $base . '/menu', [], $jar);
$report('flow: header shows user name + Logout', check($r, 200, $user) ?: (str_contains($r['body'], 'Logout') ? [] : ['no Logout']));
post($base, '/cart/add', ['id' => 1, 'num' => 1], $jar);
$r = http('GET', $base . '/checkout', [], $jar);
$report('flow: checkout prefilled', check($r, 200, $user . '@example.com'));
$r = http('GET', $base . '/account', [], $jar);
$report('flow: GET /account shows Your Orders', check($r, 200, 'Your Orders'));
$r = post($base, '/account', ['name' => $user . '_x', 'password' => '', 'email' => $user . '@example.com', 'phone_number' => '0922222222', 'address' => '4 Smoke St'], $jar);
$report('flow: POST /account', check($r, 302, '', '/account'));
$r = http('GET', $base . '/account', [], $jar);
$report('flow: account updated + header name synced', check($r, 200, 'Your information has been updated.') ?: (str_contains($r['body'], $user . '_x') ? [] : ['name not synced']));
$r = post($base, '/account', ['name' => $user . '_x', 'password' => '', 'email' => 'bad', 'phone_number' => '1', 'address' => 'x'], $jar);
$report('flow: account invalid email', check($r, 200, 'Email is not valid.'));
$staleToken = csrf_token($base, $jar);
$r = post($base, '/logout', [], $jar);
$report('flow: POST /logout', check($r, 302, '', '/'));
$r = http('GET', $base . '/menu', [], $jar);
$report('flow: after logout shows Login', check($r, 200, 'Login') ?: (str_contains($r['body'], 'Logout') ? ['still logged in'] : []));

// Every POST form, as parsed by a real HTML parser, starts with the hidden token input.
$formJar = $adminJar;
$cartJar = [];
post($base, '/cart/add', ['id' => 1, 'num' => 1], $cartJar);
$userFormJar = login_as($base, 'usertest');
foreach ([
    ['/login', []], ['/signup', []], ['/feedback', []], ['/product/1', []], ['/cart', &$cartJar], ['/checkout', &$cartJar],
    ['/account', &$userFormJar], ['/menu', &$userFormJar],
    ['/admin', &$formJar], ['/admin/products/create', &$formJar], ['/admin/products/1/edit', &$formJar], ['/admin/products', &$formJar],
    ['/admin/categories', &$formJar], ['/admin/categories/1/edit', &$formJar], ['/admin/orders', &$formJar], ['/admin/orders/1/edit', &$formJar],
    ['/admin/users', &$formJar], ['/admin/users/1/edit', &$formJar], ['/admin/feedback', &$formJar],
] as [$p, &$fj]) {
    $r = http('GET', $base . $p, [], $fj);
    [$total, $ok] = csrf_form_counts($r['body']);
    $report("csrf: every POST form on $p has the token input first ($ok/$total)", $total === 0 || $total !== $ok ? ($total === 0 ? ['no POST form found'] : ["$ok of $total forms"]) : []);
}
// CSRF: a POST without a token, or with a token from before logout, gets the 419 page.
$none = [];
$r = http('POST', $base . '/cart/add', ['id' => 1, 'num' => 1], $none);
$report('csrf: POST /cart/add without token is 419', check($r, 419, 'Page expired'));
$r = http('POST', $base . '/cart/add', ['id' => 1, 'num' => 1, '_token' => $staleToken], $jar);
$report('csrf: token from before logout is 419', check($r, 419, 'Page expired'));
// Feedback: Vietnamese text round trip, then validation.
$jar = [];
$r = post($base, '/feedback', ['firstname' => 'Lê', 'lastname' => 'Bánh', 'email' => 'fb@example.com', 'phone_number' => '0900000003', 'subject_name' => 'Bánh su kem', 'note' => 'Bánh ngon quá!'], $jar);
$report('flow: POST /feedback', check($r, 302, '', '/feedback'));
$r = http('GET', $base . '/feedback', [], $jar);
$report('flow: feedback thank-you flash', check($r, 200, 'Thank you for your feedback!'));
$r = post($base, '/feedback', ['firstname' => 'Lê', 'lastname' => 'Bánh', 'email' => 'bad', 'phone_number' => '1', 'subject_name' => 'Bánh su kem', 'note' => 'x'], $jar);
$report('flow: feedback invalid email keeps old values', check($r, 200, 'Email is not valid.') ?: (str_contains($r['body'], 'Bánh su kem') ? [] : ['old() lost']));

// Admin categories: create -> edit -> delete; deleting a category with products keeps it and flashes an error.
$jar = $adminJar;
$r = post($base, '/admin/categories', ['name' => 'Test Cat'], $jar);
$report('flow: POST /admin/categories', check($r, 302, '', '/admin/categories'));
$r = http('GET', $base . '/admin/categories', [], $jar);
$errors = check($r, 200, 'Test Cat');
preg_match_all('#/admin/categories/(\d+)/edit#', $r['body'], $ids);
$catId = $ids[1] ? max(array_map('intval', $ids[1])) : 0;
$report('flow: category created and listed', $errors ?: ($catId > 0 ? [] : ['no id']));
if ($catId > 0) {
    $r = http('GET', $base . "/admin/categories/$catId/edit", [], $jar);
    $report('flow: GET category edit form', check($r, 200, 'Test Cat'));
    $r = post($base, "/admin/categories/$catId", ['name' => 'Test Cat 2'], $jar);
    $report('flow: POST category update', check($r, 302, '', '/admin/categories'));
    $r = http('GET', $base . '/admin/categories', [], $jar);
    $report('flow: category renamed', check($r, 200, 'Test Cat 2'));
    $r = post($base, "/admin/categories/$catId/delete", [], $jar);
    $report('flow: POST category delete', check($r, 302, '', '/admin/categories'));
    $r = http('GET', $base . '/admin/categories', [], $jar);
    $report('flow: category gone', str_contains($r['body'], 'Test Cat 2') ? ['still listed'] : check($r, 200, 'Category deleted.'));
}
$r = post($base, '/admin/categories/1/delete', [], $jar);
$report('flow: POST delete category with products', check($r, 302, '', '/admin/categories'));
$r = http('GET', $base . '/admin/categories', [], $jar);
$report('flow: delete refused, category 1 still listed', check($r, 200, 'This category still has products.') ?: (str_contains($r['body'], 'Choux') ? [] : ['Choux missing']));

// Admin products: invalid -> create -> edit -> delete; a product in an order cannot be deleted.
$jar = $adminJar;
$r = post($base, '/admin/products', ['title' => '', 'price' => '1', 'discount' => '0', 'thumbnail' => '', 'description' => '', 'category_id' => '1'], $jar);
$report('flow: product without title rejected', check($r, 200, 'Title is required'));
$r = post($base, '/admin/products', ['title' => 'Smoke Cake', 'price' => '-5', 'discount' => '0', 'thumbnail' => '', 'description' => '', 'category_id' => '1'], $jar);
$report('flow: negative price rejected', check($r, 200, 'Price must be'));
$r = post($base, '/admin/products', ['title' => 'Smoke Cake', 'price' => '10', 'discount' => '0', 'thumbnail' => '', 'description' => '', 'category_id' => '999'], $jar);
$report('flow: unknown category rejected', check($r, 200, 'Please choose a category.'));
$r = post($base, '/admin/products', ['title' => 'Smoke Cake', 'price' => '10000', 'discount' => '0', 'thumbnail' => 'x.jpg', 'description' => '<p>Bánh</p>', 'category_id' => '1'], $jar);
$report('flow: POST /admin/products', check($r, 302, '', '/admin/products'));
$r = http('GET', $base . '/admin/products', [], $jar);
preg_match_all('#/admin/products/(\d+)/edit#', $r['body'], $ids);
$prodId = $ids[1] ? max(array_map('intval', $ids[1])) : 0;
$report('flow: product created and listed', check($r, 200, 'Smoke Cake') ?: ($prodId > 0 ? [] : ['no id']));
if ($prodId > 0) {
    $r = http('GET', $base . "/admin/products/$prodId/edit", [], $jar);
    $report('flow: GET product edit form', check($r, 200, 'Smoke Cake'));
    $r = post($base, "/admin/products/$prodId", ['title' => 'Smoke Cake 2', 'price' => '12000', 'discount' => '0', 'thumbnail' => 'x.jpg', 'description' => '', 'category_id' => '2'], $jar);
    $report('flow: POST product update', check($r, 302, '', '/admin/products'));
    $r = http('GET', $base . '/admin/products', [], $jar);
    $report('flow: product renamed', check($r, 200, 'Smoke Cake 2'));
    $r = post($base, "/admin/products/$prodId/delete", [], $jar);
    $report('flow: POST product delete', check($r, 302, '', '/admin/products'));
    $r = http('GET', $base . '/admin/products', [], $jar);
    $report('flow: product gone', str_contains($r['body'], 'Smoke Cake') ? ['still listed'] : check($r, 200, 'Product deleted.'));
}
$r = post($base, '/admin/products/1/delete', [], $jar);
$r = http('GET', $base . '/admin/products', [], $jar);
$report('flow: product in an order cannot be deleted', check($r, 200, 'This product is in existing orders.'));

// Admin orders: new COD order -> edit status -> listed -> delete (lines removed too).
$shop = [];
post($base, '/cart/add', ['id' => 1, 'num' => 1], $shop);
$r = post($base, '/checkout', ['fullname' => 'Smoke Admin', 'email' => 'sa@example.com', 'phone_number' => '0900000009', 'address' => '9 Smoke St', 'note' => '', 'payment' => 'cod'], $shop);
preg_match('#/orders/(\d+)$#', $r['location'], $m);
$orderId = (int) ($m[1] ?? 0);
$report('flow: order for admin test', $orderId > 0 ? [] : ['no order']);
if ($orderId > 0) {
    $r = http('GET', $base . "/admin/orders/$orderId/edit", [], $jar);
    $report('flow: GET order edit shows lines', check($r, 200, 'Choux Basic'));
    $r = post($base, "/admin/orders/$orderId", ['fullname' => 'Smoke Admin', 'email' => 'sa@example.com', 'phone_number' => '0900000009', 'address' => '9 Smoke St', 'status' => 'Bogus'], $jar);
    $report('flow: invalid order status rejected', check($r, 200, 'Please choose a status.'));
    $r = post($base, "/admin/orders/$orderId", ['fullname' => 'Smoke Admin', 'email' => 'sa@example.com', 'phone_number' => '0900000009', 'address' => '9 Smoke St', 'status' => 'Shipping'], $jar);
    $report('flow: POST order update', check($r, 302, '', '/admin/orders'));
    $r = http('GET', $base . '/admin/orders', [], $jar);
    $report('flow: order listed with new status', preg_match('#Smoke Admin</td>.*?Shipping</td>#s', $r['body']) ? [] : ['status not shown']);
    $r = post($base, "/admin/orders/$orderId/delete", [], $jar);
    $report('flow: POST order delete', check($r, 302, '', '/admin/orders'));
    $r = http('GET', $base . "/admin/orders/$orderId/edit", [], $jar);
    $report('flow: deleted order is 404', check($r, 404, 'Page not found'));
}

// Admin users: edit + duplicate name; delete a user with orders is refused; delete a user without orders.
$name = 'smokeadm_' . bin2hex(random_bytes(3));
post($base, '/signup', ['name' => $name, 'password' => 'pw1', 'email' => $name . '@example.com', 'phone_number' => '1', 'address' => 'x'], $jar);
$r = http('GET', $base . '/admin/users', [], $jar);
$report('flow: new user listed', check($r, 200, $name));
preg_match_all('#<td>(\d+)</td>\s*<td>' . preg_quote($name, '#') . '</td>#', $r['body'], $um);
$userId = (int) ($um[1][0] ?? 0);
if ($userId > 0) {
    $r = post($base, "/admin/users/$userId", ['name' => 'Duong Danh Hai', 'email' => 'a@example.com', 'phone_number' => '1', 'address' => 'x', 'role_id' => '2'], $jar);
    $report('flow: duplicate user name rejected', check($r, 200, 'already taken'));
    $r = post($base, "/admin/users/$userId", ['name' => $name, 'email' => 'new@example.com', 'phone_number' => '2', 'address' => 'y', 'role_id' => '2'], $jar);
    $report('flow: POST user update', check($r, 302, '', '/admin/users'));
    $r = http('GET', $base . '/admin/users', [], $jar);
    $report('flow: user updated', check($r, 200, 'new@example.com'));
    $r = post($base, "/admin/users/$userId/delete", [], $jar);
    $r = http('GET', $base . '/admin/users', [], $jar);
    $report('flow: user deleted', str_contains($r['body'], $name) ? ['still listed'] : check($r, 200, 'User deleted.'));
}
$r = post($base, '/admin/users/2/delete', [], $jar);
$r = http('GET', $base . '/admin/users', [], $jar);
$report('flow: user with orders cannot be deleted', check($r, 200, 'This user has orders and cannot be deleted.'));

// Admin feedback: delete.
$r = post($base, '/feedback', ['firstname' => 'Smoke', 'lastname' => 'Fb', 'email' => 'fb@example.com', 'phone_number' => '1', 'subject_name' => 'smokesubj', 'note' => 'x'], $jar);
$r = http('GET', $base . '/admin/feedback', [], $jar);
$report('flow: feedback listed', check($r, 200, 'smokesubj'));
preg_match('#/admin/feedback/(\d+)/delete#', $r['body'], $fm);
if (isset($fm[1])) {
    $r = post($base, '/admin/feedback/' . $fm[1] . '/delete', [], $jar);
    $report('flow: POST feedback delete', check($r, 302, '', '/admin/feedback'));
}

// Admin gate: guests go to /login, non-admins get 403 and nothing is deleted.
$none = [];
$r = http('GET', $base . '/admin', [], $none);
$report('gate: logged out /admin redirects to login', check($r, 302, '', '/login'));
$r = post($base, '/admin/products/1/delete', [], $none);
$report('gate: logged out POST product delete redirects', check($r, 302, '', '/login'));
$userJar = login_as($base, 'usertest');
$r = http('GET', $base . '/admin', [], $userJar);
$report('gate: non-admin GET /admin is 403', check($r, 403, 'Access denied'));
$r = post($base, '/admin/products/1/delete', [], $userJar);
$report('gate: non-admin POST product delete is 403', check($r, 403, 'Access denied'));
$r = http('GET', $base . '/product/1', [], $none);
$report('gate: product 1 still exists', check($r, 200, 'Add to cart'));

exit($failures > 0 ? 1 : 0);
