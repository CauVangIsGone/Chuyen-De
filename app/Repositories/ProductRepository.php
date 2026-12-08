<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ProductRepository
{
    private const SELECT = 'SELECT p.id, p.title, p.price, p.discount, p.thumbnail, p.description, p.updated_at,
        p.category_id, c.name AS category_name
        FROM product p INNER JOIN category c ON c.id = p.category_id';

    public function __construct(private PDO $db)
    {
    }

    /** @return list<array<string,mixed>> */
    public function allWithCategory(?int $categoryId = null): array
    {
        if ($categoryId === null) {
            return $this->db->query(self::SELECT . ' ORDER BY p.category_id, p.id')->fetchAll();
        }
        $st = $this->db->prepare(self::SELECT . ' WHERE p.category_id = ? ORDER BY p.id');
        $st->execute([$categoryId]);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(self::SELECT . ' WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /**
     * @param list<int> $ids
     * @return array<int,array<string,mixed>> keyed by id
     */
    public function findMany(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $ids = array_values(array_map('intval', $ids));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare(self::SELECT . " WHERE p.id IN ($marks)");
        $st->execute($ids);
        $byId = [];
        foreach ($st->fetchAll() as $row) {
            $byId[(int) $row['id']] = $row;
        }
        $ordered = [];
        foreach ($ids as $id) {
            if (isset($byId[$id])) {
                $ordered[$id] = $byId[$id];
            }
        }
        return $ordered;
    }

    public function create(array $data): int
    {
        $st = $this->db->prepare('INSERT INTO product (title, price, discount, thumbnail, description, category_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $st->execute([$data['title'], $data['price'], $data['discount'], $data['thumbnail'], $data['description'], $data['category_id']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $st = $this->db->prepare('UPDATE product SET title = ?, price = ?, discount = ?, thumbnail = ?, description = ?,
            category_id = ?, updated_at = NOW() WHERE id = ?');
        $st->execute([$data['title'], $data['price'], $data['discount'], $data['thumbnail'], $data['description'], $data['category_id'], $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM product WHERE id = ?')->execute([$id]);
    }
}
