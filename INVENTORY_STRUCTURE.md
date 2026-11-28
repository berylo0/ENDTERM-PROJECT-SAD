# 📂 Inventory System File Structure

## 🗂️ Complete File Organization

```
ENDTERM-PROJECT-SAD/
│
├── app/
│   ├── Controllers/
│   │   ├── InventoryController.php          ✨ NEW - Main inventory logic
│   │   ├── ProductController.php             (existing)
│   │   ├── SaleController.php                (existing)
│   │   └── AuthController.php                (existing)
│   │
│   ├── Models/
│   │   ├── ProductModel.php                  ✨ NEW - Database operations
│   │   └── UserModel.php                     (existing)
│   │
│   ├── Views/
│   │   ├── inventory/                        ✨ NEW FOLDER
│   │   │   └── index.php                     ✨ NEW - Main inventory page
│   │   │
│   │   ├── products/
│   │   │   └── index.php                     (existing)
│   │   │
│   │   ├── sales/
│   │   │   └── pos.php                       (existing)
│   │   │
│   │   ├── auth/
│   │   │   └── login.php                     (existing)
│   │   │
│   │   ├── layouts/
│   │   │   ├── main.php                      (existing, has Inventory link)
│   │   │   └── auth.php                      (existing)
│   │   │
│   │   └── errors/
│   │       ├── 403.php                       (existing)
│   │       └── 404.php                       (existing)
│   │
│   └── Core/
│       ├── Router.php                        📝 UPDATED - Added inventory routing
│       ├── Controller.php                    (existing)
│       └── Database.php                      (existing)
│
├── public/
│   ├── css/
│   │   └── app.css                           ✨ COMPLETELY REWRITTEN - Full styling
│   │
│   ├── js/
│   │   ├── inventory.js                      ✨ NEW - Inventory interactions
│   │   └── pos.js                            (existing)
│   │
│   ├── index.php                             (existing - entry point)
│   └── .htaccess                             (existing)
│
├── database/
│   ├── schema.sql                            📝 UPDATED - Added category column
│   ├── seed.sql                              📝 UPDATED - 25 motorcycle parts
│   ├── add_category_column.sql               ✨ NEW - Migration script
│   └── SETUP_INSTRUCTIONS.md                 ✨ NEW - Setup guide
│
├── config/
│   └── config.php                            (existing)
│
├── INVENTORY_README.md                       ✨ NEW - Feature documentation
├── INVENTORY_FEATURES.md                     ✨ NEW - Feature summary
├── INVENTORY_STRUCTURE.md                    ✨ NEW - This file
├── requirements.md                           (existing)
├── design.md                                 (existing)
└── tasks.md                                  (existing)
```

## 📝 Legend
- ✨ NEW - Newly created file
- 📝 UPDATED - Modified existing file
- (existing) - Unchanged file

---

## 🔄 Data Flow

```
User Request
    ↓
Router.php (routes /inventory to InventoryController)
    ↓
InventoryController.php (handles business logic)
    ↓
ProductModel.php (database queries)
    ↓
Database (products + inventory tables)
    ↓
ProductModel.php (returns data)
    ↓
InventoryController.php (prepares data for view)
    ↓
app/Views/inventory/index.php (displays HTML)
    ↓
layouts/main.php (wraps in layout with navbar)
    ↓
Browser
    ↓
inventory.js (handles user interactions)
```

---

## 🎯 Key Components

### Backend (PHP)

**1. InventoryController.php**
```php
class InventoryController extends Controller
{
    // Actions:
    index()         → Display all products
    add()           → Add new product (POST)
    updateStock()   → Update stock (POST)
    delete()        → Soft delete product (POST)
}
```

**2. ProductModel.php**
```php
class ProductModel
{
    // Methods:
    getAllWithInventory()     → Get all products + stock
    getById($id)              → Get single product
    create($data)             → Insert new product
    createInventory()         → Add inventory record
    updateStock()             → Update stock quantity
    delete($id)               → Soft delete
    getByCategory($category)  → Filter by category
    formatCategory($cat)      → Format display name
}
```

### Frontend

**3. index.php (View)**
- Header with Add Product button
- Flash messages (success/error)
- Category filter tabs
- Product cards grid
- Add Product modal
- Update Stock modal
- Delete confirmation form

**4. inventory.js**
- Modal open/close functions
- Confirmation dialogs
- Auto-dismiss alerts
- Keyboard shortcuts

**5. app.css**
- Global styles (buttons, forms, alerts)
- Inventory-specific styles
- Product card design
- Modal styling
- Responsive breakpoints

### Database

**6. Products Table Schema**
```sql
CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    description TEXT,
    category    ENUM(...) NOT NULL,  ← NEW COLUMN
    barcode     VARCHAR(100) UNIQUE,
    price       DECIMAL(10,2) NOT NULL,
    is_active   TINYINT(1) DEFAULT 1,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

**7. Inventory Table Schema**
```sql
CREATE TABLE inventory (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    product_id       INT NOT NULL UNIQUE,
    quantity_on_hand INT DEFAULT 0,
    reorder_level    INT DEFAULT 10,
    last_updated     TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

---

## 🛣️ Routing

### URL Patterns

| URL | Controller | Action | Description |
|-----|------------|--------|-------------|
| `/inventory` | InventoryController | index() | Display inventory page |
| `/inventory?category=tires` | InventoryController | index() | Filter by category |
| `/inventory/add` | InventoryController | add() | Add new product |
| `/inventory/updateStock` | InventoryController | updateStock() | Update stock |
| `/inventory/delete` | InventoryController | delete() | Delete product |

### How Router Works

1. User visits `/inventory`
2. Router strips base path
3. Segments: `['inventory']`
4. Controller: `inventory` → `InventoryController`
5. Action: (none) → defaults to `index`
6. Calls: `InventoryController->index()`

---

## 🎨 Styling Architecture

### CSS Organization

```css
/* app.css structure */

1. Global Styles
   - Reset/normalize
   - CSS variables (colors)
   - Body defaults

2. Component Styles
   - Buttons (.btn, .btn-primary, etc.)
   - Forms (.form-group, .form-control)
   - Alerts (.alert, .alert-success)
   - Badges (.badge, .badge-warning)

3. Inventory Specific
   - Container (.inventory-container)
   - Header (.inventory-header)
   - Category tabs (.category-filter)
   - Product cards (.product-card)
   - Modals (.modal, .modal-content)

4. Responsive
   - Mobile breakpoints (@media)
   - Tablet adjustments
   - Touch-friendly sizing
```

### Color Scheme

```css
:root {
    --primary-color: #2563eb;      /* Blue */
    --danger-color: #dc2626;       /* Red */
    --success-color: #16a34a;      /* Green */
    --warning-color: #ea580c;      /* Orange */
    --text-dark: #1e293b;          /* Dark gray */
    --text-light: #64748b;         /* Light gray */
    --bg-light: #f8fafc;           /* Light background */
}
```

---

## 🔐 Security Layers

1. **Router Level**
   - Input sanitization
   - URL validation

2. **Controller Level**
   - `requireRole()` - Access control
   - `csrf_verify()` - CSRF protection
   - Input validation

3. **Model Level**
   - Prepared statements
   - Type hinting
   - SQL injection prevention

4. **View Level**
   - `htmlspecialchars()` - XSS protection
   - Conditional rendering by role

---

## 📊 Database Relationships

```
users
  ↓ (user_id)
sales
  ↓ (sale_id)
sale_items → (product_id) → products ← (product_id) ← inventory
                              ↑
                        (product_id)
                              ↑
                        purchase_items
```

For inventory, we primarily use:
- **products** table (product info)
- **inventory** table (stock levels)

---

## 🚀 Execution Flow Example

### Adding a Product

1. **User clicks "Add Product" button**
   ```javascript
   openAddProductModal() // inventory.js
   ```

2. **Modal opens, user fills form**

3. **User submits form**
   ```html
   POST /inventory/add
   ```

4. **Router processes request**
   ```php
   Router->dispatch('/inventory/add', 'POST')
   ```

5. **Controller validates and processes**
   ```php
   InventoryController->add()
     → csrf_verify()
     → validate inputs
     → ProductModel->create()
     → ProductModel->createInventory()
     → redirect with success message
   ```

6. **Database updated**
   ```sql
   INSERT INTO products ...
   INSERT INTO inventory ...
   ```

7. **User redirected to /inventory**

8. **Success message displayed**
   ```php
   $_SESSION['success'] shown in view
   Auto-dismissed after 5 seconds
   ```

---

## 📱 Responsive Breakpoints

```css
/* Desktop: > 768px */
.products-grid {
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
}

/* Tablet/Mobile: ≤ 768px */
@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    .inventory-header {
        flex-direction: column;
    }
    .category-tabs {
        overflow-x: auto;
    }
}
```

---

## ✅ What to Check After Setup

### File Verification

```bash
# Check all new files exist
ls app/Controllers/InventoryController.php
ls app/Models/ProductModel.php
ls app/Views/inventory/index.php
ls public/js/inventory.js
ls public/css/app.css
```

### Database Verification

```sql
-- Check category column exists
DESCRIBE products;

-- Should show: category ENUM(...) 

-- Check products exist
SELECT COUNT(*) FROM products WHERE is_active = 1;

-- Should return: 25

-- Check inventory linked
SELECT COUNT(*) FROM inventory;

-- Should return: 25
```

### Browser Test Checklist

- [ ] Navigate to `/inventory`
- [ ] See all 25 products
- [ ] Click category tabs
- [ ] Products filter correctly
- [ ] Click "Add Product" button
- [ ] Modal opens
- [ ] Fill form and submit
- [ ] Product appears in list
- [ ] Click "Update Stock"
- [ ] Stock updates
- [ ] Try on mobile device
- [ ] Responsive layout works

---

## 🎓 Learning Resources

### Understand the Code

1. **Start with Router.php** - See how URLs map to controllers
2. **Read InventoryController.php** - Understand business logic
3. **Check ProductModel.php** - Learn database queries
4. **Study index.php view** - See HTML structure
5. **Review app.css** - Understand styling approach
6. **Read inventory.js** - Learn JavaScript interactions

### Modify the System

**Add a new field:**
1. Update database schema (add column)
2. Update ProductModel (add to queries)
3. Update InventoryController (handle in validation)
4. Update view (add form field)
5. Update CSS if needed

**Add a new action:**
1. Add method to InventoryController
2. Add route handling if needed
3. Create form in view
4. Add JavaScript if interactive

---

## 📞 Quick Reference

**Main URLs:**
- Inventory: `/inventory`
- Add Product: `/inventory/add` (POST)
- Update Stock: `/inventory/updateStock` (POST)
- Delete: `/inventory/delete` (POST)

**Key Files:**
- Controller: `app/Controllers/InventoryController.php`
- Model: `app/Models/ProductModel.php`
- View: `app/Views/inventory/index.php`
- JS: `public/js/inventory.js`
- CSS: `public/css/app.css`

**Database Tables:**
- `products` - Product information
- `inventory` - Stock levels

**Test Accounts:**
- Manager: manager@store.com / manager123
- Owner: owner@store.com / owner123
- Personnel: personnel@store.com / staff123

---

## 🎉 You're All Set!

This structure provides a complete, production-ready inventory management system!
