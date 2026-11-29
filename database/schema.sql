-- =============================================================================
-- Endterm POS — Database Schema
-- REQ-8.2 (DECIMAL(10,2) for monetary columns), REQ-8.4 (idempotent)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS endterm_pos;
USE endterm_pos;

-- -----------------------------------------------------------------------------
-- 1. users
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT           AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('store_personnel','manager','owner') NOT NULL,
    is_active  TINYINT(1)    NOT NULL DEFAULT 1,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 2. suppliers
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS suppliers (
    id             INT           AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150)  NOT NULL,
    contact_person VARCHAR(100),
    phone          VARCHAR(30),
    email          VARCHAR(150),
    address        TEXT,
    created_at     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 3. products
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id          INT            AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)   NOT NULL,
    description TEXT,
    category    ENUM('engine_oil','engine_coolant','gear_oil','accessories','tires','rims','chains','sprockets','maintenance') NOT NULL DEFAULT 'accessories',
    barcode     VARCHAR(100)   UNIQUE,
    image_path  VARCHAR(255)   NULL,
    price       DECIMAL(10,2)  NOT NULL,
    is_active   TINYINT(1)     NOT NULL DEFAULT 1,
    created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 4. inventory  (depends on products)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inventory (
    id               INT       AUTO_INCREMENT PRIMARY KEY,
    product_id       INT       NOT NULL UNIQUE,
    quantity_on_hand INT       NOT NULL DEFAULT 0,
    reorder_level    INT       NOT NULL DEFAULT 10,
    last_updated     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inventory_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 5. sales  (depends on users)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sales (
    id              INT           AUTO_INCREMENT PRIMARY KEY,
    user_id         INT           NOT NULL,
    total_amount    DECIMAL(10,2) NOT NULL,
    amount_tendered DECIMAL(10,2) NOT NULL,
    change_given    DECIMAL(10,2) NOT NULL,
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sales_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 6. sale_items  (depends on sales, products)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sale_items (
    id         INT           AUTO_INCREMENT PRIMARY KEY,
    sale_id    INT           NOT NULL,
    product_id INT           NOT NULL,
    quantity   INT           NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal   DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_sale_items_sale
        FOREIGN KEY (sale_id)    REFERENCES sales    (id) ON DELETE RESTRICT,
    CONSTRAINT fk_sale_items_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 7. supplier_purchases  (depends on suppliers, users)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS supplier_purchases (
    id           INT           AUTO_INCREMENT PRIMARY KEY,
    supplier_id  INT           NOT NULL,
    user_id      INT           NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    purchased_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_supplier_purchases_supplier
        FOREIGN KEY (supplier_id) REFERENCES suppliers (id) ON DELETE RESTRICT,
    CONSTRAINT fk_supplier_purchases_user
        FOREIGN KEY (user_id)     REFERENCES users     (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- 8. purchase_items  (depends on supplier_purchases, products)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS purchase_items (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT           NOT NULL,
    product_id  INT           NOT NULL,
    quantity    INT           NOT NULL,
    unit_cost   DECIMAL(10,2) NOT NULL,
    subtotal    DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_purchase_items_purchase
        FOREIGN KEY (purchase_id) REFERENCES supplier_purchases (id) ON DELETE RESTRICT,
    CONSTRAINT fk_purchase_items_product
        FOREIGN KEY (product_id)  REFERENCES products           (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
