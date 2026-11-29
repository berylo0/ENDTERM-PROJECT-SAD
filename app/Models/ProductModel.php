<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * ProductModel - Handles all product and inventory database operations
 */
class ProductModel
{
    private PDO $db;

    public const CATEGORIES = [
        'engine_oil',
        'engine_coolant',
        'gear_oil',
        'accessories',
        'tires',
        'rims',
        'chains',
        'sprockets',
        'maintenance'
    ];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all products with their inventory data
     */
    public function getAllWithInventory(): array
    {
        $stmt = $this->db->query("
            SELECT 
                p.id,
                p.name,
                p.category,
                p.description,
                p.price,
                p.image_path,
                p.is_active,
                COALESCE(i.quantity_on_hand, 0) as stock,
                COALESCE(i.reorder_level, 10) as reorder_level
            FROM products p
            LEFT JOIN inventory i ON p.id = i.product_id
            WHERE p.is_active = 1
            ORDER BY p.category, p.name
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a single product with inventory
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT 
                p.id,
                p.name,
                p.category,
                p.description,
                p.price,
                p.image_path,
                p.is_active,
                COALESCE(i.quantity_on_hand, 0) as stock,
                COALESCE(i.reorder_level, 10) as reorder_level
            FROM products p
            LEFT JOIN inventory i ON p.id = i.product_id
            WHERE p.id = ? AND p.is_active = 1
        ");

        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Create a new product
     */
    public function create(array $data): int|false
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, category, description, image_path, price, is_active)
            VALUES (?, ?, ?, ?, ?, 1)
        ");

        $success = $stmt->execute([
            $data['name'],
            $data['category'],
            $data['description'] ?? '',
            $data['image_path'] ?? null,
            $data['price']
        ]);

        return $success ? (int)$this->db->lastInsertId() : false;
    }

    /**
     * Update an existing product
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products 
            SET name = ?, category = ?, description = ?, image_path = ?, price = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['name'],
            $data['category'],
            $data['description'] ?? '',
            $data['image_path'] ?? null,
            $data['price'],
            $id
        ]);
    }

    /**
     * Create inventory record for a product
     */
    public function createInventory(int $productId, int $quantity, int $reorderLevel = 10): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO inventory (product_id, quantity_on_hand, reorder_level)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity_on_hand = quantity_on_hand + ?
        ");

        return $stmt->execute([$productId, $quantity, $reorderLevel, $quantity]);
    }

    /**
     * Update product stock quantity
     */
    public function updateStock(int $productId, int $quantity): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO inventory (product_id, quantity_on_hand, reorder_level)
            VALUES (?, ?, 10)
            ON DUPLICATE KEY UPDATE quantity_on_hand = ?
        ");

        return $stmt->execute([$productId, $quantity, $quantity]);
    }

    /**
     * Update reorder level for a product
     */
    public function updateReorderLevel(int $productId, int $reorderLevel): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO inventory (product_id, quantity_on_hand, reorder_level)
            VALUES (?, 0, ?)
            ON DUPLICATE KEY UPDATE reorder_level = ?
        ");

        return $stmt->execute([$productId, $reorderLevel, $reorderLevel]);
    }

    /**
     * Soft delete a product
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE products SET is_active = 0 WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    /**
     * Get products by category
     */
    public function getByCategory(string $category): array
    {
        $stmt = $this->db->prepare("
            SELECT 
                p.id,
                p.name,
                p.category,
                p.description,
                p.price,
                p.image_path,
                p.is_active,
                COALESCE(i.quantity_on_hand, 0) as stock,
                COALESCE(i.reorder_level, 10) as reorder_level
            FROM products p
            LEFT JOIN inventory i ON p.id = i.product_id
            WHERE p.category = ? AND p.is_active = 1
            ORDER BY p.name
        ");

        $stmt->execute([$category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Format category name for display
     */
    public static function formatCategory(string $category): string
    {
        return ucwords(str_replace('_', ' ', $category));
    }
}
