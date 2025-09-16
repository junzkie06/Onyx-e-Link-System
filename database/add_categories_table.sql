-- Add Categories Table for Onyx Restaurant
-- This script creates a proper categories table to store menu categories

-- Create categories table
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default categories
INSERT IGNORE INTO `categories` (`name`) VALUES 
('chicken'),
('pork'),
('beef'),
('seafood'),
('desserts'),
('drinks');

-- Add foreign key constraint to menu_items table (if it doesn't exist)
-- First, let's check if the constraint already exists
-- If not, we'll add it later after ensuring all menu_items have valid categories

