# Database Setup Instructions

## Quick Setup Guide

### Option 1: Fresh Database Setup (Recommended for new installations)

If you're setting up the database for the first time:

```bash
# 1. Open MySQL command line or phpMyAdmin

# 2. Run these commands in order:
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

This will:
- Create the `endterm_pos` database
- Create all tables (including products with category column)
- Insert sample users and 25 motorcycle parts products

### Option 2: Update Existing Database (If you already have data)

If you already have a database with products but no category column:

```bash
# Run the migration script
mysql -u root -p < database/add_category_column.sql
```

**Important:** After running the migration, you need to update existing products to have a valid category:

```sql
-- Run this in MySQL to set a default category for existing products
UPDATE products SET category = 'accessories' WHERE category IS NULL OR category = '';
```

### Option 3: Using phpMyAdmin

1. Open phpMyAdmin in your browser (usually at `http://localhost/phpmyadmin`)

2. **For Fresh Setup:**
   - Click "Import" tab
   - Choose `database/schema.sql` → Click "Go"
   - Click "Import" tab again
   - Choose `database/seed.sql` → Click "Go"

3. **For Existing Database:**
   - Select your `endterm_pos` database from left sidebar
   - Click "SQL" tab
   - Copy and paste contents of `database/add_category_column.sql`
   - Click "Go"

## Verify Installation

After setup, verify everything worked:

```sql
-- Check if category column exists
USE endterm_pos;
DESCRIBE products;

-- Check sample products were inserted
SELECT id, name, category, price, is_active FROM products;

-- Check inventory data
SELECT 
    p.name, 
    p.category, 
    p.price, 
    i.quantity_on_hand as stock
FROM products p
LEFT JOIN inventory i ON p.id = i.product_id
WHERE p.is_active = 1;
```

You should see:
- Products table has a `category` column (ENUM type)
- 25 motorcycle parts products
- All products have inventory records with stock quantities

## Default Login Credentials

After setup, you can login with these test accounts:

**Owner Account:**
- Email: `owner@store.com`
- Password: `owner123`
- Access: Full access (view, add, update, delete)

**Manager Account:**
- Email: `manager@store.com`
- Password: `manager123`
- Access: View, add, update stock

**Store Personnel Account:**
- Email: `personnel@store.com`
- Password: `staff123`
- Access: View only

## Common Issues

### Issue: "Table 'products' already exists"
**Solution:** This is normal if using `CREATE TABLE IF NOT EXISTS`. The schema is idempotent and safe to re-run.

### Issue: "Duplicate entry" errors when running seed.sql
**Solution:** The seed file uses `INSERT IGNORE`, so duplicates are skipped. This is expected behavior.

### Issue: Category showing as NULL or empty
**Solution:** Run this update:
```sql
UPDATE products 
SET category = 'accessories' 
WHERE category IS NULL OR category = '';
```

### Issue: Can't connect to database
**Solution:** Check your `config/config.php` file and verify:
- Database host (usually 'localhost')
- Database name ('endterm_pos')
- Username (usually 'root')
- Password (your MySQL password)

## Database Structure

After setup, you'll have these tables:

1. **users** - User accounts with roles
2. **suppliers** - Supplier information
3. **products** - Product catalog with categories ✨
4. **inventory** - Stock levels for each product
5. **sales** - Sales transactions
6. **sale_items** - Line items for each sale
7. **supplier_purchases** - Purchase orders
8. **purchase_items** - Items in each purchase order

The inventory system primarily uses:
- `products` - Product information
- `inventory` - Stock quantities

## Next Steps

After database setup:

1. Start your web server (Apache/XAMPP)
2. Navigate to your project URL
3. Login with one of the default accounts
4. Access inventory page: `/inventory`
5. Start adding/managing products!

## Need Help?

If you encounter issues:
1. Check Apache/MySQL are running
2. Verify database credentials in `config/config.php`
3. Check PHP error logs
4. Review `INVENTORY_README.md` for feature documentation
