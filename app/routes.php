<?php
declare(strict_types=1);

use App\Controllers\CartController;
use App\Controllers\HomeController;
use App\Controllers\MenuController;
use App\Controllers\ProductController;
use App\Controllers\StyleguideController;
use App\Core\Router;

/** @param Router $router */
return static function (Router $router): void {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/home', [HomeController::class, 'index']);
    $router->get('/menu', [MenuController::class, 'index']);
    $router->get('/product/{id}', [ProductController::class, 'show']);
    $router->get('/cart', [CartController::class, 'index']);
    $router->post('/cart/add', [CartController::class, 'add']);
    $router->post('/cart/remove', [CartController::class, 'remove']);
    if ($GLOBALS['config']['debug']) {
        $router->get('/_styleguide', [StyleguideController::class, 'index']);
    }
};
