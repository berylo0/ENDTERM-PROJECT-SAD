# Inventory Management System

## Overview
The inventory management system allows you to manage motorcycle parts store products with categories, pricing, and stock levels.

## Features

### 1. **Product Categories**
The system supports 9 product categories:
- Engine Oil
- Engine Coolant
- Gear Oil
- Accessories
- Tires
- Rims
- Chains
- Sprockets
- Maintenance

### 2. **Product Display**
- Products are displayed as cards showing:
  - Product name
  - Category badge
  - Price in PHP (₱)
  - Current stock level
  - Description
  - Low stock/Out of stock warnings

### 3. **Category Filtering**
- Click on category tabs to filter products
- "All Products" shows everything
- Each category tab shows only products in that category

### 4. **Add New Products**
- Click the "Add Product" button (upper right)
- Fill in the form:
  - Product Name (required)
  - Category (required)
  - Price in PHP (required)
  - Initial Stock quantity (required)
  - Description (optional)
- Only accessible to Managers and Owners

### 5. **Update Stock**
- Click "Update Stock" button on any product card
- Enter the new stock quantity
- Changes are saved immediately
- Only accessible to Managers and Owners

### 6. **Delete Products**
- Click "Delete" button on product cards
- Confirmation dialog prevents accidents
- Soft delete (product marked inactive, not removed from database)
- Only accessible to Owners

### 7. **Stock Warnings**
- Products with low stock show orange "Low Stock" badge
- Products with zero stock show red "Out of Stock" badge
- Low stock cards have orange border for visibility

## Database Setup

### Step 1: Run the Migration
If you already have an existing database, run this SQL to add the category column:

```sql
-- Run this in your MySQL database
SOURCE database/add_category_column.sql;
```

### Step 2: OR Create Fresh Database
If starting fresh, run the complete schema and seed:

```sql
-- Creates all tables with category support
SOURCE database/schema.sql;

-- Adds sample motorcycle parts products
SOURCE database/seed.sql;
```

## Accessing the Inventory Page

1. **Login Required**
   - Store Personnel: Can view inventory
   - Manager: Can view, add products, and update stock
   - Owner: Full access including delete

2. **URL**
   ```
   http://localhost/ENDTERM-PROJECT-SAD/public/inventory
   ```
   Or simply:
   ```
   /inventory
   ```

## User Roles and Permissions

| Action | Store Personnel | Manager | Owner |
|--------|----------------|---------|-------|
| View Products | ✅ | ✅ | ✅ |
| Filter by Category | ✅ | ✅ | ✅ |
| Add Products | ❌ | ✅ | ✅ |
| Update Stock | ❌ | ✅ | ✅ |
| Delete Products | ❌ | ❌ | ✅ |

## Sample Products Included

The seed file includes 25 sample motorcycle parts products across all categories:

**Engine Oils:**
- Motul 7100 10W40 (₱650.00)
- Shell Advance AX7 (₱480.00)
- Castrol POWER1 (₱320.00)

**Engine Coolants:**
- Engine Coolant Green (₱180.00)
- Engine Coolant Red (₱195.00)

**Gear Oils:**
- Motul Gear 300 (₱580.00)
- Shell Spirax S5 (₱420.00)

**Accessories:**
- Motorcycle Cover (₱350.00)
- Helmet Lock (₱180.00)
- Phone Holder (₱220.00)
- USB Charger (₱280.00)

**Tires:**
- Metzeler Tire 100/80 (₱2,800.00)
- IRC Tire 120/70 (₱3,200.00)
- Dunlop D404 (₱2,500.00)

**Rims:**
- Alloy Rim 17" (₱1,800.00)
- Spoke Rim 18" (₱1,200.00)

**Chains:**
- Drive Chain 428 (₱450.00)
- Drive Chain 520 (₱680.00)

**Sprockets:**
- Front Sprocket 14T (₱180.00)
- Rear Sprocket 38T (₱320.00)

**Maintenance:**
- Brake Pad Set Front (₱380.00)
- Brake Pad Set Rear (₱320.00)
- Spark Plug NGK (₱180.00)
- Air Filter (₱250.00)
- Oil Filter (₱120.00)

## Technical Details

### Files Created/Modified

**Controllers:**
- `app/Controllers/InventoryController.php` - Handles all inventory operations

**Models:**
- `app/Models/ProductModel.php` - Database operations for products and inventory

**Views:**
- `app/Views/inventory/index.php` - Main inventory page

**JavaScript:**
- `public/js/inventory.js` - Modal controls and interactions

**CSS:**
- `public/css/app.css` - Complete styling for inventory and global components

**Database:**
- `database/schema.sql` - Updated with category column
- `database/add_category_column.sql` - Migration for existing databases
- `database/seed.sql` - Updated with motorcycle parts sample data

**Router:**
- `app/Core/Router.php` - Updated to route `/inventory` correctly

## Security Features

1. **CSRF Protection**: All forms include CSRF tokens
2. **Role-based Access Control**: Actions restricted by user role
3. **SQL Injection Prevention**: All queries use prepared statements
4. **Input Validation**: Server-side validation for all inputs
5. **Soft Delete**: Products are deactivated, not permanently deleted

## Responsive Design

The inventory page is fully responsive:
- Desktop: Grid layout with 3-4 products per row
- Tablet: Grid layout with 2 products per row
- Mobile: Single column layout
- Category tabs scroll horizontally on small screens
- Modals adapt to screen size

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Troubleshooting

### "Page Not Found" error
- Make sure your `.htaccess` file is properly configured
- Verify Apache mod_rewrite is enabled

### Products not showing
- Check database connection in `config/config.php`
- Verify products table has data: `SELECT * FROM products WHERE is_active = 1;`
- Check if category column exists: `DESCRIBE products;`

### "Access Denied" error
- Verify you're logged in with correct role
- Check session is active
- Try logging out and back in

### Modal not opening
- Check browser console for JavaScript errors
- Verify `inventory.js` is loaded correctly
- Clear browser cache

## Future Enhancements

Potential features to add:
- Bulk stock update
- Product search functionality
- Export inventory to CSV/Excel
- Barcode scanning
- Product images
- Inventory history tracking
- Low stock email notifications
- Category management (add/edit categories)
