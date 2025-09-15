-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 10:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klik_loginsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth_tokens`
--

CREATE TABLE `auth_tokens` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `auth_type` varchar(255) NOT NULL,
  `selector` text NOT NULL,
  `token` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `category` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(50) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `category`, `price`, `stock`, `unit`, `product_image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Macbook pro', 'PT001', 'Computers', 1500.00, 11, 'pc', '../assets/img/product/product1.jpg', '2025-08-29 11:47:53', '2025-09-13 08:04:25', NULL),
(2, 'Orange', 'PT002', 'Fruits', 10.00, 75, 'pc', '../assets/img/product/product2.jpg', '2025-08-29 11:47:53', '2025-09-13 08:11:11', NULL),
(3, 'Pineapple', 'PT003', 'Fruits', 10.00, 70, 'pc', '../assets/img/product/product3.jpg', '2025-08-29 11:47:53', '2025-09-11 19:30:26', NULL),
(4, 'Strawberry', 'PT004', 'Fruits', 10.00, 83, 'pc', '../assets/img/product/product4.jpg', '2025-08-29 11:47:53', '2025-09-11 20:34:30', NULL),
(5, 'Avocat', 'PT005', 'Accessories', 10.00, 7, 'pc', '../assets/img/product/product5.jpg', '2025-08-29 11:47:53', '2025-09-11 20:32:29', NULL),
(6, 'Macbook Pro', 'PT006', 'Shoes', 10.00, 100, 'pc', '../assets/img/product/product6.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(7, 'Apple Earpods', 'PT007', 'Shoes', 10.00, 100, 'pc', '../assets/img/product/product7.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(8, 'iPhone 11', 'PT008', 'Fruits', 10.00, 100, 'pc', '../assets/img/product/product8.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(9, 'samsung', 'PT009', 'Earphones', 10.00, 100, 'pc', '../assets/img/product/product9.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(10, 'Banana', 'PT0010', 'Health Care', 10.00, 100, 'kg', '../assets/img/product/product11.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(11, 'Limon', 'PT0011', 'Health Care', 10.00, 100, 'kg', '../assets/img/product/product17.jpg', '2025-08-29 11:47:53', '2025-08-29 11:47:53', NULL),
(15, 'Car', 'PT0021', 'computers', 23.00, 15, '22', '../assets/img/product/1756642238_download.jpeg', '2025-08-31 12:10:38', '2025-09-11 19:16:56', NULL),
(19, 'Cola Next', 'Ltrs', 'Drinks', 15.00, 85, 'Ltrs', '../assets/img/product/1757750782_b09504e0ba59b5af15b282ac89ca6134.jpg_720x720q80.jpg', '2025-09-13 08:06:22', '2025-09-13 08:07:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Paid','Overdue','Unpaid') DEFAULT 'Paid',
  `sale_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `customer_id`, `product_id`, `quantity`, `total_amount`, `payment_status`, `sale_date`) VALUES
(45, 37, 2, 10, 100.00, 'Paid', '2025-09-13 13:11:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) NOT NULL DEFAULT '_defaultUser.png',
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` varchar(50) DEFAULT 'User'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `first_name`, `last_name`, `profile_image`, `verified_at`, `created_at`, `updated_at`, `deleted_at`, `last_login_at`, `phone`, `address`, `role`) VALUES
(37, NULL, 'umar@gmail.com', '$2y$10$72ihtidBZcwNAgOPTVN3jeJIQoOCDBRMOxTKDKZOtnaEAo91cYkWW', 'Umar', NULL, '_defaultUser.png', NULL, NULL, '2025-09-09 20:28:08', NULL, NULL, NULL, NULL, 'User'),
(38, NULL, 'umar1@gmail.com', '$2y$10$YjAyXWAwKuiln9JmF.dSNO1r6XUo1mOEZkjBLoQGMHBZlO7a8lVde', 'Umar Kalyal', NULL, '_defaultUser.png', NULL, NULL, '2025-09-11 19:15:58', NULL, NULL, NULL, NULL, 'User'),
(39, NULL, 'umar2@gmail.com', '$2y$10$1MmRrtiLM0fbVTYcRnzuLeJM3psRPl9EPw9ePGsG39PLnpKu6FdYW', 'Umar2', NULL, '_defaultUser.png', NULL, NULL, '2025-09-11 20:05:52', NULL, NULL, '10390393', 'Kotli', 'User'),
(40, NULL, 'umar3@gmail.com', '$2y$10$qQbWf8.wImAahKo3ZRTdm.eKQLlgcr5PYYiyNnVQrF5K2QHkPAc9W', 'Umar3', NULL, '_defaultUser.png', NULL, NULL, '2025-09-11 20:30:50', NULL, NULL, '0300000000', 'Kotli', 'Customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_tokens`
--
ALTER TABLE `auth_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fk_sales_customer` (`customer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `id` (`id`,`username`,`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth_tokens`
--
ALTER TABLE `auth_tokens`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
