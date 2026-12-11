<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App' . chr(92);
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace(chr(92), '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/helpers.php';

\App\Core\Env::load(dirname(__DIR__) . '/.env');
$GLOBALS['config'] = require dirname(__DIR__) . '/config/config.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

error_reporting(E_ALL);
ini_set('display_errors', $GLOBALS['config']['debug'] ? '1' : '0');

if (PHP_SAPI === 'cli') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $_SESSION = [];
    }
} else {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => is_https(),
        ]);
        session_start();
    }
}
