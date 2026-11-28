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
-- 2. Products  (REQ-9.2) — Sample motorcycle parts store items with categories
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO products (name, description, category, barcode, price, is_active) VALUES
    ('Motul 7100 10W40',      'Fully synthetic motorcycle engine oil 1L',                  'engine_oil',     '4800001234501', 650.00, 1),
    ('Shell Advance AX7',     'Semi-synthetic 4-stroke engine oil 1L',                     'engine_oil',     '4800001234502', 480.00, 1),
    ('Castrol POWER1',        'Mineral-based motorcycle engine oil 1L',                    'engine_oil',     '4800001234503', 320.00, 1),
    
    ('Engine Coolant Green',  'Radiator coolant 1L - Green formula',                       'engine_coolant', '4800001234504', 180.00, 1),
    ('Engine Coolant Red',    'Radiator coolant 1L - Red formula',                         'engine_coolant', '4800001234505', 195.00, 1),
    
    ('Motul Gear 300',        'Transmission oil for motorcycles 1L',                       'gear_oil',       '4800001234506', 580.00, 1),
    ('Shell Spirax S5',       'Gear oil for manual transmission 1L',                       'gear_oil',       '4800001234507', 420.00, 1),
    
    ('Motorcycle Cover',      'Waterproof bike cover - Universal size',                    'accessories',    '4800001234508', 350.00, 1),
    ('Helmet Lock',           'Anti-theft helmet lock with cable',                         'accessories',    '4800001234509', 180.00, 1),
    ('Phone Holder',          'Universal motorcycle phone mount',                          'accessories',    '4800001234510', 220.00, 1),
    ('USB Charger',           'Waterproof USB charger for motorcycles',                    'accessories',    '4800001234511', 280.00, 1),
    
    ('Metzeler Tire 100/80',  'Front motorcycle tire 100/80-17',                           'tires',          '4800001234512', 2800.00, 1),
    ('IRC Tire 120/70',       'Sport tire 120/70-17',                                      'tires',          '4800001234513', 3200.00, 1),
    ('Dunlop D404',           'All-purpose motorcycle tire 110/90-16',                     'tires',          '4800001234514', 2500.00, 1),
    
    ('Alloy Rim 17"',         'Lightweight alloy rim 17 inch',                             'rims',           '4800001234515', 1800.00, 1),
    ('Spoke Rim 18"',         'Standard spoke rim 18 inch',                                'rims',           '4800001234516', 1200.00, 1),
    
    ('Drive Chain 428',       'Standard drive chain 428-120L',                             'chains',         '4800001234517', 450.00, 1),
    ('Drive Chain 520',       'Heavy-duty chain 520-120L',                                 'chains',         '4800001234518', 680.00, 1),
    
    ('Front Sprocket 14T',    'Steel front sprocket 14 teeth',                             'sprockets',      '4800001234519', 180.00, 1),
    ('Rear Sprocket 38T',     'Steel rear sprocket 38 teeth',                              'sprockets',      '4800001234520', 320.00, 1),
    
    ('Brake Pad Set Front',   'Ceramic brake pads - Front',                                'maintenance',    '4800001234521', 380.00, 1),
    ('Brake Pad Set Rear',    'Ceramic brake pads - Rear',                                 'maintenance',    '4800001234522', 320.00, 1),
    ('Spark Plug NGK',        'NGK iridium spark plug',                                    'maintenance',    '4800001234523', 180.00, 1),
    ('Air Filter',            'Replacement air filter - Universal',                        'maintenance',    '4800001234524', 250.00, 1),
    ('Oil Filter',            'Engine oil filter',                                         'maintenance',    '4800001234525', 120.00, 1);

-- -----------------------------------------------------------------------------
-- 3. Inventory  (REQ-9.2) — one row per product with realistic stock levels
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO inventory (product_id, quantity_on_hand, reorder_level)
SELECT p.id, v.qty, v.reorder
FROM products p
JOIN (
    SELECT 'Motul 7100 10W40'      AS name,  45 AS qty, 10 AS reorder UNION ALL
    SELECT 'Shell Advance AX7',              60,        15            UNION ALL
    SELECT 'Castrol POWER1',                 80,        20            UNION ALL
    SELECT 'Engine Coolant Green',           30,        10            UNION ALL
    SELECT 'Engine Coolant Red',             25,        10            UNION ALL
    SELECT 'Motul Gear 300',                 20,         5            UNION ALL
    SELECT 'Shell Spirax S5',                35,        10            UNION ALL
    SELECT 'Motorcycle Cover',               15,         5            UNION ALL
    SELECT 'Helmet Lock',                    40,        10            UNION ALL
    SELECT 'Phone Holder',                   50,        15            UNION ALL
    SELECT 'USB Charger',                    30,        10            UNION ALL
    SELECT 'Metzeler Tire 100/80',           12,         4            UNION ALL
    SELECT 'IRC Tire 120/70',                10,         4            UNION ALL
    SELECT 'Dunlop D404',                    15,         5            UNION ALL
    SELECT 'Alloy Rim 17"',                   8,         3            UNION ALL
    SELECT 'Spoke Rim 18"',                  10,         4            UNION ALL
    SELECT 'Drive Chain 428',                25,         8            UNION ALL
    SELECT 'Drive Chain 520',                18,         6            UNION ALL
    SELECT 'Front Sprocket 14T',             35,        10            UNION ALL
    SELECT 'Rear Sprocket 38T',              30,        10            UNION ALL
    SELECT 'Brake Pad Set Front',            22,         8            UNION ALL
    SELECT 'Brake Pad Set Rear',             20,         8            UNION ALL
    SELECT 'Spark Plug NGK',                 60,        20            UNION ALL
    SELECT 'Air Filter',                     40,        15            UNION ALL
    SELECT 'Oil Filter',                     55,        20
) v ON p.name = v.name;
