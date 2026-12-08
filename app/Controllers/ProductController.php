<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\HttpException;
use App\Core\View;
use App\Repositories\ProductRepository;

final class ProductController
{
    public function show(string $id): string
    {
        $product = (new ProductRepository(Database::connection()))->find((int) $id);
        if ($product === null) {
            throw new HttpException(404, 'Product not found');
        }
        return View::render('site/product', ['product' => $product, 'title' => $product['title'] . ' - CauVang Bakery']);
    }
}
