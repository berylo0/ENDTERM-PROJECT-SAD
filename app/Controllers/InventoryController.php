<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\ProductModel;

/**
 * InventoryController - Manages inventory and product operations
 */
class InventoryController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    /**
     * Display inventory page with products grouped by category
     */
    public function index(): void
    {
        $this->requireRole(['store_personnel', 'manager', 'owner']);

        // Get all products with their inventory data
        $products = $this->productModel->getAllWithInventory();

        // Get category filter from query string
        $selectedCategory = $_GET['category'] ?? 'all';

        // Filter products by category if not 'all'
        if ($selectedCategory !== 'all') {
            $products = array_filter($products, function ($product) use ($selectedCategory) {
                return $product['category'] === $selectedCategory;
            });
        }

        $this->render('inventory/index', [
            'products' => $products,
            'selectedCategory' => $selectedCategory,
            'categories' => ProductModel::CATEGORIES
        ], 'main');
    }

    /**
     * Handle adding a new product (POST)
     */
    public function add(): void
    {
        $this->requireRole(['manager', 'owner']);

        if (!$this->isPost()) {
            $this->redirect('/inventory');
            return;
        }

        $this->csrf_verify();

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $stock = trim($_POST['stock'] ?? '');
        $description = trim($_POST['description'] ?? '');

        // Validation
        $errors = [];

        if ($name === '') {
            $errors[] = 'Product name is required';
        }

        if (!in_array($category, ProductModel::CATEGORIES, true)) {
            $errors[] = 'Invalid category selected';
        }

        if (!is_numeric($price) || (float)$price <= 0) {
            $errors[] = 'Price must be a positive number';
        }

        if (!is_numeric($stock) || (int)$stock < 0) {
            $errors[] = 'Stock must be a non-negative number';
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode(', ', $errors);
            $this->redirect('/inventory');
            return;
        }

        // Add product and initial inventory
        $productId = $this->productModel->create([
            'name' => $name,
            'category' => $category,
            'price' => (float)$price,
            'description' => $description
        ]);

        if ($productId) {
            // Add initial inventory record
            $this->productModel->createInventory($productId, (int)$stock);
            $_SESSION['success'] = 'Product added successfully!';
        } else {
            $_SESSION['error'] = 'Failed to add product';
        }

        $this->redirect('/inventory');
    }

    /**
     * Handle updating product stock (POST)
     */
    public function updateStock(): void
    {
        $this->requireRole(['manager', 'owner']);

        if (!$this->isPost()) {
            $this->redirect('/inventory');
            return;
        }

        $this->csrf_verify();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);

        if ($productId > 0) {
            if ($this->productModel->updateStock($productId, $quantity)) {
                $_SESSION['success'] = 'Stock updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update stock';
            }
        } else {
            $_SESSION['error'] = 'Invalid product ID';
        }

        $this->redirect('/inventory');
    }

    /**
     * Handle deleting a product (POST)
     */
    public function delete(): void
    {
        $this->requireRole(['owner']);

        if (!$this->isPost()) {
            $this->redirect('/inventory');
            return;
        }

        $this->csrf_verify();

        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            if ($this->productModel->delete($productId)) {
                $_SESSION['success'] = 'Product deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete product';
            }
        } else {
            $_SESSION['error'] = 'Invalid product ID';
        }

        $this->redirect('/inventory');
    }
}
