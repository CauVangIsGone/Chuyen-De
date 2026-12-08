<?php
declare(strict_types=1);

use App\Core\Database;

test('database has 6 categories', function () {
    assert_same(6, (int) Database::connection()->query('select count(*) from category')->fetchColumn());
});

test('utf8mb4 round-trips Vietnamese text', function () {
    $pdo = Database::connection();
    $pdo->beginTransaction();
    $pdo->prepare('insert into category (name) values (?)')->execute(['Bánh su kem']);
    $id = (int) $pdo->lastInsertId();
    $stmt = $pdo->prepare('select name from category where id = ?');
    $stmt->execute([$id]);
    $name = $stmt->fetchColumn();
    $pdo->rollBack();
    assert_same('Bánh su kem', $name);
});
