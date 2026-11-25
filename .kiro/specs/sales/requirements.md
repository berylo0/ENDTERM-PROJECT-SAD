# Requirements — Process 3.0: Record Sales (POS)

## Actors & Roles
- REQ-S.1: Only users with role `store_personnel` or `manager` may access the POS screen and process sales. Visiting `/sales/pos` while unauthenticated redirects to `/login`; any other role gets a 403.

## POS Screen

- REQ-S.2: `GET /sales/pos` renders the POS terminal view. The page loads all active products for the search panel.
- REQ-S.3: The product search field filters products by name or barcode. Filtering happens client-side in vanilla JS against the product data embedded in the page (no extra AJAX round-trip required).
- REQ-S.4: Clicking a product (or pressing Enter on a barcode match) adds it to the cart. If the product is already in the cart, its quantity increments by 1.
- REQ-S.5: Each cart row shows: product name, unit price, quantity input (editable), line subtotal, and a remove button.
- REQ-S.6: Quantity in a cart row can be edited directly; the running total updates immediately on change.
- REQ-S.7: Quantity must be a positive integer ≥ 1. If the user enters 0 or clears the field, the row is removed.
- REQ-S.8: A running total is displayed prominently and updates in real time whenever the cart changes.
- REQ-S.9: An "Amount Tendered" field accepts the cash amount the customer hands over. Change due is computed and displayed client-side before checkout is submitted.
- REQ-S.10: The "Checkout" button is disabled when the cart is empty or when Amount Tendered is less than the total.

## Checkout (POST)

- REQ-S.11: `POST /sales/process` accepts the cart as a JSON-encoded payload (hidden field `cart_data`) plus `amount_tendered`.
- REQ-S.12: The controller verifies the CSRF token before any other processing.
- REQ-S.13: Server-side validation:
  - Cart must not be empty.
  - Each item: `product_id` is a positive integer, `quantity` is a positive integer.
  - `amount_tendered` is numeric and ≥ computed total.
- REQ-S.14: For each item in the cart, the controller re-fetches current stock from `inventory`. If any product's `quantity_on_hand` is less than the requested quantity, the entire sale is rejected and the POS screen is re-rendered with a clear error naming the out-of-stock product(s).
- REQ-S.15: If all stock checks pass, the sale is saved inside a single PDO transaction:
  1. `INSERT INTO sales` — record `user_id`, `total_amount`, `amount_tendered`, `change_given`, `created_at`.
  2. `INSERT INTO sale_items` — one row per cart item with `sale_id`, `product_id`, `quantity`, `unit_price`, `subtotal`.
  3. `UPDATE inventory SET quantity_on_hand = quantity_on_hand - ?` for each item.
  4. `COMMIT`. On any exception, `ROLLBACK` and re-render POS with a generic error.
- REQ-S.16: Unit price stored in `sale_items.unit_price` is read from the `products` table at checkout time (not trusted from the client payload).
- REQ-S.17: On success, redirect to `GET /sales/receipt/{sale_id}`.

## Receipt

- REQ-S.18: `GET /sales/receipt/{id}` renders a receipt view for the given sale.
- REQ-S.19: Receipt shows: sale ID, date/time, cashier name, itemized list (product name, qty, unit price, subtotal), total, amount tendered, change.
- REQ-S.20: A "New Sale" button returns to `/sales/pos` and clears the cart.
- REQ-S.21: The receipt is accessible only to authenticated users with the allowed roles; it does not require the sale to belong to the current user (managers may view any receipt).

## Models

- REQ-S.22: `SaleModel` handles all reads/writes to `sales` and `sale_items`. No SQL in the controller or view.
- REQ-S.23: `ProductModel::getAllActive(): array` returns all products where `is_active = 1`, ordered by name.
- REQ-S.24: `ProductModel::findById(int $id): ?array` returns a single product row.
- REQ-S.25: `InventoryModel::getByProductId(int $productId): ?array` returns the inventory row for a product.
- REQ-S.26: `InventoryModel::deductStock(PDO $pdo, int $productId, int $qty): void` executes the UPDATE inside a passed-in transaction connection.
- REQ-S.27: `SaleModel::create(PDO $pdo, array $saleData): int` inserts the sale row and returns the new ID.
- REQ-S.28: `SaleModel::createItems(PDO $pdo, int $saleId, array $items): void` inserts all sale_item rows.
- REQ-S.29: `SaleModel::findById(int $id): ?array` returns the sale row.
- REQ-S.30: `SaleModel::getItemsBySaleId(int $saleId): array` returns all sale_items joined with product name.

## General

- REQ-S.31: All output in views escaped with `htmlspecialchars()`.
- REQ-S.32: Cart state lives entirely in the browser (vanilla JS + hidden field on submit); no server-side cart session.
- REQ-S.33: The POS page uses the `main` layout. The receipt page uses the `main` layout.
