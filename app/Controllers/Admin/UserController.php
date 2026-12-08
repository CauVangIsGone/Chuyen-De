<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\UserRepository;
use PDOException;

final class UserController
{
    private function repo(): UserRepository
    {
        return new UserRepository(Database::connection());
    }

    public function index(): string
    {
        return View::render('admin/users/index', [
            'title' => 'Users - SB Admin',
            'users' => $this->repo()->all(),
        ], 'admin');
    }

    public function edit(string $id): string
    {
        return $this->form($this->findOr404((int) $id));
    }

    public function update(string $id): string
    {
        $user = $this->findOr404((int) $id);
        $data = [];
        foreach (['name', 'email', 'phone_number', 'address', 'role_id'] as $key) {
            $data[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        $roleIds = array_map(static fn (array $r): string => (string) $r['id'], $this->repo()->roles());
        $error = null;
        if ($data['name'] === '' || mb_strlen($data['name']) > 50) {
            $error = 'Name is required (max 50 characters).';
        } elseif ($this->repo()->nameExists($data['name'], (int) $id)) {
            $error = 'That name is already taken.';
        } elseif (mb_strlen($data['email']) > 150 || mb_strlen($data['phone_number']) > 20 || mb_strlen($data['address']) > 200) {
            $error = 'Email, phone or address is too long.';
        } elseif (!in_array($data['role_id'], $roleIds, true)) {
            $error = 'Please choose a role.';
        }
        if ($error !== null) {
            flash('error', $error);
            return $this->form($data + $user);
        }
        $data['role_id'] = (int) $data['role_id'];
        $this->repo()->updateAdmin((int) $id, $data);
        flash('success', 'User updated.');
        redirect('/admin/users');
    }

    public function delete(string $id): never
    {
        $this->findOr404((int) $id);
        try {
            $this->repo()->delete((int) $id);
            flash('success', 'User deleted.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash('error', 'This user has orders and cannot be deleted.');
        }
        redirect('/admin/users');
    }

    private function findOr404(int $id): array
    {
        return $this->repo()->find($id) ?? throw new HttpException(404, 'User not found');
    }

    private function form(array $user): string
    {
        return View::render('admin/users/form', [
            'title' => 'Users - SB Admin',
            'user' => $user,
            'roles' => $this->repo()->roles(),
        ], 'admin');
    }
}
