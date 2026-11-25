-- =============================================================================
-- Endterm POS — Seed Data
-- REQ-9.1  Users: owner, manager, store_personnel (bcrypt passwords)
-- REQ-9.2  Products: 5 sample store items + matching inventory rows
-- REQ-9.3  INSERT IGNORE so this file is safe to re-run
--
-- Passwords (plain → hash):
--   owner@store.com      owner123   → $2y$10$iL2YAlZIkUUFLnmo4JJ0dOVddIr5/8oopHCHDMEVbxgFhDoXc6Qz2
--   manager@store.com    manager123 → $2y$10$.WRM8nNduOVyE/9j8BsvJ.HpMZB8fS/mqYDY7DYOymc7ihZ3jWMry
--   personnel@store.com  staff123   → $2y$10$dOWY7hQdL3ujL/CDtqail.NFHmQaG9/YcQaaNAMTN/y2ga52cuya6
-- =============================================================================

USE endterm_pos;

-- -----------------------------------------------------------------------------
-- 1. Users  (REQ-9.1)
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO users (name, email, password, role, is_active) VALUES
    ('Store Owner',     'owner@store.com',     '$2y$10$iL2YAlZIkUUFLnmo4JJ0dOVddIr5/8oopHCHDMEVbxgFhDoXc6Qz2', 'owner',           1),
    ('Store Manager',   'manager@store.com',   '$2y$10$.WRM8nNduOVyE/9j8BsvJ.HpMZB8fS/mqYDY7DYOymc7ihZ3jWMry', 'manager',         1),
    ('Store Personnel', 'personnel@store.com', '$2y$10$dOWY7hQdL3ujL/CDtqail.NFHmQaG9/YcQaaNAMTN/y2ga52cuya6', 'store_personnel',  1);

-- -----------------------------------------------------------------------------
-- 2. Products  (REQ-9.2) — 5 sample convenience-store items
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO products (name, description, barcode, price, is_active) VALUES
    ('Coca-Cola 350ml',   'Regular Coke in a 350 ml can',       '4902102013369', 35.00,  1),
    ('Lays Classic 55g',  'Classic salted potato chips',        '4800888116719', 29.50,  1),
    ('Mineral Water 1L',  'Purified drinking water, 1 litre',   '4800161112345', 20.00,  1),
    ('Rebisco Crackers',  'Cream crackers biscuit pack',        '4800016204018', 12.75,  1),
    ('Nescafe 3-in-1',    'Instant coffee mix sachet 20g',      '4800567890123', 9.00,   1);

-- -----------------------------------------------------------------------------
-- 3. Inventory  (REQ-9.2) — one row per product (product_id matches insert order)
-- NOTE: product_id values assume a clean/empty products table (IDs 1–5).
--       If the table already has rows, adjust the ids accordingly or rely on
--       the UNIQUE constraint on product_id to skip duplicates.
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO inventory (product_id, quantity_on_hand, reorder_level)
SELECT p.id, v.qty, v.reorder
FROM products p
JOIN (
    SELECT 'Coca-Cola 350ml'  AS name,  100 AS qty, 20 AS reorder UNION ALL
    SELECT 'Lays Classic 55g',           80,         15            UNION ALL
    SELECT 'Mineral Water 1L',          150,         30            UNION ALL
    SELECT 'Rebisco Crackers',           60,         10            UNION ALL
    SELECT 'Nescafe 3-in-1',             50,         10
) v ON p.name = v.name;
