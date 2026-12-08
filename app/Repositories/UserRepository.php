<?php
declare(strict_types=1);

namespace App\Repositories;

use DateTimeImmutable;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function findByCredentials(string $name, string $password): ?array
    {
        $st = $this->db->prepare('SELECT * FROM `user` WHERE name = ? AND BINARY password = ? AND (deleted IS NULL OR deleted = 0) LIMIT 1');
        $st->execute([$name, $password]);
        return $st->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM `user` WHERE id = ? AND (deleted IS NULL OR deleted = 0)');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM `user` WHERE name = ? AND id <> ? AND (deleted IS NULL OR deleted = 0)');
        $st->execute([$name, $exceptId ?? 0]);
        return (int) $st->fetchColumn() > 0;
    }

    /** @param array{name:string,email:string,phone_number:string,address:string,password:string} $data */
    public function create(array $data): int
    {
        $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
        $st = $this->db->prepare('INSERT INTO `user` (name, email, phone_number, address, password, role_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, 2, ?, ?)');
        $st->execute([$data['name'], $data['email'], $data['phone_number'], $data['address'], $data['password'], $now, $now]);
        return (int) $this->db->lastInsertId();
    }

    /** @param array{name:string,email:string,phone_number:string,address:string,password?:string} $data */
    public function updateProfile(int $id, array $data): void
    {
        $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
        $sql = 'UPDATE `user` SET name = ?, email = ?, phone_number = ?, address = ?, updated_at = ?';
        $params = [$data['name'], $data['email'], $data['phone_number'], $data['address'], $now];
        if (($data['password'] ?? '') !== '') {
            $sql .= ', password = ?';
            $params[] = $data['password'];
        }
        $params[] = $id;
        $this->db->prepare($sql . ' WHERE id = ?')->execute($params);
    }

    /** @param array{name:string,email:string,phone_number:string,address:string,role_id:int} $data */
    public function updateAdmin(int $id, array $data): void
    {
        $st = $this->db->prepare('UPDATE `user` SET name = ?, email = ?, phone_number = ?, address = ?, role_id = ?, updated_at = ? WHERE id = ?');
        $st->execute([
            $data['name'], $data['email'], $data['phone_number'], $data['address'], $data['role_id'],
            (new DateTimeImmutable())->format('Y-m-d H:i:s'), $id,
        ]);
    }

    /** @return list<array<string,mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT u.*, r.name AS role_name FROM `user` u LEFT JOIN role r ON r.id = u.role_id
            WHERE u.deleted IS NULL OR u.deleted = 0 ORDER BY u.id')->fetchAll();
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM `user` WHERE id = ?')->execute([$id]);
    }

    /** @return list<array<string,mixed>> */
    public function roles(): array
    {
        return $this->db->query('SELECT id, name FROM role ORDER BY id')->fetchAll();
    }
}
