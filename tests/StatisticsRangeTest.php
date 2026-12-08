<?php
declare(strict_types=1);

use App\Controllers\Admin\StatisticsController;

test('statistics: range maps keys to day spans and labels', function () {
    $now = new DateTimeImmutable('2026-12-08 10:00');
    $r = StatisticsController::range('30d', $now);
    assert_same('2026-11-08 10:00', $r['from']->format('Y-m-d H:i'));
    assert_same('2026-12-08 10:00', $r['to']->format('Y-m-d H:i'));
    assert_same('Last 30 Days', $r['label']);
    assert_same('2026-12-01 10:00', StatisticsController::range('7d', $now)['from']->format('Y-m-d H:i'));
    assert_same('Last 90 Days', StatisticsController::range('90d', $now)['label']);
    $y = StatisticsController::range('1y', $now);
    assert_same('Last 365 Days', $y['label']);
    assert_same('2025-12-08 10:00', $y['from']->format('Y-m-d H:i'));
});

test('statistics: unknown range falls back to 7d', function () {
    $r = StatisticsController::range('bogus', new DateTimeImmutable('2026-12-08 10:00'));
    assert_same('Last 7 Days', $r['label']);
    assert_same('2026-12-01 10:00', $r['from']->format('Y-m-d H:i'));
});
