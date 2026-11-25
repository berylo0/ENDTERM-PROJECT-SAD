# Tasks — Project Foundation

## Task 1 — Config & Directory Scaffold
- [x] Create `config/config.php` with `define()` constants: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL`, `APP_NAME`.
- [x] Create empty stub directories: `app/Controllers/`, `app/Models/`, `app/Views/layouts/`, `app/Views/auth/`, `app/Views/errors/`, `app/Core/`, `public/css/`, `public/js/`, `database/`.
- [x] Create `public/css/app.css` (empty stub).
- [x] Create `public/js/pos.js` (empty stub).

## Task 2 — Front Controller & .htaccess
- [x] Create `public/.htaccess`:
  - Enable `RewriteEngine On`.
  - Skip rewrite for existing files and directories.
  - Rewrite everything else to `index.php`.
- [x] Create `public/index.php`:
  - `session_start()`.
  - `require_once` config.
  - Register `spl_autoload_register` mapping `App\Core`, `App\Controllers`, `App\Models` to their directories.
  - Instantiate `App\Core\Router` and call `dispatch()`.

## Task 3 — Database Singleton
- [x] Create `app/Core/Database.php`:
  - Static `$instance` property.
  - `getInstance()` builds PDO from config constants on first call, returns it on subsequent calls.
  - Set `ERRMODE_EXCEPTION` and `FETCH_ASSOC` on construction.
  - Charset UTF-8 in DSN.

## Task 4 — Base Controller
- [x] Create `app/Core/Controller.php`:
  - `render(string $view, array $data = [], string $layout = 'main'): void` using output buffering pattern from design.
  - `redirect(string $path): void` — `header('Location: ' . APP_URL . $path)` then `exit`.
  - `isPost(): bool` — checks `$_SERVER['REQUEST_METHOD'] === 'POST'`.
  - `requireRole(string|array $roles): void` — redirect to `/login` if no session, 403 view if role mismatch.
  - `csrf_token(): string` — generate once per session, store in `$_SESSION['csrf_token']`.
  - `csrf_verify(): void` — compare `$_POST['csrf_token']` to session token; `http_response_code(403)` + render 403 view + `exit` on mismatch.

## Task 5 — Router
- [x] Create `app/Core/Router.php`:
  - `dispatch(string $uri, string $method)` strips query string, trims slashes, splits into segments.
  - Segment 0 = controller name (default `auth`), segment 1 = action (default `login`), segment 2 = id (optional).
  - Build class name `App\Controllers\{ControllerName}Controller`, verify it exists, instantiate, call action.
  - If class or method does not exist: `http_response_code(404)`, render `errors/404` view.

## Task 6 — Error Views
- [x] Create `app/Views/errors/404.php` — simple "Page Not Found" message using `$content` pattern compatible with layout, or standalone HTML.
- [x] Create `app/Views/errors/403.php` — simple "Access Denied" message.

## Task 7 — Layout Templates
- [x] Create `app/Views/layouts/main.php`:
  - Full HTML5 document, Bootstrap 5 CDN in `<head>`.
  - Link `public/css/app.css`.
  - Navbar: app name on left; right side shows logged-in user name + role badge + Logout link.
  - Nav links rendered conditionally by `$_SESSION['role']`:
    - All roles: Sales (POS)
    - Manager + Owner: Inventory, Products
    - Owner only: Users
  - `<main class="container mt-4"><?= $content ?></main>`
  - All `$_SESSION` values escaped with `htmlspecialchars()`.
- [x] Create `app/Views/layouts/auth.php`:
  - Minimal HTML5 page, Bootstrap 5 CDN.
  - Centered card (`d-flex justify-content-center align-items-center vh-100`).
  - `<?= $content ?>` inside the card.

## Task 8 — UserModel
- [x] Create `app/Models/UserModel.php`:
  - Constructor accepts PDO instance.
  - `findByEmail(string $email): ?array` — prepared SELECT, return row or null.
  - `findById(int $id): ?array`.
  - `all(): array` — SELECT all ordered by name.
  - `create(array $data): int` — INSERT name, email, password (pre-hashed), role; return `lastInsertId()`.
  - `update(int $id, array $data): void` — UPDATE allowed fields (name, email, role, is_active, optionally password).

## Task 9 — AuthController
- [x] Create `app/Controllers/AuthController.php` extending `App\Core\Controller`:
  - `login()`:
    - GET: if already authenticated redirect to role home; else render `auth/login` with `auth` layout.
    - POST: `csrf_verify()`; validate email + password non-empty; call `UserModel::findByEmail()`; `password_verify()`; on success set session vars and redirect to role home; on failure re-render form with `$error`.
  - `logout()`:
    - Call `session_destroy()`, redirect to `/login`.

## Task 10 — Login View
- [x] Create `app/Views/auth/login.php`:
  - Card with app name heading.
  - Form `method="POST" action="/login"` with CSRF hidden field.
  - Email input, password input, submit button (Bootstrap styled).
  - Display `$error` message in a `div.alert.alert-danger` if set.
  - All output escaped.

## Task 11 — Database Schema
- [x] Create `database/schema.sql`:
  - `CREATE DATABASE IF NOT EXISTS` + `USE`.
  - All 8 tables in dependency order using `CREATE TABLE IF NOT EXISTS`.
  - Full column definitions per design: correct types, NULLability, defaults, FK constraints with `ON DELETE RESTRICT`.
  - `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4` on every table.

## Task 12 — Seed Data
- [x] Create `database/seed.sql`:
  - `INSERT IGNORE INTO users` — 3 rows (owner, manager, store_personnel) with bcrypt-hashed passwords.
  - `INSERT IGNORE INTO products` — 5 sample products (name, barcode, price, is_active=1).
  - `INSERT IGNORE INTO inventory` — matching 5 rows with quantity_on_hand and reorder_level.

## Task 13 — Smoke Test
- [x] Verify `public/.htaccess` rewrite works (visiting `/login` loads the login form, not a directory listing).
- [x] Confirm login with each seeded user reaches the correct role home page.
- [x] Confirm logout destroys the session and redirects to `/login`.
- [x] Confirm visiting `/products` while logged out redirects to `/login`.
- [x] Confirm visiting `/users` as `store_personnel` renders the 403 page.
