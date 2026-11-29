<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProductModel;

/**
 * InventoryController - Handles inventory management (Process 4.0)
 * - View inventory with stock levels
 * - Adjust quantities with reasons
 * - Track low-stock items
 * - Generate inventory reports
 */
class InventoryController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    /**
     * Main inventory listing with search, filter, and pagination
     * GET /inventory
     * Access: store_personnel (view), manager (full)
     */
    public function index(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);

        // Get filters from query params
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $status = $_GET['status'] ?? ''; // 'in_stock', 'low_stock', 'out_of_stock'
        $sort = $_GET['sort'] ?? 'name'; // 'name', 'stock', 'price'
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;

        // Get all products with inventory
        $allProducts = $this->productModel->getAllWithInventory();

        // Apply filters
        $filtered = $this->applyFilters($allProducts, $search, $category, $status, $sort);

        // Calculate stats
        $stats = $this->calculateStats($allProducts);

        // Paginate
        $total = count($filtered);
        $paged = array_slice($filtered, ($page - 1) * $perPage, $perPage);
        $totalPages = ceil($total / $perPage);

        $this->render('inventory/index', [
            'products' => $paged,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'status' => $status,
                'sort' => $sort,
            ],
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'perPage' => $perPage,
                'count' => $total,
            ],
            'categories' => ProductModel::CATEGORIES,
            'userRole' => $_SESSION['role'] ?? 'store_personnel',
        ], 'main');
    }

    /**
     * Show adjust stock form (GET) or process adjustment (POST)
     * POST /inventory/adjust/{id}
     * Access: store_personnel, manager, owner
     */
    public function adjust(?int $id = null): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);

        if (!$id) {
            http_response_code(404);
            $this->render('errors/404', [], null);
            return;
        }

        $product = $this->productModel->getById($id);
        if (!$product) {
            http_response_code(404);
            $this->render('errors/404', [], null);
            return;
        }

        if ($this->isPost()) {
            $this->csrf_verify();

            $action = $_POST['action'] ?? 'add'; // 'add' or 'remove'
            $quantity = (int)($_POST['quantity'] ?? 0);
            $reason = trim($_POST['reason'] ?? '');

            $errors = [];
            if ($quantity <= 0) {
                $errors[] = 'Quantity must be greater than zero';
            }
            if (empty($reason)) {
                $errors[] = 'Please provide a reason for adjustment';
            }
            if ($action === 'remove' && $quantity > $product['stock']) {
                $errors[] = 'Cannot remove more than available stock';
            }

            if (empty($errors)) {
                $newStock = $action === 'add' 
                    ? $product['stock'] + $quantity 
                    : $product['stock'] - $quantity;

                $this->productModel->updateStock($id, $newStock);

                // Log the adjustment (optional: add to adjustment_log table later)
                // For now, just redirect with success
                $_SESSION['flash_message'] = 'Stock adjusted successfully';
                $_SESSION['flash_type'] = 'success';
                $this->redirect('/inventory');
                return;
            }

            $_SESSION['flash_message'] = implode(', ', $errors);
            $_SESSION['flash_type'] = 'danger';
        }

        $this->render('inventory/adjust', [
            'product' => $product,
            'csrf_token' => $this->csrf_token(),
            'errors' => $_SESSION['flash_message'] ?? [],
        ], 'main');
    }

    /**
     * Generate and show inventory report
     * GET /inventory/report
     * Access: manager, owner
     */
    public function report(): void
    {
        $this->requireRole(['manager', 'owner']);

        $allProducts = $this->productModel->getAllWithInventory();
        $stats = $this->calculateStats($allProducts);

        $lowStockItems = array_filter($allProducts, function($p) {
            return $p['stock'] <= $p['reorder_level'] && $p['stock'] > 0;
        });

        $outOfStockItems = array_filter($allProducts, function($p) {
            return $p['stock'] === 0;
        });

        $this->render('inventory/report', [
            'allProducts' => $allProducts,
            'stats' => $stats,
            'lowStockItems' => array_values($lowStockItems),
            'outOfStockItems' => array_values($outOfStockItems),
            'categories' => ProductModel::CATEGORIES,
        ], 'main');
    }

    /**
     * Apply filters to product list
     */
    private function applyFilters(array $products, string $search, string $category, string $status, string $sort): array
    {
        // Filter by search term
        if (!empty($search)) {
            $search = strtolower($search);
            $products = array_filter($products, function($p) use ($search) {
                return str_contains(strtolower($p['name']), $search) 
                    || str_contains(strtolower($p['description'] ?? ''), $search);
            });
        }

        // Filter by category
        if (!empty($category)) {
            $products = array_filter($products, function($p) use ($category) {
                return $p['category'] === $category;
            });
        }

        // Filter by stock status
        if (!empty($status)) {
            $products = array_filter($products, function($p) use ($status) {
                if ($status === 'in_stock') {
                    return $p['stock'] > $p['reorder_level'];
                } elseif ($status === 'low_stock') {
                    return $p['stock'] <= $p['reorder_level'] && $p['stock'] > 0;
                } elseif ($status === 'out_of_stock') {
                    return $p['stock'] === 0;
                }
                return true;
            });
        }

        // Sort
        usort($products, function($a, $b) use ($sort) {
            switch ($sort) {
                case 'stock':
                    return $b['stock'] <=> $a['stock'];
                case 'price':
                    return $b['price'] <=> $a['price'];
                default: // 'name'
                    return strcmp($a['name'], $b['name']);
            }
        });

        return array_values($products);
    }

    /**
     * Calculate inventory statistics
     */
    private function calculateStats(array $products): array
    {
        $totalProducts = count($products);
        $totalUnits = 0;
        $totalValue = 0;
        $lowStockCount = 0;
        $outOfStockCount = 0;

        foreach ($products as $p) {
            $totalUnits += $p['stock'];
            $totalValue += $p['stock'] * $p['price'];
            
            if ($p['stock'] === 0) {
                $outOfStockCount++;
            } elseif ($p['stock'] <= $p['reorder_level']) {
                $lowStockCount++;
            }
        }

        return [
            'totalProducts' => $totalProducts,
            'totalUnits' => $totalUnits,
            'totalValue' => $totalValue,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
        ];
    }
}
