<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$mysql = 'D:/xampp/mysql/bin/mysql.exe';

// Fresh test database once per run. Never touches the real `bakery` database.
$base = escapeshellarg($mysql) . ' -h 127.0.0.1 -P 3306 -u root --default-character-set=utf8mb4';
exec($base . ' -e ' . escapeshellarg('DROP DATABASE IF EXISTS bakery_test; CREATE DATABASE bakery_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;'), $out, $code);
if ($code !== 0) {
    fwrite(STDERR, "Cannot create bakery_test\n");
    exit(1);
}
exec($base . ' bakery_test < ' . escapeshellarg($root . '/db/bakery.sql') . ' 2>&1', $out, $code);
if ($code !== 0) {
    fwrite(STDERR, "Cannot import db/bakery.sql\n" . implode("\n", $out) . "\n");
    exit(1);
}

putenv('BAKERY_DB=bakery_test');
$_ENV['BAKERY_DB'] = 'bakery_test';

require __DIR__ . '/lib.php';
require $root . '/app/bootstrap.php';

foreach (glob(__DIR__ . '/*Test.php') ?: [] as $file) {
    require $file;
}

$failed = 0;
foreach ($GLOBALS['__tests'] as [$name, $fn]) {
    try {
        $fn();
        echo "PASS $name\n";
    } catch (Throwable $e) {
        $failed++;
        echo "FAIL $name: " . $e->getMessage() . "\n";
    }
}

$total = count($GLOBALS['__tests']);
echo "\n" . ($total - $failed) . "/$total passed\n";
exit($failed > 0 ? 1 : 0);
