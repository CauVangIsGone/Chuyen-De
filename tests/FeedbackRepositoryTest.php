<?php
declare(strict_types=1);

use App\Repositories\FeedbackRepository;

test('feedback: create, list newest first, delete', function () {
    $repo = new FeedbackRepository(test_db());
    $id = $repo->create([
        'firstname' => 'Lê', 'lastname' => 'Bánh', 'email' => 'fb@example.com',
        'phone_number' => '0900000002', 'subject_name' => 'Khen', 'note' => 'Bánh ngon quá!',
    ]);
    try {
        $row = $repo->all()[0];
        assert_same($id, (int) $row['id']);
        assert_same('Bánh ngon quá!', $row['note']);
        assert_same('Lê', $row['firstname']);
        assert_same(0, (int) $row['status']);
        assert_true($row['created_at'] !== null);
    } finally {
        $repo->delete($id);
    }
    assert_true(!in_array($id, array_map(fn ($r) => (int) $r['id'], $repo->all()), true), 'deleted');
});
