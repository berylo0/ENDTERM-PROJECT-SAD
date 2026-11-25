# Design — Store Sales and Inventory System

## 1. Folder Structure

```
sales-inventory/
├── app/
│   ├── Core/
│   │   ├── Database.php        # PDO singleton, prepared-statement helpers
│   │   ├── Router.php          # route table + dispatch
│   │   ├── Controller.php      # base: view rendering, auth guards, CSRF
│   │   └── Auth.php            # session bootstrap, login/logout, role checks
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── PosController.php
│   │   ├── StockController.php
│   │   └── ReceiptController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Inventory.php
│   │   └── Sale.php            # covers sales + sale_items (D1)
│   └── Views/
│       ├── layouts/
│       │   ├── main.php        # navbar, flash, content slot
│       │   └── print.php      # bare layout for receipt
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── products/
│       │   ├── index.php
│       │   ├── create.php
│       │   └── edit.php
│       ├── pos/index.php       # POS screen (search + cart)
│       ├── pos/confirm.php    # sales confirmation
│       ├── stock/index.php
│       └── receipts/view.php
├── config/
│   └── config.php             # DB creds, base URL, app name
├── public/
│   ├── index.php              # front controller
│   ├── .htaccess              # rewrite all to index.php
│   └── assets/
│       ├── css/app.css
│       └── js/pos.js
├── database/
│   ├── schema.sql
│   └── seed.sql
└── README.md                  # XAMPP setup steps
```

Autoloading: a simple `spl_autoload_register` in `public/index.php` maps `App\Controllers\X` / `App\Models\X` / `App\Core\X` to `app/<dir>/X.php` (no namespaces beyond `App\`).

## 2. Core Classes

### Database (app/Core/Database.php)
- Static `getInstance()` returning a shared PDO (`mysql:host=...;dbname=sales_inventory`, `utf8mb4`, `ERRMODE_EXCEPTION`).
- Helpers: `run($sql, $params): PDOStatement`, `one(...)` / `all(...)` fetch wrappers, `insertId()`. No raw string SQL ever receives interpolated values.

### Router (app/Core/Router.php)
- `get($path, $handler)` / `post($path, $handler)` where handler is `['Controller', 'method']`.
- `dispatch($method, $uri)`: strips the base path, matches exact routes and one `{id}` placeholder, calls the handler with the id, and 404s on no match.
- Routes may declare `roles` per route; the router consults `Auth::user()` before dispatch and renders 403.

### Controller (app/Core/Controller.php)
- `view($name, $data)` — renders `app/Views/$name.php` inside `layouts/main.php` (or `layouts/print.php` when requested), extracting `$data`.
- `requireLogin()`, `requireRole(array $roles)` — redirect to login / 403.
- `csrfToken()`, `verifyCsrf()` — token per session, checked on every POST before the action.
- `redirect($path)`, `json($data)` helpers.
- Flash messages: `setFlash(type, msg)` / consumed on the next render.

### Auth (app/Core/Auth.php)
- Starts a hardened session (httponly, samesite=Lax) once.
- `attempt($username, $password)` -> delegates to `User` model, sets `$_SESSION['user']`, regenerates id, regenerates CSRF token.
- `user()`, `isLoggedIn()`, `hasRole(...)`, `logout()`.

## 3. Models (database access only)

| Model | Responsibility (table) |
|---|---|
| `User` | `findByUsername` for login (users) |
| `Product` | all (search, paginate), find, create, update, setActive; uniqueness checks (products, D2) |
| `Inventory` | `createForProduct($qty)`, `getByProduct`, `getAllForStockList` (join D3+D2), `searchStock($term, $lowOnly)`, `countLowStock`, `deduct($productId, $qty)` — the guarded `UPDATE ... AND quantity >= ?` (inventory, D3) |
| `Sale` | `createWithItems($sale, $items)` — wraps BEGIN/insert sale/insert items/`Inventory::deduct`/COMMIT, rolls back and returns a per-product error on insufficient stock; `findWithItems($id)` for receipt/confirmation (sales, sale_items, D1) |

Controllers never touch PDO; views never touch models directly — controllers fetch and pass data.

## 4. Routes Table

| Method | Path | Controller@method | Roles | Purpose |
|---|---|---|---|---|
| GET | `/login` | AuthController@showLogin | guest | login form |
| POST | `/login` | AuthController@login | guest | authenticate |
| GET | `/logout` | AuthController@logout | any | destroy session |
| GET | `/` | DashboardController@index | all roles | dashboard (links + low-stock count) |
| GET | `/products` | ProductController@index | store_personnel, manager | list + search |
| GET | `/products/create` | ProductController@create | store_personnel, manager | add form |
| POST | `/products/create` | ProductController@store | store_personnel, manager | save product + opening stock |
| GET | `/products/{id}/edit` | ProductController@edit | store_personnel, manager | edit form |
| POST | `/products/{id}/edit` | ProductController@update | store_personnel, manager | save edits |
| POST | `/products/{id}/delete` | ProductController@deactivate | store_personnel, manager | deactivate / reactivate (soft) |
| GET | `/pos` | PosController@index | store_personnel, manager | POS screen |
| GET | `/pos/search` | PosController@search | store_personnel, manager | AJAX product search (JSON) |
| POST | `/pos/checkout` | PosController@checkout | store_personnel, manager | record sale (JSON) |
| GET | `/pos/confirm/{id}` | PosController@confirm | store_personnel, manager | sales confirmation |
| GET | `/stock` | StockController@index | store_personnel, manager, owner | stock list, search, low filter |
| GET | `/receipts/{id}` | ReceiptController@show | store_personnel, manager, owner | print-friendly receipt |

Path prefix in the browser: `http://localhost/sales-inventory/public/...` (the router strips `/sales-inventory/public`).

## 5. Database Schema (all four data stores)

```
users            (id, username UNIQUE, password_hash, role ENUM('store_personnel','manager','owner'), created_at)

products   D2    (id, name, sku UNIQUE, category, price DECIMAL(10,2), reorder_level INT, is_active TINYINT(1), created_at, updated_at)

inventory  D3    (id, product_id FK->products UNIQUE, quantity INT >= 0, updated_at)

sales            (id, sale_number CHAR(16) UNIQUE, user_id FK->users, total_amount DECIMAL(10,2), created_at)
sale_items D1    (id, sale_id FK->sales ON DELETE CASCADE, product_id FK->products, quantity INT, unit_price DECIMAL(10,2), line_total DECIMAL(10,2))

supplier_purchases  D4  (id, supplier_name, reference, user_id FK->users, total_amount, purchase_date, created_at)
purchase_items      D4  (id, purchase_id FK->supplier_purchases ON DELETE CASCADE, product_id FK->products, quantity, unit_cost, line_total)
```

Indexes: `products(name)`, `products(sku)` (unique), `products(category)`; `inventory(product_id)` (unique); `sales(user_id)`, `sales(created_at)`, `sales(sale_number)` (unique); `sale_items(sale_id)`, `sale_items(product_id)`; `purchase_items(purchase_id)`, `purchase_items(product_id)`; `users(role)`.

### ER Diagram (textual)

```
users 1─────* sales 1─────* sale_items *─────1 products 1─────1 inventory
                                  |                                  |
                                  |          products 1─────* purchase_items *─────1 supplier_purchases
                                  |                                                    |
                                  └────────── (D1)                          (D4) *─────1 users
```

- `products 1—1 inventory`: every product has exactly one inventory row (created with the product).
- `users 1—* sales`: the cashier who recorded the sale (receipt requirement AC2).
- D4 tables exist but are unused by this build (no controllers, no routes).

## 6. Key Sequence — Checkout (Process 1.0)

```
Browser (pos.js)                 PosController            Sale model                Database (InnoDB)
     |  POST /pos/checkout           |                        |                          |
     |  cart: [{product_id, qty}]     |                        |                          |
     |  + CSRF token                  |                        |                          |
     |------------------------------->| verify CSRF            |                          |
     |                                | validate: cart non-empty,                             |
     |                                |   ids are ints, qtys are positive ints                |
     |                                | Product::findActiveByIds()  (price source of truth)   |
     |                                | merge duplicate lines, recompute total server-side   |
     |  (fetch stock)                 | Inventory::getForProducts()                           |
     |<-------------------------------|   JSON: insufficient stock for SKU x (blocked)         |
     |                                |--- createWithItems() -->| BEGIN                     |
     |                                |                          | INSERT sales             |
     |                                |                          | INSERT sale_items (each) |
     |                                |                          | UPDATE inventory          |
     |                                |                          |   SET quantity=quantity-? |
     |                                |                          |   WHERE product_id=?      |
     |                                |                          |   AND quantity >= ?       |
     |                                |                          | rows affected 0?          |
     |                                |                          |   ROLLBACK + error        |
     |                                |                          | COMMIT                    |
     |<-- 201 {sale_id, sale_number}  |                        |                          |
     |  redirect to /pos/confirm/{id}  |                        |                          |
     |  GET /pos/confirm/{id} ------> | Sale::findWithItems()   |                           |
     |  sales confirmation (1.0 -> Sales confirmation)          |                           |
     |  link to /receipts/{id} (3.0)                            |                           |
```

Insufficient-stock handling is deliberately split: a pre-check gives the cashier a friendly message before writing anything; the guarded `UPDATE` inside the transaction is the actual guarantee against overselling (including two concurrent checkouts of the last unit).

## 7. Security Design

- CSRF: `$_SESSION['csrf']` token, hidden input on every form (and sent in the POS checkout AJAX header/body); checked before any mutation.
- Output: every echo in views goes through `e()` (`htmlspecialchars($v, ENT_QUOTES)`); JSON endpoints set `Content-Type: application/json`.
- Auth: routes carry role lists; controllers also call `requireRole` (defense in depth). Session cookie httponly + samesite; `session_regenerate_id(true)` on login.
- Inputs: server-side validation (types, ranges, uniqueness); never trust prices or totals from the client.
- SQL: prepared statements everywhere, including the AJAX search term.

## 8. UI Design

- Bootstrap 5 (CDN), layout with a navbar whose links depend on role: all roles see Dashboard/Stock; store_personnel+manager see Products/POS; all see Receipts only via links (no listing page).
- POS: two-column layout — product search + results on the left, cart table (name, qty input, unit price, line total, remove) with grand total on the right; Checkout button posts JSON.
- Stock list: `table-danger` row class + "LOW STOCK" badge when `quantity <= reorder_level`; filter toggle `?low=1`; search box `?q=`.
- Receipt: `layouts/print.php` (no navbar), monospace block, `@media print { .no-print { display:none } }`, Print button `onclick="window.print()"`.

## 9. Error Handling

- 404 view for unknown routes/ids; 403 view for role violations.
- Flash messages for form outcomes; JSON `{error}` with 4xx for AJAX.
- PDO exceptions in checkout roll back; other pages show a generic error (details never echoed to the user).
