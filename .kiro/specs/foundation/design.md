# Design — Project Foundation

## Request Lifecycle

```
Browser Request
    │
    ▼
public/.htaccess  ──(rewrite all)──▶  public/index.php
                                            │
                                      session_start()
                                      load config.php
                                      register autoloader
                                            │
                                            ▼
                                     Core\Router
                                      parse URI
                                      /{controller}/{action}/{id?}
                                            │
                                      instantiate Controller
                                      call action($id)
                                            │
                                   ┌────────┴────────┐
                                   ▼                 ▼
                               Model            redirect()
                            Database::         (no view)
                            getInstance()
                               PDO query
                               return data
                                   │
                                   ▼
                             Controller
                             render($view, $data)
                                   │
                                   ▼
                          Views/layouts/main.php
                             └── view file injected
                                   │
                                   ▼
                              HTTP Response
```

## Class Diagram (Core)

```
Core\Database
  - static $instance: PDO|null
  + static getInstance(): PDO

Core\Controller
  # pdo: PDO
  + render(view: string, data: array, layout: string|null): void
  + redirect(path: string): void
  + isPost(): bool
  + requireRole(roles: string|array): void
  + csrf_token(): string
  + csrf_verify(): void

Core\Router
  - routes: array
  + dispatch(uri: string, method: string): void

Controllers\AuthController extends Core\Controller
  + login(): void
  + logout(): void

Models\UserModel
  - pdo: PDO
  + findByEmail(email: string): ?array
  + findById(id: int): ?array
  + all(): array
  + create(data: array): int
  + update(id: int, data: array): void
```

## Autoloader

`public/index.php` registers a `spl_autoload_register` closure:

```
Namespace prefix   →  Directory
App\Controllers\   →  app/Controllers/
App\Models\        →  app/Models/
App\Core\          →  app/Core/
```

Class name maps directly to filename: `App\Core\Router` → `app/Core/Router.php`.

## Router Dispatch Table

The Router reads the first two URI segments. Known routes:

| Method | Pattern                    | Controller          | Action   |
|--------|---------------------------|---------------------|----------|
| GET    | /login                    | AuthController      | login    |
| POST   | /login                    | AuthController      | login    |
| GET    | /logout                   | AuthController      | logout   |
| GET    | /sales/pos                | SaleController      | pos      |
| POST   | /sales/process            | SaleController      | process  |
| GET    | /inventory                | InventoryController | index    |
| GET    | /inventory/adjust/{id}    | InventoryController | adjust   |
| POST   | /inventory/adjust/{id}    | InventoryController | adjust   |
| GET    | /products                 | ProductController   | index    |
| GET    | /products/create          | ProductController   | create   |
| POST   | /products/store           | ProductController   | store    |
| GET    | /products/edit/{id}       | ProductController   | edit     |
| POST   | /products/update/{id}     | ProductController   | update   |
| POST   | /products/delete/{id}     | ProductController   | delete   |
| GET    | /users                    | UserController      | index    |
| GET    | /users/create             | UserController      | create   |
| POST   | /users/store              | UserController      | store    |
| GET    | /users/edit/{id}          | UserController      | edit     |
| POST   | /users/update/{id}        | UserController      | update   |

Default route (GET `/`) redirects to `/login` if unauthenticated, else to role home.

## CSRF Flow

1. `csrf_token()` checks `$_SESSION['csrf_token']`; generates one with `bin2hex(random_bytes(32))` if absent and stores it.
2. Every POST form renders a hidden field: `<input type="hidden" name="csrf_token" value="...">`.
3. POST handler calls `csrf_verify()` before any other logic; mismatches abort with HTTP 403.
4. Token is **not** rotated per request (session-lifetime token is sufficient for this app scale).

## Session & Role Strategy

```php
$_SESSION['user_id']    // int
$_SESSION['user_name']  // string, for display
$_SESSION['role']       // 'store_personnel' | 'manager' | 'owner'
```

Role home pages:
- `store_personnel` → `/sales/pos`
- `manager`         → `/products`
- `owner`           → `/products`

## Layout Injection Pattern

`render()` in the base Controller:

```php
public function render(string $view, array $data = [], string $layout = 'main'): void
{
    extract($data);                        // make $data keys available as variables
    $viewPath = __DIR__ . "/../Views/{$view}.php";
    ob_start();
    require $viewPath;
    $content = ob_get_clean();             // captured view HTML

    if ($layout) {
        $layoutPath = __DIR__ . "/../Views/layouts/{$layout}.php";
        require $layoutPath;               // layout echoes $content where needed
    } else {
        echo $content;
    }
}
```

## Database Schema (Full DDL Summary)

Tables created in dependency order:

1. `users`
2. `suppliers`
3. `products`
4. `inventory` (FK → products)
5. `sales` (FK → users)
6. `sale_items` (FK → sales, products)
7. `supplier_purchases` (FK → suppliers, users)
8. `purchase_items` (FK → supplier_purchases, products)

All tables: `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4`.

### Password Hashing for Seed

Seed file stores pre-hashed passwords. Dev passwords:

| Role             | Email                      | Password   |
|------------------|---------------------------|------------|
| owner            | owner@store.com            | owner123   |
| manager          | manager@store.com          | manager123 |
| store_personnel  | personnel@store.com        | staff123   |

Hashes generated with `password_hash($plain, PASSWORD_BCRYPT)`.

## File Map (files created by this spec)

```
config/
  config.php
public/
  index.php
  .htaccess
  css/app.css                  (empty stub)
  js/pos.js                    (empty stub)
app/
  Core/
    Database.php
    Controller.php
    Router.php
  Controllers/
    AuthController.php
  Models/
    UserModel.php
  Views/
    layouts/
      main.php
      auth.php
    auth/
      login.php
    errors/
      404.php
      403.php
database/
  schema.sql
  seed.sql
```
