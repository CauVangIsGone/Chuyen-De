<?php
declare(strict_types=1);

use App\Controllers\Admin\DashboardController;

test('dashboard: daily revenue sums orders per day and fills empty days with 0', function () {
    $rows = DashboardController::dailyRevenue([
        ['order_date' => '2026-12-03 18:00:00', 'total_money' => '30000'],
        ['order_date' => '2026-12-01 09:15:00', 'total_money' => 20000],
        ['order_date' => '2026-12-01 17:40:00', 'total_money' => '5000'],
    ]);
    assert_same([
        ['date' => '2026-12-01', 'revenue' => 25000],
        ['date' => '2026-12-02', 'revenue' => 0],
        ['date' => '2026-12-03', 'revenue' => 30000],
    ], $rows);
});

test('dashboard: daily revenue of no orders is empty', function () {
    assert_same([], DashboardController::dailyRevenue([]));
});
