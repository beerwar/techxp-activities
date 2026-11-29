-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 04:30 AM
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
-- Constraints for table `org_registrations`
--
ALTER TABLE `org_registrations`
  ADD CONSTRAINT `org_registrations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `org_students` (`id`),
  ADD CONSTRAINT `org_registrations_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `org_events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
