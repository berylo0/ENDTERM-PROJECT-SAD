# Camille Motor Parts Trading - Implementation Guide

## Quick Start

This document guides completing the redesign started in Phase 1-2.

### What's Complete ✓
- **Foundation**: Design tokens (colors, spacing, typography)
- **Icons**: SVG icon helper with 20+ icons
- **Shell**: New header, layout, responsive components
- **Branding**: "Camille Motor Parts Trading" throughout
- **Routes**: /users, /accounting, /pos no longer return 404
- **Error pages**: Clean 403/404 without Bootstrap

### What's Remaining
- Update existing views to use new shell and components
- Rebuild inventory and products pages with new table/toolbar
- Fix remaining Bootstrap dependencies

---

## Phase 3: Update Existing Views

### Step 1: Dashboard (app/Views/home/dashboard.php)

```php
<!-- Replace entire file with: -->
<div>
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-description">Overview of your store operations.</p>
        </div>
    </div>
    
    <!-- Stat cards -->
    <div class="grid grid-cols-2">
        <div class="stat-card">
            <div class="stat-label">Total sales today</div>
            <div class="stat-value highlight">₱<?= htmlspecialchars(number_format($todaySales, 2), ENT_QUOTES) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Products in stock</div>
            <div class="stat-value"><?= htmlspecialchars($productsInStock, ENT_QUOTES) ?></div>
        </div>
    </div>
</div>
```

### Step 2: Inventory (app/Views/inventory/index.php)

**Add to top of file:**
```php
<?php
// Link inventory.css for page-specific styles
?>
```

**Replace header section with:**
```php
<div>
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-title">Inventory</h1>
            <p class="page-description">Monitor stock levels and adjust quantities.</p>
        </div>
        <div class="page-header-right">
            <button class="btn btn-primary" onclick="showAddProductModal()">Add product</button>
            <a href="<?= url('/inventory/report') ?>" class="btn btn-secondary">Inventory report</a>
        </div>
    </div>
    
    <!-- Stat cards (use inventory.css grid) -->
    <div class="stat-cards">
        <div class="stat-card">
            <div class="stat-label">Total products</div>
            <div class="stat-value"><?= $stats['totalProducts'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Units in stock</div>
            <div class="stat-value"><?= number_format($stats['totalUnits']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Low stock</div>
            <div class="stat-value highlight"><?= $stats['lowStockCount'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Out of stock</div>
            <div class="stat-value highlight"><?= $stats['outOfStockCount'] ?></div>
        </div>
    </div>
    
    <!-- Toolbar -->
    <div class="toolbar">
        <div class="search-box">
            <?php echo icon('search', 18); ?>
            <input type="text" id="searchInput" placeholder="Search products..." />
        </div>
        <select id="categoryFilter" class="filter-select">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat, ENT_QUOTES) ?>">
                <?= htmlspecialchars($cat, ENT_QUOTES) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <select id="statusFilter" class="filter-select">
            <option value="">All status</option>
            <option value="in_stock">In stock</option>
            <option value="low_stock">Low stock</option>
            <option value="out_of_stock">Out of stock</option>
        </select>
        <?php if ($filters['search'] || $filters['category'] || $filters['status']): ?>
        <a href="<?= url('/inventory') ?>" class="clear-link">Clear filters</a>
        <?php endif; ?>
    </div>
    
    <!-- Table -->
    <?php if ($products): ?>
    <table class="inventory-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th style="width: 100px;">Price</th>
                <th style="width: 80px;">Stock</th>
                <th style="width: 80px;">Reorder</th>
                <th style="width: 100px;">Status</th>
                <th style="width: 80px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td class="product-name-cell">
                    <?= htmlspecialchars($product['name'], ENT_QUOTES) ?>
                    <div class="product-desc"><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES) ?></div>
                </td>
                <td><?= htmlspecialchars($product['category'] ?? '', ENT_QUOTES) ?></td>
                <td class="numeric">₱<?= number_format($product['price'], 2) ?></td>
                <td class="numeric bold"><?= $product['stock'] ?></td>
                <td class="numeric"><?= $product['reorder_level'] ?></td>
                <td>
                    <?php if ($product['stock'] === 0): ?>
                    <span class="badge badge-out-of-stock">
                        <?php echo icon('dot', 8); ?> Out of stock
                    </span>
                    <?php elseif ($product['stock'] <= $product['reorder_level']): ?>
                    <span class="badge badge-low-stock">
                        <?php echo icon('dot', 8); ?> Low stock
                    </span>
                    <?php else: ?>
                    <span class="badge badge-in-stock">
                        <?php echo icon('dot', 8); ?> In stock
                    </span>
                    <?php endif; ?>
                </td>
                <td class="actions-cell">
                    <button class="action-btn" onclick="adjustStock(<?= $product['id'] ?>)" title="Adjust stock">
                        <?php echo icon('edit', 18); ?>
                    </button>
                    <button class="action-btn" onclick="editProduct(<?= $product['id'] ?>)" title="Edit">
                        <?php echo icon('trash', 18); ?>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <?php if ($pagination['total'] > 1): ?>
    <div class="pagination">
        <?php if ($pagination['current'] > 1): ?>
        <a href="<?= url('/inventory?page=1') ?>">First</a>
        <a href="<?= url('/inventory?page=' . ($pagination['current'] - 1)) ?>">Previous</a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total']; $i++): ?>
        <a href="<?= url('/inventory?page=' . $i) ?>" class="<?= $i === $pagination['current'] ? 'active' : '' ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>
        
        <?php if ($pagination['current'] < $pagination['total']): ?>
        <a href="<?= url('/inventory?page=' . ($pagination['current'] + 1)) ?>">Next</a>
        <a href="<?= url('/inventory?page=' . $pagination['total']) ?>">Last</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Empty state -->
    <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h3 class="empty-title">No products found</h3>
        <p class="empty-description">Try adjusting your filters or add a new product.</p>
        <a href="<?= url('/inventory') ?>" class="btn btn-secondary btn-sm">Clear filters</a>
    </div>
    <?php endif; ?>
</div>

<!-- Link inventory.css in head (edit layouts/main.php) -->
<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/inventory.css'), ENT_QUOTES) ?>">
```

### Step 3: Products (app/Views/products/index.php)

Similar approach - replace grid cards with table, use same badge and toolbar components.

### Step 4: Inventory Report (app/Views/inventory/report.php)

Replace banner with page-header, use same stat-cards grid.

---

## Phase 4: Update Controllers

Each controller needs to pass `$pageTitle` for page titles:

```php
// In each action method:
$this->render('path/to/view', [
    'pageTitle' => 'Page Title',
    // ... other data
], 'main');
```

---

## Phase 5: Import inventory.css in Views

Add to any inventory/products page:
```php
<!-- In the view, before closing </div> -->
<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/inventory.css'), ENT_QUOTES) ?>">
```

Or better: Add to layouts/main.php in the <head>:
```php
<link rel="stylesheet" href="<?= htmlspecialchars(asset('css/pages/inventory.css'), ENT_QUOTES) ?>">
```

---

## Testing Checklist

### Visual Tests
- [ ] Homepage (/) renders with new shell
- [ ] Login page renders correctly
- [ ] Dashboard displays stat cards
- [ ] Inventory shows table with badges
- [ ] Products page shows products
- [ ] User/Accounting/POS pages show coming-soon state
- [ ] Error 404 and 403 pages display

### Responsive Tests (at widths: 1440px, 1024px, 768px, 375px)
- [ ] No horizontal scroll
- [ ] Header stays sticky
- [ ] Hamburger menu appears at <900px
- [ ] Tables scroll horizontally on mobile (or become cards)
- [ ] Stat cards don't overflow
- [ ] Toolbar wraps gracefully

### Functionality Tests
- [ ] All nav links work
- [ ] Search/filters don't break layout
- [ ] Modals open and close
- [ ] Logout works
- [ ] Role-based nav items show correctly

### Quality Gate
- [ ] grep: No emojis in PHP/HTML/CSS
- [ ] grep: No inline styles (`style="`) in PHP
- [ ] grep: No hardcoded #hex colors in PHP files
- [ ] grep: No `<style>` blocks in PHP files

---

## File Reference

### Foundation (Ready to use)
```
public/css/base/tokens.css          ← All colors, spacing, typography
public/css/layout/shell.css         ← Header, layout, components
public/css/pages/errors.css         ← Error page styling
public/css/pages/inventory.css      ← Inventory/products table components
app/Views/partials/icons.php        ← icon() helper function
app/Views/partials/header.php       ← Sticky header component
```

### Views (Need updates)
```
app/Views/layouts/main.php          ← Import all CSS files
app/Views/layouts/landing.php       ← Use new shell (low priority)
app/Views/layouts/auth.php          ← Use new shell (low priority)
app/Views/home/dashboard.php        ← Rebuild with page-header
app/Views/inventory/index.php       ← Rebuild with table
app/Views/products/index.php        ← Rebuild with table
app/Views/inventory/report.php      ← Rebuild with stat-cards
```

### Controllers (Need $pageTitle)
```
app/Controllers/HomeController.php
app/Controllers/InventoryController.php
app/Controllers/ProductController.php
```

---

## Usage Examples

### Icon Usage
```php
<!-- In any view, after including icons.php -->
<?php require __DIR__ . '/partials/icons.php'; ?>

<!-- In HTML -->
<button><?php echo icon('search', 18); ?> Search</button>
<div><?php echo icon('alert', 24); ?> Warning</div>
```

### Color Usage
```css
/* In CSS files, never hardcoded #hex */
.element {
    background-color: var(--black-900);
    color: var(--white-100);
    border: 1px solid var(--black-600);
}

.button {
    background-color: var(--yellow-primary);
}

.button:hover {
    background-color: var(--yellow-hover);
}

.error-text {
    color: var(--red-400);
}
```

### Page Title
```php
<!-- In controller -->
$this->render('path/view', [
    'pageTitle' => 'Inventory Management',
    'data' => $data,
], 'main');

<!-- In layouts/main.php, title becomes: -->
<!-- <title>Inventory Management · Camille Motor Parts Trading</title> -->
```

---

## Common Issues & Solutions

### Issue: Stat cards overflow on mobile
**Solution**: Already fixed with `min-width: 0` and `clamp()` in shell.css

### Issue: Table doesn't fit on mobile
**Solution**: Make table scrollable or convert to cards on <768px

### Issue: Old colors still showing
**Solution**: Check for inline `style=""` attributes or `<style>` blocks in PHP files

### Issue: Emojis still visible
**Solution**: Replace with `icon()` calls or remove entirely

### Issue: Header nav doesn't align right
**Solution**: Check that header.php is included and shell.css is imported

---

## Next Phase (Future)

After completing views redesign:

1. **Print Stylesheet** - Create report-print.css for /inventory/report with:
   - White background, black text
   - No header/nav/buttons
   - Page breaks between categories
   - Thin borders on tables

2. **Modal Components** - Create modals for:
   - Adjust stock
   - Add/edit product
   - Confirm delete

3. **Form Validation** - Add inline validation messages

4. **Advanced Tables** - Add:
   - Column sorting
   - Inline editing
   - Bulk actions

---

## Documentation

For detailed information, see:
- `REDESIGN_SUMMARY.md` - Complete overview of what's done
- `REDESIGN_WORK_IN_PROGRESS.md` - Tracking status of all phases
- `design.md` - Original design specification (if exists)

---

## Support

**Questions about colors?** → Check `tokens.css`
**Need an icon?** → Check `icons.php`
**Component styling?** → Check `shell.css` or page-specific CSS in `public/css/pages/`
**Layout issues?** → Check `layouts/main.php` and responsive breakpoints

---

**Status**: Foundation complete, ready for view implementation
**Estimated time**: 4-6 hours for remaining views
**Complexity**: Medium - mostly copying patterns
