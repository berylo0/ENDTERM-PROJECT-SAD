<!-- Inventory Management Page -->
<div class="inventory-container">
    <!-- Header Section -->
    <div class="inventory-header">
        <div class="header-left">
            <h1>Inventory Management</h1>
            <p class="subtitle">Manage your products and stock levels</p>
        </div>
        <div class="header-right">
            <button class="btn btn-primary" onclick="openAddProductModal()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Add Product
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Category Filter Section -->
    <div class="category-filter">
        <div class="category-tabs">
            <a href="<?= BASE_URL ?>/inventory?category=all" 
               class="category-tab <?= $selectedCategory === 'all' ? 'active' : '' ?>">
                All Products
            </a>
            <?php foreach ($categories as $category): ?>
                <a href="<?= BASE_URL ?>/inventory?category=<?= $category ?>" 
                   class="category-tab <?= $selectedCategory === $category ? 'active' : '' ?>">
                    <?= htmlspecialchars(\App\Models\ProductModel::formatCategory($category)) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="products-grid">
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                <h3>No products found</h3>
                <p>Start by adding your first product to the inventory</p>
                <button class="btn btn-primary" onclick="openAddProductModal()">Add Product</button>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card <?= $product['stock'] <= $product['reorder_level'] ? 'low-stock' : '' ?>">
                    <div class="product-header">
                        <div class="product-category">
                            <?= htmlspecialchars(\App\Models\ProductModel::formatCategory($product['category'])) ?>
                        </div>
                        <?php if ($product['stock'] <= $product['reorder_level']): ?>
                            <span class="badge badge-warning">Low Stock</span>
                        <?php elseif ($product['stock'] == 0): ?>
                            <span class="badge badge-danger">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-body">
                        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                        
                        <?php if (!empty($product['description'])): ?>
                            <p class="product-description">
                                <?= htmlspecialchars($product['description']) ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="product-price">
                            ₱<?= number_format($product['price'], 2) ?>
                        </div>
                        
                        <div class="product-stock">
                            <div class="stock-info">
                                <span class="stock-label">Stock:</span>
                                <span class="stock-value <?= $product['stock'] == 0 ? 'text-danger' : '' ?>">
                                    <?= $product['stock'] ?> units
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-footer">
                        <?php if ($_SESSION['role'] === 'manager' || $_SESSION['role'] === 'owner'): ?>
                            <button class="btn btn-sm btn-secondary" 
                                    onclick="openUpdateStockModal(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>', <?= $product['stock'] ?>)">
                                Update Stock
                            </button>
                        <?php endif; ?>
                        
                        <?php if ($_SESSION['role'] === 'owner'): ?>
                            <button class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>')">
                                Delete
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Product</h2>
            <button class="modal-close" onclick="closeAddProductModal()">&times;</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/inventory/add" class="modal-body">
            <input type="hidden" name="csrf_token" value="<?= $this->csrf_token() ?>">
            
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category ?>">
                            <?= htmlspecialchars(\App\Models\ProductModel::formatCategory($category)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price (₱) *</label>
                <input type="number" id="price" name="price" class="form-control" 
                       step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Initial Stock *</label>
                <input type="number" id="stock" name="stock" class="form-control" 
                       min="0" value="0" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" 
                          rows="3"></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddProductModal()">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    Add Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Update Stock Modal -->
<div id="updateStockModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Update Stock</h2>
            <button class="modal-close" onclick="closeUpdateStockModal()">&times;</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/inventory/updateStock" class="modal-body">
            <input type="hidden" name="csrf_token" value="<?= $this->csrf_token() ?>">
            <input type="hidden" id="update_product_id" name="product_id">
            
            <div class="form-group">
                <label id="update_product_name" class="product-name-label"></label>
            </div>
            
            <div class="form-group">
                <label>Current Stock: <span id="current_stock" class="stock-value"></span> units</label>
            </div>
            
            <div class="form-group">
                <label for="quantity">New Stock Quantity *</label>
                <input type="number" id="quantity" name="quantity" class="form-control" 
                       min="0" required>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeUpdateStockModal()">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    Update Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Form -->
<form id="deleteForm" method="POST" action="<?= BASE_URL ?>/inventory/delete" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= $this->csrf_token() ?>">
    <input type="hidden" id="delete_product_id" name="product_id">
</form>

<script src="<?= BASE_URL ?>/js/inventory.js"></script>
