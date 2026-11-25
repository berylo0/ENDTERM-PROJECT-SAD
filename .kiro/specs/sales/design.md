# Design — Process 3.0: Record Sales (POS)

## Flow Diagram

```
GET /sales/pos
      │
      ▼
SaleController::pos()
  requireRole(['store_personnel','manager'])
  ProductModel::getAllActive()  ──▶  $products[]
      │
      ▼
  render('sales/pos', ['products' => $products])
      │
      ▼
  View: pos.php
    - Renders product grid (data-id, data-name, data-price on each card)
    - Search input filters cards via JS
    - Cart table (empty on load)
    - Total, Amount Tendered, Change fields
    - Hidden #cart-data input (JSON)
    - POST form to /sales/process


User interacts (add, edit qty, remove)  ──▶  pos.js updates cart array + DOM


User clicks Checkout
      │
      ▼
POST /sales/process
      │
SaleController::process()
  csrf_verify()
  parse + validate $_POST['cart_data'] (JSON decode)
  validate amount_tendered
      │
      ├── validation fails ──▶ redirect /sales/pos (flash error)
      │
      ▼
  foreach item: ProductModel::findById($id)       // re-fetch price
                InventoryModel::getByProductId()  // stock check
      │
      ├── insufficient stock ──▶ render pos.php with $stockErrors[]
      │
      ▼
  $pdo = Database::getInstance()
  $pdo->beginTransaction()
      │
      ├── SaleModel::create($pdo, $saleData)   → $saleId
      ├── SaleModel::createItems($pdo, $saleId, $items)
      ├── foreach item: InventoryModel::deductStock($pdo, $productId, $qty)
      │
      ├── exception ──▶ $pdo->rollBack() ──▶ render pos.php with $error
      │
      ▼
  $pdo->commit()
  redirect('/sales/receipt/' . $saleId)


GET /sales/receipt/{id}
      │
SaleController::receipt($id)
  requireRole([...])
  SaleModel::findById($id)
  SaleModel::getItemsBySaleId($id)
      │
      ▼
  render('sales/receipt', [...])
```

## JavaScript Cart Design (`public/js/pos.js`)

```
State:
  cart = []   // [{ id, name, price, qty }]

Functions:
  addToCart(id, name, price)       // push or increment
  removeFromCart(index)            // splice
  updateQty(index, newQty)         // set or remove if 0
  renderCart()                     // rebuild DOM table
  computeTotal()                   // sum price*qty
  updateTotals()                   // update total, change, enable/disable btn
  serializeCart()                  // JSON.stringify → hidden input
  filterProducts(query)            // show/hide product cards

Events:
  product card click    → addToCart()
  search input          → filterProducts()
  qty input change      → updateQty()
  remove btn click      → removeFromCart()
  amount_tendered input → updateTotals()
  form submit           → serializeCart() then allow submit
```

No external libraries. All DOM manipulation via vanilla JS (`querySelector`, `innerHTML`, `addEventListener`).

## Cart Submission Payload

Hidden field `cart_data` contains a JSON array:

```json
[
  { "id": 3, "qty": 2 },
  { "id": 7, "qty": 1 }
]
```

Only `id` and `qty` are trusted from the client. Price and product name are always re-fetched server-side.

## SaleController Methods

```php
class SaleController extends Controller
{
    public function pos(): void
    public function process(): void
    public function receipt(int $id): void
}
```

## Model Method Signatures

```php
// ProductModel
getAllActive(): array                        // SELECT * WHERE is_active=1 ORDER BY name
findById(int $id): ?array

// InventoryModel
getByProductId(int $productId): ?array
deductStock(PDO $pdo, int $productId, int $qty): void

// SaleModel
create(PDO $pdo, array $data): int
  // $data keys: user_id, total_amount, amount_tendered, change_given
createItems(PDO $pdo, int $saleId, array $items): void
  // $items: [['product_id','quantity','unit_price','subtotal'], ...]
findById(int $id): ?array
getItemsBySaleId(int $saleId): array
  // JOINs sale_items → products to include product name
```

## POS View Layout (Bootstrap 5)

```
┌─────────────────────────────────────────────────────────────┐
│  Navbar (from main layout)                                  │
├────────────────────────┬────────────────────────────────────┤
│  PRODUCTS PANEL (col-5)│  CART PANEL (col-7)                │
│                        │                                    │
│  [Search input]        │  Cart Items Table                  │
│                        │  ┌──────┬──────┬────┬───────┬───┐  │
│  ┌────┐ ┌────┐ ┌────┐  │  │ Name │Price │Qty │Subtot.│ X │  │
│  │Prod│ │Prod│ │Prod│  │  ├──────┼──────┼────┼───────┼───┤  │
│  └────┘ └────┘ └────┘  │  │ ...  │      │[n] │       │[x]│  │
│  ┌────┐ ┌────┐ ┌────┐  │  └──────┴──────┴────┴───────┴───┘  │
│  │Prod│ │Prod│ │Prod│  │                                    │
│  └────┘ └────┘ └────┘  │  Total:         ₱ 0.00            │
│                        │  Amount Tendered: [_______]        │
│                        │  Change:          ₱ 0.00           │
│                        │                                    │
│                        │  [   CHECKOUT   ] (disabled)       │
└────────────────────────┴────────────────────────────────────┘
```

## Receipt View Layout

```
┌─────────────────────────────────────────┐
│  STORE NAME                             │
│  Sale #42  |  2025-06-01 14:32          │
│  Cashier: Juan dela Cruz                │
├─────────────────────────────────────────┤
│  Item           Qty   Price   Subtotal  │
│  ─────────────────────────────────────  │
│  Coke 1.5L       2   ₱45.00   ₱90.00   │
│  Chippy          3   ₱15.00   ₱45.00   │
├─────────────────────────────────────────┤
│  TOTAL:                      ₱135.00   │
│  Amount Tendered:            ₱200.00   │
│  Change:                      ₱65.00   │
└─────────────────────────────────────────┘
  [ New Sale ]
```

## Files Created by This Spec

```
app/
  Controllers/
    SaleController.php
  Models/
    SaleModel.php
    ProductModel.php        (getAllActive + findById; file may already exist from foundation)
    InventoryModel.php      (getByProductId + deductStock)
  Views/
    sales/
      pos.php
      receipt.php
public/
  js/
    pos.js
```
