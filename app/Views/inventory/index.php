<?php
/**
 * Inventory Index View - Redesigned
 * Shows inventory management dashboard with stats, table, and filters
 * Uses shared components: buttons, badges, stat cards
 */
?>

<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/components/stat-cards.css'), ENT_QUOTES) ?>">

<div class="inventory-wrapper">

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert-box alert-<?= htmlspecialchars($_SESSION['flash_type'] ?? 'info', ENT_QUOTES) ?>">
            <?= htmlspecialchars($_SESSION['flash_message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-header-title">Inventory</h1>
            <p class="page-header-description">Monitor stock levels and adjust quantities.</p>
        </div>
        <div class="page-header-right">
            <a href="<?= htmlspecialchars(url('/products/create'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">Add product</a>
            <a href="<?= htmlspecialchars(url('/inventory/report'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Inventory report</a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <!-- Total Products -->
        <div class="stat-card">
            <div class="stat-icon">
                <?php echo icon('package', 20); ?>
            </div>
            <div class="stat-label">Total products</div>
            <div class="stat-value"><?= htmlspecialchars((string)$stats['totalProducts'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <!-- Units in Stock -->
        <div class="stat-card">
            <div class="stat-icon">
                <?php echo icon('layers', 20); ?>
            </div>
            <div class="stat-label">Units in stock</div>
            <div class="stat-value"><?= htmlspecialchars((string)$stats['totalUnits'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <!-- Low Stock -->
        <div class="stat-card low-stock">
            <div class="stat-icon">
                <?php echo icon('alert-triangle', 20); ?>
            </div>
            <div class="stat-label">Low stock</div>
            <div class="stat-value"><?= htmlspecialchars((string)$stats['lowStockCount'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <!-- Out of Stock -->
        <div class="stat-card out-of-stock">
            <div class="stat-icon">
                <?php echo icon('x', 20); ?>
            </div>
            <div class="stat-label">Out of stock</div>
            <div class="stat-value"><?= htmlspecialchars((string)$stats['outOfStockCount'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <!-- Inventory Value -->
        <div class="stat-card">
            <div class="stat-icon">
                <?php echo icon('dollar-sign', 20); ?>
            </div>
            <div class="stat-label">Inventory value</div>
            <div class="stat-value">₱<?= htmlspecialchars(number_format($stats['totalValue'], 2), ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>

    <!-- Filters Toolbar (ONE ROW) -->
    <div class="toolbar">
        <form method="GET" action="<?= htmlspecialchars(url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="toolbar-form">
            
            <!-- Search with icon, flex:1 -->
            <div class="toolbar-search">
                <span class="search-icon"><?php echo icon('search', 18); ?></span>
                <input type="text" name="search" class="search-input" placeholder="Search products..." 
                    value="<?= htmlspecialchars($filters['search'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <!-- Category Select -->
            <select name="category" class="toolbar-select">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" 
                        <?= $filters['category'] === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $cat)), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Stock Status Select -->
            <select name="status" class="toolbar-select">
                <option value="">All stock levels</option>
                <option value="in_stock" <?= $filters['status'] === 'in_stock' ? 'selected' : '' ?>>In stock</option>
                <option value="low_stock" <?= $filters['status'] === 'low_stock' ? 'selected' : '' ?>>Low stock</option>
                <option value="out_of_stock" <?= $filters['status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of stock</option>
            </select>

            <!-- Sort Select -->
            <select name="sort" class="toolbar-select">
                <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Sort: Name</option>
                <option value="stock" <?= $filters['sort'] === 'stock' ? 'selected' : '' ?>>Sort: Stock</option>
                <option value="price" <?= $filters['sort'] === 'price' ? 'selected' : '' ?>>Sort: Price</option>
            </select>

            <!-- Clear Link -->
            <a href="<?= htmlspecialchars(url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="toolbar-clear">Clear</a>
        </form>
    </div>

    <!-- Inventory Table (Glass Card Container) -->
    <div class="table-container">
        <table class="table">
            <thead class="table-head-sticky">
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Stock</th>
                    <th class="text-right">Reorder level</th>
                    <th>Status</th>
                    <?php if (in_array($userRole, ['manager', 'owner'], true)): ?>
                        <th class="text-center">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="<?= in_array($userRole, ['manager', 'owner'], true) ? '8' : '7' ?>" class="text-center empty-state">
                        <div class="empty-state-content">
                            <?php echo icon('inbox', 48); ?>
                            <p>No products found</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php 
                            $status = '';
                            $statusClass = '';
                            if ((int)$product['stock'] === 0) {
                                $status = 'Out of stock';
                                $statusClass = 'danger';
                            } elseif ((int)$product['stock'] <= (int)$product['reorder_level']) {
                                $status = 'Low stock';
                                $statusClass = 'warning';
                            } else {
                                $status = 'In stock';
                                $statusClass = 'muted';
                            }
                        ?>
                        <tr class="table-row">
                            <!-- Product: Photo + Name + Description -->
                            <td class="product-cell">
                                <div class="product-info">
                                    <?php $imgUrl = function_exists('product_image_url') ? product_image_url($product, true) : null; ?>
                                    <?php if ($imgUrl): ?>
                                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES) ?>" 
                                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
                                             class="product-thumbnail"
                                             width="48" height="48">
                                    <?php else: ?>
                                        <div class="product-thumbnail placeholder">
                                            <?php 
                                            if (function_exists('category_icon')) {
                                                echo icon(category_icon($product['category']), 24);
                                            } else {
                                                echo icon('package', 24);
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="product-text">
                                        <div class="product-name"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <?php if (!empty($product['description'])): ?>
                                            <div class="product-description">
                                                <?= htmlspecialchars(substr($product['description'], 0, 50), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $product['category'])), ENT_QUOTES, 'UTF-8') ?></td>

                            <!-- Price (right-aligned) -->
                            <td class="text-right">₱<?= htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8') ?></td>

                            <!-- Stock (right-aligned, bold) -->
                            <td class="text-right"><strong><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?></strong></td>

                            <!-- Reorder Level (right-aligned) -->
                            <td class="text-right"><?= htmlspecialchars((string)$product['reorder_level'], ENT_QUOTES, 'UTF-8') ?></td>

                            <!-- Status Badge -->
                            <td>
                                <span class="badge badge-<?= htmlspecialchars($statusClass, ENT_QUOTES) ?>">
                                    <?php echo icon('dot', 10); ?>
                                    <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>

                            <?php if (in_array($userRole, ['manager', 'owner'], true)): ?>
                            <!-- Actions (Icon Buttons with Tooltips) -->
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="<?= htmlspecialchars(url('/inventory/adjust/' . $product['id']), ENT_QUOTES, 'UTF-8') ?>" 
                                       class="icon-btn" title="Adjust stock">
                                        <?php echo icon('edit', 18); ?>
                                    </a>
                                    <a href="<?= htmlspecialchars(url('/products/edit/' . $product['id']), ENT_QUOTES, 'UTF-8') ?>" 
                                       class="icon-btn" title="Edit product">
                                        <?php echo icon('pencil', 18); ?>
                                    </a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (!empty($products) && $pagination['total'] > 1): ?>
        <div class="pagination">
            <?php if ($pagination['current'] > 1): ?>
                <a href="<?= htmlspecialchars(url('/inventory?page=' . ($pagination['current'] - 1)), ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                    <?php echo icon('arrow-left', 16); ?> Previous
                </a>
            <?php endif; ?>

            <?php 
            $start = max(1, $pagination['current'] - 2);
            $end = min($pagination['total'], $pagination['current'] + 2);
            
            if ($start > 1): ?>
                <a href="<?= htmlspecialchars(url('/inventory?page=1'), ENT_QUOTES, 'UTF-8') ?>" class="page-link">1</a>
                <?php if ($start > 2): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $start; $i <= $end; $i++): ?>
                <?php if ($i === $pagination['current']): ?>
                    <span class="page-current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars(url('/inventory?page=' . $i), ENT_QUOTES, 'UTF-8') ?>" class="page-link"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($end < $pagination['total']): ?>
                <?php if ($end < $pagination['total'] - 1): ?>
                    <span class="page-dots">...</span>
                <?php endif; ?>
                <a href="<?= htmlspecialchars(url('/inventory?page=' . $pagination['total']), ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                    <?= $pagination['total'] ?>
                </a>
            <?php endif; ?>

            <?php if ($pagination['current'] < $pagination['total']): ?>
                <a href="<?= htmlspecialchars(url('/inventory?page=' . ($pagination['current'] + 1)), ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                    Next <?php echo icon('arrow-right', 16); ?>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<style>
/* Wrapper and Layout */
.inventory-wrapper {
    max-width: 1400px;
    margin: 0 auto;
    padding: 32px 20px;
}

/* Page Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 24px;
    margin-bottom: 32px;
}

.page-header-left {
    flex: 1;
}

.page-header-title {
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    margin: 0 0 8px;
}

.page-header-description {
    font-size: 14px;
    color: #888;
    margin: 0;
}

.page-header-right {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .page-header-right {
        justify-content: flex-start;
    }
}

/* Toolbar */
.toolbar {
    background: var(--grad-surface, linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%));
    border: 1px var(--border-soft, solid #222);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 24px;
}

.toolbar-form {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.toolbar-search {
    flex: 1;
    min-width: 200px;
    position: relative;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 12px;
    color: #666;
    display: flex;
    align-items: center;
    pointer-events: none;
}

.search-input {
    width: 100%;
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid #333;
    border-radius: 8px;
    padding: 8px 12px 8px 36px;
    color: #fff;
    font-size: 14px;
}

.search-input::placeholder {
    color: #666;
}

.search-input:focus {
    outline: none;
    border-color: #FFD700;
    background: rgba(0, 0, 0, 0.5);
}

.toolbar-select {
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid #333;
    border-radius: 8px;
    padding: 8px 12px;
    color: #fff;
    font-size: 14px;
    cursor: pointer;
}

.toolbar-select:focus {
    outline: none;
    border-color: #FFD700;
    background: rgba(0, 0, 0, 0.5);
}

.toolbar-clear {
    color: #888;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 6px;
    transition: all 0.3s;
}

.toolbar-clear:hover {
    color: #FFD700;
    background: rgba(255, 215, 0, 0.1);
}

/* Table Container */
.table-container {
    background: var(--grad-surface, linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%));
    border: 1px var(--border-soft, solid #222);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 24px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.table-head-sticky {
    position: sticky;
    top: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(10px);
    z-index: 10;
}

.table th {
    padding: 16px 12px;
    text-align: left;
    font-weight: 600;
    color: #aaa;
    font-size: 12px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border-bottom: 1px solid #333;
}

.table tbody tr {
    height: 60px;
    border-bottom: 1px solid #333;
    transition: all 0.2s;
}

.table tbody tr:hover {
    background: rgba(255, 215, 0, 0.03);
}

.table td {
    padding: 12px;
    color: #fff;
    vertical-align: middle;
}

.text-right {
    text-align: right;
}

.text-center {
    text-align: center;
}

/* Product Cell */
.product-cell {
    padding: 12px;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.product-thumbnail {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
}

.product-thumbnail.placeholder {
    background: rgba(255, 215, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    flex-shrink: 0;
}

.product-text {
    overflow: hidden;
    flex: 1;
}

.product-name {
    font-weight: 600;
    color: #fff;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-description {
    font-size: 12px;
    color: #888;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Empty State */
.empty-state {
    padding: 60px 20px !important;
    color: #666;
}

.empty-state-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.empty-state-content svg {
    opacity: 0.3;
}

.empty-state-content p {
    margin: 0;
}

/* Badges */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-muted {
    background: rgba(255, 255, 255, 0.1);
    color: #ccc;
}

.badge-warning {
    background: rgba(255, 215, 0, 0.15);
    color: #FFD700;
}

.badge-danger {
    background: rgba(255, 68, 68, 0.15);
    color: #FF4444;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
    text-decoration: none;
    transition: all 0.2s;
    position: relative;
}

.icon-btn:hover {
    background: rgba(255, 215, 0, 0.2);
    transform: scale(1.1);
}

.icon-btn[title]::after {
    content: attr(title);
    position: absolute;
    bottom: -28px;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: #fff;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.2s;
    z-index: 20;
}

.icon-btn:hover[title]::after {
    opacity: 1;
}

/* Pagination */
.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

.page-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 8px 12px;
    background: rgba(255, 215, 0, 0.1);
    border: 1px solid #333;
    border-radius: 6px;
    color: #FFD700;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
}

.page-link:hover {
    background: rgba(255, 215, 0, 0.2);
    border-color: #FFD700;
}

.page-current {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    background: #FFD700;
    color: #000;
    border-radius: 6px;
    font-weight: 600;
    font-size: 13px;
}

.page-dots {
    color: #666;
    padding: 0 4px;
}

/* Alerts */
.alert-box {
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    border-left: 4px solid;
    font-size: 14px;
}

.alert-info {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border-color: #3b82f6;
}

.alert-success {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
    border-color: #22c55e;
}

.alert-danger {
    background: rgba(255, 68, 68, 0.1);
    color: #FF4444;
    border-color: #FF4444;
}

@media (max-width: 1024px) {
    .table {
        font-size: 13px;
    }
    
    .table th,
    .table td {
        padding: 10px 8px;
    }
    
    .table tbody tr {
        height: 55px;
    }
    
    .product-thumbnail {
        width: 40px;
        height: 40px;
    }
}

@media (max-width: 768px) {
    .inventory-wrapper {
        padding: 16px;
    }
    
    .table {
        font-size: 12px;
    }
    
    .table th,
    .table td {
        padding: 8px;
    }
    
    .product-cell {
        padding: 8px;
    }
    
    .product-info {
        gap: 8px;
    }
    
    .product-thumbnail {
        width: 36px;
        height: 36px;
    }
    
    .toolbar-form {
        flex-direction: column;
    }
    
    .toolbar-search {
        width: 100%;
    }
    
    .toolbar-select {
        width: 100%;
    }
}
</style>

