<?php
/**
 * Inventory Report View
 * Comprehensive inventory analysis and printing support
 */
?>

<div class="report-container">

    <!-- Print Button -->
    <div class="print-controls">
        <button onclick="window.print()" class="btn btn-print">🖨️ Print Report</button>
        <a href="<?= htmlspecialchars(url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">← Back to Inventory</a>
    </div>

    <!-- Report Header -->
    <div class="report-header">
        <h1 class="report-title">📄 Inventory Report</h1>
        <div class="report-date">Generated on <?= htmlspecialchars(date('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') ?></div>
    </div>

    <!-- Summary Stats -->
    <div class="report-summary">
        <h2 class="section-title">Summary</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?= htmlspecialchars((string)$stats['totalProducts'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Stock Units</div>
                <div class="stat-value"><?= htmlspecialchars((string)$stats['totalUnits'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Total Inventory Value</div>
                <div class="stat-value">₱<?= htmlspecialchars(number_format($stats['totalValue'], 2), ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Low Stock Items</div>
                <div class="stat-value warning"><?= htmlspecialchars((string)$stats['lowStockCount'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Out of Stock</div>
                <div class="stat-value danger"><?= htmlspecialchars((string)$stats['outOfStockCount'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>

    <!-- Out of Stock Alert -->
    <?php if (!empty($outOfStockItems)): ?>
        <div class="report-section">
            <h2 class="section-title">🚫 Out of Stock Items (<?= count($outOfStockItems) ?>)</h2>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Unit Price</th>
                        <th>Stock Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($outOfStockItems as $product): ?>
                        <tr class="out-of-stock-row">
                            <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $product['category'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>₱<?= htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>₱0.00</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Low Stock Alert -->
    <?php if (!empty($lowStockItems)): ?>
        <div class="report-section">
            <h2 class="section-title">⚠️ Low Stock Items (<?= count($lowStockItems) ?>)</h2>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Reorder Level</th>
                        <th>Unit Price</th>
                        <th>Stock Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockItems as $product): ?>
                        <tr class="low-stock-row">
                            <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $product['category'])), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><strong><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars((string)$product['reorder_level'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>₱<?= htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>₱<?= htmlspecialchars(number_format($product['stock'] * $product['price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Full Inventory Breakdown by Category -->
    <div class="report-section">
        <h2 class="section-title">📊 Full Inventory by Category</h2>

        <?php 
            $groupedByCategory = [];
            foreach ($allProducts as $product) {
                if (!isset($groupedByCategory[$product['category']])) {
                    $groupedByCategory[$product['category']] = [];
                }
                $groupedByCategory[$product['category']][] = $product;
            }
        ?>

        <?php foreach ($groupedByCategory as $category => $products): ?>
            <div class="category-section">
                <h3 class="category-title">
                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $category)), ENT_QUOTES, 'UTF-8') ?>
                    <span class="category-count">(<?= count($products) ?> items)</span>
                </h3>

                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Stock</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $categoryTotal = 0;
                            foreach ($products as $product): 
                                $value = $product['stock'] * $product['price'];
                                $categoryTotal += $value;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>₱<?= htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>₱<?= htmlspecialchars(number_format($value, 2), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($product['stock'] === 0): ?>
                                        <span class="status-badge danger">Out of Stock</span>
                                    <?php elseif ($product['stock'] <= $product['reorder_level']): ?>
                                        <span class="status-badge warning">Low Stock</span>
                                    <?php else: ?>
                                        <span class="status-badge success">In Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="category-total">
                            <td colspan="3"><strong>Category Total</strong></td>
                            <td><strong>₱<?= htmlspecialchars(number_format($categoryTotal, 2), ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Footer -->
    <div class="report-footer">
        <p>This is an automatically generated inventory report. For official records, retain a printed copy.</p>
    </div>

</div>

<style>
    @media screen {
        .print-controls {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-print {
            background: #FFD700;
            color: #000;
        }

        .btn-print:hover {
            background: #FFC700;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #333;
            color: #fff;
            border: 1px solid #555;
        }

        .btn-secondary:hover {
            background: #444;
        }
    }

    .report-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        background: #000;
        color: #fff;
    }

    .report-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #FFD700;
    }

    .report-title {
        font-size: 32px;
        font-weight: 900;
        color: #FFD700;
        margin: 0;
    }

    .report-date {
        color: #888;
        font-size: 14px;
        margin-top: 8px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #FFD700;
        margin: 24px 0 16px 0;
        padding-bottom: 12px;
        border-bottom: 1px solid #333;
    }

    .category-title {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        margin: 20px 0 12px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-count {
        font-size: 12px;
        color: #888;
        font-weight: 400;
    }

    .report-summary {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        border: 2px solid #333;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
    }

    .stat-item {
        background: rgba(255, 215, 0, 0.05);
        padding: 16px;
        border-radius: 8px;
        border: 1px solid rgba(255, 215, 0, 0.2);
        text-align: center;
    }

    .stat-label {
        font-size: 11px;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 900;
        color: #FFD700;
    }

    .stat-value.warning {
        color: #FFA500;
    }

    .stat-value.danger {
        color: #FF4444;
    }

    .report-section {
        margin-bottom: 32px;
    }

    .category-section {
        margin-bottom: 24px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        border: 2px solid #333;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .report-table thead {
        background: #000;
        border-bottom: 2px solid #FFD700;
    }

    .report-table th {
        padding: 12px 16px;
        text-align: left;
        font-weight: 700;
        color: #FFD700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
    }

    .report-table tbody tr {
        border-bottom: 1px solid #333;
    }

    .report-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.05);
    }

    .report-table td {
        padding: 12px 16px;
        color: #fff;
    }

    .out-of-stock-row {
        background: rgba(255, 68, 68, 0.1) !important;
    }

    .low-stock-row {
        background: rgba(255, 165, 0, 0.1) !important;
    }

    .category-total {
        background: rgba(255, 215, 0, 0.1) !important;
        font-weight: 700;
        border-top: 2px solid #FFD700;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.success {
        background: #22c55e;
        color: #000;
    }

    .status-badge.warning {
        background: #FFA500;
        color: #000;
    }

    .status-badge.danger {
        background: #FF4444;
        color: #fff;
    }

    .report-footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #333;
        color: #888;
        font-size: 12px;
    }

    @media print {
        * {
            background: white !important;
            color: black !important;
        }

        .print-controls,
        .btn,
        .report-container {
            display: block;
            width: 100%;
        }

        .print-controls {
            display: none;
        }

        .report-container {
            padding: 20px;
        }

        .report-title {
            color: black !important;
        }

        .section-title,
        .category-title {
            color: black !important;
            border-color: #ccc !important;
        }

        .report-summary {
            border: 1px solid #ccc !important;
            background: white !important;
        }

        .stat-item {
            border: 1px solid #ccc !important;
            background: white !important;
        }

        .stat-value {
            color: black !important;
        }

        .stat-value.warning {
            color: #cc6600 !important;
        }

        .stat-value.danger {
            color: #cc0000 !important;
        }

        .report-table {
            border: 1px solid #ccc !important;
            background: white !important;
        }

        .report-table thead {
            background: #f5f5f5 !important;
            border-bottom: 2px solid #333 !important;
        }

        .report-table th {
            color: black !important;
            border-bottom: 1px solid #333 !important;
        }

        .report-table td {
            border-bottom: 1px solid #ccc !important;
            color: black !important;
        }

        .out-of-stock-row {
            background: #ffcccc !important;
        }

        .low-stock-row {
            background: #fff9e6 !important;
        }

        .category-total {
            background: #ffe6b3 !important;
        }

        .status-badge {
            border: 1px solid #333 !important;
            background: white !important;
            color: black !important;
        }

        .report-footer {
            color: #666 !important;
            border-top: 1px solid #ccc !important;
        }
    }
</style>
