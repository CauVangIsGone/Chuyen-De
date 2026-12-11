<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Csrf;
use App\Core\HttpException;
use App\Core\Router;
use App\Core\View;

$router = new Router();
(require dirname(__DIR__) . '/app/routes.php')($router);

$errorPages = [
    403 => 'Access denied - CauVang Bakery',
    404 => 'Page not found - CauVang Bakery',
    419 => 'Page expired - CauVang Bakery',
];

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !Csrf::check(input($_POST, '_token'))) {
        throw new HttpException(419);
    }
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (HttpException $e) {
    if (isset($errorPages[$e->status])) {
        http_response_code($e->status);
        echo View::render('errors/' . $e->status, ['title' => $errorPages[$e->status]]);
    } else {
        renderServerError($e);
    }
} catch (Throwable $e) {
    renderServerError($e);
}

function renderServerError(Throwable $e): void
{
    // Log only class, message, file and line: never request data.
    error_log(sprintf('Unhandled %s: %s in %s:%d', $e::class, $e->getMessage(), $e->getFile(), $e->getLine()));
    if ($GLOBALS['config']['debug']) {
        throw $e;
    }
    http_response_code(500);
    try {
        $html = View::render('errors/500', ['title' => 'Something went wrong - CauVang Bakery']);
    } catch (Throwable $e2) {
        error_log(sprintf('500 page failed: %s: %s', $e2::class, $e2->getMessage()));
        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Something went wrong</title></head>'
            . '<body><h1>Something went wrong</h1><p>Something went wrong on our side. Please try again later.</p></body></html>';
    }
    echo $html;
}
