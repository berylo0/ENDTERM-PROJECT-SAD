# Implementation Guide: Product Photos & Header Fix - Part 2

## ✅ COMPLETED

### A) Header Navigation Indicator Fix
- ✅ Modified `app/Views/partials/header.php` to use first-segment prefix matching instead of full path matching
- ✅ Added `aria-current="page"` attribute to active links
- ✅ Created `public/js/header.js` with:
  - Initial placement without animation
  - Hover/focus animation (300ms transition)
  - Debounced resize handling
  - Font ready event handling

**Test URLs to verify:**
- `/dashboard` - Dashboard active
- `/inventory/report` - Inventory active (prefix matching works)
- `/products` - Products active  
- `/products/create` - Products still active (prefix matching)
- `/accounting` - Accounting active (manager/owner only)

### B) Product Image Infrastructure  
- ✅ Created `app/Core/ImageUploader.php` class with:
  - File validation (MIME type via finfo, size, dimensions)
  - Automatic scaling to 900px max (aspect ratio preserved)
  - Thumbnail generation (400px, `thumb_` prefix)
  - Secure random filename generation (bin2hex)
  - GD-based image processing with metadata stripping
  - User-friendly error messages for each upload error code
  
- ✅ Created `database/add_product_image_column.sql` migration
- ✅ Updated `database/schema.sql` to include `image_path` column
- ✅ Updated `app/Models/ProductModel.php`:
  - `getAllWithInventory()` - includes `image_path`
  - `getById()` - includes `image_path`
  - `create()` - accepts and stores `image_path`
  - `update()` - accepts and updates `image_path`
  - `getByCategory()` - includes `image_path`
  - New: `createInventory()` accepts `reorder_level` parameter
  - New: `updateReorderLevel()` method

- ✅ Created `public/uploads/` folder with `.htaccess` and `.gitkeep`
- ✅ Updated `app/Controllers/ProductController.php`:
  - `create()` - processes image upload, handles errors, cleans up on fail
  - `edit()` - processes image upload/replacement/removal
  - `delete()` - cleans up image files
  - Added `reorder_level` field handling

- ✅ Created `public/js/image-upload.js` with:
  - Client-side validation (type, size, extensions)
  - Drag-and-drop support
  - Live preview on file select
  - Replace/Remove actions
  - Error display

- ✅ Added helpers in `app/Core/helpers.php`:
  - `product_image_url($product, $thumb = true)` - returns image URL or null
  - `category_icon($category)` - maps category to icon name

## 🔄 REMAINING: View & CSS Updates

### Views to Update

#### 1. `app/Views/products/create.php` - ADD IMAGE UPLOAD
Replace the form with two-column layout:

```php
<!-- LEFT: Image Dropzone -->
<div class="form-image-col">
    <div class="image-dropzone" id="imageDropzone">
        <input type="file" id="imageInput" name="image" accept="image/*" hidden>
        <label for="imageInput" id="browseBtnLabel">Choose photo</label>
        <p>or drag and drop</p>
        <div id="imagePreview">
            <img id="previewImage" src="" alt="Preview" style="display:none;">
            <div id="fileInfo" style="display:none;"></div>
            <div class="image-actions">
                <button id="replaceBtn" type="button" style="display:none;">Replace</button>
                <button id="removeBtn" type="button" style="display:none;">Remove</button>
            </div>
        </div>
        <input type="hidden" id="removeImage" name="remove_image" value="0">
    </div>
</div>

<!-- RIGHT: Form Fields -->
<div class="form-fields-col">
    <!-- Name, Category, Description, Price, Stock Qty, Reorder Level -->
    <!-- Use form-control glass style (see styling below) -->
</div>
```

**Add reorder_level field:**
```php
<div class="form-group">
    <label for="reorder_level">Reorder level</label>
    <input type="number" id="reorder_level" name="reorder_level" class="form-control"
        placeholder="10" min="0" value="<?= htmlspecialchars($_POST['reorder_level'] ?? '10', ENT_QUOTES) ?>">
    <small>Quantity threshold for low-stock alerts</small>
</div>
```

**Load JS:**
```php
<script src="<?= htmlspecialchars(asset('js/image-upload.js'), ENT_QUOTES) ?>"></script>
```

#### 2. `app/Views/products/edit.php` - ADD IMAGE UPLOAD & DISPLAY CURRENT
Same two-column layout as create.php, but:

```php
<!-- Show current image if exists -->
<?php if (!empty($product['image_path'])): ?>
<img src="<?= htmlspecialchars(product_image_url($product, false), ENT_QUOTES) ?>" 
     alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
     width="300" height="225" style="aspect-ratio: 4/3; object-fit: cover; border-radius: 8px;">
<?php endif; ?>

<!-- Update reorder_level on display -->
<?php $reorderLevel = $product['reorder_level'] ?? 10; ?>
<input type="number" ... value="<?= $reorderLevel ?>">
```

#### 3. `app/Views/products/index.php` - GRID LAYOUT FIX & BADGES
Key changes:

**A) Fix grid layout (sections as separate blocks):**
```php
<?php foreach ($categories as $category): ?>
    <?php $categoryProducts = array_filter($products, fn($p) => $p['category'] === $category); ?>
    <?php if (!empty($categoryProducts)): ?>
    
    <div class="products-category">
        <h2 class="category-title">
            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $category)), ENT_QUOTES) ?>
            <span class="count"><?= count($categoryProducts) ?></span>
        </h2>
        <div class="products-grid">
            <?php foreach ($categoryProducts as $product): ?>
                <!-- Product card here -->
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
<?php endforeach; ?>
```

**B) Product card with image:**
```php
<div class="product-card">
    <!-- Product Image (4:3 aspect) -->
    <div class="product-image-container">
        <?php $imgUrl = product_image_url($product, true); ?>
        <?php if ($imgUrl): ?>
            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES) ?>" 
                 alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>"
                 width="260" height="195" 
                 style="width:100%; height:195px; aspect-ratio:4/3; object-fit:cover;"
                 loading="lazy">
        <?php else: ?>
            <div class="product-placeholder"
                 style="background: linear-gradient(...); display:flex; align-items:center; justify-content:center; width:100%; height:195px;">
                <?php echo icon(category_icon($product['category']), 48); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Product Info -->
    <div class="product-info">
        <h3 class="product-name"><?= htmlspecialchars($product['name'], ENT_QUOTES) ?></h3>
        <p class="product-price"><?= money($product['price']) ?></p>
        
        <!-- Status Badge -->
        <div class="product-status">
            <?php $status = getStatusBadge($product['stock'], $product['reorder_level']); ?>
            <span class="badge badge-<?= htmlspecialchars($status['class'], ENT_QUOTES) ?>">
                <?php echo icon('dot', 10); ?>
                <?= htmlspecialchars($status['text'], ENT_QUOTES) ?>
            </span>
        </div>
        
        <!-- Action Buttons -->
        <div class="product-actions">
            <a href="<?= htmlspecialchars(url('/products/edit/' . $product['id']), ENT_QUOTES) ?>" class="btn-sm btn-edit">Edit</a>
            <a href="<?= htmlspecialchars(url('/inventory/adjust/' . $product['id']), ENT_QUOTES) ?>" class="btn-sm btn-adjust">Stock</a>
        </div>
    </div>
</div>
```

**C) Status badge helper (replace blue/green with correct colors):**
```php
$getStatusBadge = function($stock, $reorderLevel) {
    if ((int)$stock === 0) {
        return ['text' => 'Out of stock', 'class' => 'danger'];
    } elseif ((int)$stock <= (int)$reorderLevel) {
        return ['text' => 'Low stock', 'class' => 'warning'];
    } else {
        return ['text' => 'In stock', 'class' => 'muted'];
    }
};
```

**D) Remove "$" icon and category chips**

### CSS Changes Required

Create/update these files in `public/css/`:

#### 1. `public/css/pages/products.css` - Main Grid
```css
/* Category section layout */
.products-category {
    margin-bottom: 48px;
}

.category-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 24px;
    color: #fff;
    text-transform: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.category-title .count {
    font-size: 12px;
    color: #888;
    font-weight: 400;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
}

/* Product Card */
.product-card {
    background: #0a0a0a;
    border: 1px solid #222;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s;
}

.product-card:hover {
    border-color: #FFD700;
    box-shadow: 0 8px 24px rgba(255, 215, 0, 0.1);
    transform: translateY(-4px);
}

.product-image-container {
    position: relative;
    width: 100%;
    height: 195px;
    background: #000;
    overflow: hidden;
    cursor: pointer;
}

.product-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
    color: #444;
}

.product-info {
    padding: 16px;
}

.product-name {
    font-size: 17px;
    font-weight: 650;
    color: #fff;
    margin-bottom: 8px;
    line-height: 1.3;
}

.product-price {
    font-size: 14px;
    color: #FFD700;
    font-weight: 600;
    margin-bottom: 12px;
}

.product-status {
    margin-bottom: 12px;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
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

.product-actions {
    display: flex;
    gap: 8px;
}

.btn-sm {
    flex: 1;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
}

.btn-edit {
    background: #333;
    color: #fff;
    border: 1px solid #555;
}

.btn-edit:hover {
    background: #444;
    border-color: #666;
}

.btn-adjust {
    background: rgba(255, 215, 0, 0.1);
    color: #FFD700;
    border: 1px solid rgba(255, 215, 0, 0.3);
}

.btn-adjust:hover {
    background: rgba(255, 215, 0, 0.2);
    border-color: #FFD700;
}
```

#### 2. `public/css/components/image-upload.css` - Dropzone & Preview
```css
.image-dropzone {
    border: 2px dashed #333;
    border-radius: 12px;
    padding: 32px;
    text-align: center;
    background: rgba(0, 0, 0, 0.5);
    transition: all 0.3s;
    cursor: pointer;
}

.image-dropzone.dragover {
    border-color: #FFD700;
    background: rgba(255, 215, 0, 0.05);
}

.image-dropzone label {
    display: block;
    margin-bottom: 8px;
    color: #FFD700;
    font-weight: 600;
    cursor: pointer;
}

.image-dropzone p {
    color: #888;
    font-size: 12px;
}

#imagePreview {
    margin-top: 16px;
}

#previewImage {
    max-width: 100%;
    max-height: 300px;
    border-radius: 8px;
    display: none;
}

#fileInfo {
    font-size: 12px;
    color: #888;
    margin-top: 8px;
    display: none;
}

.image-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

#replaceBtn, #removeBtn {
    flex: 1;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    border: none;
    cursor: pointer;
    display: none !important;
}

#replaceBtn {
    background: #333;
    color: #fff;
}

#removeBtn {
    background: rgba(255, 68, 68, 0.1);
    color: #FF4444;
}

.image-error {
    background: rgba(255, 68, 68, 0.1);
    border: 1px solid rgba(255, 68, 68, 0.3);
    color: #FF4444;
    padding: 12px;
    border-radius: 6px;
    margin-top: 12px;
    font-size: 12px;
}

/* Two-column form layout */
.form-image-col,
.form-fields-col {
    flex: 1;
}

.product-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    align-items: start;
}

@media (max-width: 768px) {
    .product-form {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}
```

## 🧪 Testing Checklist

### Upload Tests
- [ ] Add product with no photo → shows placeholder icon
- [ ] Add product with 2MB JPEG → uploads successfully
- [ ] Add product with 10MB file → rejected with size error
- [ ] Add product with `.php` renamed to `.jpg` → rejected with MIME error
- [ ] Add product with `.txt` file → rejected with extension error
- [ ] Upload, then replace photo → old files deleted
- [ ] Upload, then remove photo → photo deleted
- [ ] Add product then delete → photo cleaned up

### Navigation Tests
- [ ] `/dashboard` → Dashboard pill active
- [ ] `/inventory` → Inventory pill active
- [ ] `/inventory/report` → Inventory pill active (prefix match)
- [ ] `/products` → Products pill active
- [ ] `/products/create` → Products pill active
- [ ] `/products/edit/1` → Products pill active
- [ ] Hover nav item → indicator moves without animation
- [ ] Leave nav item → indicator returns to active with 300ms animation
- [ ] Resize window → indicator repositions correctly

### Product Display Tests
- [ ] Category grid shows no gaps (fixed layout)
- [ ] Product image shows 4:3 aspect
- [ ] No photo → shows category icon placeholder
- [ ] Stock status badges: "In stock" (white), "Low stock" (yellow), "Out of stock" (red)
- [ ] No blue or green badges anywhere
- [ ] Product names bold/large (17px/650)
- [ ] Reorder level field visible and functional

## 📋 Database Migration

Run this in MySQL:
```sql
USE endterm_pos;
SOURCE database/add_product_image_column.sql;
```

Or manually:
```sql
ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL AFTER barcode;
CREATE INDEX idx_product_image ON products(image_path);
```

## 🚀 Final Verification

After all updates:
1. Run `php -S localhost:8000` (or use XAMPP Apache)
2. Navigate to `/products/create` and test image upload
3. Create a product with photo, verify thumbnail generated
4. Navigate to `/products` and verify grid layout
5. Test all navigation items
6. Check browser console for JS errors (should be none)
7. Run accessibility check: tab through nav, verify focus states
