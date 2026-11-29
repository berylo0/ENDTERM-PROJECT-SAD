-- Add image_path column to products table
ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL AFTER barcode;

-- Index for faster lookups (optional but recommended)
CREATE INDEX idx_product_image ON products(image_path);
