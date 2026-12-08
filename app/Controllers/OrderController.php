<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\OrderRepository;

final class OrderController
{
    public function show(string $id): string
    {
        $repo = new OrderRepository(Database::connection());
        $order = $repo->find((int) $id);
        if ($order === null) {
            throw new HttpException(404, 'Order not found');
        }
        return View::render('site/order', ['title' => 'Order #' . (int) $id . ' - CauVang Bakery', 'order' => $order, 'lines' => $repo->lines((int) $id)]);
    }
}
