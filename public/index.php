<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\HttpException;
use App\Core\Router;
use App\Core\View;

$router = new Router();
(require dirname(__DIR__) . '/app/routes.php')($router);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (HttpException $e) {
    if ($e->status !== 404) {
        throw $e;
    }
    http_response_code(404);
    echo View::render('errors/404', ['title' => 'Page not found - CauVang Bakery']);
}
