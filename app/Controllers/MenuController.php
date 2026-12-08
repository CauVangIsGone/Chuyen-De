<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

final class MenuController
{
    public function index(): string
    {
        $db = Database::connection();
        $categories = new CategoryRepository($db);
        $heading = 'All Products';
        $categoryId = null;

        if (is_string($_GET['category'] ?? null)) {
            $raw = $_GET['category'];
            $category = ctype_digit($raw) ? $categories->find((int) $raw) : null;
            if ($category === null) {
                throw new HttpException(404, 'Category not found');
            }
            $categoryId = (int) $category['id'];
            $heading = $category['name'] . ' Category';
        }

        return View::render('site/menu', [
            'heading' => $heading,
            'categories' => $categories->all(),
            'products' => (new ProductRepository($db))->allWithCategory($categoryId),
        ]);
    }
}
