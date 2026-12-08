<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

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
}
