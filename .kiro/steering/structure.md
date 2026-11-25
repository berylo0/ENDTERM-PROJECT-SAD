# Project Structure

## Folder Layout

```
ENDTERM_PROJECT_SAD/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php        # Login, logout, session handling (Process 1.0)
│   │   ├── SaleController.php        # POS transactions (Process 3.0)
│   │   ├── InventoryController.php   # Stock management (Process 4.0)
│   │   ├── ProductController.php     # Product CRUD (Process 5.0)
│   │   └── UserController.php        # User management (Owner only)
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   ├── SaleModel.php
│   │   ├── SaleItemModel.php
│   │   └── InventoryModel.php
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── main.php              # Shared HTML shell (navbar, Bootstrap, footer)
│   │   │   └── auth.php              # Minimal layout for login page
│   │   ├── auth/
│   │   │   └── login.php
│   │   ├── sales/
│   │   │   ├── pos.php               # POS terminal view
│   │   │   └── receipt.php           # Post-sale receipt
│   │   ├── inventory/
│   │   │   ├── index.php             # Stock list
│   │   │   └── adjust.php            # Quantity adjustment form
│   │   ├── products/
│   │   │   ├── index.php             # Product list
│   │   │   ├── create.php            # Add product form
│   │   │   └── edit.php              # Edit product form
│   │   └── users/
│   │       ├── index.php             # User list (Owner only)
│   │       ├── create.php
│   │       └── edit.php
│   └── Core/
│       ├── Router.php                # URI parsing and controller dispatch
│       ├── Database.php              # PDO singleton
│       └── Controller.php            # Base controller (view renderer, auth helpers)
├── config/
│   └── config.php                   # DB credentials, app constants (never commit secrets)
├── database/
│   ├── schema.sql                    # Full table definitions
│   └── seed.sql                      # Sample data for development
├── public/
│   ├── index.php                     # Single front controller
│   ├── .htaccess                     # Rewrite all requests → index.php
│   ├── css/
│   │   └── app.css                   # Custom styles (Bootstrap overrides, POS layout)
│   └── js/
│       └── pos.js                    # Vanilla JS POS cart logic
└── .kiro/
    └── steering/                     # Kiro steering files (this folder)
```

## Routing Convention

URLs follow the pattern `/{resource}/{action}/{id}`:

| URL | Controller | Method |
|-----|-----------|--------|
| `/login` | `AuthController` | `login()` |
| `/logout` | `AuthController` | `logout()` |
| `/sales/pos` | `SaleController` | `pos()` |
| `/sales/process` | `SaleController` | `process()` |
| `/inventory` | `InventoryController` | `index()` |
| `/inventory/adjust/{id}` | `InventoryController` | `adjust()` |
| `/products` | `ProductController` | `index()` |
| `/products/create` | `ProductController` | `create()` |
| `/products/store` | `ProductController` | `store()` |
| `/products/edit/{id}` | `ProductController` | `edit()` |
| `/products/update/{id}` | `ProductController` | `update()` |
| `/products/delete/{id}` | `ProductController` | `delete()` |
| `/users` | `UserController` | `index()` |
| `/users/create` | `UserController` | `create()` |
| `/users/store` | `UserController` | `store()` |
| `/users/edit/{id}` | `UserController` | `edit()` |
| `/users/update/{id}` | `UserController` | `update()` |

## Key Files

- **`public/index.php`** — bootstraps the app: loads config, starts session, instantiates Router
- **`app/Core/Router.php`** — matches URI segments to controller/action, passes `{id}` as argument
- **`app/Core/Database.php`** — returns a shared PDO instance; reads credentials from `config/config.php`
- **`app/Core/Controller.php`** — base class with `render($view, $data)` and `requireRole($role)` helpers
- **`config/config.php`** — defines `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL`
- **`database/schema.sql`** — source of truth for table structure; update here first, then update models
