<?php
declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\MenuController;
use App\Controllers\StyleguideController;
use App\Core\Router;

/** @param Router $router */
return static function (Router $router): void {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/home', [HomeController::class, 'index']);
    $router->get('/menu', [MenuController::class, 'index']);
    if ($GLOBALS['config']['debug']) {
        $router->get('/_styleguide', [StyleguideController::class, 'index']);
    }
};
