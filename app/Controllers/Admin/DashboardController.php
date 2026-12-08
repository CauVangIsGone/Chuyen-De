<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use DateTimeImmutable;

final class DashboardController
{
    public function index(): string
    {
        return View::render('admin/dashboard', ['title' => 'Dashboard - SB Admin'], 'admin');
    }

    public function chartData(): string
    {
        $range = StatisticsController::range((string) ($_GET['range'] ?? '1y'), new DateTimeImmutable());
        $orders = (new OrderRepository(Database::connection()))->between($range['from'], $range['to']);
        $rows = array_map(
            static fn (array $o): array => ['date' => (string) $o['order_date'], 'revenue' => (int) $o['total_money']],
            $orders
        );
        header('Content-Type: application/json; charset=utf-8');
        return (string) json_encode($rows, JSON_UNESCAPED_UNICODE);
    }
}
