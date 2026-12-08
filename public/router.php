<?php
declare(strict_types=1);

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$file = realpath(__DIR__ . $path);
if ($path !== '/' && $file !== false && is_file($file) && str_starts_with($file, __DIR__ . DIRECTORY_SEPARATOR) && $file !== __FILE__ && basename($file) !== 'index.php') {
    return false;
}
require __DIR__ . '/index.php';
