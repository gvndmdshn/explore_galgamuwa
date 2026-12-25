-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Oct 25, 2026 at 03:58 PM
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
-- Database: `explore_galgamuwa`
--

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `distance` varchar(50) NOT NULL,
  `latitude` decimal(10,6) NOT NULL,
  `longitude` decimal(10,6) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `name`, `category`, `distance`, `latitude`, `longitude`, `description`, `image`, `image_url`) VALUES
(1, 'Reswehera (Sasseruwa)', 'Religious Site', '16 km', 7.994005, 80.417486, 'Ancient cave site featuring a famous 39-ft unfinished standing rock Buddha statue.', 'reswehera.jpg', 'assets/images/places/reswehera.jpg'),
(2, 'Galgamuwa Wewa', 'Lakes', '2 km', 7.993611, 80.291667, 'Scenic town reservoir popular for peaceful birdwatching and photography.', 'galgamuwa_wewa.jpg', 'assets/images/places/galgamuwa_wewa.jpg'),
(3, 'Yapahuwa Rock Fortress', 'Heritage', '16 km', 7.816700, 80.310700, '13th-century capital rock fortress renowned for its ornamental granite staircase.', 'yapahuwa.jpg', 'assets/images/places/yapahuwa.jpg'),
(4, 'Aukana Buddha Statue', 'Religious Site', '14 km', 8.006400, 80.525800, 'Iconic 42ft-ancient standing granite Buddha monolith, masterpiece of ancient carving.', 'aukana.jpg', 'assets/images/places/aukana.jpg'),
(5, 'Vijithapura Rajamaha Viharaya', 'Heritage', '19 km', 8.033300, 80.550000, 'Historic battlefield site containing ancient stupa ruins and legendary stone.', 'vijithapura.jpg', 'assets/images/places/vijithapura.jpg'),
(6, 'Haththikuchi Temple Complex', 'Religious Site', '5.1 km', 8.120000, 80.250000, 'Tranquil boulder-monastery ruin complex associated with ancient legends.', 'haththikuchi.jpg', 'assets/images/places/haththikuchi.jpg'),
(7, 'Rajanganaya Dam & Reservoir', 'Lakes', '10 km', 8.129100, 80.239400, 'Major irrigation dam offering expansive views across lush surrounding fields.', 'rajanganaya.jpg', 'assets/images/places/rajanganaya.jpg'),
(8, 'Palukadawala Wewa', 'Lakes', '2 km', 7.946111, 80.291667, 'Serene natural reservoir frequently visited by wild elephant herds.', 'palukadawala.jpg', 'assets/images/places/palukadawala.jpg'),
(9, 'Sri Dewagiri Rajamaha Viharaya', 'Religious Site', '2.5 km', 7.967700, 80.295800, 'Historic rock cave temple site featuring ancient shrine rooms.', 'dewagiri.jpg', 'assets/images/places/dewagiri.jpg'),
(10, 'CEYLON Taste RESTAURANT', 'Places to Eat', '5 km', 7.935339, 80.244096, 'Popular local eatery serving traditional Sri Lankan rice and curry spreads.', 'ceylon_taste.jpg', 'assets/images/places/ceylon_taste.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `whatsapp_no` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `whatsapp_no`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'System Admin', 'admin@galgamuwa.com', NULL, 'admin', '1234', 'admin', '2026-10-25 08:13:44'),
(2, 'user1', 'user1@galgamuwa.com', NULL, 'user1', '$2y$10$mUfgUw.eDdJpNHOA0JT0kO1whq4Flxfy4mfMHcyzS5/A2M64DdzLK', 'user', '2026-10-25 08:20:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
