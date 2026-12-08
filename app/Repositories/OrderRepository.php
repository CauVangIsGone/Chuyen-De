<?php
declare(strict_types=1);

namespace App\Repositories;

use DateTimeImmutable;
use PDO;
use Throwable;

final class OrderRepository
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * @param array{user_id:?int,fullname:string,email:string,phone_number:string,address:string,note:string} $order
     * @param list<array{product_id:int,num:int,price:int}> $lines
     */
    public function create(array $order, array $lines): int
    {
        $total = 0;
        foreach ($lines as $l) {
            $total += $l['num'] * $l['price'];
        }
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('INSERT INTO orders (user_id, fullname, email, phone_number, address, note, order_date, status, total_money)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([
                $order['user_id'], $order['fullname'], $order['email'], $order['phone_number'],
                $order['address'], $order['note'], (new DateTimeImmutable())->format('Y-m-d H:i:s'), 'Pending', $total,
            ]);
            $id = (int) $this->db->lastInsertId();
            $ins = $this->db->prepare('INSERT INTO order_details (order_id, product_id, price, num, total_money) VALUES (?, ?, ?, ?, ?)');
            foreach ($lines as $l) {
                $ins->execute([$id, $l['product_id'], $l['price'], $l['num'], $l['num'] * $l['price']]);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM orders WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** @return list<array<string,mixed>> */
    public function lines(int $orderId): array
    {
        $st = $this->db->prepare('SELECT p.title, p.thumbnail, d.num, d.price, d.total_money
            FROM order_details d INNER JOIN product p ON p.id = d.product_id
            WHERE d.order_id = ? ORDER BY d.id');
        $st->execute([$orderId]);
        return $st->fetchAll();
    }

    /** @return list<array<string,mixed>> */
    public function forUser(int $userId): array
    {
        $st = $this->db->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC, id DESC');
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    /** @return list<array<string,mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM orders ORDER BY order_date DESC, id DESC')->fetchAll();
    }

    /** @param array{fullname:string,email:string,phone_number:string,address:string,status:string} $data */
    public function update(int $id, array $data): void
    {
        $st = $this->db->prepare('UPDATE orders SET fullname = ?, email = ?, phone_number = ?, address = ?, status = ? WHERE id = ?');
        $st->execute([$data['fullname'], $data['email'], $data['phone_number'], $data['address'], $data['status'], $id]);
    }

    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM order_details WHERE order_id = ?')->execute([$id]);
            $this->db->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** @return list<array<string,mixed>> */
    public function between(DateTimeImmutable $from, DateTimeImmutable $to): array
    {
        $st = $this->db->prepare('SELECT * FROM orders WHERE order_date BETWEEN ? AND ? ORDER BY order_date ASC, id ASC');
        $st->execute([$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);
        return $st->fetchAll();
    }
}
