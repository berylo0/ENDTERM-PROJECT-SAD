-- Add category column to products table
-- Run this migration to add product categories

USE endterm_pos;

-- Add category column if it doesn't exist
ALTER TABLE products 
ADD COLUMN IF NOT EXISTS category VARCHAR(50) NOT NULL DEFAULT 'accessories' 
AFTER description;

-- Update the category column to use ENUM for better data integrity
ALTER TABLE products 
MODIFY COLUMN category ENUM(
    'engine_oil',
    'engine_coolant', 
    'gear_oil',
    'accessories',
    'tires',
    'rims',
    'chains',
    'sprockets',
    'maintenance'
) NOT NULL DEFAULT 'accessories';
