<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/components/image-upload.css'), ENT_QUOTES) ?>">

<div class="form-container">

    <!-- Page Header -->
    <div class="form-header">
        <a href="<?= htmlspecialchars(url('/products'), ENT_QUOTES, 'UTF-8') ?>" class="back-link">← Back to Products</a>
        <h1 class="form-title">Edit product</h1>
    </div>

    <!-- Edit Product Form -->
    <div class="form-card">
        <form method="POST" action="<?= htmlspecialchars(url('/products/edit/' . $product['id']), ENT_QUOTES, 'UTF-8') ?>" 
              class="product-form" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">

            <!-- LEFT: Image -->
            <div class="form-image-col">
                <?php $imgUrl = product_image_url($product, false); ?>
                <?php if ($imgUrl): ?>
                    <div class="current-image">
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES) ?>" 
                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
                             style="width:100%; border-radius: 8px;">
                    </div>
                <?php endif; ?>

                <div class="image-dropzone" id="imageDropzone">
                    <input type="file" id="imageInput" name="image" accept="image/*" hidden>
                    <label for="imageInput" id="browseBtnLabel"><?= $imgUrl ? 'Replace photo' : 'Choose photo' ?></label>
                    <p><?= $imgUrl ? '' : 'or drag and drop' ?></p>
                    <div id="imagePreview">
                        <img id="previewImage" src="" alt="Preview">
                        <div id="fileInfo"></div>
                        <div class="image-actions">
                            <button id="replaceBtn" type="button">Replace</button>
                            <button id="removeBtn" type="button">Remove</button>
                        </div>
                    </div>
                    <div id="imageError"></div>
                    <input type="hidden" id="removeImage" name="remove_image" value="0">
                </div>
            </div>

            <!-- RIGHT: Form Fields -->
            <div class="form-fields-col">
                <!-- Product Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Product name *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                        placeholder="e.g., Motul 7100 10W40" required 
                        value="<?= htmlspecialchars($_POST['name'] ?? $product['name'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category" class="form-label">Category *</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select a category...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                                <?= (($_POST['category'] ?? $product['category']) === $cat) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $cat)), ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3"
                        placeholder="Enter product description..."><?= htmlspecialchars($_POST['description'] ?? ($product['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <!-- Price -->
                <div class="form-group">
                    <label for="price" class="form-label">Unit price (₱) *</label>
                    <input type="number" id="price" name="price" class="form-control" 
                        placeholder="0.00" step="0.01" min="0" required
                        value="<?= htmlspecialchars($_POST['price'] ?? $product['price'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <!-- Current Stock Info -->
                <div class="stock-info">
                    <div class="info-item">
                        <span class="label">Current stock:</span>
                        <span class="value"><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?> units</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Stock value:</span>
                        <span class="value">₱<?= htmlspecialchars(number_format($product['stock'] * $product['price'], 2), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <!-- Reorder Level -->
                <div class="form-group">
                    <label for="reorder_level" class="form-label">Reorder level</label>
                    <input type="number" id="reorder_level" name="reorder_level" class="form-control" 
                        placeholder="10" min="0" 
                        value="<?= htmlspecialchars($_POST['reorder_level'] ?? ($product['reorder_level'] ?? '10'), ENT_QUOTES, 'UTF-8') ?>">
                    <small class="form-hint">Quantity threshold for low-stock alerts</small>
                </div>

                <div class="info-hint">
                    To adjust stock quantities, use the <a href="<?= htmlspecialchars(url('/inventory/adjust/' . $product['id']), ENT_QUOTES, 'UTF-8') ?>">Adjust Stock</a> page.
                </div>

                <!-- Form Buttons -->
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <a href="<?= htmlspecialchars(url('/products'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

</div>

<style>
    .form-container {
        max-width: 1000px;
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

    .form-header {
        margin-bottom: 32px;
    }

    .form-title {
        font-size: 28px;
        font-weight: 700;
        color: #fff;
        margin: 12px 0 0 0;
    }

    .form-card {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        border: 1px solid #222;
        border-radius: 16px;
        padding: 32px;
    }

    .product-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
        align-items: start;
    }

    .current-image {
        margin-bottom: 20px;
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
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 215, 0, 0.1);
        color: #fff;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: #FFD700;
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
        background: rgba(255, 255, 255, 0.08);
    }

    .form-hint {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #888;
    }

    .stock-info {
        background: rgba(255, 215, 0, 0.05);
        border: 1px solid rgba(255, 215, 0, 0.2);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .label {
        color: #888;
        font-weight: 600;
    }

    .value {
        color: #FFD700;
        font-weight: 700;
    }

    .info-hint {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid #3b82f6;
        color: #3b82f6;
        padding: 12px;
        border-radius: 8px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .info-hint a {
        color: #3b82f6;
        font-weight: 600;
        text-decoration: underline;
    }

    .info-hint a:hover {
        text-decoration: none;
    }

    .form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 32px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        flex: 1;
        text-align: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, #FFD700 0%, #FFC700 100%);
        color: #000;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 215, 0, 0.3);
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
        font-family: inherit;
    }

    @media (max-width: 768px) {
        .product-form {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .form-title {
            font-size: 24px;
        }
    }
</style>

<script src="<?= htmlspecialchars(asset('js/image-upload.js'), ENT_QUOTES) ?>"></script>
