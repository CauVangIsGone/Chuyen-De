<?php
declare(strict_types=1);

namespace App\Repositories;

use DateTimeImmutable;
use PDO;

final class FeedbackRepository
{
    public function __construct(private PDO $db)
    {
    }

    /** @param array{firstname:string,lastname:string,email:string,phone_number:string,subject_name:string,note:string} $data */
    public function create(array $data): int
    {
        $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
        $st = $this->db->prepare('INSERT INTO feedback (firstname, lastname, email, phone_number, subject_name, note, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?)');
        $st->execute([
            $data['firstname'], $data['lastname'], $data['email'], $data['phone_number'],
            $data['subject_name'], $data['note'], $now, $now,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** @return list<array<string,mixed>> */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM feedback ORDER BY created_at DESC, id DESC')->fetchAll();
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM feedback WHERE id = ?')->execute([$id]);
    }
}
