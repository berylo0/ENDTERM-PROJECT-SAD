<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * POS Terminal - All authenticated users (stub)
 */
class PosController extends Controller
{
    /**
     * GET /pos - POS terminal (coming soon)
     */
    public function index(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);
        
        $this->render('pos/index', [
            'pageTitle' => 'POS',
        ], 'main');
    }
}
