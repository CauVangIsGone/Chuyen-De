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
        $key = input($_GET, 'range');
        $range = StatisticsController::range(isset(StatisticsController::RANGES[$key]) ? $key : '1y', new DateTimeImmutable());
        $orders = (new OrderRepository(Database::connection()))->between($range['from'], $range['to']);
        header('Content-Type: application/json; charset=utf-8');
        return (string) json_encode(self::dailyRevenue($orders), JSON_UNESCAPED_UNICODE);
    }

    /**
     * Sums order totals per calendar day. Days between the first and last
     * order that have no orders get revenue 0, so the chart shows the dip.
     *
     * @param list<array{order_date: string, total_money: int|string}> $orders
     * @return list<array{date: string, revenue: int}>
     */
    public static function dailyRevenue(array $orders): array
    {
        $byDay = [];
        foreach ($orders as $o) {
            $day = substr((string) $o['order_date'], 0, 10);
            $byDay[$day] = ($byDay[$day] ?? 0) + (int) $o['total_money'];
        }
        if ($byDay === []) {
            return [];
        }
        ksort($byDay);
        $rows = [];
        $day = new DateTimeImmutable((string) array_key_first($byDay));
        $last = new DateTimeImmutable((string) array_key_last($byDay));
        for (; $day <= $last; $day = $day->modify('+1 day')) {
            $key = $day->format('Y-m-d');
            $rows[] = ['date' => $key, 'revenue' => $byDay[$key] ?? 0];
        }
        return $rows;
    }
}
