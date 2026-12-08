<?php
declare(strict_types=1);

use App\Repositories\UserRepository;

function make_user(UserRepository $repo, string $name = 'Lê Thị Bánh', string $password = 'pw1'): int
{
    return $repo->create([
        'name' => $name, 'email' => 'banh@example.com', 'phone_number' => '0900000001',
        'address' => '2 Test St', 'password' => $password,
    ]);
}

test('users: create and findByCredentials', function () {
    $repo = new UserRepository(test_db());
    $id = make_user($repo);
    try {
        $u = $repo->findByCredentials('Lê Thị Bánh', 'pw1');
        assert_same(2, (int) $u['role_id']);
        assert_same($id, (int) $u['id']);
        assert_same(null, $repo->findByCredentials('Lê Thị Bánh', 'wrong'));
        assert_same(null, $repo->findByCredentials('Lê Thị Bánh', 'PW1'));
        assert_same(null, $repo->findByCredentials('nobody-here', 'pw1'));
        assert_same('Lê Thị Bánh', $repo->find($id)['name']);
        assert_same(null, $repo->find(999999));
    } finally {
        $repo->delete($id);
    }
});

test('users: nameExists honours exceptId', function () {
    $repo = new UserRepository(test_db());
    $id = make_user($repo);
    try {
        assert_true($repo->nameExists('Lê Thị Bánh'));
        assert_true(!$repo->nameExists('Lê Thị Bánh', $id));
        assert_true(!$repo->nameExists('nobody-here'));
    } finally {
        $repo->delete($id);
    }
});

test('users: updateProfile keeps password when empty, updateAdmin sets role', function () {
    $repo = new UserRepository(test_db());
    $id = make_user($repo);
    try {
        $repo->updateProfile($id, ['name' => 'Lê Thị Bánh', 'email' => 'new@example.com', 'phone_number' => '1', 'address' => 'A', 'password' => '']);
        assert_true($repo->findByCredentials('Lê Thị Bánh', 'pw1') !== null, 'old password kept');
        assert_same('new@example.com', $repo->find($id)['email']);
        $repo->updateProfile($id, ['name' => 'Lê Thị Bánh', 'email' => 'new@example.com', 'phone_number' => '1', 'address' => 'A', 'password' => 'pw2']);
        assert_true($repo->findByCredentials('Lê Thị Bánh', 'pw2') !== null, 'password changed');
        $repo->updateAdmin($id, ['name' => 'Lê Thị Bánh', 'email' => 'new@example.com', 'phone_number' => '1', 'address' => 'A', 'role_id' => 1]);
        assert_same(1, (int) $repo->find($id)['role_id']);
        assert_true(count($repo->roles()) >= 2);
        assert_true(in_array($id, array_map(fn ($u) => (int) $u['id'], $repo->all()), true));
    } finally {
        $repo->delete($id);
    }
    assert_same(null, $repo->find($id));
});
