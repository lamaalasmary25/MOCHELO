-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2026 at 08:53 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mochelo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'test', 'test@gmail.com', 'test', 'testttttttttt', '2026-11-24 19:50:29');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 10.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `email`, `address`, `notes`, `payment_method`, `promo_code`, `subtotal`, `delivery_fee`, `discount_amount`, `total`, `status`, `created_at`) VALUES
(1, 'hala', '0555658954', 'hala@gmail.com', 'jeddah / ahmad / abhr / 2253 (1)', 'moreee milk', 'Apple Pay', 'MOCHELO10', 97.00, 10.00, 9.70, 97.30, 'Pending', '2026-11-24 19:51:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `item_subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `item_subtotal`) VALUES
(4, 1, 1, 'Classic Matcha', 22.00, 1, 22.00),
(5, 1, 10, 'San Sebastian Cheesecake', 30.00, 1, 30.00),
(6, 1, 17, 'Bamboo Whisk', 45.00, 1, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category`, `price`, `image`, `created_at`) VALUES
(1, 'Classic Matcha', 'Authentic ceremonial-grade Japanese matcha whisked with creamy milk and light sweetness.', 'Matcha', 22.00, 'assets/images/Classic-Matcha.jpeg', '2026-11-24 11:48:08'),
(2, 'Cloudy Matcha', 'Silky matcha topped with a light vanilla cold foam cloud for a soft, balanced finish.', 'Matcha', 25.00, 'assets/images/Cloudy-Matcha.jpeg', '2026-11-24 11:48:08'),
(3, 'Coconut Cloudy Matcha', 'Refreshing chilled coconut water layered with frothy ceremonial matcha cream.', 'Matcha', 26.00, 'assets/images/Coconut-Cloudy-Matcha.jpeg', '2026-11-24 11:48:08'),
(4, 'Strawberry Matcha', 'House-made strawberry puree layered with cold milk and fresh whisked matcha.', 'Fruity Matcha', 26.00, 'assets/images/Strawberry-Matcha.jpeg', '2026-11-24 11:48:08'),
(5, 'Blueberry Matcha', 'Tangy wild blueberry reduction paired with iced milk and earthy matcha.', 'Fruity Matcha', 26.00, 'assets/images/Blueberry-Matcha.jpeg', '2026-11-24 11:48:08'),
(6, 'Mango Matcha', 'Tropical ripe mango puree topped with chilled milk and rich matcha.', 'Fruity Matcha', 27.00, 'assets/images/Mango-Matchaa.jpeg', '2026-11-24 11:48:08'),
(7, 'Iced Spanish Latte', 'Double shot of specialty espresso blended with chilled milk and sweetened condensed milk.', 'Coffee', 21.00, 'assets/images/spanish-latte.jpg', '2026-11-24 11:48:08'),
(8, 'Iced Americano', 'Crisp double espresso poured over cold filtered water and crystal ice.', 'Coffee', 16.00, 'assets/images/iced-americano.jpg', '2026-11-24 11:48:08'),
(9, 'Matcha Tiramisu', 'Soft ladyfingers soaked in ceremonial matcha, layered with whipped mascarpone cream.', 'Cakes', 28.00, 'assets/images/matcha-tiramisu.jpg', '2026-11-24 11:48:08'),
(10, 'San Sebastian Cheesecake', 'Caramelized Basque cheesecake with a soft, creamy center served with dark chocolate sauce.', 'Cakes', 30.00, 'assets/images/san-sebastian.jpg', '2026-11-24 11:48:08'),
(11, 'Matcha White Choc Cookie', 'Chewy matcha-infused butter cookie stuffed with melted Belgian white chocolate chunks.', 'Cookies', 16.00, 'assets/images/matcha-cookie.jpg', '2026-11-24 11:48:08'),
(12, 'Classic Chocolate Chip Cookie', 'Crisp golden edges with a gooey center packed with dark chocolate chunks and sea salt.', 'Cookies', 15.00, 'assets/images/choco-cookie.jpg', '2026-11-24 11:48:08'),
(13, 'Butter Croissant', 'Flaky, golden French pastry baked fresh every morning with cultured butter.', 'Pastries', 17.00, 'assets/images/croissant.jpg', '2026-11-24 11:48:08'),
(14, 'Pistachio Danish', 'Crisp laminated pastry filled with roasted pistachio cream and crushed pistachios.', 'Pastries', 22.00, 'assets/images/pistachio-danish.jpg', '2026-11-24 11:48:08'),
(15, 'Ceremonial Matcha Powder', 'Premium Japanese matcha with a smooth taste and vibrant green color.', 'Matcha Powder', 85.00, 'assets/images/ceremonial-matcha.jpg', '2026-11-24 11:48:08'),
(16, 'Culinary Matcha Powder', 'Versatile matcha powder, perfect for baking and everyday recipes.', 'Matcha Powder', 55.00, 'assets/images/culinary-matcha.jpg', '2026-11-24 11:48:08'),
(17, 'Bamboo Whisk', 'Traditional bamboo whisk for preparing smooth and frothy matcha.', 'Matcha Tools', 45.00, 'assets/images/bamboo-whisk.jpg', '2026-11-24 11:48:08'),
(18, 'Matcha Bowl', 'A beautiful ceramic bowl designed for your daily matcha preparation.', 'Matcha Tools', 60.00, 'assets/images/matcha-bowl.jpg', '2026-11-24 11:48:08'),
(19, 'Bamboo Scoop', 'A traditional bamboo scoop for measuring the perfect amount of matcha.', 'Matcha Tools', 20.00, 'assets/images/bamboo-scoop.jpg', '2026-11-24 11:48:08'),
(20, 'Matcha Starter Kit', 'A complete starter set with essential tools for making matcha at home.', 'Matcha Set', 120.00, 'assets/images/matcha-starter-kit.jpg', '2026-11-24 11:48:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
