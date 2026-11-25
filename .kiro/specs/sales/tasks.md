# Tasks — Process 3.0: Record Sales (POS)

## Task 1 — ProductModel
- [ ] Create (or extend) `app/Models/ProductModel.php`:
  - Constructor accepts a PDO instance.
  - `getAllActive(): array` — `SELECT * FROM products WHERE is_active = 1 ORDER BY name`.
  - `findById(int $id): ?array` — prepared SELECT by primary key, return row or null.

## Task 2 — InventoryModel
- [ ] Create `app/Models/InventoryModel.php`:
  - Constructor accepts a PDO instance.
  - `getByProductId(int $productId): ?array` — SELECT inventory row for the given product.
  - `deductStock(PDO $pdo, int $productId, int $qty): void` — `UPDATE inventory SET quantity_on_hand = quantity_on_hand - :qty, last_updated = NOW() WHERE product_id = :pid`. Uses the passed-in `$pdo` (transaction connection), not `Database::getInstance()`.

## Task 3 — SaleModel
- [ ] Create `app/Models/SaleModel.php`:
  - Constructor accepts a PDO instance.
  - `create(PDO $pdo, array $data): int` — INSERT into `sales` (`user_id`, `total_amount`, `amount_tendered`, `change_given`, `created_at`); return `lastInsertId()`.
  - `createItems(PDO $pdo, int $saleId, array $items): void` — loop INSERT into `sale_items` for each item array (`product_id`, `quantity`, `unit_price`, `subtotal`).
  - `findById(int $id): ?array` — SELECT sale row by id.
  - `getItemsBySaleId(int $saleId): array` — SELECT `sale_items` JOIN `products` ON `product_id` to include `products.name`; ordered by `sale_items.id`.

## Task 4 — SaleController: pos()
- [ ] Create `app/Controllers/SaleController.php` extending `App\Core\Controller`.
- [ ] Implement `pos(): void`:
  - Call `requireRole(['store_personnel', 'manager'])`.
  - Instantiate `ProductModel`, call `getAllActive()`.
  - Call `render('sales/pos', ['products' => $products])`.

## Task 5 — POS View
- [ ] Create `app/Views/sales/pos.php`:
  - Two-column Bootstrap 5 layout: products panel (col-5) + cart panel (col-7).
  - Products panel: search input (`id="product-search"`), product cards grid. Each card has `data-id`, `data-name`, `data-price` attributes.
  - Cart panel: `<table id="cart-table">` with columns Name, Price, Qty, Subtotal, Remove. Empty state row shown when cart is empty.
  - Below table: Total (`id="cart-total"`), Amount Tendered input (`id="amount-tendered"`), Change display (`id="change-due"`).
  - POST form `action="/sales/process" method="POST"`:
    - CSRF hidden field `<?= htmlspecialchars($this->csrf_token()) ?>`.
    - Hidden field `name="cart_data" id="cart-data"`.
    - Hidden field `name="amount_tendered" id="amount-tendered-hidden"`.
    - Submit button `id="checkout-btn"` disabled by default.
  - Display `$error` in `div.alert.alert-danger` if set.
  - Display `$stockErrors[]` as a list in `div.alert.alert-warning` if set.
  - Include `<script src="/js/pos.js">` before `</body>`.

## Task 6 — POS JavaScript (`pos.js`)
- [ ] Create `public/js/pos.js` with the following (vanilla JS, no libraries):
  - `cart` array: `[{ id, name, price, qty }, ...]`.
  - `addToCart(id, name, price)` — push new item or increment qty if already in cart.
  - `removeFromCart(index)` — splice from array, re-render.
  - `updateQty(index, newQty)` — update qty; remove item if newQty < 1.
  - `renderCart()` — rebuild `#cart-table` tbody from `cart` array; show empty-state row when cart is empty.
  - `computeTotal()` — reduce cart to sum of `price * qty`, rounded to 2 decimals.
  - `updateTotals()` — update `#cart-total`, compute change from `#amount-tendered` value, update `#change-due`, enable/disable `#checkout-btn` (disabled when cart empty OR tendered < total).
  - `filterProducts(query)` — show/hide product cards by matching lowercased name or barcode against query.
  - `serializeCart()` — write `JSON.stringify(cart.map(i => ({id: i.id, qty: i.qty})))` to `#cart-data`; copy `#amount-tendered` value to `#amount-tendered-hidden`.
  - Event listeners:
    - Each product card: `click` → `addToCart()`.
    - `#product-search`: `input` → `filterProducts()`.
    - Cart qty inputs (delegated on `#cart-table`): `change` → `updateQty()`.
    - Remove buttons (delegated): `click` → `removeFromCart()`.
    - `#amount-tendered`: `input` → `updateTotals()`.
    - Form `submit`: call `serializeCart()`, then allow submit.
  - Call `renderCart()` and `updateTotals()` on page load.

## Task 7 — SaleController: process()
- [ ] Implement `process(): void` in `SaleController`:
  - `requireRole(['store_personnel', 'manager'])`.
  - `csrf_verify()`.
  - Reject non-POST with redirect to `/sales/pos`.
  - Decode `$_POST['cart_data']` with `json_decode()`; validate it is a non-empty array.
  - Validate `$_POST['amount_tendered']` is numeric and positive.
  - For each cart item validate `id` is positive int and `qty` is positive int; reject on failure.
  - Re-fetch each product via `ProductModel::findById()`; collect unit prices (reject if product not found or not active).
  - Compute server-side total = sum of `unit_price * qty`.
  - Validate `amount_tendered >= total`; re-render POS with error if not.
  - Stock check: call `InventoryModel::getByProductId()` for each item; collect items where `quantity_on_hand < qty` into `$stockErrors`.
  - If `$stockErrors` not empty: re-render `sales/pos` with `$products`, `$stockErrors`.
  - Open transaction on `Database::getInstance()`, call `SaleModel::create()`, `SaleModel::createItems()`, `InventoryModel::deductStock()` for each item; commit or rollback.
  - On success: `redirect('/sales/receipt/' . $saleId)`.
  - On exception: rollback, re-render POS with generic `$error`.

## Task 8 — SaleController: receipt()
- [ ] Implement `receipt(int $id): void` in `SaleController`:
  - `requireRole(['store_personnel', 'manager'])`.
  - `SaleModel::findById($id)` — 404 if not found.
  - `SaleModel::getItemsBySaleId($id)`.
  - `render('sales/receipt', ['sale' => $sale, 'items' => $items])`.

## Task 9 — Receipt View
- [ ] Create `app/Views/sales/receipt.php`:
  - Centered Bootstrap card, print-friendly layout.
  - Header: app name, "Sale #`{id}`", formatted date/time (`created_at`), cashier name (from `$sale['user_name']` or join in model).
  - Items table: Name, Qty, Unit Price, Subtotal — all values escaped.
  - Footer rows: Total, Amount Tendered, Change — all from `$sale`.
  - "New Sale" button linking to `/sales/pos`.
  - Optional: `<button onclick="window.print()">` Print button.

## Task 10 — Router Registration
- [ ] Confirm `app/Core/Router.php` handles these routes (add if missing):
  - `GET  /sales/pos`         → `SaleController@pos`
  - `POST /sales/process`     → `SaleController@process`
  - `GET  /sales/receipt/{id}`→ `SaleController@receipt`

## Task 11 — Smoke Test
- [ ] Log in as `store_personnel`; confirm `/sales/pos` loads with product grid.
- [ ] Search for a product by name; confirm cards filter correctly.
- [ ] Add two products to cart; confirm running total updates.
- [ ] Edit quantity in cart; confirm subtotal and total recalculate.
- [ ] Enter amount tendered less than total; confirm Checkout button stays disabled.
- [ ] Enter valid amount tendered; confirm Checkout button enables and change is shown.
- [ ] Submit checkout; confirm sale and items appear in `sales` and `sale_items` tables.
- [ ] Confirm `inventory.quantity_on_hand` decreased by correct amounts.
- [ ] Confirm receipt view shows correct sale data.
- [ ] Manually set a product's stock to 0; attempt to add it to a sale; confirm blocked with error message.
- [ ] Confirm `store_personnel` cannot access `/users`; confirm 403 shown.
