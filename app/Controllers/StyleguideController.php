<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class StyleguideController
{
    public function index(): string
    {
        return View::render('site/styleguide', ['title' => 'Styleguide - CauVang Bakery']);
    }
}
