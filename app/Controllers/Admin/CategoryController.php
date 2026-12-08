<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\CategoryRepository;
use PDOException;

final class CategoryController
{
    private function repo(): CategoryRepository
    {
        return new CategoryRepository(Database::connection());
    }

    public function index(): string
    {
        return View::render('admin/categories/index', [
            'title' => 'Categories - SB Admin',
            'categories' => $this->repo()->all(),
        ], 'admin');
    }

    public function create(): string
    {
        return $this->form(['id' => null, 'name' => '']);
    }

    public function store(): string
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100) {
            flash('error', 'Category name is required (max 100 characters).');
            return $this->form(['id' => null, 'name' => $name]);
        }
        $this->repo()->create($name);
        flash('success', 'Category created.');
        redirect('/admin/categories');
    }

    public function edit(string $id): string
    {
        return $this->form($this->findOr404((int) $id));
    }

    public function update(string $id): string
    {
        $category = $this->findOr404((int) $id);
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100) {
            flash('error', 'Category name is required (max 100 characters).');
            return $this->form(['id' => $category['id'], 'name' => $name]);
        }
        $this->repo()->update((int) $id, $name);
        flash('success', 'Category updated.');
        redirect('/admin/categories');
    }

    public function delete(string $id): never
    {
        $this->findOr404((int) $id);
        try {
            $this->repo()->delete((int) $id);
            flash('success', 'Category deleted.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash('error', 'This category still has products.');
        }
        redirect('/admin/categories');
    }

    /** @return array{id:int,name:string} */
    private function findOr404(int $id): array
    {
        return $this->repo()->find($id) ?? throw new HttpException(404, 'Category not found');
    }

    private function form(array $category): string
    {
        return View::render('admin/categories/form', ['title' => 'Categories - SB Admin', 'category' => $category], 'admin');
    }
}
