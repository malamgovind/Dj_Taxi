-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 01:58 PM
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
-- Database: `dj_taxi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `taxi_name` varchar(255) NOT NULL,
  `from_place` varchar(255) NOT NULL,
  `to_place` varchar(255) NOT NULL,
  `travel_date` date NOT NULL,
  `people` int(11) NOT NULL,
  `price_per_person` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `taxi_name`, `from_place`, `to_place`, `travel_date`, `people`, `price_per_person`, `total_price`, `booking_time`) VALUES
(1, 'DJ_TAXI', 'junagadh', 'Dang', '2025-09-27', 1, 952.00, 952.00, '2025-09-16 08:51:51'),
(2, 'DJ_TAXI', 'junagadh', 'Dang', '2025-09-27', 1, 952.00, 952.00, '2025-09-16 08:51:57'),
(4, 'DJ_TAXI', 'junagadh', 'Gandhinagar', '2025-09-26', 2, 440.00, 440.00, '2025-09-16 08:57:55'),
(5, 'DJ_TAXI', 'junagadh', 'Gir Somnath', '2025-09-28', 1, 1540.00, 1540.00, '2025-09-16 11:49:34');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rating_option` varchar(20) NOT NULL,
  `rating_value` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `rating_option`, `rating_value`, `message`, `created_at`) VALUES
(1, 'bhut siddh', 'Excellent', 5, 'very good', '2025-09-16 08:17:28');

-- --------------------------------------------------------

--
-- Table structure for table `taxi_data`
--

CREATE TABLE `taxi_data` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `from_place` varchar(255) NOT NULL,
  `to_place` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taxi_data`
--

INSERT INTO `taxi_data` (`id`, `name`, `from_place`, `to_place`, `price`) VALUES
(1, 'DJ_TAXI', 'junagadh', 'Ahmedabad', 500.00),
(2, 'DJ_TAXI', 'junagadh', 'Amreli', 475.00),
(3, 'DJ_TAXI', 'junagadh', 'Anand', 600.00),
(4, 'DJ_TAXI', 'junagadh', 'Aravalli', 1000.00),
(5, 'DJ_TAXI', 'junagadh', 'Banaskantha', 1200.00),
(6, 'DJ_TAXI', 'junagadh', 'Bharuch', 350.00),
(7, 'DJ_TAXI', 'junagadh', 'Bhavnagar', 780.00),
(8, 'DJ_TAXI', 'junagadh', 'Botad', 360.00),
(9, 'DJ_TAXI', 'junagadh', 'Chhota Udaipur', 850.00),
(10, 'DJ_TAXI', 'junagadh', 'Dahod', 350.00),
(11, 'DJ_TAXI', 'junagadh', 'Dang', 952.00),
(12, 'DJ_TAXI', 'junagadh', 'Devbhoomi Dwarka', 500.00),
(13, 'DJ_TAXI', 'junagadh', 'Gandhinagar', 440.00),
(14, 'DJ_TAXI', 'junagadh', 'Gir Somnath', 1540.00),
(15, 'DJ_TAXI', 'junagadh', 'Jamnagar', 120.00),
(16, 'DJ_TAXI', 'junagadh', 'Junagadh', 100.00),
(17, 'DJ_TAXI', 'junagadh', 'Kheda', 500.00),
(18, 'DJ_TAXI', 'junagadh', 'Kutch', 251.00),
(19, 'DJ_TAXI', 'junagadh', 'Mahisagar', 500.00),
(20, 'DJ_TAXI', 'junagadh', 'Mehsana', 500.00),
(21, 'DJ_TAXI', 'junagadh', 'Morbi', 700.00),
(22, 'DJ_TAXI', 'junagadh', 'Narmada', 982.00),
(23, 'DJ_TAXI', 'junagadh', 'Navsari', 452.00),
(24, 'DJ_TAXI', 'junagadh', 'Panchmahal', 369.00),
(25, 'DJ_TAXI', 'junagadh', 'Patan', 784.00),
(26, 'DJ_TAXI', 'junagadh', 'Porbandar', 500.00),
(27, 'DJ_TAXI', 'junagadh', 'Rajkot', 500.00),
(28, 'DJ_TAXI', 'junagadh', 'Sabarkantha', 500.00),
(29, 'DJ_TAXI', 'junagadh', 'Surat', 652.00),
(30, 'DJ_TAXI', 'junagadh', 'Surendranagar', 1050.00),
(31, 'DJ_TAXI', 'junagadh', 'Tapi', 1520.00),
(32, 'DJ_TAXI', 'junagadh', 'Vadodara', 1700.00),
(33, 'DJ_TAXI', 'junagadh', 'Valsad', 1400.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`) VALUES
(3, 'malamgovindd1@gmail.com', 'govid1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taxi_data`
--
ALTER TABLE `taxi_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `taxi_data`
--
ALTER TABLE `taxi_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
