<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(private PDO $db)
    {
    }

    /** @return list<array{id:int,name:string}> */
    public function all(): array
    {
        return $this->db->query('SELECT id, name FROM category ORDER BY id')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT id, name FROM category WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function create(string $name): int
    {
        $this->db->prepare('INSERT INTO category (name) VALUES (?)')->execute([$name]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name): void
    {
        $this->db->prepare('UPDATE category SET name = ? WHERE id = ?')->execute([$name, $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM category WHERE id = ?')->execute([$id]);
    }
}
