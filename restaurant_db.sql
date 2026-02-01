-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2026 at 09:31 AM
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
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_menu`
--

CREATE TABLE `app_menu` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT 'General',
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_menu`
--

INSERT INTO `app_menu` (`id`, `name`, `price`, `category`, `available`, `created_at`) VALUES
(1, 'Classic Burger', 160.00, 'Burgers', 1, '2026-01-27 18:29:28'),
(2, 'Cheese Pizza', 350.00, 'Pizzas', 1, '2026-01-27 18:29:28'),
(3, 'Chicken Momo', 120.00, 'Momo', 1, '2026-01-27 18:29:28'),
(4, 'Spicy Pasta', 220.00, 'Pasta', 1, '2026-01-27 18:29:28'),
(5, 'Cold Cola', 60.00, 'Drinks', 1, '2026-01-27 18:29:28'),
(6, 'Mineral Water', 30.00, 'Drinks', 1, '2026-01-27 18:29:28'),
(7, 'nikesh spam', 150.00, 'Burgers', 1, '2026-01-28 07:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `app_orders`
--

CREATE TABLE `app_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `table_id` varchar(50) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `status` enum('pending','preparing','delivered','paid') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_orders`
--

INSERT INTO `app_orders` (`id`, `user_id`, `menu_id`, `table_id`, `quantity`, `status`, `created_at`) VALUES
(1, 2, 1, 'Table 1', 2, 'paid', '2026-01-28 01:25:26'),
(2, 2, 5, 'Table 1', 2, 'paid', '2026-01-28 01:25:28'),
(3, 2, 1, 'Table 2', 1, 'paid', '2026-01-28 01:35:35'),
(4, 2, 5, 'Table 2', 1, 'paid', '2026-01-28 01:35:36'),
(5, 2, 6, 'Table 4', 2, 'paid', '2026-01-28 01:35:43'),
(6, 2, 4, 'Table 4', 2, 'paid', '2026-01-28 01:35:45'),
(7, 2, 7, 'table 12', 1, 'paid', '2026-01-28 07:10:34'),
(8, 2, 1, 'table 12', 1, 'paid', '2026-01-28 07:10:38'),
(9, 2, 5, 'table 12', 1, 'paid', '2026-01-28 07:10:40'),
(10, 2, 6, 'table 12', 1, 'paid', '2026-01-28 07:10:41'),
(11, 2, 3, 'table 12', 1, 'paid', '2026-01-28 07:10:44'),
(12, 2, 4, 'table 12', 1, 'paid', '2026-01-28 07:10:45'),
(13, 2, 2, 'table 12', 1, 'paid', '2026-01-28 07:10:46');

-- --------------------------------------------------------

--
-- Table structure for table `app_tables`
--

CREATE TABLE `app_tables` (
  `id` int(11) NOT NULL,
  `table_number` varchar(50) NOT NULL,
  `status` enum('available','occupied','reserved') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_tables`
--

INSERT INTO `app_tables` (`id`, `table_number`, `status`, `created_at`) VALUES
(1, 'Table 1', 'available', '2026-01-27 18:29:28'),
(2, 'Table 2', 'available', '2026-01-27 18:29:28'),
(3, 'Table 3', 'available', '2026-01-27 18:29:28'),
(4, 'Table 4', 'available', '2026-01-27 18:29:28'),
(5, 'Table 5', 'available', '2026-01-27 18:29:28'),
(6, 'ta', 'available', '2026-01-28 07:09:28'),
(7, 'table 12', 'available', '2026-01-28 07:09:40');

-- --------------------------------------------------------

--
-- Table structure for table `app_users`
--

CREATE TABLE `app_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_users`
--

INSERT INTO `app_users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$RClvp8FZeQ28hP1A1L24qOQY1DllhN2ADP/crqFKBkscaR6mk4E1S', 'admin', '2026-01-27 18:29:28'),
(2, 'Regular User', 'user@example.com', '$2y$10$iSV4xicObFxZ5CXEQbVRUOFVR4NEQm2kwhSGLuFAxyxd/dXNa5Y9W', 'user', '2026-01-27 18:29:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_menu`
--
ALTER TABLE `app_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `app_orders`
--
ALTER TABLE `app_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `app_tables`
--
ALTER TABLE `app_tables`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_number` (`table_number`);

--
-- Indexes for table `app_users`
--
ALTER TABLE `app_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_menu`
--
ALTER TABLE `app_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `app_orders`
--
ALTER TABLE `app_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `app_tables`
--
ALTER TABLE `app_tables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `app_users`
--
ALTER TABLE `app_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `app_orders`
--
ALTER TABLE `app_orders`
  ADD CONSTRAINT `app_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `app_orders_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `app_menu` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
