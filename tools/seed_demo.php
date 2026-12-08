<?php
declare(strict_types=1);

/*
 * Seeds demo orders for the last N days so the admin revenue chart has data.
 *
 *   BAKERY_DB=bakery_test D:/xampp/php/php.exe tools/seed_demo.php [days=30]
 *
 * Demo orders use the email demo@cauvang.test; re-running deletes the old
 * demo orders first, so it is safe to run again. Refuses to touch the real
 * `bakery` database. tests/run.php recreates bakery_test, which wipes them.
 */

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;

const DEMO_EMAIL = 'demo@cauvang.test';

$dbName = $GLOBALS['config']['db']['name'];
if ($dbName === 'bakery') {
    fwrite(STDERR, "Refusing to seed the real 'bakery' database. Set BAKERY_DB=bakery_test.\n");
    exit(1);
}

$days = max(1, (int) ($argv[1] ?? 30));
$db = Database::connection();
$products = $db->query('SELECT id, discount FROM product WHERE discount > 0')->fetchAll();
if ($products === []) {
    fwrite(STDERR, "No products found.\n");
    exit(1);
}

mt_srand(2026);
$names = ['Nguyễn Văn An', 'Trần Thị Bích', 'Lê Hoàng Nam', 'Phạm Minh Châu', 'Đỗ Thu Hà'];

$db->beginTransaction();
try {
    $old = 'SELECT id FROM orders WHERE email = ?';
    $db->prepare("DELETE FROM order_details WHERE order_id IN (SELECT id FROM ($old) t)")->execute([DEMO_EMAIL]);
    $db->prepare('DELETE FROM orders WHERE email = ?')->execute([DEMO_EMAIL]);

    $insOrder = $db->prepare('INSERT INTO orders (user_id, fullname, email, phone_number, address, note, order_date, status, total_money)
        VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)');
    $insLine = $db->prepare('INSERT INTO order_details (order_id, product_id, price, num, total_money) VALUES (?, ?, ?, ?, ?)');

    $today = new DateTimeImmutable('today');
    $count = 0;
    $revenue = 0;
    for ($d = $days; $d >= 1; $d--) {
        $day = $today->modify("-{$d} days");
        $isWeekend = (int) $day->format('N') >= 6;
        $orders = mt_rand(1, 3) + ($isWeekend ? 2 : 0);
        for ($o = 0; $o < $orders; $o++) {
            $lines = [];
            $total = 0;
            for ($l = 0, $n = mt_rand(1, 3); $l < $n; $l++) {
                $p = $products[mt_rand(0, count($products) - 1)];
                $num = mt_rand(1, 4);
                $lines[] = [(int) $p['id'], (int) $p['discount'], $num];
                $total += (int) $p['discount'] * $num;
            }
            $at = $day->setTime(mt_rand(8, 20), mt_rand(0, 59), mt_rand(0, 59));
            $insOrder->execute([
                $names[mt_rand(0, count($names) - 1)], DEMO_EMAIL, '0900000000', 'Demo address', 'demo',
                $at->format('Y-m-d H:i:s'), 'Complete', $total,
            ]);
            $orderId = (int) $db->lastInsertId();
            foreach ($lines as [$pid, $price, $num]) {
                $insLine->execute([$orderId, $pid, $price, $num, $price * $num]);
            }
            $count++;
            $revenue += $total;
        }
    }
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
    throw $e;
}

printf("Seeded %d demo orders over %d days into %s (revenue %s).\n", $count, $days, $dbName, money($revenue));
