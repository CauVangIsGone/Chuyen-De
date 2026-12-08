<?php
declare(strict_types=1);

// Usage: php tools/smoke.php [base_url]. Does not follow redirects.
$base = rtrim($argv[1] ?? 'http://localhost:8000', '/');

// [path, expected status, expected text]
$rows = [
    ['/', 200, 'CauVang Bakery'],
    ['/menu', 200, 'All Products'],
    ['/menu?category=1', 200, 'Choux Category'],
    ['/menu?category=999', 404, 'Page not found'],
    ['/product/1', 200, 'Add to cart'],
    ['/product/999999', 404, 'Page not found'],
    ['/product/abc', 404, 'Page not found'],
    ['/cart', 200, 'Your cart is empty'],
    ['/_styleguide', 200, 'Send Us'],
    ['/does-not-exist', 404, 'Page not found'],
];

$ctx = stream_context_create(['http' => ['ignore_errors' => true, 'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 15]]);
$failures = 0;
foreach ($rows as [$path, $status, $text]) {
    $http_response_header = null;
    $body = @file_get_contents($base . $path, false, $ctx);
    $got = 0;
    foreach ($http_response_header ?? [] as $h) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) {
            $got = (int) $m[1];
        }
    }
    $errors = [];
    if ($body === false) {
        $errors[] = 'no response';
        $body = '';
    }
    if ($got !== $status) {
        $errors[] = "status $got != $status";
    }
    if ($text !== '' && !str_contains($body, $text)) {
        $errors[] = "missing text '$text'";
    }
    foreach (['Warning:', 'Notice:', 'Fatal error', 'Deprecated:'] as $bad) {
        if (str_contains($body, $bad)) {
            $errors[] = "body contains '$bad'";
        }
    }
    if ($errors) {
        $failures++;
        echo "FAIL $path: " . implode('; ', $errors) . "\n";
    } else {
        echo "PASS $path ($got)\n";
    }
}
exit($failures > 0 ? 1 : 0);
