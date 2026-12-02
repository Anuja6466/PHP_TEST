-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:32 AM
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
-- Database: `php_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `dish_name` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `food_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `available_date` varchar(50) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `dish_name`, `category`, `food_type`, `price`, `available_date`, `description`) VALUES
(2, 'Chapati', 'nonveg', 'regular', 20.00, '2026-12-08', 'abcd'),
(4, 'Panner Tikka Masala', 'veg', 'Authentic', 300.00, '2026-12-02', 'regularly available dish'),
(5, 'Jeera Rice', 'Both veg n non veg', 'Regular', 75.00, '2026-11-30', 'regularly available dish'),
(6, 'Tandoori Chicken', 'Non veg', 'Non veg', 450.00, '2026-11-29', 'Not regulaly avaialble'),
(7, 'Veg kolhapuri', 'veg', 'veg', 350.00, '2026-12-22', 'avbc'),
(8, 'Chapati', 'veg', 'veg', 6500.00, '2026-12-02', 'bsnb');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `mobile_number` int(11) DEFAULT NULL,
  `dob` varchar(50) DEFAULT NULL,
  `food_preference` enum('Vegetarian','Non-vegetarian') DEFAULT NULL,
  `city` enum('Mumbai','Pune','Nashik') DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `mobile_number`, `dob`, `food_preference`, `city`, `address`) VALUES
(1, 'Peter', 'peter@gmail.com', '123', 2147483647, '2005-05-09', '', 'Pune', 'Mumbai'),
(2, 'Peter', 'peter@gmail.com', '$2y$10$1txofhUn2AcAPfKFLked/.Vuah4nY.vxbCn5jyloswm.bJEs1.NWK', 2147483647, '2005-05-09', 'Vegetarian', 'Pune', 'Mumbai'),
(3, 'Anuja Kadam', 'kadamanuja2005@gmail.com', '$2y$10$yDVWgwby9z96KU591WaAVekv5Q/NQ15j/wB66cKMLeDpE8uMCR7O2', 2147483647, '2026-12-01', 'Non-vegetarian', 'Mumbai', 'Mumbai'),
(4, 'Tom', 'tom@gmail.com', '$2y$10$W0ojar/2eQorq2QcdyiN9u0Qxb7BMO4g7IJHvBhecwxSQku.Bfd0S', 81490, '2026-12-24', 'Vegetarian', 'Nashik', 'shanti nagar');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
