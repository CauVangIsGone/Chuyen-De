<?php
declare(strict_types=1);

use App\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\StatisticsController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\FeedbackController;
use App\Controllers\HomeController;
use App\Controllers\MenuController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;
use App\Controllers\StyleguideController;
use App\Core\Auth;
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
    $router->get('/checkout', [CheckoutController::class, 'show']);
    $router->post('/checkout', [CheckoutController::class, 'submit']);
    $router->get('/checkout/result', [CheckoutController::class, 'result']);
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/signup', [AuthController::class, 'showSignup']);
    $router->post('/signup', [AuthController::class, 'signup']);
    $router->get('/account', [AccountController::class, 'show']);
    $router->post('/account', [AccountController::class, 'update']);
    $router->get('/feedback', [FeedbackController::class, 'show']);
    $router->post('/feedback', [FeedbackController::class, 'submit']);
    $router->get('/orders/{id}', [OrderController::class, 'show']);
    $router->group('/admin', [[Auth::class, 'requireAdmin']], static function (Router $r): void {
        $r->get('', [DashboardController::class, 'index']);
        $r->get('/chart-data', [DashboardController::class, 'chartData']);
        $r->get('/statistics', [StatisticsController::class, 'index']);
        $r->get('/categories', [AdminCategoryController::class, 'index']);
        $r->get('/categories/create', [AdminCategoryController::class, 'create']);
        $r->post('/categories', [AdminCategoryController::class, 'store']);
        $r->get('/categories/{id}/edit', [AdminCategoryController::class, 'edit']);
        $r->post('/categories/{id}', [AdminCategoryController::class, 'update']);
        $r->post('/categories/{id}/delete', [AdminCategoryController::class, 'delete']);
        $r->get('/products', [AdminProductController::class, 'index']);
        $r->get('/products/create', [AdminProductController::class, 'create']);
        $r->post('/products', [AdminProductController::class, 'store']);
        $r->get('/products/{id}/edit', [AdminProductController::class, 'edit']);
        $r->post('/products/{id}', [AdminProductController::class, 'update']);
        $r->post('/products/{id}/delete', [AdminProductController::class, 'delete']);
        $r->get('/orders', [AdminOrderController::class, 'index']);
        $r->get('/orders/{id}/edit', [AdminOrderController::class, 'edit']);
        $r->post('/orders/{id}', [AdminOrderController::class, 'update']);
        $r->post('/orders/{id}/delete', [AdminOrderController::class, 'delete']);
        $r->get('/users', [AdminUserController::class, 'index']);
        $r->get('/users/{id}/edit', [AdminUserController::class, 'edit']);
        $r->post('/users/{id}', [AdminUserController::class, 'update']);
        $r->post('/users/{id}/delete', [AdminUserController::class, 'delete']);
        $r->get('/feedback', [AdminFeedbackController::class, 'index']);
        $r->post('/feedback/{id}/delete', [AdminFeedbackController::class, 'delete']);
    });
    if ($GLOBALS['config']['debug']) {
        $router->get('/_styleguide', [StyleguideController::class, 'index']);
    }
};
