# Requirements — Store Sales and Inventory System

## Overview

A web-based Sales and Inventory System for a single store, running on XAMPP (Apache + MySQL, PHP 8, no framework). It implements a subset of the Level-1 DFD processes for this iteration: login with roles (1), Product management (4.0), Record Sales (1.0), Stock monitoring (5.0), and Receipt printing (3.0). The database schema includes all four data stores (D1–D4) so the deferred processes (2.0, 6.0, 7.0, 8.0) can be added later without migration.

- Base URL: `http://localhost/sales-inventory/public`
- Stack: Plain PHP 8 + PDO (prepared statements only), MySQL, Bootstrap 5, vanilla JS
- Architecture: Strict MVC (Models = DB access only; Views = templates, no SQL/logic; Controllers = request handling, validation, model calls)
- Security: session login with roles, CSRF tokens on all POST forms, `htmlspecialchars` on all output, `password_hash`/`password_verify`

## Actors and Roles

| Role | Permissions |
|---|---|
| store_personnel | Record sales, add/update products, monitor stock, print receipts |
| manager | Monitor stock (full access to the same screens as store personnel) |
| owner | View and print receipts/invoices |

## User Stories and Acceptance Criteria

### US-1 Foundation and Authentication

**US-1.1 Login**
As any user (store personnel, manager, owner), I want to log in with a username and password so that I can access the system according to my role.

Acceptance criteria:
- AC1: A login page exists at the base URL; unauthenticated users are redirected there from any protected page.
- AC2: Login succeeds only with a valid username and the correct password (verified with `password_verify`); a generic error is shown otherwise (no hint about which field was wrong).
- AC3: On success, the user's id, username, and role are stored in the session and the user is redirected to the dashboard.
- AC4: A "Logout" control destroys the session and returns the user to the login page.

**US-1.2 Role-based access**
As the system, I must restrict each page to the roles allowed to use it.

Acceptance criteria:
- AC1: Every route declares its allowed roles; a disallowed user receives "403 Forbidden" rather than the page.
- AC2: Products and POS pages require store_personnel or manager; receipts are viewable by store_personnel, manager, and owner; stock list is viewable by all three roles.
- AC3: Owner (having no data-entry duties) is blocked from product create/edit/delete and POS checkout with 403.

**US-1.3 CSRF protection**
As the system, I must reject forged form submissions.

Acceptance criteria:
- AC1: Every POST form embeds a per-session CSRF token; submissions with a missing/mismatched token are rejected with an error and no side effects.
- AC2: The token is regenerated on login.

### US-2 Product Management (Process 4.0 — Add and Update Products)

**US-2.1 List products**
As store personnel or a manager, I want a paginated list of products so I can see what the store sells.

Acceptance criteria:
- AC1: The list shows name, SKU, category, price, current stock quantity, and reorder level.
- AC2: A search box filters by name or SKU (GET, no SQL injection; partial match allowed).
- AC3: Each row offers Edit; the list is reachable from the dashboard navigation.

**US-2.2 Add product**
As store personnel or a manager, I want to add a product with name, SKU, category, price, reorder level, and an opening stock quantity.

Acceptance criteria:
- AC1: All fields are required; SKU is unique — submitting a duplicate SKU shows a validation error, not a crash.
- AC2: Price is a non-negative decimal; quantity and reorder level are non-negative integers. Invalid input is rejected with field-level messages.
- AC3: On success, one row is created in `products`, one row in `inventory` (D3) with the opening quantity, and a confirmation is shown.
- AC4: The form re-displays the entered values when validation fails.

**US-2.3 Edit product**
As store personnel or a manager, I want to update a product's name, SKU, category, price, and reorder level (stock quantity is managed by sales and purchases, not edited here).

Acceptance criteria:
- AC1: Editing an unknown id shows "product not found" rather than a crash.
- AC2: SKU uniqueness is enforced on edit (excluding the row itself).
- AC3: On success, an update confirmation is shown (matching DFD flow 4.0 -> Update confirmation).

**US-2.4 Deactivate/delete product**
As store personnel or a manager, I want to deactivate a product so it no longer appears in the POS while its past sales remain intact.

Acceptance criteria:
- AC1: A product can be deactivated (soft delete via `is_active = 0`); deactivated products are excluded from POS search but retain their sales history (D1 untouched).
- AC2: Deactivation requires confirmation and a valid CSRF token.
- AC3: Deactivated products can be re-activated.

### US-3 Record Sales — POS (Process 1.0)

**US-3.1 Product search**
As store personnel or a manager, I want to search active products by name or SKU in the POS screen and click one to add it to the cart.

Acceptance criteria:
- AC1: Search is AJAX (vanilla JS) against an endpoint that returns product id, name, SKU, price, and available stock.
- AC2: Only active products are returned; SQL injection is impossible (prepared statements).
- AC3: Results appear while typing (debounced) or on submit.

**US-3.2 Cart and running total**
As the user at the POS, I want a cart where I can change quantities and see the running total update.

Acceptance criteria:
- AC1: Adding a product already in the cart increments its quantity instead of duplicating the row.
- AC2: Quantity is editable and removable; the line total and grand total recalculate immediately in the browser.
- AC3: The cart cannot hold a quantity greater than the current stock for any line (client-side guard).

**US-3.3 Checkout**
As store personnel or a manager, I want to complete the sale so stock is deducted and the sale is recorded.

Acceptance criteria:
- AC1: On checkout, the sale and all its items are written in a single database transaction: `sales` + `sale_items` (D1) and stock deduction in `inventory` (D3).
- AC2: If any line's requested quantity exceeds current stock at commit time, the transaction rolls back, no stock changes, and the user sees "insufficient stock for <product>" (the sale is blocked).
- AC3: Stock deduction is atomic and re-validated inside the transaction (`UPDATE ... SET quantity = quantity - ? WHERE product_id = ? AND quantity >= ?`), so two simultaneous checkouts cannot oversell.
- AC4: Sale total is stored and recalculated server-side from item prices; the client's total is not trusted.
- AC5: On success, a sales confirmation page is shown with sale number, items, quantities, unit prices, and total (matching DFD flow 1.0 -> Sales confirmation), plus a link to the receipt.

### US-4 Monitor Stock (Process 5.0)

**US-4.1 Stock list**
As store personnel, manager, or owner, I want a list of current stock levels per product.

Acceptance criteria:
- AC1: The list shows SKU, name, quantity on hand, and reorder level, sourced from D3 joined to D2.
- AC2: A search box filters by name or SKU.
- AC3: Every row whose quantity <= reorder level is visually highlighted as LOW STOCK (a clear color/badge visible against the page).

**US-4.2 Low stock visibility**
As a manager, I want to see at a glance which products need restocking.

Acceptance criteria:
- AC1: The stock page shows a count of low-stock products.
- AC2: A filter toggle can show only low-stock items.

### US-5 Print Receipts (Process 3.0)

**US-5.1 Receipt page**
As store personnel, manager, or owner, I want a print-friendly receipt for a given sale.

Acceptance criteria:
- AC1: The receipt is reachable by sale id (e.g. `/receipts/{id}`) and by a button from the sales confirmation.
- AC2: It shows store name, sale number, date/time, cashier (username), item lines (name, qty, unit price, line total), and grand total, reading from D1.
- AC3: The page is print-friendly: plain layout, a Print button calling `window.print()`, and `@media print` rules that hide navigation and the button.
- AC4: An unknown sale id shows "sale not found", not a crash or an empty receipt.
- AC5: Only the three roles may open a receipt (per the DFD, the receipt copy also goes to the Owner).

## Non-Functional Requirements

- NFR-1: All SQL uses PDO prepared statements; no string-interpolated SQL.
- NFR-2: All dynamic output is passed through `htmlspecialchars` (a shared `e()` helper may be used in views).
- NFR-3: Passwords stored with `password_hash` (bcrypt); never logged or echoed.
- NFR-4: Works out of the box on a stock XAMPP install: `public/.htaccess` routes all requests to `public/index.php`; `config/config.php` holds DB credentials for a local database named `sales_inventory`.
- NFR-5: No client-side storage of prices as a source of truth; the server recalculates.
- NFR-6: No external JS/CSS dependencies beyond Bootstrap 5 (CDN allowed) — vanilla JS only.

## Out of Scope for This Iteration (schema only)

- 2.0 View Past Sales
- 6.0 View Sales Reports
- 7.0 Record Supplier Purchases
- 8.0 View Inventory Report

Tables `supplier_purchases` and `purchase_items` (D4) exist in `schema.sql` but have no UI, routes, or controllers in this build. Nothing outside the scope above is to be added.
