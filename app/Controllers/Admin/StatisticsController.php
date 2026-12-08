<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use App\Repositories\OrderRepository;
use DateTimeImmutable;

final class StatisticsController
{
    private const RANGES = [
        '7d' => [7, 'Last 7 Days'],
        '30d' => [30, 'Last 30 Days'],
        '90d' => [90, 'Last 90 Days'],
        '1y' => [365, 'Last 365 Days'],
    ];

    /** @return array{from: DateTimeImmutable, to: DateTimeImmutable, label: string} */
    public static function range(string $key, DateTimeImmutable $now): array
    {
        [$days, $label] = self::RANGES[$key] ?? self::RANGES['7d'];
        return ['from' => $now->modify("-{$days} days"), 'to' => $now, 'label' => $label];
    }

    public function index(): string
    {
        $range = self::range((string) ($_GET['range'] ?? '7d'), new DateTimeImmutable());
        $orders = (new OrderRepository(Database::connection()))->between($range['from'], $range['to']);
        $total = 0;
        foreach ($orders as $o) {
            $total += (int) $o['total_money'];
        }
        return View::render('admin/statistics', [
            'title' => $range['label'] . ' - SB Admin',
            'label' => $range['label'],
            'orders' => $orders,
            'total' => $total,
        ], 'admin');
    }
}
