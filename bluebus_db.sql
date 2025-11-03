-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2024 at 04:05 PM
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
-- Database: `bluebus_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(4, 'Yassin Rafie', 'yassinrafie@gmail.com', '$2y$10$HSUkvRooY5Fu7j1yfWkehe2Rb8q1hwCn0Imjdpt2dEYLnpGDOh0lu');

-- --------------------------------------------------------

--
-- Table structure for table `oscarbus`
--

CREATE TABLE `oscarbus` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(255) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `driver_contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oscarbus`
--

INSERT INTO `oscarbus` (`id`, `bus_name`, `bus_number`, `capacity`, `driver_name`, `driver_contact`) VALUES
(6, 'Oscar Bus 1', 'OSCAR001', 54, 'Ahmad Abi', '014-658-9633'),
(7, 'Oscar bus 2', 'OSCAR002', 54, 'Leo Enjawan', '012-778-4567');

-- --------------------------------------------------------

--
-- Table structure for table `oscar_bookings`
--

CREATE TABLE `oscar_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `PickUpTime` time DEFAULT NULL,
  `ReturnTime` time DEFAULT NULL,
  `PickupAddress` varchar(255) DEFAULT NULL,
  `DestinationAddress` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oscar_bookings`
--

INSERT INTO `oscar_bookings` (`id`, `user_id`, `bus_id`, `route_id`, `departure_date`, `return_date`, `PickUpTime`, `ReturnTime`, `PickupAddress`, `DestinationAddress`, `price`) VALUES
(20, NULL, 6, 9, '2024-01-21', '2024-01-24', '14:00:00', '13:30:00', 'Kampung Bharu', 'Renaissance Johor Bahru Hotel', 3900.00);

-- --------------------------------------------------------

--
-- Table structure for table `oscar_routes`
--

CREATE TABLE `oscar_routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `distance` float DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oscar_routes`
--

INSERT INTO `oscar_routes` (`route_id`, `route_name`, `description`, `distance`, `price`) VALUES
(1, 'KL-SEREMBAN', 'Kuala Lumpur to Seremban', 64.6, 1500.00),
(2, 'KL-GENTING HIGHLAND', 'Kuala Lumpur to Genting Highland', 55.4, 1800.00),
(3, 'KL-MELAKA', 'Kuala Lumpur to Melaka', 148.3, 1800.00),
(4, 'KL-IPOH', 'Kuala Lumpur to Ipoh', 207.1, 2300.00),
(5, 'KL-CAMERON HIGHLAND', 'Kuala Lumpur to Cameron Highland', 203.8, 2300.00),
(6, 'KL-KUANTAN', 'Kuala Lumpur to Kuantan', 250.2, 3500.00),
(7, 'KL-PENANG', 'Kuala Lumpur to Penang', 353.7, 3800.00),
(8, 'KL-KUALA TERENGGANU', 'Kuala Lumpur to Kuala Terengganu', 447.1, 3800.00),
(9, 'KL-JOHOR BHARU', 'Kuala Lumpur to Johor Bharu', 331.3, 3900.00),
(10, 'KL-ALOR SETAR', 'Kuala Lumpur to Alor Setar', 435.8, 3900.00),
(11, 'KL-KOTA BHARU', 'Kuala Lumpur to Kota Bharu', 438, 3900.00),
(12, 'KL-PERLIS', 'Kuala Lumpur to Perlis', 499.7, 4000.00),
(13, 'KL-JETI MERSING', 'Kuala Lumpur to Jeti Mersing', 352.5, 3500.00),
(14, 'KL-JETI ROYAL BELUM', 'Kuala Lumpur to Jeti Royal Belum', 370.1, 3600.00),
(15, 'KL-JETI TASIK KENYIR', 'Kuala Lumpur to Jeti Tasik Kenyir', 447.3, 3600.00),
(16, 'KL-JETI MARANG', 'Kuala Lumpur to Jeti Marang', 416.6, 3600.00),
(17, 'KL-JETI MERANG', 'Kuala Lumpur to Jeti Merang', 463.1, 3800.00),
(18, 'KL-JETI KUALA KEDAH', 'Kuala Lumpur to Jeti Kuala Kedah', 436.7, 3900.00),
(19, 'KL-JETI KUALA BESUT', 'Kuala Lumpur to Jeti Kuala Besut', 528.3, 3900.00),
(20, 'KL-JETI KUALA PERLIS', 'Kuala Lumpur to Jeti Kuala Perlis', 492.5, 4000.00);

-- --------------------------------------------------------

--
-- Table structure for table `tanggobus`
--

CREATE TABLE `tanggobus` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(255) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `driver_contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggobus`
--

INSERT INTO `tanggobus` (`id`, `bus_name`, `bus_number`, `capacity`, `driver_name`, `driver_contact`) VALUES
(1, 'Tanggo Bus 1', 'TANGGO001', 44, 'Khalil bahri', '012-322-3213'),
(2, 'Tanggo Bus 2', 'TANGGO002', 44, 'Adib Zarif', '012-555-6666');

-- --------------------------------------------------------

--
-- Table structure for table `tanggo_bookings`
--

CREATE TABLE `tanggo_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `PickUpTime` time DEFAULT NULL,
  `ReturnTime` time DEFAULT NULL,
  `PickupAddress` varchar(255) DEFAULT NULL,
  `DestinationAddress` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tanggo_routes`
--

CREATE TABLE `tanggo_routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `distance` float DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggo_routes`
--

INSERT INTO `tanggo_routes` (`route_id`, `route_name`, `description`, `distance`, `price`) VALUES
(1, 'KL-SEREMBAN', 'Kuala Lumpur to Seremban', 64.6, 1200.00),
(2, 'KL-GENTING HIGHLAND', 'Kuala Lumpur to Genting Highland', 55.4, 1500.00),
(3, 'KL-MELAKA', 'Kuala Lumpur to Melaka', 148.3, 1500.00),
(4, 'KL-IPOH', 'Kuala Lumpur to Ipoh', 207.1, 1800.00),
(5, 'KL-CAMERON HIGHLAND', 'Kuala Lumpur to Cameron Highland', 203.8, 1800.00),
(6, 'KL-KUANTAN', 'Kuala Lumpur to Kuantan', 250.2, 2300.00),
(7, 'KL-PENANG', 'Kuala Lumpur to Penang', 353.7, 3500.00),
(8, 'KL-KUALA TERENGGANU', 'Kuala Lumpur to Kuala Terengganu', 447.1, 3500.00),
(9, 'KL-JOHOR BHARU', 'Kuala Lumpur to Johor Bharu', 331.3, 3800.00),
(10, 'KL-ALOR SETAR', 'Kuala Lumpur to Alor Setar', 435.8, 3800.00),
(11, 'KL-KOTA BHARU', 'Kuala Lumpur to Kota Bharu', 438, 3800.00),
(12, 'KL-PERLIS', 'Kuala Lumpur to Perlis', 499.7, 3900.00),
(13, 'KL-JETI MERSING', 'Kuala Lumpur to Jeti Mersing', 352.5, 3200.00),
(14, 'KL-JETI ROYAL BELUM', 'Kuala Lumpur to Jeti Royal Belum', 370.1, 3500.00),
(15, 'KL-JETI TASIK KENYIR', 'Kuala Lumpur to Jeti Tasik Kenyir', 447.3, 3500.00),
(16, 'KL-JETI MARANG', 'Kuala Lumpur to Jeti Marang', 416.6, 3500.00),
(17, 'KL-JETI MERANG', 'Kuala Lumpur to Jeti Merang', 463.1, 3600.00),
(18, 'KL-JETI KUALA KEDAH', 'Kuala Lumpur to Jeti Kuala Kedah', 436.7, 3800.00),
(19, 'KL-JETI KUALA BESUT', 'Kuala Lumpur to Jeti Kuala Besut', 528.3, 3800.00),
(20, 'KL-JETI KUALA PERLIS', 'Kuala Lumpur to Jeti Kuala Perlis', 492.5, 3900.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(19, 'Danial Razali', 'danialrazali@gmail.com', '6f07dcfa95435a4c2fedebefeaecf201'),
(20, 'Dahyun', 'MyFuture@gmail.com', '3c6848d0c6454bed9aaa2c1e86877dff');

-- --------------------------------------------------------

--
-- Table structure for table `yankeebus`
--

CREATE TABLE `yankeebus` (
  `id` int(11) NOT NULL,
  `bus_name` varchar(255) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `capacity` int(11) NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `driver_contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yankeebus`
--

INSERT INTO `yankeebus` (`id`, `bus_name`, `bus_number`, `capacity`, `driver_name`, `driver_contact`) VALUES
(1, 'Yankee Bus 1', 'YANKEE001', 14, 'Abdul Malik', '013-333-4444'),
(5, 'Yankee bus 2', 'YANKEE002', 12, 'Man Senget', '012-345-9086');

-- --------------------------------------------------------

--
-- Table structure for table `yankee_bookings`
--

CREATE TABLE `yankee_bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `departure_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `PickUpTime` time DEFAULT NULL,
  `ReturnTime` time DEFAULT NULL,
  `PickupAddress` varchar(255) DEFAULT NULL,
  `DestinationAddress` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `yankee_routes`
--

CREATE TABLE `yankee_routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `distance` float DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yankee_routes`
--

INSERT INTO `yankee_routes` (`route_id`, `route_name`, `description`, `distance`, `price`) VALUES
(1, 'KL-SEREMBAN', 'Kuala Lumpur to Seremban', 64.6, 1000.00),
(2, 'KL-GENTING HIGHLAND', 'Kuala Lumpur to Genting Highland', 55.4, 1200.00),
(3, 'KL-MELAKA', 'Kuala Lumpur to Melaka', 148.3, 1200.00),
(4, 'KL-IPOH', 'Kuala Lumpur to Ipoh', 207.1, 1500.00),
(5, 'KL-CAMERON HIGHLAND', 'Kuala Lumpur to Cameron Highland', 203.8, 1500.00),
(6, 'KL-KUANTAN', 'Kuala Lumpur to Kuantan', 250.2, 1800.00),
(7, 'KL-PENANG', 'Kuala Lumpur to Penang', 353.7, 2500.00),
(8, 'KL-KUALA TERENGGANU', 'Kuala Lumpur to Kuala Terengganu', 447.1, 2500.00),
(9, 'KL-JOHOR BHARU', 'Kuala Lumpur to Johor Bharu', 331.3, 2800.00),
(10, 'KL-ALOR SETAR', 'Kuala Lumpur to Alor Setar', 435.8, 2800.00),
(11, 'KL-KOTA BHARU', 'Kuala Lumpur to Kota Bharu', 438, 2800.00),
(12, 'KL-PERLIS', 'Kuala Lumpur to Perlis', 499.7, 2900.00),
(13, 'KL-JETI MERSING', 'Kuala Lumpur to Jeti Mersing', 352.5, 2200.00),
(14, 'KL-JETI ROYAL BELUM', 'Kuala Lumpur to Jeti Royal Belum', 370.1, 2500.00),
(15, 'KL-JETI TASIK KENYIR', 'Kuala Lumpur to Jeti Tasik Kenyir', 447.3, 2500.00),
(16, 'KL-JETI MARANG', 'Kuala Lumpur to Jeti Marang', 416.6, 2500.00),
(17, 'KL-JETI MERANG', 'Kuala Lumpur to Jeti Merang', 463.1, 2600.00),
(18, 'KL-JETI KUALA KEDAH', 'Kuala Lumpur to Jeti Kuala Kedah', 436.7, 2800.00),
(19, 'KL-JETI KUALA BESUT', 'Kuala Lumpur to Jeti Kuala Besut', 528.3, 2800.00),
(20, 'KL-JETI KUALA PERLIS', 'Kuala Lumpur to Jeti Kuala Perlis', 492.5, 2900.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oscarbus`
--
ALTER TABLE `oscarbus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oscar_bookings`
--
ALTER TABLE `oscar_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oscar_bookings_ibfk_1` (`user_id`),
  ADD KEY `oscar_bookings_ibfk_2` (`bus_id`),
  ADD KEY `oscar_bookings_ibfk_3` (`route_id`);

--
-- Indexes for table `oscar_routes`
--
ALTER TABLE `oscar_routes`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `tanggobus`
--
ALTER TABLE `tanggobus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tanggo_bookings`
--
ALTER TABLE `tanggo_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tanggo_bookings_ibfk_1` (`user_id`),
  ADD KEY `tanggo_bookings_ibfk_2` (`bus_id`),
  ADD KEY `tanggo_bookings_ibfk_3` (`route_id`);

--
-- Indexes for table `tanggo_routes`
--
ALTER TABLE `tanggo_routes`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yankeebus`
--
ALTER TABLE `yankeebus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yankee_bookings`
--
ALTER TABLE `yankee_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `yankee_bookings_ibfk_1` (`user_id`),
  ADD KEY `yankee_bookings_ibfk_2` (`bus_id`),
  ADD KEY `yankee_bookings_ibfk_3` (`route_id`);

--
-- Indexes for table `yankee_routes`
--
ALTER TABLE `yankee_routes`
  ADD PRIMARY KEY (`route_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `oscarbus`
--
ALTER TABLE `oscarbus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `oscar_bookings`
--
ALTER TABLE `oscar_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `oscar_routes`
--
ALTER TABLE `oscar_routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tanggobus`
--
ALTER TABLE `tanggobus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tanggo_bookings`
--
ALTER TABLE `tanggo_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tanggo_routes`
--
ALTER TABLE `tanggo_routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `yankeebus`
--
ALTER TABLE `yankeebus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `yankee_bookings`
--
ALTER TABLE `yankee_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `yankee_routes`
--
ALTER TABLE `yankee_routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `oscar_bookings`
--
ALTER TABLE `oscar_bookings`
  ADD CONSTRAINT `oscar_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `oscar_bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `oscarbus` (`id`),
  ADD CONSTRAINT `oscar_bookings_ibfk_3` FOREIGN KEY (`route_id`) REFERENCES `oscar_routes` (`route_id`);

--
-- Constraints for table `tanggo_bookings`
--
ALTER TABLE `tanggo_bookings`
  ADD CONSTRAINT `tanggo_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tanggo_bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `tanggobus` (`id`),
  ADD CONSTRAINT `tanggo_bookings_ibfk_3` FOREIGN KEY (`route_id`) REFERENCES `tanggo_routes` (`route_id`);

--
-- Constraints for table `yankee_bookings`
--
ALTER TABLE `yankee_bookings`
  ADD CONSTRAINT `yankee_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `yankee_bookings_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `yankeebus` (`id`),
  ADD CONSTRAINT `yankee_bookings_ibfk_3` FOREIGN KEY (`route_id`) REFERENCES `yankee_routes` (`route_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
