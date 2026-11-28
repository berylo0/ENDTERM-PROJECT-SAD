# 🚀 Quick Start Guide - Inventory System

## ⚡ 3-Minute Setup

### Step 1: Database Setup (1 minute)

Open your MySQL/phpMyAdmin and run these two files in order:

```sql
-- File 1: Creates tables
SOURCE database/schema.sql;

-- File 2: Adds sample data
SOURCE database/seed.sql;
```

**OR** if using phpMyAdmin:
1. Open http://localhost/phpmyadmin
2. Go to Import tab
3. Import `database/schema.sql`
4. Import `database/seed.sql`

### Step 2: Start Server (30 seconds)

Make sure XAMPP/Apache and MySQL are running.

### Step 3: Access Inventory (30 seconds)

1. Open browser
2. Go to: `http://localhost/ENDTERM-PROJECT-SAD/public/`
3. Login with:
   - Email: `manager@store.com`
   - Password: `manager123`
4. Click "Inventory" in the top navigation

**🎉 Done!** You should see 25 motorcycle parts products.

---

## 📋 What You'll See

### Inventory Page Features

✅ **Category Tabs** - Filter by:
- All Products
- Engine Oil
- Engine Coolant
- Gear Oil
- Accessories
- Tires
- Rims
- Chains
- Sprockets
- Maintenance

✅ **Product Cards** showing:
- Product name
- Price (₱)
- Stock quantity
- Category badge
- Description

✅ **Add Product Button** (top right)
- Opens modal form
- Add name, category, price, stock

✅ **Action Buttons** on each card:
- Update Stock (Managers & Owners)
- Delete (Owners only)

---

## 🎮 Try These Actions

### 1. Filter Products
Click on any category tab to see only products in that category.

### 2. Add a New Product
1. Click "Add Product" button (top right)
2. Fill in:
   - Name: "Brake Fluid"
   - Category: "Maintenance"
   - Price: 150
   - Stock: 20
3. Click "Add Product"
4. See your new product in the list!

### 3. Update Stock
1. Find any product card
2. Click "Update Stock" button
3. Change the quantity
4. Click "Update Stock"
5. Stock updates immediately!

### 4. Low Stock Warning
1. Update a product's stock to 10 or less
2. See the orange "Low Stock" badge appear
3. Card gets an orange border

### 5. Category Filtering
1. Click "Tires" category tab
2. See only 3 tire products
3. Click "All Products" to see everything again

---

## 👥 Test Different User Roles

### As Manager (manager@store.com / manager123)
✅ View all products
✅ Filter by category
✅ Add new products
✅ Update stock
❌ Cannot delete products

### As Owner (owner@store.com / owner123)
✅ All Manager permissions
✅ Delete products

### As Store Personnel (personnel@store.com / staff123)
✅ View all products
✅ Filter by category
❌ Cannot add products
❌ Cannot update stock
❌ Cannot delete products

---

## 📱 Mobile Test

1. Open on your phone or resize browser window
2. Layout adapts automatically
3. Category tabs scroll horizontally
4. Cards stack vertically
5. Buttons remain accessible

---

## 🐛 Troubleshooting

### "Page Not Found" error
- Check `.htaccess` exists in `public/` folder
- Verify Apache mod_rewrite is enabled

### No products showing
```sql
-- Run in MySQL to check data
SELECT * FROM products WHERE is_active = 1;
-- Should return 25 rows
```

### "Database connection error"
- Check `config/config.php` has correct credentials
- Verify MySQL is running in XAMPP

### CSS not loading
- Clear browser cache (Ctrl+F5)
- Check `public/css/app.css` exists
- View page source, verify CSS link is correct

### Modal won't open
- Open browser console (F12)
- Look for JavaScript errors
- Verify `public/js/inventory.js` exists

---

## 📚 Next Steps

Once everything works:

1. **Read Full Documentation**
   - See `INVENTORY_README.md` for all features
   - Check `INVENTORY_FEATURES.md` for complete feature list

2. **Understand the Code**
   - Review `INVENTORY_STRUCTURE.md` for file organization
   - Read code comments in controllers and models

3. **Customize**
   - Modify CSS colors in `public/css/app.css`
   - Add more categories in `ProductModel.php`
   - Extend functionality in `InventoryController.php`

4. **Add Your Products**
   - Use "Add Product" to build your inventory
   - Import data via SQL if you have existing products

---

## ✅ Verification Checklist

After setup, verify these work:

- [ ] Can access `/inventory` page
- [ ] See 25 sample products displayed
- [ ] Category tabs are clickable
- [ ] Filtering works (click a category)
- [ ] "Add Product" button opens modal
- [ ] Can submit new product form
- [ ] New product appears in list
- [ ] "Update Stock" button works
- [ ] Stock updates immediately
- [ ] Success message appears (green alert)
- [ ] Success message auto-dismisses after 5 seconds
- [ ] Low stock badge appears when stock ≤ 10
- [ ] Delete works (Owner account only)
- [ ] Confirmation dialog appears before delete
- [ ] Page is responsive on mobile

---

## 🎯 Sample Products Included

**25 products across 9 categories:**

- 🛢️ **Engine Oils** (3): ₱320 - ₱650
- ❄️ **Engine Coolants** (2): ₱180 - ₱195
- ⚙️ **Gear Oils** (2): ₱420 - ₱580
- 🔧 **Accessories** (4): ₱180 - ₱350
- 🏍️ **Tires** (3): ₱2,500 - ₱3,200
- ⭕ **Rims** (2): ₱1,200 - ₱1,800
- ⛓️ **Chains** (2): ₱450 - ₱680
- ⚙️ **Sprockets** (2): ₱180 - ₱320
- 🔨 **Maintenance** (5): ₱120 - ₱380

All with realistic stock levels!

---

## 💡 Tips

1. **Test in Order**
   - First verify viewing works
   - Then test filtering
   - Finally test adding/updating

2. **Role Testing**
   - Login as Manager first (most common use)
   - Try Owner account to test delete
   - Check Personnel restrictions

3. **Data Safety**
   - Products are soft-deleted (not permanently removed)
   - You can always re-import seed.sql to reset

4. **Performance**
   - System handles 100+ products easily
   - Filtering is instant (done in SQL)
   - No page reload needed for modals

---

## 📞 Support

If you encounter issues:

1. Check browser console (F12) for errors
2. Verify database setup completed successfully
3. Review `database/SETUP_INSTRUCTIONS.md`
4. Check Apache/MySQL logs in XAMPP

---

## 🎊 Success!

If you can see products, filter them, and add new ones - **you're done!**

The inventory system is fully functional and ready to use. 

Enjoy managing your motorcycle parts inventory! 🏍️
