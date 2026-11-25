<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Stub ProductController - placeholder until Products spec is built.
 */
class ProductController extends Controller
{
    public function index(): void
    {
        $this->requireRole(['manager', 'owner']);
        $this->render('products/index', [], 'main');
    }
}
