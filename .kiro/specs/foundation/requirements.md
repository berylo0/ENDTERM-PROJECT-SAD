# Requirements — Project Foundation

## 1. Configuration

- REQ-1.1: A `config/config.php` file defines database credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) and app constants (`APP_URL`, `APP_NAME`).
- REQ-1.2: Config constants are defined with `define()` and consumed by `Database.php` — never hardcoded elsewhere.
- REQ-1.3: Config must not be accessible directly via the browser (lives outside `public/`).

## 2. Front Controller & Routing

- REQ-2.1: `public/.htaccess` redirects all non-file, non-directory requests to `public/index.php`.
- REQ-2.2: `public/index.php` starts the session, loads the autoloader/config, and hands off to the Router.
- REQ-2.3: `app/Core/Router.php` parses `$_SERVER['REQUEST_URI']` into segments: `/{controller}/{action}/{id?}`.
- REQ-2.4: The Router instantiates the matching controller class and calls the matching method, passing `$id` when present.
- REQ-2.5: Unmatched routes render a 404 page (HTTP 404 status + simple message).
- REQ-2.6: A simple PSR-4-style autoloader in `public/index.php` maps `app/` class paths without Composer.

## 3. Database Singleton

- REQ-3.1: `app/Core/Database.php` implements a singleton that returns a single PDO instance per request.
- REQ-3.2: PDO is constructed with `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`.
- REQ-3.3: DSN, username, and password are read from config constants — no literals in `Database.php`.
- REQ-3.4: No other file opens a database connection; all models receive the PDO instance from `Database::getInstance()`.

## 4. Base Controller

- REQ-4.1: `app/Core/Controller.php` provides a `render(string $view, array $data = [])` method that extracts `$data` and includes the view file.
- REQ-4.2: `render()` wraps the view inside `app/Views/layouts/main.php` by default; an `$layout` parameter allows specifying an alternate layout (e.g., `'auth'`) or `null` for no layout.
- REQ-4.3: Base controller provides `requireRole(string|array $roles)` that checks `$_SESSION['role']`; redirects to `/login` if unauthenticated, renders a 403 page if the role does not match.
- REQ-4.4: Base controller provides `redirect(string $path)` and `isPost(): bool` helpers.
- REQ-4.5: Base controller provides `csrf_token(): string` (generates + stores in session) and `csrf_verify(): void` (aborts with 403 if token missing or mismatched).

## 5. Layout Templates

- REQ-5.1: `app/Views/layouts/main.php` renders a full HTML5 page with Bootstrap 5 (CDN), a top navbar showing app name and the logged-in user's name and role, and a main content area where the view is injected.
- REQ-5.2: Navbar links are conditionally shown by role: Store Personnel sees Sales only; Manager sees Sales, Inventory, Products; Owner sees all including Users.
- REQ-5.3: `app/Views/layouts/auth.php` is a minimal centered-card layout used only for the login page (no navbar).
- REQ-5.4: All dynamic values rendered in layouts and views are escaped with `htmlspecialchars()`.

## 6. Authentication (Process 1.0)

- REQ-6.1: `AuthController::login()` renders the login form (GET) and processes credentials (POST).
- REQ-6.2: On POST, the controller validates that email and password are non-empty, then calls `UserModel::findByEmail()`.
- REQ-6.3: Passwords are verified with `password_verify()`; on success, `$_SESSION['user_id']`, `$_SESSION['user_name']`, and `$_SESSION['role']` are set and the user is redirected to `/sales/pos` (Personnel/Manager) or `/dashboard` (Owner — alias for `/products` for now).
- REQ-6.4: On failure, the login form is re-rendered with a generic error message ("Invalid email or password."). No field-specific hints that reveal which is wrong.
- REQ-6.5: `AuthController::logout()` calls `session_destroy()` and redirects to `/login`.
- REQ-6.6: Visiting any protected route while unauthenticated redirects to `/login`.
- REQ-6.7: Visiting `/login` while already authenticated redirects to the appropriate home page.
- REQ-6.8: The login form includes a CSRF token field; the POST handler verifies it.

## 7. UserModel

- REQ-7.1: `UserModel::findByEmail(string $email): ?array` returns the user row or `null`.
- REQ-7.2: `UserModel::findById(int $id): ?array` returns the user row or `null`.
- REQ-7.3: `UserModel::create(array $data): int` inserts a new user and returns the new ID.
- REQ-7.4: `UserModel::update(int $id, array $data): void` updates a user record.
- REQ-7.5: `UserModel::all(): array` returns all users ordered by name.

## 8. Database Schema

Schema covers all four DFD data stores so future processes can extend it without structural changes.

### D1 — Sales

```
sales           (id, user_id FK, total_amount, amount_tendered, change_given, created_at)
sale_items      (id, sale_id FK, product_id FK, quantity, unit_price, subtotal)
```

### D2 — Products

```
products        (id, name, description, barcode, price, is_active, created_at, updated_at)
```

### D3 — Inventory / Stock

```
inventory       (id, product_id FK UNIQUE, quantity_on_hand, reorder_level, last_updated)
```

### D4 — Supplier Purchases *(schema only, no UI yet)*

```
suppliers           (id, name, contact_person, phone, email, address, created_at)
supplier_purchases  (id, supplier_id FK, user_id FK, total_amount, purchased_at)
purchase_items      (id, purchase_id FK, product_id FK, quantity, unit_cost, subtotal)
```

### Users

```
users           (id, name, email, password, role ENUM('store_personnel','manager','owner'), is_active, created_at)
```

- REQ-8.1: All foreign keys are defined with `ON DELETE RESTRICT` unless otherwise noted.
- REQ-8.2: `products.price` and monetary columns use `DECIMAL(10,2)`.
- REQ-8.3: `inventory` row is created automatically alongside each product (via seed or trigger-free controller logic).
- REQ-8.4: `database/schema.sql` is idempotent — uses `CREATE TABLE IF NOT EXISTS`.

## 9. Seed Data

- REQ-9.1: `database/seed.sql` inserts one user per role (owner, manager, store_personnel) with bcrypt-hashed passwords.
- REQ-9.2: Seed inserts at least 5 sample products with matching `inventory` rows (initial stock quantity).
- REQ-9.3: Seed uses `INSERT IGNORE` or `ON DUPLICATE KEY UPDATE` so it is safe to re-run.
