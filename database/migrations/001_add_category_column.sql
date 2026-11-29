-- Migration 001: Add category column to products table
-- Status: Idempotent (uses IF NOT EXISTS)

ALTER TABLE products 
ADD COLUMN IF NOT EXISTS category ENUM(
    'engine_oil',
    'engine_coolant', 
    'gear_oil',
    'accessories',
    'tires',
    'rims',
    'chains',
    'sprockets',
    'maintenance'
) NOT NULL DEFAULT 'accessories' AFTER description;
