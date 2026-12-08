<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use PDOException;

final class ProductController
{
    private function repo(): ProductRepository
    {
        return new ProductRepository(Database::connection());
    }

    public function index(): string
    {
        return View::render('admin/products/index', [
            'title' => 'Products - SB Admin',
            'products' => $this->repo()->allWithCategory(),
        ], 'admin');
    }

    public function create(): string
    {
        return $this->form(['id' => null, 'title' => '', 'price' => '', 'discount' => '', 'thumbnail' => '', 'description' => '', 'category_id' => '']);
    }

    public function store(): string
    {
        $data = $this->input();
        $error = $this->validate($data);
        if ($error !== null) {
            flash('error', $error);
            return $this->form(['id' => null] + $data);
        }
        $this->repo()->create($this->clean($data));
        flash('success', 'Product created.');
        redirect('/admin/products');
    }

    public function edit(string $id): string
    {
        $product = $this->findOr404((int) $id);
        return $this->form($product);
    }

    public function update(string $id): string
    {
        $product = $this->findOr404((int) $id);
        $data = $this->input();
        $error = $this->validate($data);
        if ($error !== null) {
            flash('error', $error);
            return $this->form(['id' => $product['id']] + $data);
        }
        $this->repo()->update((int) $id, $this->clean($data));
        flash('success', 'Product updated.');
        redirect('/admin/products');
    }

    public function delete(string $id): never
    {
        $this->findOr404((int) $id);
        try {
            $this->repo()->delete((int) $id);
            flash('success', 'Product deleted.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            flash('error', 'This product is in existing orders.');
        }
        redirect('/admin/products');
    }

    /** @return array{title:string,price:string,discount:string,thumbnail:string,description:string,category_id:string} */
    private function input(): array
    {
        $out = [];
        foreach (['title', 'price', 'discount', 'thumbnail', 'description', 'category_id'] as $key) {
            $out[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        return $out;
    }

    private function validate(array $d): ?string
    {
        if ($d['title'] === '' || mb_strlen($d['title']) > 250) {
            return 'Title is required (max 250 characters).';
        }
        foreach (['price' => 'Price', 'discount' => 'Discount'] as $key => $label) {
            if (!ctype_digit($d[$key]) || strlen($d[$key]) > 9) {
                return "$label must be a non-negative whole number.";
            }
        }
        if (mb_strlen($d['description']) > 60000) {
            return 'Content is too long (max 60000 characters).';
        }
        if (mb_strlen($d['thumbnail']) > 500) {
            return 'Thumbnail is too long (max 500 characters).';
        }
        if (!ctype_digit($d['category_id']) || (new CategoryRepository(Database::connection()))->find((int) $d['category_id']) === null) {
            return 'Please choose a category.';
        }
        return null;
    }

    private function clean(array $d): array
    {
        return [
            'title' => $d['title'], 'price' => (int) $d['price'], 'discount' => (int) $d['discount'],
            'thumbnail' => $d['thumbnail'], 'description' => $d['description'], 'category_id' => (int) $d['category_id'],
        ];
    }

    private function findOr404(int $id): array
    {
        return $this->repo()->find($id) ?? throw new HttpException(404, 'Product not found');
    }

    private function form(array $product): string
    {
        return View::render('admin/products/form', [
            'title' => 'Products - SB Admin',
            'product' => $product,
            'categories' => (new CategoryRepository(Database::connection()))->all(),
        ], 'admin');
    }
}
