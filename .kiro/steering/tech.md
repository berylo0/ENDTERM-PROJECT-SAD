# Tech Stack & Constraints

## Runtime Environment

- **Server:** XAMPP (Apache + MySQL) on Windows
- **Project root:** `htdocs/ENDTERM_PROJECT_SAD` (maps to the repo root)
- **Public web root:** `public/` — only this folder is exposed to the browser
- **Entry point:** `public/index.php` (single front controller)

## Language & Backend

- **PHP 8** — plain PHP only, no framework (no Laravel, Slim, etc.)
- **No Composer** unless a dependency is strictly unavoidable; if added, document the reason
- **Database:** MySQL accessed exclusively through **PDO with prepared statements**
  - No `mysqli_*` functions, no raw string interpolation in queries
  - PDO connection lives in `app/Core/Database.php`

## Frontend

- **Bootstrap 5** for all UI layout and components (CDN link, no npm build step)
- **Vanilla JS** for POS cart interactions (add item, remove item, update qty, compute totals)
- No jQuery, no frontend framework

## Architecture: Strict MVC

| Layer | Location | Responsibility |
|-------|----------|----------------|
| Models | `app/Models/` | Database access only — queries, data return. No HTML, no `$_POST` |
| Views | `app/Views/` | HTML/PHP templates only — no SQL, no business logic |
| Controllers | `app/Controllers/` | Handle requests, validate input, call models, pass data to views |
| Core | `app/Core/` | Router, Database singleton, base Controller class |

Violations of this separation (SQL in a View, HTML in a Model, etc.) must not be introduced.

## Routing

- `.htaccess` in `public/` rewrites all requests to `index.php`
- `app/Core/Router.php` parses the URI and dispatches to the correct Controller method
- One controller per resource (e.g., `ProductController`, `SaleController`, `InventoryController`)

## Security

- **CSRF token** required on every POST form — generate in session, verify in controller before processing
- **Output escaping:** all user-supplied data rendered in views must go through `htmlspecialchars()`
- **Session-based auth:** `$_SESSION['user_id']` and `$_SESSION['role']` set on login
- Role checks performed at the top of every controller method that requires a specific role
- Passwords stored with `password_hash()` / verified with `password_verify()`

## Database Files

- `database/schema.sql` — full table definitions (run once to create schema)
- `database/seed.sql` — sample/initial data for development

## Conventions

- Class names: `CamelCase` (e.g., `ProductController`, `ProductModel`)
- File names match class names exactly (e.g., `ProductController.php`)
- Methods: `camelCase`
- Database columns: `snake_case`
- One class per file; no procedural include chains in app logic
