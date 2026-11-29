<?php
// Get query parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? 'all';
$categories = $categories ?? [];

// Status badge helper
$getStatusBadge = function($stock, $reorderLevel) {
    if ((int)$stock === 0) {
        return ['text' => 'Out of stock', 'class' => 'danger'];
    } elseif ((int)$stock <= (int)$reorderLevel) {
        return ['text' => 'Low stock', 'class' => 'warning'];
    } else {
        return ['text' => 'In stock', 'class' => 'muted'];
    }
};

// Group products by category for proper layout
$groupedProducts = [];
foreach ($products as $product) {
    $cat = $product['category'];
    if (!isset($groupedProducts[$cat])) {
        $groupedProducts[$cat] = [];
    }
    $groupedProducts[$cat][] = $product;
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/products.css'), ENT_QUOTES) ?>">

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-header-title">Products</h1>
        <p class="page-header-description">Manage the catalog, prices and categories.</p>
    </div>
    <div class="page-header-right">
        <a href="<?= htmlspecialchars(url('/products/create'), ENT_QUOTES) ?>" class="btn btn-primary">Add product</a>
    </div>
</div>

<!-- Toolbar -->
<div class="products-toolbar">
    <div class="products-search">
        <form method="GET">
            <div class="search-box">
                <?php echo icon('search', 18); ?>
                <input type="text" name="search" placeholder="Search products..." 
                       value="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
            </div>
        </form>
    </div>
    
    <div class="products-filters">
        <a href="<?= htmlspecialchars(url('/products'), ENT_QUOTES) ?>" 
           class="filter-chip <?= $category === 'all' ? 'active' : '' ?>">
            All
        </a>
        <?php foreach ($categories as $cat): ?>
        <a href="<?= htmlspecialchars(url('/products?category=' . urlencode($cat)), ENT_QUOTES) ?>"
           class="filter-chip <?= $category === $cat ? 'active' : '' ?>">
            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $cat)), ENT_QUOTES) ?>
        </a>
        <?php endforeach; ?>
    </div>
    
    <div class="products-count">
        <?= count($products) ?> product<?= count($products) !== 1 ? 's' : '' ?>
    </div>
</div>

<!-- Products by Category -->
<?php if (count($products) > 0): ?>
    <?php foreach ($groupedProducts as $catName => $catProducts): ?>
        <?php if ($category === 'all' || $category === $catName): ?>
        <div class="products-category">
            <h2 class="category-title">
                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $catName)), ENT_QUOTES) ?>
                <span class="count"><?= count($catProducts) ?></span>
            </h2>
            
            <div class="products-grid">
                <?php foreach ($catProducts as $product): 
                    $status = $getStatusBadge($product['stock'], $product['reorder_level']);
                    $imgUrl = product_image_url($product, true);
                ?>
                <div class="product-card">
                    <!-- Product Image -->
                    <div class="product-image-container">
                        <?php if ($imgUrl): ?>
                            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES) ?>" 
                                 alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
                                 width="260" height="195"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="product-placeholder">
                                <?php echo icon(category_icon($product['category']), 48); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Product Info -->
                    <div class="product-info">
                        <h3 class="product-name"><?= htmlspecialchars($product['name'], ENT_QUOTES) ?></h3>
                        
                        <div class="product-price">
                            <?= money($product['price']) ?>
                        </div>
                        
                        <!-- Status Badge -->
                        <div class="product-status">
                            <span class="badge badge-<?= htmlspecialchars($status['class'], ENT_QUOTES) ?>">
                                <?php echo icon('dot', 10); ?>
                                <?= htmlspecialchars($status['text'], ENT_QUOTES) ?>
                            </span>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="product-actions">
                            <a href="<?= htmlspecialchars(url('/products/edit/' . $product['id']), ENT_QUOTES) ?>" 
                               class="btn-sm btn-edit">Edit</a>
                            <a href="<?= htmlspecialchars(url('/inventory/adjust/' . $product['id']), ENT_QUOTES) ?>" 
                               class="btn-sm btn-adjust">Stock</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>

<?php else: ?>
<!-- Empty State -->
<div class="empty-products">
    <?php echo icon('package', 48); ?>
    <div class="empty-products-title">No products found</div>
    <p class="empty-products-text">
        <?php if (!empty($search)): ?>
            No products match your search "<?= htmlspecialchars($search, ENT_QUOTES) ?>"
        <?php else: ?>
            No products in this category yet
        <?php endif; ?>
    </p>
    <a href="<?= htmlspecialchars(url('/products/create'), ENT_QUOTES) ?>" class="btn btn-primary" style="margin-top: 24px;">
        Create first product
    </a>
</div>
<?php endif; ?>
