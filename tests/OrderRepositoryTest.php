<?php
declare(strict_types=1);

use App\Repositories\OrderRepository;

function make_order(OrderRepository $repo, ?int $userId = null, string $name = 'Test Buyer'): int
{
    return $repo->create(
        ['user_id' => $userId, 'fullname' => $name, 'email' => 'b@example.com', 'phone_number' => '0900000000', 'address' => '1 Test St', 'note' => ''],
        [['product_id' => 1, 'num' => 2, 'price' => 35000], ['product_id' => 2, 'num' => 1, 'price' => 20000]]
    );
}

test('orders: create computes totals, status and per-line totals', function () {
    $repo = new OrderRepository(test_db());
    $id = make_order($repo);
    try {
        $o = $repo->find($id);
        assert_same(90000, (int) $o['total_money']);
        assert_same('Pending', $o['status']);
        assert_same(null, $o['user_id']);
        assert_same([70000, 20000], array_map(fn ($l) => (int) $l['total_money'], $repo->lines($id)));
        assert_same(null, $repo->find(999999));
    } finally {
        $repo->delete($id);
    }
});

test('orders: forUser, all, between, delete', function () {
    $repo = new OrderRepository(test_db());
    $a = make_order($repo, 2);
    $b = make_order($repo, null);
    try {
        $mine = array_map(fn ($o) => (int) $o['id'], $repo->forUser(2));
        assert_true(in_array($a, $mine, true) && !in_array($b, $mine, true), 'forUser filters');
        $all = array_map(fn ($o) => (int) $o['id'], $repo->all());
        assert_true(in_array($a, $all, true) && in_array($b, $all, true));
        $now = new DateTimeImmutable();
        $ids = array_map(fn ($o) => (int) $o['id'], $repo->between($now->modify('-1 day'), $now->modify('+1 day')));
        assert_true(in_array($a, $ids, true));
        $repo->update($a, ['fullname' => 'X', 'email' => 'x@example.com', 'phone_number' => '1', 'address' => 'Y', 'status' => 'Shipped']);
        assert_same('Shipped', $repo->find($a)['status']);
    } finally {
        $repo->delete($a);
        $repo->delete($b);
    }
    assert_same(null, $repo->find($a));
    $st = test_db()->prepare('SELECT COUNT(*) FROM order_details WHERE order_id = ?');
    $st->execute([$a]);
    assert_same(0, (int) $st->fetchColumn());
});

test('orders: Vietnamese text round-trips', function () {
    $repo = new OrderRepository(test_db());
    $id = make_order($repo, null, 'Nguyễn Văn Á');
    try {
        assert_same('Nguyễn Văn Á', $repo->find($id)['fullname']);
    } finally {
        $repo->delete($id);
    }
});
