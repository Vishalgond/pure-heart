-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2025 at 09:58 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pureheart`
--

-- --------------------------------------------------------

--
-- Table structure for table `certificate`
--

CREATE TABLE `certificate` (
  `id` int(50) NOT NULL,
  `certificate_number` varchar(200) NOT NULL,
  `name` varchar(50) NOT NULL,
  `father_name` text NOT NULL,
  `dob` text NOT NULL,
  `level` varchar(100) NOT NULL,
  `event` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `age` varchar(100) NOT NULL,
  `aadhaar` text NOT NULL,
  `mobile` varchar(100) NOT NULL,
  `profile_image` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificate`
--

INSERT INTO `certificate` (`id`, `certificate_number`, `name`, `father_name`, `dob`, `level`, `event`, `position`, `age`, `aadhaar`, `mobile`, `profile_image`, `status`, `created_at`) VALUES
(4, '123', 'Cedric Dickson', 'Cole Hays', '1984-04-30', 'District Level', 'Consequuntur esse n', 'Silver', '11', '49', '32', '1739779890adv-image-2.png', 'approved', '2025-02-17 08:11:30');

-- --------------------------------------------------------

--
-- Table structure for table `id_card`
--

CREATE TABLE `id_card` (
  `id` int(50) NOT NULL,
  `member_id` varchar(100) NOT NULL,
  `dob` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(200) NOT NULL,
  `joining_date` varchar(200) NOT NULL,
  `expiry_date` varchar(100) NOT NULL,
  `profile_image` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `id_card`
--

INSERT INTO `id_card` (`id`, `member_id`, `dob`, `email`, `mobile`, `joining_date`, `expiry_date`, `profile_image`, `status`, `created_at`) VALUES
(1, 'Consequatur deserun', '2014-01-07', 'zawadu@mailinator.com', '8298431312', '2017-02-03', '1989-02-07', '1739780586adv-image-2.png', 'approved', '2025-02-17 08:23:06'),
(2, 'Beatae veniam animi', '1973-08-13', 'tapy@mailinator.com', '27579746314', '1985-09-21', '1987-12-18', '1739773895adv-image-1.png', 'pending', '2025-02-17 06:31:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '8902312', '12345', 'admin', '2025-02-02 12:07:01'),
(2, 'Otto Buck', 'fuhes@mailinator.com', '+1 (987) 447-6413', 'Pa$$w0rd!', 'user', '2025-02-02 12:17:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `certificate`
--
ALTER TABLE `certificate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `id_card`
--
ALTER TABLE `id_card`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `certificate`
--
ALTER TABLE `certificate`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `id_card`
--
ALTER TABLE `id_card`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
