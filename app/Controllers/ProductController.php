<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ImageUploader;
use App\Models\ProductModel;

/**
 * ProductController - Handles product management (Process 5.0)
 * - List products
 * - Create products
 * - Edit products
 * - Delete (soft-delete) products
 * - Handle image uploads
 */
class ProductController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    /**
     * Product listing
     * GET /products
     * Access: manager, owner
     */
    public function index(): void
    {
        $this->requireRole(['manager', 'owner']);

        $products = $this->productModel->getAllWithInventory();

        $this->render('products/index', [
            'products' => $products,
            'categories' => ProductModel::CATEGORIES,
        ], 'main');
    }

    /**
     * Show create product form (GET) or process creation (POST)
     * POST /products/create
     * Access: manager, owner
     */
    public function create(): void
    {
        $this->requireRole(['manager', 'owner']);

        if ($this->isPost()) {
            $this->csrf_verify();

            $name = trim($_POST['name'] ?? '');
            $category = $_POST['category'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);
            $reorderLevel = (int)($_POST['reorder_level'] ?? 10);

            $errors = [];
            if (empty($name)) {
                $errors[] = 'Product name is required';
            }
            if (empty($category)) {
                $errors[] = 'Category is required';
            }
            if (!\in_array($category, ProductModel::CATEGORIES, true)) {
                $errors[] = 'Invalid category';
            }
            if ($price <= 0) {
                $errors[] = 'Price must be greater than zero';
            }
            if ($quantity < 0) {
                $errors[] = 'Quantity cannot be negative';
            }
            if ($reorderLevel < 0) {
                $errors[] = 'Reorder level cannot be negative';
            }

            // Handle image upload
            $imagePath = null;
            if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                try {
                    $imagePath = ImageUploader::processUpload($_FILES['image']);
                } catch (\RuntimeException $e) {
                    $errors[] = 'Image upload failed: ' . $e->getMessage();
                }
            }

            if (empty($errors)) {
                $productId = $this->productModel->create([
                    'name' => $name,
                    'category' => $category,
                    'description' => $description,
                    'price' => $price,
                    'image_path' => $imagePath,
                ]);

                if ($productId) {
                    $this->productModel->createInventory($productId, $quantity, $reorderLevel);

                    $_SESSION['flash_message'] = 'Product created successfully';
                    $_SESSION['flash_type'] = 'success';
                    $this->redirect('/products');
                    return;
                }

                $errors[] = 'Failed to create product';
                // Clean up uploaded image if product creation failed
                if ($imagePath) {
                    ImageUploader::deleteImage($imagePath);
                }
            }

            $_SESSION['flash_message'] = \implode(', ', $errors);
            $_SESSION['flash_type'] = 'danger';
        }

        $this->render('products/create', [
            'categories' => ProductModel::CATEGORIES,
            'csrf_token' => $this->csrf_token(),
        ], 'main');
    }

    /**
     * Show edit product form (GET) or process update (POST)
     * POST /products/edit/{id}
     * Access: manager, owner
     */
    public function edit(?int $id = null): void
    {
        $this->requireRole(['manager', 'owner']);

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

            $name = trim($_POST['name'] ?? '');
            $category = $_POST['category'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $reorderLevel = (int)($_POST['reorder_level'] ?? $product['reorder_level'] ?? 10);
            $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';

            $errors = [];
            if (empty($name)) {
                $errors[] = 'Product name is required';
            }
            if (empty($category)) {
                $errors[] = 'Category is required';
            }
            if (!\in_array($category, ProductModel::CATEGORIES, true)) {
                $errors[] = 'Invalid category';
            }
            if ($price <= 0) {
                $errors[] = 'Price must be greater than zero';
            }
            if ($reorderLevel < 0) {
                $errors[] = 'Reorder level cannot be negative';
            }

            // Handle image upload or removal
            $imagePath = $product['image_path'] ?? null;
            if ($removeImage && $imagePath) {
                ImageUploader::deleteImage($imagePath);
                $imagePath = null;
            } elseif (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                try {
                    $imagePath = ImageUploader::processUpload($_FILES['image'], $imagePath);
                } catch (\RuntimeException $e) {
                    $errors[] = 'Image upload failed: ' . $e->getMessage();
                }
            }

            if (empty($errors)) {
                $this->productModel->update($id, [
                    'name' => $name,
                    'category' => $category,
                    'description' => $description,
                    'price' => $price,
                    'image_path' => $imagePath,
                ]);

                $this->productModel->updateReorderLevel($id, $reorderLevel);

                $_SESSION['flash_message'] = 'Product updated successfully';
                $_SESSION['flash_type'] = 'success';
                $this->redirect('/products');
                return;
            }

            $_SESSION['flash_message'] = \implode(', ', $errors);
            $_SESSION['flash_type'] = 'danger';
        }

        $this->render('products/edit', [
            'product' => $product,
            'categories' => ProductModel::CATEGORIES,
            'csrf_token' => $this->csrf_token(),
        ], 'main');
    }

    /**
     * Delete (soft-delete) a product
     * POST /products/delete/{id}
     * Access: owner
     */
    public function delete(?int $id = null): void
    {
        $this->requireRole(['owner']);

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

        // Delete product image if it exists
        if (!empty($product['image_path'])) {
            ImageUploader::deleteImage($product['image_path']);
        }

        $this->productModel->delete($id);

        $_SESSION['flash_message'] = 'Product deleted successfully';
        $_SESSION['flash_type'] = 'success';
        $this->redirect('/products');
    }
}
