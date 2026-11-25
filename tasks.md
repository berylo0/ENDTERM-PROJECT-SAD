# Tasks — Store Sales and Inventory System

Tasks are grouped by phase and ordered so each is testable before the next begins. Mark each `[x]` when done.

---

## Phase 1 — Foundation

### TASK-01 Project scaffold and autoloader
- Create `sales-inventory/` directory tree as specified in design.md §1.
- Create `public/index.php`: start session, `spl_autoload_register`, instantiate `Router`, call `dispatch()`.
- Create `public/.htaccess`: `RewriteEngine On`, rewrite everything except real files to `index.php`.
- Create `config/config.php`: DB host/db/user/pass, `APP_NAME`, `BASE_URL`, `DEBUG` flag.
- Create `README.md` with XAMPP setup steps (import schema → seed → browse to base URL).
- **Test**: Browse `http://localhost/sales-inventory/public/`; server responds (404 or redirect — not an Apache 500).

### TASK-02 Core — Database
- Implement `app/Core/Database.php`: PDO singleton, `run()`, `one()`, `all()`, `insertId()`.
- Throw `RuntimeException` on connection failure; display generic "DB error" (not credentials) when `DEBUG = false`.
- **Test**: Temporarily call `Database::getInstance()` from `index.php`; no exception.

### TASK-03 Core — Router
- Implement `app/Core/Router.php`: `get()`, `post()`, routes array, `dispatch($method, $uri)`.
- Support one `{id}` placeholder (e.g. `/products/{id}/edit`).
- Strip `BASE_URL` prefix from `$_SERVER['REQUEST_URI']`.
- Render a plain-text 404 on no match.
- **Test**: Register a dummy route `GET /ping` → returns "pong"; visit `http://localhost/sales-inventory/public/ping`.

### TASK-04 Core — Auth and base Controller
- Implement `app/Core/Auth.php`: session start (httponly, samesite=Lax), `attempt()`, `user()`, `isLoggedIn()`, `hasRole()`, `logout()`.
- Implement `app/Core/Controller.php`: `view()`, `redirect()`, `json()`, `requireLogin()`, `requireRole()`, `csrfToken()`, `verifyCsrf()`, `setFlash()`, flash-read on render.
- **Test**: Unit assertion that `Auth::attempt()` returns false for wrong password (use a manually hashed entry in users first).

### TASK-05 Database schema
- Write `database/schema.sql`: all tables (users, products, inventory, sales, sale_items, supplier_purchases, purchase_items) with foreign keys, constraints, and indexes per design.md §5.
- **Test**: Import via phpMyAdmin or `mysql -u root sales_inventory < schema.sql`; `SHOW TABLES` returns all 7 tables with correct columns.

### TASK-06 Database seed
- Write `database/seed.sql`:
  - 3 users: one per role, passwords are well-known test values (store_personnel: `staff123`, manager: `mgr123`, owner: `owner123`), stored hashed.
  - 15 sample products spread across at least 3 categories, each with an inventory row; several products at or below reorder level to test low-stock highlighting.
- **Test**: Import seed; log in as each test user at the login page and confirm role.

### TASK-07 Layout views and navigation
- Create `app/Views/layouts/main.php`: Bootstrap 5 CDN, navbar (links shown by role), content slot, flash message block.
- Create `app/Views/layouts/print.php`: bare layout, no navbar, Bootstrap minimal.
- Create `app/Views/dashboard/index.php`: welcome message, role-appropriate quick links, low-stock count badge.
- Implement `DashboardController@index`.
- **Test**: Log in as each role; dashboard loads; navbar shows/hides links correctly per role.

---

## Phase 2 — Product Management (Process 4.0)

### TASK-08 Product model
- Implement `app/Models/Product.php`: `all($search)`, `find($id)`, `findBySku($sku, $excludeId)`, `create($data)`, `update($id, $data)`, `setActive($id, $bool)`, `findActiveByIds(array $ids)`.
- All methods use prepared statements only; no logic beyond DB access.
- **Test**: Call `Product::all()` from a controller; confirms 15 rows from seed.

### TASK-09 Product list page
- Implement `ProductController@index`: fetch all with optional `$_GET['q']`, pass to view.
- Implement `app/Views/products/index.php`: table (name, SKU, category, price, stock, reorder), search form, Edit button per row, Add Product button, Deactivate/Reactivate button with inline mini-form.
- Role guard: store_personnel, manager only.
- **Test**: Browse `/products`; search filters correctly; inactive products visible (greyed) or excluded per design decision (show all with status column).

### TASK-10 Add product
- Implement `ProductController@create` (GET) and `ProductController@store` (POST).
- Validation: all required, SKU unique, price >= 0, quantity >= 0, reorder_level >= 0.
- On success: `Product::create()`, `Inventory::createForProduct()`, flash success, redirect to list.
- On failure: re-render form with errors and old values.
- CSRF token on form.
- **Test**: Add a product; confirm it appears in product list and stock list with correct opening stock.

### TASK-11 Edit product
- Implement `ProductController@edit` (GET) and `ProductController@update` (POST).
- Pre-populate form with current values; SKU uniqueness check excludes own id.
- Role guard; CSRF.
- **Test**: Edit price and category; confirm changes persist; test duplicate SKU shows validation error.

### TASK-12 Deactivate/reactivate product
- Implement `ProductController@deactivate` (POST, with `_method` override or action field for reactivate).
- Uses `Product::setActive($id, $bool)`.
- Flash confirmation; redirect to list.
- **Test**: Deactivate a product; confirm it no longer appears in POS search; reactivate; confirm it reappears.

---

## Phase 3 — Record Sales / POS (Process 1.0)

### TASK-13 Inventory model
- Implement `app/Models/Inventory.php`: `createForProduct($productId, $qty)`, `getByProduct($productId)`, `getAllForStockList($search, $lowOnly)`, `countLowStock()`, `deduct($productId, $qty): bool` (the guarded UPDATE, returns false if rows affected = 0).
- **Test**: Call `Inventory::getByProduct($id)` for a seeded product; correct quantity.

### TASK-14 POS screen
- Implement `PosController@index` (GET): render POS view.
- Implement `app/Views/pos/index.php`: search input (Bootstrap), results list area, cart table, grand total, Checkout button, hidden CSRF field.
- Role guard: store_personnel, manager.
- **Test**: Page renders with no JS errors in browser console.

### TASK-15 POS product search (AJAX)
- Implement `PosController@search` (GET, JSON): accepts `q` param, calls `Product::all($q, activeOnly: true)` with stock from Inventory join; returns `[{id, name, sku, price, stock}]`.
- Implement `public/assets/js/pos.js`: debounced input handler → fetch `/pos/search?q=...` → render results list; click result → `addToCart(product)` → updates cart DOM + totals.
- Cart state in-memory (plain JS object keyed by product id); quantity input changes update totals; Remove button removes row.
- Do not allow quantity > available stock (disable input or clamp, show inline warning).
- **Test**: Type a product name; results appear; click to add; quantity edit updates total.

### TASK-16 Sale model
- Implement `app/Models/Sale.php`:
  - `createWithItems($userId, $items): array` — items = `[{product_id, qty, unit_price, line_total}]`; generates `sale_number` (e.g. `SL-` + zero-padded auto-increment or `date + rand`); wraps in transaction; calls `Inventory::deduct` per line; rolls back and returns `['error' => 'insufficient stock for X']` on failure; on success returns `['id' => ..., 'sale_number' => ...]`.
  - `findWithItems($id): array` — joins sales + sale_items + product name + users.username for the confirmation/receipt.
- **Test**: Call `createWithItems` with valid data; sale appears in DB, stock decremented. Call with stock exceeding quantity; rolls back cleanly.

### TASK-17 POS checkout endpoint
- Implement `PosController@checkout` (POST, JSON):
  - Verify CSRF.
  - Decode JSON body `{cart: [{product_id, quantity}]}`.
  - Validate: cart non-empty, product_ids are positive ints, quantities are positive ints.
  - `Product::findActiveByIds($ids)` — server price lookup (distrust client price).
  - `Inventory::getForProducts($ids)` — pre-check stock, return 400 `{error}` if any line fails (US-3.2 AC3 friendly message).
  - `Sale::createWithItems(...)` — if model returns an error, 409 `{error}`; on success 201 `{sale_id, sale_number}`.
- **Test**: Submit a valid cart via browser dev tools or curl; row in `sales` and correct `sale_items`; stock decremented; total matches server calculation.

### TASK-18 Sales confirmation page
- Implement `PosController@confirm` (GET): `Sale::findWithItems($id)`, render view.
- Implement `app/Views/pos/confirm.php`: table of items, grand total, sale number, date, Print Receipt link, New Sale button.
- Guard: store_personnel, manager only (matches DFD — owner receives receipt copy via receipt page).
- **Test**: Navigate to `/pos/confirm/{valid_id}`; all items and total correct; link to receipt works.

---

## Phase 4 — Monitor Stock (Process 5.0)

### TASK-19 Stock list page
- Implement `StockController@index` (GET): `Inventory::getAllForStockList($_GET['q'], (bool)$_GET['low'])`, pass to view.
- Implement `app/Views/stock/index.php`: table (SKU, name, quantity, reorder level); low-stock row styled `table-danger` + "LOW STOCK" badge; search box; "Show low stock only" toggle link; count of low-stock items.
- Role guard: all three roles.
- **Test**: Visit `/stock`; several seeded low-stock products highlighted; search filters; `?low=1` shows only low-stock rows; count matches.

---

## Phase 5 — Print Receipts (Process 3.0)

### TASK-20 Receipt page
- Implement `ReceiptController@show` (GET): `Sale::findWithItems($id)`, 404 on not found, render print layout.
- Implement `app/Views/receipts/view.php` using `layouts/print.php`: store name, sale number, date/time, cashier username, item lines, grand total, Print button (`onclick="window.print()"`), `@media print` CSS.
- Role guard: all three roles.
- **Test**: Visit `/receipts/{valid_id}` as each role; correct content; browser Print dialog opens; nav hidden in print preview. Visit with invalid id; "sale not found".

---

## Phase 6 — Hardening and Verification

### TASK-21 CSRF audit
- Confirm every POST form in every view has `<?= $this->csrfToken() ?>` (or the helper equivalent).
- Confirm every POST controller method calls `$this->verifyCsrf()` before any DB write.
- **Test**: Submit any form with the CSRF token removed (via dev tools); request is rejected with an error.

### TASK-22 Output escaping audit
- Search all view files for `echo` / `<?=`; every variable must pass through `e()` or `htmlspecialchars`.
- Add `function e($v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }` to `config/config.php` or a helpers file included early.
- **Test**: Create a product named `<script>alert(1)</script>`; view product list; no alert fires.

### TASK-23 Role-access audit
- Verify each route in design.md §4 is enforced by the matching controller guard.
- Test: log in as owner; attempt to GET `/products/create` and POST `/pos/checkout`; both return 403. Log in as store_personnel; attempt GET `/products`; succeeds. Confirm stock and receipts are accessible by all three roles.

### TASK-24 Atomic stock / oversell test
- With stock = 1 for a product, simulate two near-simultaneous checkouts of qty 1 (can be done sequentially in the same session via two browser tabs or curl).
- **Test**: Only one checkout succeeds; the second gets "insufficient stock"; final inventory quantity = 0, not -1.

### TASK-25 Final smoke test and README update
- Run through the full user flows for each role using the seeded data:
  - store_personnel: add a product → edit it → record a sale → view confirmation → view receipt.
  - manager: view stock list, see low-stock items, view receipt.
  - owner: view stock list, view receipt.
- Update `README.md` with any setup notes discovered during development.
- **Test**: All above flows complete without errors or PHP warnings in the Apache error log.

---

## Task Summary

| Task | Phase | Description | Depends On |
|---|---|---|---|
| TASK-01 | Foundation | Scaffold + autoloader | — |
| TASK-02 | Foundation | Database core | TASK-01 |
| TASK-03 | Foundation | Router | TASK-01 |
| TASK-04 | Foundation | Auth + base Controller | TASK-02, TASK-03 |
| TASK-05 | Foundation | Schema SQL | TASK-01 |
| TASK-06 | Foundation | Seed SQL | TASK-05 |
| TASK-07 | Foundation | Layouts + Dashboard | TASK-04, TASK-06 |
| TASK-08 | Products | Product model | TASK-05 |
| TASK-09 | Products | Product list page | TASK-07, TASK-08 |
| TASK-10 | Products | Add product | TASK-09 |
| TASK-11 | Products | Edit product | TASK-10 |
| TASK-12 | Products | Deactivate/reactivate | TASK-11 |
| TASK-13 | POS | Inventory model | TASK-05 |
| TASK-14 | POS | POS screen | TASK-07, TASK-13 |
| TASK-15 | POS | AJAX search + cart JS | TASK-14, TASK-08 |
| TASK-16 | POS | Sale model | TASK-13 |
| TASK-17 | POS | Checkout endpoint | TASK-15, TASK-16 |
| TASK-18 | POS | Confirmation page | TASK-17 |
| TASK-19 | Stock | Stock list page | TASK-07, TASK-13 |
| TASK-20 | Receipt | Receipt page | TASK-18 |
| TASK-21 | Hardening | CSRF audit | TASK-20 |
| TASK-22 | Hardening | Output escaping audit | TASK-20 |
| TASK-23 | Hardening | Role-access audit | TASK-20 |
| TASK-24 | Hardening | Oversell test | TASK-20 |
| TASK-25 | Hardening | Full smoke test + README | TASK-21–24 |
