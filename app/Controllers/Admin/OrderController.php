<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\OrderRepository;

final class OrderController
{
    public const STATUSES = ['Pending', 'Shipping', 'Complete'];

    private function repo(): OrderRepository
    {
        return new OrderRepository(Database::connection());
    }

    public function index(): string
    {
        return View::render('admin/orders/index', [
            'title' => 'Orders - SB Admin',
            'orders' => $this->repo()->all(),
        ], 'admin');
    }

    public function edit(string $id): string
    {
        return $this->form($this->findOr404((int) $id));
    }

    public function update(string $id): string
    {
        $order = $this->findOr404((int) $id);
        $data = [];
        foreach (['fullname', 'email', 'phone_number', 'address', 'status'] as $key) {
            $data[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        $error = null;
        if ($data['fullname'] === '' || mb_strlen($data['fullname']) > 50) {
            $error = 'Full name is required (max 50 characters).';
        } elseif (mb_strlen($data['email']) > 150 || mb_strlen($data['phone_number']) > 20 || mb_strlen($data['address']) > 200) {
            $error = 'Email, phone or address is too long.';
        } elseif (!in_array($data['status'], self::STATUSES, true)) {
            $error = 'Please choose a status.';
        }
        if ($error !== null) {
            flash('error', $error);
            return $this->form($data + $order);
        }
        $this->repo()->update((int) $id, $data);
        flash('success', 'Order updated.');
        redirect('/admin/orders');
    }

    public function delete(string $id): never
    {
        $this->findOr404((int) $id);
        $this->repo()->delete((int) $id);
        flash('success', 'Order deleted.');
        redirect('/admin/orders');
    }

    private function findOr404(int $id): array
    {
        return $this->repo()->find($id) ?? throw new HttpException(404, 'Order not found');
    }

    private function form(array $order): string
    {
        return View::render('admin/orders/form', [
            'title' => 'Orders - SB Admin',
            'order' => $order,
            'lines' => $this->repo()->lines((int) $order['id']),
            'statuses' => self::STATUSES,
        ], 'admin');
    }
}
