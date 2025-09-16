-- Fix Foreign Key Relationships for Onyx Restaurant Database
-- Run this script in phpMyAdmin to connect all tables properly

-- First, drop any existing foreign key constraints to avoid conflicts
ALTER TABLE `cart_items` DROP FOREIGN KEY IF EXISTS `cart_items_ibfk_1`;
ALTER TABLE `cart_items` DROP FOREIGN KEY IF EXISTS `cart_items_ibfk_2`;
ALTER TABLE `order_items` DROP FOREIGN KEY IF EXISTS `order_items_ibfk_1`;
ALTER TABLE `order_items` DROP FOREIGN KEY IF EXISTS `order_items_ibfk_2`;

-- Add foreign key constraints for cart_items table
ALTER TABLE `cart_items` 
ADD CONSTRAINT `cart_items_ibfk_1` 
FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE;

ALTER TABLE `cart_items` 
ADD CONSTRAINT `cart_items_ibfk_2` 
FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

-- Add foreign key constraints for order_items table
ALTER TABLE `order_items` 
ADD CONSTRAINT `order_items_ibfk_1` 
FOREIGN KEY (`order_id`) REFERENCES `orderss` (`order_id`) ON DELETE CASCADE;

ALTER TABLE `order_items` 
ADD CONSTRAINT `order_items_ibfk_2` 
FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL;

-- Verify the foreign key relationships
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE 
WHERE TABLE_SCHEMA = 'onyx_dbs' 
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;
