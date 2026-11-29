# Verification Checklist - Header Fix & Product Images

## Pre-Flight Checks

### 1. Files Exist
- [ ] `app/Core/ImageUploader.php` exists
- [ ] `public/js/header.js` exists
- [ ] `public/js/image-upload.js` exists
- [ ] `public/uploads/` folder exists with `.htaccess` and `.gitkeep`
- [ ] `database/add_product_image_column.sql` exists

### 2. Database Migration Applied
```bash
mysql -u root endterm_pos < database/add_product_image_column.sql
```
- [ ] Run SQL migration
- [ ] Verify `products.image_path` column exists:
  ```sql
  DESCRIBE products;  -- Should show image_path as VARCHAR(255) NULL
  ```

### 3. Models Updated
In `app/Models/ProductModel.php`:
- [ ] `getAllWithInventory()` includes `p.image_path`
- [ ] `getById()` includes `p.image_path`
- [ ] `create()` accepts `'image_path'`
- [ ] `update()` accepts `'image_path'`
- [ ] `createInventory()` has `$reorderLevel = 10` parameter
- [ ] `updateReorderLevel($productId, $reorderLevel)` method exists

### 4. Controller Updated
In `app/Controllers/ProductController.php`:
- [ ] Imports `use App\Core\ImageUploader;`
- [ ] `create()` handles image upload
- [ ] `edit()` handles image upload/replacement/removal
- [ ] `delete()` cleans up image files

### 5. Helpers Added
In `app/Core/helpers.php`:
- [ ] `product_image_url($product, $thumb = true)` function exists
- [ ] `category_icon($category)` function exists
- [ ] Category icon mapping includes: oils, coolant, chains, brakes, tires, battery, accessories

### 6. Header Navigation Fixed
In `app/Views/partials/header.php`:
- [ ] First segment extraction logic (not full path)
- [ ] `aria-current="page"` attribute on active links
- [ ] Script tag loads `header.js`

---

## Functional Tests

### Test A: Header Navigation Indicator

**Test A1: Dashboard Active**
1. Navigate to `http://localhost/ENDTERM-PROJECT-SAD/public/dashboard`
2. Visual check:
   - [ ] "Dashboard" link has white text
   - [ ] Pill indicator is around "Dashboard"
   - [ ] No animation on page load

**Test A2: Products Active**
1. Navigate to `http://localhost/ENDTERM-PROJECT-SAD/public/products`
2. Visual check:
   - [ ] "Products" link has white text
   - [ ] Pill indicator is around "Products"

**Test A3: Products Sub-route Active**
1. Navigate to `http://localhost/ENDTERM-PROJECT-SAD/public/products/create`
2. Visual check:
   - [ ] "Products" link (not "Dashboard") is active
   - [ ] Pill indicator is around "Products"

**Test A4: Inventory Report Active**
1. Navigate to `http://localhost/ENDTERM-PROJECT-SAD/public/inventory/report`
2. Visual check:
   - [ ] "Inventory" link (not "Dashboard") is active
   - [ ] Pill indicator is around "Inventory"

**Test A5: Hover Animation**
1. On `/products` page
2. Hover over "Dashboard" nav link
3. Visual check:
   - [ ] Pill indicator moves to "Dashboard" with 300ms animation
   - [ ] Dashboard text becomes white
   - [ ] On hover out, pill returns to Products (animated)

**Test A6: Keyboard Navigation**
1. Press Tab to focus nav links
2. Visual check:
   - [ ] Focus ring appears around focused link
   - [ ] Pill indicator follows focus (animated)
   - [ ] On blur, pill returns to active link

---

### Test B: Image Upload - Create Product

**Setup:**
1. Log in as manager or owner
2. Navigate to `/products/create`

**Test B1: No Image (Placeholder)**
1. Fill form:
   - Name: "Test Oil"
   - Category: "Engine Oil"
   - Price: 500.00
   - Quantity: 10
2. DON'T upload image
3. Submit form
4. Navigate to `/products`
5. Visual check:
   - [ ] Product shows placeholder icon (droplet for engine oil)
   - [ ] No image file created on server

**Test B2: Valid JPEG Upload**
1. Create small test image (save as `/tmp/test.jpg`)
2. Navigate to `/products/create`
3. Drag & drop `/tmp/test.jpg` into dropzone
4. Visual check:
   - [ ] Preview appears with image
   - [ ] File name and size shown
   - [ ] "Replace" and "Remove" buttons appear
5. Fill form with product details
6. Submit
7. Navigate to `/products`
8. Visual check:
   - [ ] Product shows uploaded image
   - [ ] Image 4:3 aspect ratio maintained
   - [ ] No distortion/stretching

**Test B3: Large File Rejection**
1. Create large test image (~10MB)
2. Navigate to `/products/create`
3. Try to upload
4. Visual check:
   - [ ] Error message: "exceeds 3MB"
   - [ ] Image not in preview
   - [ ] No form submission

**Test B4: Invalid File Type (PHP)**
1. Create a PHP file (save as `test.php`)
2. Rename to `test.jpg`
3. Navigate to `/products/create`
4. Try to upload
5. Visual check:
   - [ ] Error message about MIME type
   - [ ] No image in preview
   - [ ] No files created on server

**Test B5: Invalid File Type (TXT)**
1. Create a text file (`test.txt`)
2. Navigate to `/products/create`
3. Try to upload
4. Visual check:
   - [ ] Error message about file extension
   - [ ] No image in preview

**Test B6: Image Replace**
1. Create product with image (from B2)
2. Navigate to edit product
3. Click "Replace" button
4. Upload different image
5. Submit
6. Navigate to `/products`
7. Visual check:
   - [ ] New image displayed
   - [ ] Old image file deleted (not in `public/uploads/products/`)
   - [ ] Thumbnail deleted

**Test B7: Image Remove**
1. Create product with image
2. Navigate to edit product
3. Click "Remove" button
4. Visual check:
   - [ ] Preview hidden
   - [ ] File info hidden
   - [ ] Remove/Replace buttons hidden
5. Submit
6. Navigate back to product
7. Visual check:
   - [ ] Placeholder shows again
   - [ ] Image files deleted from server

**Test B8: Product Delete Cleans Up Image**
1. Create product with image
2. As owner, delete product
3. Visual check:
   - [ ] Product removed from list
   - [ ] Image files deleted from server
   - [ ] No orphaned files in `uploads/`

---

### Test C: Product Grid Layout

**Setup:**
1. Have products in multiple categories with and without images
2. Navigate to `/products`

**Test C1: Category Sections**
1. Visual check:
   - [ ] Each category is its own section (not interleaved)
   - [ ] Category title centered above its products
   - [ ] No grid gaps between categories
   - [ ] No empty cells within a category section

**Test C2: Grid Responsive**
1. At full width (1400px+):
   - [ ] 5-6 products per row
2. At tablet (768px):
   - [ ] 2-3 products per row
3. At mobile (375px):
   - [ ] 1 product per row
4. Visual check:
   - [ ] No horizontal scroll
   - [ ] No awkward gaps

**Test C3: Product Card Content**
For each product card:
- [ ] Photo 4:3 aspect (if exists) or placeholder
- [ ] Product name visible, bold
- [ ] Price in gold (₱)
- [ ] Status badge (not blue):
  - [ ] White dot + "In stock" (normal stock)
  - [ ] Yellow dot + "Low stock" (≤ reorder level)
  - [ ] Red dot + "Out of stock" (0 qty)
- [ ] "Edit" button
- [ ] "Stock" button (links to inventory adjust)

**Test C4: Photo Display**
- [ ] 4:3 aspect ratio maintained
- [ ] Hover slightly enlarges/shifts card
- [ ] Lazy loading works (`loading="lazy"`)
- [ ] No distortion
- [ ] Smooth transitions

**Test C5: Status Badge Colors**
Search the page for all badge instances:
- [ ] NO blue badges (#0066cc, #0066ff, etc.)
- [ ] NO green badges (#00cc00, #00ff00, etc.)
- [ ] Only white/gray, yellow (#FFD700), red (#FF4444)

---

## Security Tests

### Test S1: Script Execution Prevention
1. Upload a PHP file (disguised as image)
2. Try to access via browser:
   ```
   http://localhost/ENDTERM-PROJECT-SAD/public/uploads/products/abc123.php
   ```
3. Expected: [ ] 403 Forbidden or file download (not execution)

### Test S2: Random Filenames
1. Upload 5 products with same-named images (e.g., `oil.jpg`)
2. Check server folder: `public/uploads/products/`
3. Expected: [ ] Each has unique random filename (no collisions)

### Test S3: Thumbnail Generation
1. Upload product image
2. Check server folder: `public/uploads/products/`
3. Expected: [ ] Two files created:
   - Full image: `abc123.jpg` (900px max)
   - Thumbnail: `thumb_abc123.jpg` (400px max)

### Test S4: CSRF Protection
1. Create form with invalid CSRF token
2. Submit
3. Expected: [ ] Form rejected with security error

---

## Browser Compatibility Tests

### Test B1: Chrome/Edge
- [ ] All features work
- [ ] No console errors
- [ ] Smooth animations

### Test B2: Firefox
- [ ] All features work
- [ ] No console errors
- [ ] Smooth animations

### Test B3: Safari (if available)
- [ ] Image upload works
- [ ] Transitions smooth

### Test B4: Mobile Browser
- [ ] Touch support for file input ("Choose photo" via camera)
- [ ] Grid responsive
- [ ] No horizontal scroll

---

## Performance Tests

### Test P1: Image Processing Time
1. Upload 5MB image
2. Measure time from submit to response
3. Expected: < 2 seconds (should be instant for small images)

### Test P2: Lazy Loading
1. Navigate to products page
2. Check Network tab
3. Expected: [ ] Images load as you scroll, not all at once

### Test P3: Thumbnail Usage
1. Products index page loads
2. Check Network tab
3. Expected: [ ] Only thumbnails (400px) loaded, not full images

---

## Edge Cases

### Test E1: Product with Long Name
1. Create product with 100+ character name
2. View on product card
3. Expected: [ ] Text doesn't overflow, truncates gracefully

### Test E2: Product with No Stock
1. Create product with 0 quantity
2. View badge
3. Expected: [ ] Red "Out of stock" badge

### Test E3: Multiple Categories Empty
1. If a category has no products, it shouldn't show
2. Navigate to `/products`
3. Expected: [ ] Only categories with products display

### Test E4: Rapid Image Uploads
1. Try to upload images very quickly
2. Expected: [ ] No race conditions, all upload correctly

---

## Accessibility Tests

### Test AC1: Keyboard Navigation
- [ ] Can tab through nav items
- [ ] Can tab through form fields
- [ ] Focus visible on all interactive elements

### Test AC2: Screen Reader (optional)
- [ ] Image alt text present and descriptive
- [ ] Buttons labeled properly
- [ ] Form labels associated with inputs

### Test AC3: Color Contrast
- [ ] All text readable (white on dark, gold on black)
- [ ] Status badges have sufficient contrast

---

## Sign-Off

| Item | Tester | Date | Status |
|------|--------|------|--------|
| Header Navigation | _____ | ____ | ☐ PASS ☐ FAIL |
| Image Upload | _____ | ____ | ☐ PASS ☐ FAIL |
| Product Grid | _____ | ____ | ☐ PASS ☐ FAIL |
| Security | _____ | ____ | ☐ PASS ☐ FAIL |
| Performance | _____ | ____ | ☐ PASS ☐ FAIL |
| Accessibility | _____ | ____ | ☐ PASS ☐ FAIL |

**Overall Status:** ☐ READY FOR PRODUCTION ☐ NEEDS FIXES

**Notes:**
```
_________________________________________________________________

_________________________________________________________________

_________________________________________________________________
```

