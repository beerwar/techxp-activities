-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 04:47 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wst_week9`
--

-- --------------------------------------------------------

--
-- Table structure for table `bad_orders`
--

CREATE TABLE `bad_orders` (
  `order_id` int(11) DEFAULT NULL,
  `customer` varchar(100) DEFAULT NULL,
  `customer_tel` varchar(60) DEFAULT NULL,
  `items` text DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `supplier_tel` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bad_orders`
--

INSERT INTO `bad_orders` (`order_id`, `customer`, `customer_tel`, `items`, `supplier`, `supplier_tel`) VALUES
(1, 'Agaw', '09000000001, 09000000002', 'Coke x2, Bread x1, Load x1', 'BenLuga', '09000000007'),
(2, 'Arnold', '09000000003', 'Coke x1, Bread x2', 'BenLuga', '09000000007'),
(3, 'Week10 ni Velarde', '09000000004', 'Milk x3', 'MaUlanNa', '09000000008'),
(4, 'Beerwar', '09000000005, 09000000006', 'Bread x1, Milk x2', 'MaUlanNa', '09000000008');

-- --------------------------------------------------------

--
-- Table structure for table `norm_customers`
--

CREATE TABLE `norm_customers` (
  `customer_id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_customers`
--

INSERT INTO `norm_customers` (`customer_id`, `customer_name`) VALUES
(1, 'Agaw'),
(2, 'Arnold'),
(3, 'Week10 ni Velarde'),
(4, 'Beerwar');

-- --------------------------------------------------------

--
-- Table structure for table `norm_customer_phones`
--

CREATE TABLE `norm_customer_phones` (
  `phone_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_customer_phones`
--

INSERT INTO `norm_customer_phones` (`phone_id`, `customer_id`, `phone`) VALUES
(1, 1, '09000000001'),
(2, 1, '09000000002'),
(3, 2, '09000000003'),
(4, 3, '09000000004'),
(5, 4, '09000000005'),
(6, 4, '09000000006');

-- --------------------------------------------------------

--
-- Table structure for table `norm_orders`
--

CREATE TABLE `norm_orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_orders`
--

INSERT INTO `norm_orders` (`order_id`, `customer_id`, `supplier_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 2),
(4, 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `norm_order_items`
--

CREATE TABLE `norm_order_items` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_order_items`
--

INSERT INTO `norm_order_items` (`order_id`, `product_id`, `quantity`) VALUES
(1, 1, 2),
(1, 2, 1),
(1, 3, 1),
(2, 1, 1),
(2, 2, 2),
(3, 4, 3),
(4, 2, 1),
(4, 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `norm_products`
--

CREATE TABLE `norm_products` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_products`
--

INSERT INTO `norm_products` (`product_id`, `product_name`) VALUES
(1, 'Coke'),
(2, 'Bread'),
(3, 'Load'),
(4, 'Milk');

-- --------------------------------------------------------

--
-- Table structure for table `norm_suppliers`
--

CREATE TABLE `norm_suppliers` (
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `supplier_tel` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `norm_suppliers`
--

INSERT INTO `norm_suppliers` (`supplier_id`, `supplier_name`, `supplier_tel`) VALUES
(1, 'BenLuga', '09000000007'),
(2, 'MaUlanNa', '09000000008');

-- --------------------------------------------------------

--
-- Table structure for table `org_events`
--

CREATE TABLE `org_events` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `org_events`
--

INSERT INTO `org_events` (`id`, `event_name`, `event_date`) VALUES
(1, 'Sports Fest', '2026-12-15'),
(2, 'Tech Talk', '2026-12-18');

-- --------------------------------------------------------

--
-- Table structure for table `org_registrations`
--

CREATE TABLE `org_registrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `registration_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `org_registrations`
--

INSERT INTO `org_registrations` (`id`, `student_id`, `event_id`, `registration_date`) VALUES
(1, 1, 1, '2026-11-30'),
(2, 2, 1, '2026-11-30'),
(3, 1, 2, '2026-12-01'),
(4, 4, 2, '2026-12-01');

-- --------------------------------------------------------

--
-- Table structure for table `org_students`
--

CREATE TABLE `org_students` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `org_students`
--

INSERT INTO `org_students` (`id`, `full_name`, `email`) VALUES
(1, 'Agaw', 'agaw@gmail.com'),
(2, 'Arnold', 'arnold@gmail.com'),
(3, 'Week10 ni Velarde', 'velarde@gmail.com'),
(4, 'Beerwar', 'beerwar@gmail.com'),
(5, 'BenLuga', 'benluga@gmail.com'),
(6, 'MaUlanNa', 'maulanna@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `norm_customers`
--
ALTER TABLE `norm_customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `norm_customer_phones`
--
ALTER TABLE `norm_customer_phones`
  ADD PRIMARY KEY (`phone_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `norm_orders`
--
ALTER TABLE `norm_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `norm_order_items`
--
ALTER TABLE `norm_order_items`
  ADD PRIMARY KEY (`order_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `norm_products`
--
ALTER TABLE `norm_products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `norm_suppliers`
--
ALTER TABLE `norm_suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `org_events`
--
ALTER TABLE `org_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `org_registrations`
--
ALTER TABLE `org_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `org_students`
--
ALTER TABLE `org_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `norm_customers`
--
ALTER TABLE `norm_customers`
  MODIFY `customer_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `norm_customer_phones`
--
ALTER TABLE `norm_customer_phones`
  MODIFY `phone_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `norm_orders`
--
ALTER TABLE `norm_orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `norm_products`
--
ALTER TABLE `norm_products`
  MODIFY `product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `norm_suppliers`
--
ALTER TABLE `norm_suppliers`
  MODIFY `supplier_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `org_events`
--
ALTER TABLE `org_events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `org_registrations`
--
ALTER TABLE `org_registrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `org_students`
--
ALTER TABLE `org_students`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `norm_customer_phones`
--
ALTER TABLE `norm_customer_phones`
  ADD CONSTRAINT `norm_customer_phones_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `norm_customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `norm_orders`
--
ALTER TABLE `norm_orders`
  ADD CONSTRAINT `norm_orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `norm_customers` (`customer_id`),
  ADD CONSTRAINT `norm_orders_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `norm_suppliers` (`supplier_id`);

--
-- Constraints for table `norm_order_items`
--
ALTER TABLE `norm_order_items`
  ADD CONSTRAINT `norm_order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `norm_orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `norm_order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `norm_products` (`product_id`);

--
-- Constraints for table `org_registrations`
--
ALTER TABLE `org_registrations`
  ADD CONSTRAINT `org_registrations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `org_students` (`id`),
  ADD CONSTRAINT `org_registrations_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `org_events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
