-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 28, 2025 at 10:53 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onyx_dbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL,
  `session_id` varchar(64) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`cart_id`, `session_id`, `created_at`) VALUES
(1, '28klounk95ribcbtcci6tmiacv', '2025-07-23 15:14:52'),
(2, 'eubboukkg08uj21rpd8t2lmihe', '2025-07-23 19:36:09'),
(3, 'mtfggrlhv14drdd4nad99f6cch', '2025-07-24 09:23:41'),
(4, 'u5s92s4hg8jp3s2e8ntfjrjnmo', '2025-07-24 11:03:27'),
(5, 's9bueaje9f9n5r5krvl17e8tlo', '2025-07-24 20:44:11'),
(6, 'ighvm7medfogtbua2919fnvop4', '2025-07-24 21:24:32'),
(7, 'p78jtd07s34h1pb09ckqggr02m', '2025-07-25 10:11:09'),
(8, 'ssj4aqmjtuhb02ess570cuhrfj', '2025-07-25 10:43:16'),
(9, 'j05jstc15du5dl26g2k8oli7cj', '2025-07-25 15:27:30');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `name` varchar(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `product_id`, `quantity`, `name`) VALUES
(3, 2, 3, 2, 'Adobaw Manok'),
(4, 2, 7, 1, 'Homba'),
(5, 2, 6, 2, 'beef stcik'),
(6, 2, 9, 1, 'coke'),
(7, 2, 4, 1, 'Tinola'),
(8, 2, 5, 1, 'Atay with egg'),
(9, 3, 3, 1, 'Adobaw Manok'),
(10, 3, 4, 1, 'Tinola'),
(11, 3, 5, 1, 'Atay with egg'),
(12, 4, 3, 3, 'Adobaw Manok'),
(13, 4, 4, 3, 'Tinola'),
(14, 4, 5, 2, 'Atay with egg'),
(15, 4, 6, 2, 'beef stcik'),
(16, 4, 9, 4, 'coke'),
(17, 5, 3, 8, 'Adobaw Manok'),
(18, 5, 4, 6, 'Tinola'),
(19, 5, 5, 1, 'Atay with egg'),
(20, 6, 4, 44, 'Tinola'),
(21, 6, 5, 14, 'Atay with egg'),
(22, 6, 8, 15, 'Oreo Ice Cream Cake'),
(23, 6, 9, 8, 'coke'),
(24, 6, 3, 47, 'Adobaw Manok'),
(25, 6, 6, 2, 'beef stcik'),
(26, 6, 7, 10, 'Homba'),
(27, 7, 3, 7, 'Adobaw Manok'),
(28, 7, 4, 8, 'Tinola'),
(29, 7, 5, 4, 'Atay with egg'),
(30, 7, 9, 2, 'coke'),
(31, 8, 3, 1, 'Adobaw Manok'),
(32, 8, 4, 1, 'Tinola'),
(33, 8, 5, 2, 'Atay with egg'),
(34, 8, 6, 1, 'beef stcik'),
(35, 8, 9, 1, 'coke'),
(36, 9, 9, 1, 'coke'),
(37, 9, 3, 2, 'Adobaw Manok'),
(38, 9, 4, 2, 'Tinola'),
(39, 9, 11, 1, 'Mango Yogurt Shake');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(3, 'Adobaw Manok', 'Sinabaw ginagmay', 50.00, 'chicken', 0x6173736574732f666f6f642f666f6f645f36383830633639666533336138342e32363533333034362e6a7067),
(4, 'Tinola', 'Tinolang isda nga bangus', 50.00, 'seafood', 0x6173736574732f666f6f642f666f6f645f36383830633664393562633863392e35333236373832332e77656270),
(5, 'Atay with egg', 'gisadong atay with itlog', 50.00, 'chicken', 0x6173736574732f666f6f642f666f6f645f36383830633730343137663330372e36373430303638382e6a7067),
(6, 'beef stcik', 'karneng baka ', 50.00, 'beef', 0x6173736574732f666f6f642f666f6f645f36383830633734653531656436302e35363535343435352e77656270),
(7, 'Homba', 'adobong Karneng baboy', 50.00, 'pork', 0x6173736574732f666f6f642f666f6f645f36383830633738393062313363312e30383535393333372e77656270),
(8, 'Oreo Ice Cream Cake', 'cake with oreo', 300.00, 'desserts', 0x6173736574732f666f6f642f666f6f645f36383830633764323936393137312e31363233383231352e77656270),
(9, 'coke', 'mismo', 25.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383830633863373039313864372e34313435343934302e77656270),
(10, 'Mango Graham Shake', 'qwert', 89.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383833326665343532346162322e38313930363537392e6a7067),
(11, 'Mango Yogurt Shake', 'qwert', 89.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383833333031303362323031392e35333638313535392e6a7067),
(12, 'Blueberry Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383833333061346136393437352e32373739313933362e6a7067),
(13, 'Strawberry Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383833333130343539306136392e34393636383736312e6a7067),
(14, 'Mix Fruit Yogurt Shake', 'Large\r\nMedium\r\nSmall', 89.00, 'drinks', 0x6173736574732f666f6f642f666f6f645f36383833333132386234366637352e35343734373931372e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `orderss`
--

CREATE TABLE `orderss` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `contact_number` varchar(30) NOT NULL,
  `location` varchar(255) NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `receipt` blob NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'received',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderss`
--

INSERT INTO `orderss` (`order_id`, `customer_name`, `customer_email`, `contact_number`, `location`, `payment_method`, `total`, `receipt`, `status`, `created_at`) VALUES
(3, 'junlie', 'junelie@jhcsc.edu.ph', '09551870810', 'mati, Overpass', 'GCash', 150.00, 0x6173736574732f72656365697074732f726563656970745f36383830646232663735646238352e34353031393232392e706e67, 'out_for_delivery', '2025-07-23 20:53:03'),
(5, 'rjay panugan', 'rjaypanugan08@gmail.com', '+639700397723', 'overpass', 'GCash', 150.00, 0x6173736574732f72656365697074732f726563656970745f36383831623862363139613433382e36313836363337332e706e67, 'out_for_delivery', '2025-07-24 12:38:14'),
(7, 'Mark', 'princegenemark@gmail.com', '+639669253833', 'san miguel', 'COD', 175.00, '', 'received', '2025-07-24 14:29:46'),
(8, 'Julie Anne Zafra', 'zafraleiann31@gmail.com', '+639304180130', 'Salagunting BH', 'COD', 150.00, '', 'delivered', '2025-07-24 14:37:56'),
(9, 'Ian Christopher Tano Roda', 'ianchristopherroda@gmail.com', '+639091980120', 'Mati library', 'GCash', 150.00, 0x6173736574732f72656365697074732f726563656970745f36383832653831353632336135302e38303634353734392e706e67, 'out_for_delivery', '2025-07-25 10:12:37'),
(10, 'Ian Christopher Tano Roda', 'ianchristopherroda@gmail.com', '+639269479688', 'qwerty', 'Maya', 150.00, 0x6173736574732f72656365697074732f726563656970745f36383833323537653165376330382e37393936323534382e706e67, 'received', '2025-07-25 14:34:38'),
(11, 'Ian Christopher Tano Roda', 'ianchristopherroda@gmail.com', '+639269479688', 'wertyujk', 'GCash', 100.00, 0x6173736574732f72656365697074732f726563656970745f36383833343163396334613338382e32313237383638322e6a7067, 'received', '2025-07-25 16:35:21');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `name`, `quantity`, `price`) VALUES
(7, 3, 3, 'Adobaw Manok', 1, 50.00),
(8, 3, 4, 'Tinola', 1, 50.00),
(9, 3, 5, 'Atay with egg', 1, 50.00),
(13, 5, 3, 'Adobaw Manok', 1, 50.00),
(14, 5, 4, 'Tinola', 1, 50.00),
(15, 5, 5, 'Atay with egg', 1, 50.00),
(19, 7, 3, 'Adobaw Manok', 1, 50.00),
(20, 7, 6, 'beef stcik', 1, 50.00),
(21, 7, 9, 'coke', 3, 25.00),
(22, 8, 3, 'Adobaw Manok', 1, 50.00),
(23, 8, 4, 'Tinola', 1, 50.00),
(24, 8, 5, 'Atay with egg', 1, 50.00),
(25, 9, 3, 'Adobaw Manok', 1, 50.00),
(26, 9, 4, 'Tinola', 1, 50.00),
(27, 9, 5, 'Atay with egg', 1, 50.00),
(28, 10, 3, 'Adobaw Manok', 1, 50.00),
(29, 10, 4, 'Tinola', 1, 50.00),
(30, 10, 5, 'Atay with egg', 1, 50.00),
(31, 11, 3, 'Adobaw Manok', 1, 50.00),
(32, 11, 4, 'Tinola', 1, 50.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orderss`
--
ALTER TABLE `orderss`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orderss`
--
ALTER TABLE `orderss`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orderss` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
