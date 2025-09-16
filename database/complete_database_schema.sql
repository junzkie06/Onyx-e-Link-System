-- Complete Database Schema for Onyx Restaurant
-- This file creates all tables with proper foreign key relationships

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Drop existing tables if they exist (in correct order due to foreign keys)
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `orderss`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `menu_items`;

-- --------------------------------------------------------
-- Table structure for table `menu_items`
-- --------------------------------------------------------

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` blob NOT NULL,
  `servings_limit` varchar(20) DEFAULT NULL,
  `servings_available` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `carts`
-- --------------------------------------------------------

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(64) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`cart_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `cart_items`
-- --------------------------------------------------------

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL AUTO_INCREMENT,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `name` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`cart_item_id`),
  KEY `cart_id` (`cart_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `orderss`
-- --------------------------------------------------------

CREATE TABLE `orderss` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `contact_number` varchar(30) NOT NULL,
  `location` varchar(255) NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `receipt` blob NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'received',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orderss` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `contact_messages`
-- --------------------------------------------------------

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `status` enum('new','read','replied') DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `idx_contact_messages_status` (`status`),
  KEY `idx_contact_messages_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Sample data insertion (optional)
-- --------------------------------------------------------

-- Insert sample menu items
INSERT INTO `menu_items` (`name`, `description`, `price`, `category`, `image`, `servings_limit`, `servings_available`) VALUES
('Adobaw Manok', 'Sinabaw ginagmay', 50.00, 'chicken', '', '50', '50'),
('Tinola', 'Tinolang isda nga bangus', 50.00, 'seafood', '', '50', '50'),
('Atay with egg', 'gisadong atay with itlog', 50.00, 'chicken', '', '50', '50'),
('beef stcik', 'karneng baka', 50.00, 'beef', '', '50', '50'),
('Homba', 'adobong Karneng baboy', 50.00, 'pork', '', '50', '50'),
('Oreo Ice Cream Cake', 'cake with oreo', 300.00, 'desserts', '', '10', '10'),
('coke', 'mismo', 25.00, 'drinks', '', '100', '100'),
('Mango Graham Shake', 'qwert', 89.00, 'drinks', '', '50', '50'),
('Mango Yogurt Shake', 'qwert', 89.00, 'drinks', '', '50', '50'),
('Blueberry Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', '', '50', '50'),
('Strawberry Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', '', '50', '50'),
('Mix Fruit Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', '', '50', '50');

COMMIT;
