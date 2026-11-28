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
        // Redirect to inventory page as it's the main product management interface
        $this->redirect('/inventory');
    }
}
