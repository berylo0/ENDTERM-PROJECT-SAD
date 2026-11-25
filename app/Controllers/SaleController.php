<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Stub SaleController - placeholder until Sales/POS spec is built.
 */
class SaleController extends Controller
{
    public function index(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);
        $this->redirect('/sales/pos');
    }

    public function pos(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);
        $this->render('sales/pos', [], 'main');
    }
}
