-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2026 at 12:09 PM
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
-- Database: `hotel_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tokens`
--

CREATE TABLE `admin_tokens` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_tokens`
--

INSERT INTO `admin_tokens` (`id`, `username`, `token`, `expires`) VALUES
(1, 'moha', '78286e8e3509f203727d0961ec88e003', '2026-02-07 12:44:16'),
(2, 'moha', '8c249656b3db665c0cc6ad395c10636e', '2026-02-07 17:05:44'),
(3, 'moha', '6a2eea951833057172b308e12aa365d4', '2026-02-07 17:06:41'),
(4, 'moha', '287b9f6e53e784cb571e19d9bc399582', '2026-02-07 17:14:13'),
(5, 'moha', '680b75e352bb67edc3dc9ae500357986', '2026-02-07 17:22:44'),
(7, 'moha', '24cfd066bfb93e67a8aa6025e9014de2', '2026-02-07 17:27:53'),
(8, 'moha', '145ca2ca47f8f6b1c7d824053e8dd8d7', '2026-02-07 17:28:58'),
(9, 'moha', '32a2d8093a0ca44a47905fba2e23c902', '2026-02-07 17:40:37'),
(10, 'moha', '9b3e7f45e5ac7fa3effa5e595f486908', '2026-02-07 17:41:21'),
(11, 'moha', 'fdd4011f47dd593a7de2c92f52bf614d', '2026-02-07 17:43:25'),
(12, 'moha', 'c1f9341a768eeef47f0a766e62e028e1', '2026-02-07 17:43:35'),
(13, 'moha', 'adf463ab4ba2ee68814469e310e83553', '2026-02-07 17:44:07'),
(14, 'moha', 'b79f91929e83cfaef387265b03995f2c', '2026-02-07 18:10:07'),
(15, 'moha', '56daa00ffdfc4ff9f8ebf06a00913206', '2026-02-07 18:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `nights` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in`, `check_out`, `nights`, `total_price`, `booking_status`, `created_at`) VALUES
(15, 3, 7, '2026-01-08', '2026-01-11', 3, 534.00, 'confirmed', '2026-01-08 12:54:15'),
(16, 3, 5, '2026-01-18', '2026-02-01', 14, 339276.00, 'cancelled', '2026-01-08 13:52:44'),
(17, 13, 4, '2026-01-08', '2026-01-10', 2, 48468.00, 'cancelled', '2026-01-08 14:31:12'),
(18, 13, 4, '2026-01-08', '2026-01-10', 2, 48468.00, 'cancelled', '2026-01-08 15:15:27'),
(19, 13, 6, '2026-01-08', '2026-01-10', 15, 42585.00, 'pending', '2026-01-08 15:17:19'),
(20, 3, 4, '2026-01-18', '2026-01-21', 3, 72702.00, 'pending', '2026-01-08 17:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(10) UNSIGNED NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `room_image` varchar(255) DEFAULT NULL,
  `STATUS` enum('available','booked') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_name`, `room_type`, `price`, `description`, `room_image`, `STATUS`, `created_at`) VALUES
(1, 'room1', 'single', 778.00, NULL, 'room_1767683683.jpg', 'available', '2026-01-06 07:14:43'),
(4, 'room1', 'double room', 24234.00, 'this vip room', 'room_1767684749.jpg', 'available', '2026-01-06 07:32:29'),
(5, 'room1', 'double room', 24234.00, 'this vip room', 'room_1767684813.jpg', 'available', '2026-01-06 07:33:33'),
(6, 'deluxe room', 'deluxe room', 2839.00, 'this deluxe room...', 'room_1767857221.jpg', 'available', '2026-01-08 07:27:01'),
(7, 'ocean room', 'ocean', 178.00, 'ocean', 'room_1767857426.jpeg', 'booked', '2026-01-08 07:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `user_type` enum('admin','user') DEFAULT 'user',
  `STATUS` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `sex`, `username`, `PASSWORD`, `phone`, `email`, `profile_picture`, `user_type`, `STATUS`, `created_at`) VALUES
(1, 'mohamed', 'amiin', 'Male', 'moha', '$2y$10$LmayGXeGm7SiJHTzhpMHD.NCJ.oRz8FlnQAhM6gh6gEZa5J3u6RXS', '61258723', 'amiin@gmail', 'IMG_3064.JPG', 'admin', 'active', '2025-12-26 14:40:59'),
(3, 'ali', 'abdi', 'Male', 'ali', '$2y$10$6tAF78bORdNTXNMEzkwjh.B3rI05G2YcLHR2eQAvHwJWefmhOmoum', '616662', 'ali@gmail.com', '1767879555_247-Concierge.jpg', 'user', 'active', '2025-12-26 14:48:47'),
(5, 'omar', 'ali', 'Male', 'omar', '$2y$10$m.QpwSAd/qfxh2PgOXrEe.oLZU983tsLz3qZhIsmGlkcBxiPqAVwi', '7837236276', 'moha1@gmail', 'WhatsApp Image 2024-10-01 at 15.42.18_42e2f768.jpg', 'user', 'inactive', '2025-12-26 15:03:22'),
(13, 'feisal', 'omar', 'Female', 'feisal', '$2y$10$4a5Lot/1d0bOukmKu9GSI.t/TniIcKt6LYQRS78uRcYQLwcDZdafy', '612782999', 'feisal@gmail.com', 'pexels-kooldark-17049742.jpg', 'user', 'active', '2026-01-08 09:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `user_tokens`
--

CREATE TABLE `user_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tokens`
--

INSERT INTO `user_tokens` (`id`, `user_id`, `token`, `expires_at`) VALUES
(10, 3, '1beda9a5140b9f622fa998f9ea91546b1a22df1900b85d9afd62f224547c0536', '2026-02-07 18:09:11'),
(11, 3, '0fe806dbd17cf1e52ae656fe72347e29745f3c87c59ef8be988eeb0971891202', '2026-02-07 18:21:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tokens`
--
ALTER TABLE `admin_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tokens`
--
ALTER TABLE `admin_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_tokens`
--
ALTER TABLE `user_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);

--
-- Constraints for table `user_tokens`
--
ALTER TABLE `user_tokens`
  ADD CONSTRAINT `user_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
