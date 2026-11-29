<?php
/**
 * Inventory Adjust Stock View
 * Form for adjusting product quantities
 */
?>

<div class="adjust-container">

    <!-- Page Header -->
    <div class="adjust-header">
        <a href="<?= htmlspecialchars(url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="back-link">← Back to Inventory</a>
        <h1 class="adjust-title">📦 Adjust Stock</h1>
    </div>

    <!-- Product Info Card -->
    <div class="product-info-card">
        <div class="product-info-header">
            <h2><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="product-category">
                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $product['category'])), ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <div class="product-info-grid">
            <div class="info-item">
                <div class="info-label">Current Stock</div>
                <div class="info-value"><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?> units</div>
            </div>
            <div class="info-item">
                <div class="info-label">Reorder Level</div>
                <div class="info-value"><?= htmlspecialchars((string)$product['reorder_level'], ENT_QUOTES, 'UTF-8') ?> units</div>
            </div>
            <div class="info-item">
                <div class="info-label">Unit Price</div>
                <div class="info-value">₱<?= htmlspecialchars(number_format($product['price'], 2), ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Stock Value</div>
                <div class="info-value">₱<?= htmlspecialchars(number_format($product['stock'] * $product['price'], 2), ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>

        <?php if ($product['stock'] <= $product['reorder_level']): ?>
            <div class="alert alert-warning">
                ⚠️ This product is below reorder level. Consider restocking.
            </div>
        <?php endif; ?>

        <?php if ($product['stock'] === 0): ?>
            <div class="alert alert-danger">
                🚫 This product is out of stock. Restock immediately.
            </div>
        <?php endif; ?>
    </div>

    <!-- Adjustment Form -->
    <div class="adjust-form-card">
        <h3 class="form-title">Adjust Stock Quantity</h3>

        <form method="POST" action="<?= htmlspecialchars(url('/inventory/adjust/' . $product['id']), ENT_QUOTES, 'UTF-8') ?>" class="adjust-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <!-- Action: Add or Remove -->
            <div class="form-group">
                <label for="action" class="form-label">Action:</label>
                <div class="action-buttons">
                    <input type="radio" id="action-add" name="action" value="add" checked>
                    <label for="action-add" class="action-label">➕ Add Stock</label>

                    <input type="radio" id="action-remove" name="action" value="remove">
                    <label for="action-remove" class="action-label">➖ Remove Stock</label>
                </div>
            </div>

            <!-- Quantity -->
            <div class="form-group">
                <label for="quantity" class="form-label">Quantity:</label>
                <input type="number" id="quantity" name="quantity" class="form-control" 
                    min="1" max="9999" placeholder="Enter quantity" required>
                <small class="form-hint">Enter the number of units to add or remove</small>
            </div>

            <!-- Reason (required) -->
            <div class="form-group">
                <label for="reason" class="form-label">Reason for Adjustment:</label>
                <select id="reason" name="reason" class="form-control" required>
                    <option value="">Select a reason...</option>
                    <option value="Received stock from supplier">Received stock from supplier</option>
                    <option value="Physical count discrepancy">Physical count discrepancy</option>
                    <option value="Damaged/defective items">Damaged/defective items</option>
                    <option value="Loss/theft">Loss/theft</option>
                    <option value="Return from customer">Return from customer</option>
                    <option value="Inventory correction">Inventory correction</option>
                    <option value="Other (see notes)">Other (see notes)</option>
                </select>
            </div>

            <!-- Notes -->
            <div class="form-group">
                <label for="notes" class="form-label">Additional Notes:</label>
                <textarea id="notes" name="notes" class="form-control" rows="4" 
                    placeholder="Enter any additional details..."></textarea>
                <small class="form-hint">Optional: Provide more context for this adjustment</small>
            </div>

            <!-- Preview -->
            <div class="adjustment-preview">
                <div class="preview-label">Stock After Adjustment:</div>
                <div class="preview-value" id="preview-stock">
                    <?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>

            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php if (is_array($errors)): ?>
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <?= htmlspecialchars($errors, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Form Buttons -->
            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">✓ Confirm Adjustment</button>
                <a href="<?= htmlspecialchars(url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</div>

<script>
    // Update preview when quantity or action changes
    const currentStock = <?= (int)$product['stock'] ?>;
    const quantityInput = document.getElementById('quantity');
    const actionAdd = document.getElementById('action-add');
    const actionRemove = document.getElementById('action-remove');
    const previewStock = document.getElementById('preview-stock');

    function updatePreview() {
        const quantity = parseInt(quantityInput.value) || 0;
        const isAdd = actionAdd.checked;
        const newStock = isAdd ? currentStock + quantity : currentStock - quantity;
        previewStock.textContent = Math.max(0, newStock);
    }

    quantityInput.addEventListener('input', updatePreview);
    actionAdd.addEventListener('change', updatePreview);
    actionRemove.addEventListener('change', updatePreview);
</script>

<style>
    .adjust-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .back-link {
        color: #FFD700;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        display: inline-block;
        transition: all 0.3s;
    }

    .back-link:hover {
        transform: translateX(-4px);
    }

    .adjust-header {
        margin-bottom: 40px;
    }

    .adjust-title {
        font-size: 32px;
        font-weight: 900;
        color: #FFD700;
        margin: 12px 0 0 0;
    }

    .product-info-card {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        border: 2px solid #333;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .product-info-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #333;
    }

    .product-info-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
    }

    .product-category {
        background: #FFD700;
        color: #000;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .product-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .info-item {
        background: rgba(255, 215, 0, 0.05);
        padding: 16px;
        border-radius: 8px;
        border: 1px solid rgba(255, 215, 0, 0.2);
    }

    .info-label {
        font-size: 11px;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .info-value {
        font-size: 20px;
        font-weight: 700;
        color: #FFD700;
    }

    .alert {
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid;
    }

    .alert-warning {
        background: rgba(255, 165, 0, 0.1);
        color: #FFA500;
        border-color: #FFA500;
    }

    .alert-danger {
        background: rgba(255, 68, 68, 0.1);
        color: #FF4444;
        border-color: #FF4444;
    }

    .adjust-form-card {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        border: 2px solid #333;
        border-radius: 12px;
        padding: 24px;
    }

    .form-title {
        font-size: 20px;
        font-weight: 700;
        color: #FFD700;
        margin: 0 0 20px 0;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #fff;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        background: #000;
        border: 1px solid #333;
        color: #fff;
        padding: 12px;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
    }

    .form-control:focus {
        border-color: #FFD700;
        outline: none;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
    }

    .form-hint {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #888;
    }

    .action-buttons {
        display: flex;
        gap: 24px;
    }

    .action-buttons input[type="radio"] {
        margin-right: 8px;
        cursor: pointer;
    }

    .action-label {
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid #333;
        border-radius: 6px;
        transition: all 0.3s;
    }

    .action-buttons input[type="radio"]:checked + .action-label {
        background: rgba(255, 215, 0, 0.2);
        border-color: #FFD700;
    }

    .adjustment-preview {
        background: rgba(255, 215, 0, 0.05);
        border: 2px solid #FFD700;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .preview-label {
        font-size: 14px;
        font-weight: 600;
        color: #fff;
    }

    .preview-value {
        font-size: 32px;
        font-weight: 900;
        color: #FFD700;
    }

    .form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        flex: 1;
        text-align: center;
    }

    .btn-primary {
        background: #FFD700;
        color: #000;
    }

    .btn-primary:hover {
        background: #FFC700;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
    }

    .btn-secondary {
        background: #333;
        color: #fff;
        border: 1px solid #555;
    }

    .btn-secondary:hover {
        background: #444;
        border-color: #666;
    }

    textarea {
        resize: vertical;
    }
</style>
