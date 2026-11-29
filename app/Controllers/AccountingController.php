<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

/**
 * Accounting - Manager and Owner only (stub)
 */
class AccountingController extends Controller
{
    /**
     * GET /accounting - Accounting overview (coming soon)
     */
    public function index(): void
    {
        $this->requireRole(['manager', 'owner']);
        
        $this->render('accounting/index', [
            'pageTitle' => 'Accounting',
        ], 'main');
    }
}
