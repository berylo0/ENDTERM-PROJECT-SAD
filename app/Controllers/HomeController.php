<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

/**
 * HomeController - Handles homepage and dashboard
 */
class HomeController extends Controller
{
    /**
     * Landing page (public, no auth required)
     * If logged in and session is valid, redirects to dashboard
     */
    public function index(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Show landing page (no auth redirect from index())
        // Redirect logic belongs in AuthController::login() and /login route only
        $this->render('home/index', [], 'landing');
    }

    /**
     * Dashboard (after login)
     */
    public function dashboard(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);

        $userName = $_SESSION['user_name'] ?? 'User';
        $userRole = $_SESSION['role'] ?? 'user';

        // Calculate stats from products/inventory
        $pdo = Database::getInstance();
        
        $stats = [];
        
        // Total active products
        $stmt = $pdo->query('SELECT COUNT(*) as total FROM products WHERE is_active = 1');
        $stats['total_products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // Total units in stock
        $stmt = $pdo->query('SELECT COALESCE(SUM(quantity_on_hand), 0) as total FROM inventory');
        $stats['total_units'] = (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        
        // Low stock count
        $stmt = $pdo->query('
            SELECT COUNT(*) as count FROM inventory 
            WHERE quantity_on_hand < reorder_level
        ');
        $stats['low_stock_count'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
        
        // Inventory value
        $stmt = $pdo->query('
            SELECT COALESCE(SUM(p.price * i.quantity_on_hand), 0) as value
            FROM products p
            LEFT JOIN inventory i ON p.id = i.product_id
            WHERE p.is_active = 1
        ');
        $stats['inventory_value'] = (float)($stmt->fetch(PDO::FETCH_ASSOC)['value'] ?? 0);
        
        // Low stock items (top 6)
        $stmt = $pdo->query('
            SELECT p.id, p.name, i.quantity_on_hand as stock, i.reorder_level
            FROM products p
            LEFT JOIN inventory i ON p.id = i.product_id
            WHERE p.is_active = 1 AND (i.quantity_on_hand IS NULL OR i.quantity_on_hand < i.reorder_level)
            ORDER BY i.quantity_on_hand ASC
            LIMIT 6
        ');
        $lowStockItems = $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
        
        // Recent activity (placeholder - in real app would query activity log)
        $recentActivity = [];

        $this->render('home/dashboard', [
            'userName' => $userName,
            'userRole' => $userRole,
            'stats' => $stats,
            'lowStockItems' => $lowStockItems,
            'recentActivity' => $recentActivity,
        ], 'main');
    }
}
