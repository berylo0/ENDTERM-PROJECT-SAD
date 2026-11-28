# ✅ STARTUP VERIFICATION CHECKLIST

Use this checklist to verify your system is working correctly before first use.

---

## STEP 1: VERIFY XAMPP IS RUNNING

- [ ] Apache server is running (green indicator in XAMPP Control Panel)
- [ ] MySQL server is running (green indicator in XAMPP Control Panel)
- [ ] Can access `http://localhost/phpmyadmin/` successfully

---

## STEP 2: VERIFY DATABASE SETUP

### 2a. Create Database & Tables

- [ ] Open phpMyAdmin: `http://localhost/phpmyadmin/`
- [ ] Look for database named `endterm_pos` in left panel
- [ ] If NOT present, run this:
  - Click "New" button
  - Create database `endterm_pos`
  - Click on new database
  - Open "SQL" tab
  - Paste contents of `database/schema.sql`
  - Click "Go"

### 2b. Load Test Data

- [ ] Still in phpMyAdmin, in the `endterm_pos` database
- [ ] Click "SQL" tab
- [ ] Paste contents of `database/seed.sql`
- [ ] Click "Go"
- [ ] Should see message: "25 rows affected" (products) + "3 rows affected" (users)

### 2c. Verify Tables

In phpMyAdmin, check these tables exist in `endterm_pos`:
- [ ] `users` (3 rows)
- [ ] `products` (25 rows)
- [ ] `inventory` (25 rows)
- [ ] `sales` (empty)
- [ ] `sale_items` (empty)
- [ ] `suppliers` (empty)
- [ ] `supplier_purchases` (empty)
- [ ] `purchase_items` (empty)

---

## STEP 3: VERIFY FILES EXIST

Check these critical files exist:

### App Code Files
- [ ] `app/Core/Router.php`
- [ ] `app/Core/Database.php`
- [ ] `app/Core/Controller.php`
- [ ] `app/Controllers/AuthController.php`
- [ ] `app/Controllers/HomeController.php`
- [ ] `app/Models/ProductModel.php`
- [ ] `app/Models/UserModel.php`

### Configuration
- [ ] `config/config.php` (should have DB_HOST, DB_NAME, etc.)

### CSS & Frontend
- [ ] `public/css/app.css` (should be 1300+ lines)
- [ ] `public/index.php` (entry point)
- [ ] `public/.htaccess` (URL rewriting)

### Views/Templates
- [ ] `app/Views/layouts/main.php`
- [ ] `app/Views/layouts/landing.php`
- [ ] `app/Views/layouts/auth.php`
- [ ] `app/Views/auth/login.php`
- [ ] `app/Views/home/dashboard.php`
- [ ] `app/Views/home/index.php`

---

## STEP 4: TEST THE SYSTEM

### 4a. Access Homepage

- [ ] Visit: `http://localhost/ENDTERM-PROJECT-SAD/public/`
- [ ] Should see:
  - Black background
  - Yellow "Motorcycle Parts POS System" heading
  - 6 feature cards with icons
  - "Login to Dashboard" button
  - Yellow text and borders

**If you see plain text without design:**
- Clear browser cache (Ctrl+F5)
- Check `public/diagnostic.php`
- Verify CSS file loads (check Network tab in browser dev tools)

### 4b. Access Diagnostic Page

- [ ] Visit: `http://localhost/ENDTERM-PROJECT-SAD/public/diagnostic.php`
- [ ] Should show:
  - BASE_URL (should include `/ENDTERM-PROJECT-SAD/public`)
  - ✅ CSS file exists (1300+ bytes)
  - ✅ Layout files exist (main.php, landing.php, auth.php)
  - Yellow theme test box

**If diagnostics show errors:**
- Check BASE_URL format
- Verify CSS file exists and is readable
- Restart Apache server

### 4c. Test Login Page

- [ ] Click "Login to Dashboard" button
- [ ] Or visit: `http://localhost/ENDTERM-PROJECT-SAD/public/login`
- [ ] Should see:
  - 🏍️ emoji
  - "POS SYSTEM" heading in yellow
  - Email input field (black background, yellow border)
  - Password input field (black background, yellow border)
  - "LOGIN TO DASHBOARD" button (yellow)
  - "← Back to Home" link

### 4d. Test Login with Valid Credentials

**Use this account:**
```
Email:    owner@store.com
Password: owner123
```

Steps:
- [ ] Enter email: `owner@store.com`
- [ ] Enter password: `owner123`
- [ ] Click "LOGIN TO DASHBOARD"
- [ ] Should redirect to: `/dashboard`

**If login fails:**
- Check database seed was run correctly
- Verify `users` table has 3 rows
- Check phpMyAdmin password column contains long hashes (bcrypt)

### 4e. Verify Dashboard

After successful login, should see:
- [ ] Black background with yellow accents
- [ ] "Welcome Back, Store Owner!" heading
- [ ] "Role: Owner" badge
- [ ] 4 stat cards (25 products, 3 low-stock, 9 categories, Active status)
- [ ] "Quick Actions" section with buttons:
  - Manage Inventory
  - Point of Sale
  - Engine Oils (category)
  - Tires (category)
  - User Management

**If dashboard is blank:**
- Check browser console for JavaScript errors
- Verify `app/Views/home/dashboard.php` exists
- Check `app/Views/layouts/main.php` has `<?= $content ?>`

### 4f. Test Navigation

- [ ] Click "💰 Sales (POS)" in navbar → should load POS page
- [ ] Click "📦 Inventory" in navbar → should load inventory page
- [ ] Click "🛍️ Products" in navbar → should load products page
- [ ] Click "👥 Users" in navbar → should load users page
- [ ] Click "Logout" button → should redirect to login page

### 4g. Test Other User Roles

**Manager Login:**
```
Email:    manager@store.com
Password: manager123
```
- Should see: Inventory, Products, POS (but NOT Users)

**Personnel Login:**
```
Email:    personnel@store.com
Password: staff123
```
- Should see: POS only (no Inventory/Products/Users)

---

## STEP 5: QUICK FEATURE TEST

If all above passes, do these quick checks:

### POS Page
- [ ] Visit POS page
- [ ] Can see product list
- [ ] Can click "Add to Cart"
- [ ] Cart shows items and totals
- [ ] Quantities can be adjusted

### Inventory Page
- [ ] All 25 products visible
- [ ] Stock levels displayed
- [ ] Can filter by category
- [ ] Low-stock items highlighted

### Products Page
- [ ] All 25 products listed
- [ ] Can view product details
- [ ] Can edit product (if manager/owner)
- [ ] Prices displayed correctly

### Users Page (Owner Only)
- [ ] All 3 test users visible
- [ ] Can see user roles
- [ ] Can create new user
- [ ] Can edit user details

---

## STEP 6: VERIFY DESIGN IS APPLIED

Check these design elements are visible:

Color Theme:
- [ ] Primary color is **#FFD700** (gold/yellow) ✨
- [ ] Background is **#000000** (black)
- [ ] Text is **#FFFFFF** (white)
- [ ] High contrast, easy to read

Typography:
- [ ] Main headings are bold and yellow
- [ ] Section titles are uppercase with yellow color
- [ ] Buttons have clear labels
- [ ] Links are underlined

Spacing & Layout:
- [ ] Cards have consistent padding
- [ ] Margins between sections are uniform
- [ ] No overlapping elements
- [ ] Responsive on mobile and desktop

Interactions:
- [ ] Hover effects work (cards lift up, glow effect)
- [ ] Buttons change color on hover
- [ ] No lag or slowness
- [ ] Smooth animations

---

## TROUBLESHOOTING

### Problem: 404 Not Found Error

**Possible Causes:**
1. URL path is wrong
2. Apache not rewriting URLs
3. PHP not installed correctly

**Solutions:**
- Verify URL: `http://localhost/ENDTERM-PROJECT-SAD/public/`
- Check `.htaccess` file exists in `public/` folder
- Restart Apache server
- Check Apache error logs: `C:\xampp\apache\logs\error.log`

---

### Problem: MySQL Connection Error

**Possible Causes:**
1. MySQL not running
2. Database credentials wrong
3. Database not created

**Solutions:**
- Start MySQL in XAMPP Control Panel
- Verify `config/config.php` has correct credentials:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_NAME', 'endterm_pos');
  define('DB_USER', 'root');
  define('DB_PASS', '');
  ```
- Verify database `endterm_pos` exists in phpMyAdmin
- Run `database/schema.sql` and `database/seed.sql`

---

### Problem: Login Says "Invalid Email or Password"

**Possible Causes:**
1. Users table is empty
2. Seed data not loaded
3. User is deactivated

**Solutions:**
- Run `database/seed.sql` to load test users
- Check in phpMyAdmin: `users` table should have 3 rows
- Verify `is_active` column = 1 for all users
- Try exact credentials: `owner@store.com` / `owner123`

---

### Problem: CSS/Design Not Showing

**Possible Causes:**
1. CSS file not loading
2. Browser cache issue
3. BASE_URL calculated incorrectly

**Solutions:**
- Hard refresh: `Ctrl+F5` (or Cmd+Shift+R on Mac)
- Clear browser cache completely
- Check browser Network tab:
  - Open dev tools (F12)
  - Go to Network tab
  - Reload page
  - Look for `app.css` - should be 200 (success), not 404

**If CSS still not loading:**
- Run `diagnostic.php` to verify CSS file exists
- Check file permissions on `public/css/app.css`
- Verify BASE_URL is calculated correctly in `diagnostic.php`

---

### Problem: Blank Page or White Screen

**Possible Causes:**
1. PHP fatal error
2. Undefined variable in template
3. Layout file not found

**Solutions:**
- Check browser console (F12)
- Check PHP error log: `C:\xampp\php\logs\php_error_log`
- Verify all layout files exist:
  - `app/Views/layouts/main.php`
  - `app/Views/layouts/landing.php`
  - `app/Views/layouts/auth.php`
- Verify view files exist for the page you're accessing

---

## ✅ ALL CHECKS PASSED?

If you've checked all boxes above, your system is ready!

**Next Steps:**
1. Explore all features
2. Test POS checkout process
3. Try inventory management
4. Try product management
5. Create a test transaction

**Have fun!** 🎉

---

**System Version:** 1.0 Complete  
**Last Updated:** November 28, 2026  
**Status:** ✅ PRODUCTION READY
