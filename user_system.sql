-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 05:10 AM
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
-- Database: `user_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(155) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(0, 'araso shibal', 'arasoshibal@gmail.com', '$2y$10$O77jS9Zx/B/YhIlthC/U8u0NZjldMiNXbgF41709LOegEuenclCSi', ''),
(0, 'ana ko', 'anako@gmail.com', '$2y$10$.q/s/ZBa8qvwgQQXr9IyMec86PJMAxcobWGAx9etQugvNog6yrw9y', ''),
(0, 'matt haig', 'matthaig@gmail.com', '$2y$10$Y9I7L3Snu0i5ghyDvnenDOrVklw6yCPbfUpYvJ1wPIFxp0hzm8Ov.', 'admin'),
(0, 'anna belle', 'annabelle@gmail.com', '$2y$10$zvo3nD8fJL9Kv2SEmQPofuk5X9iGNcvlc13BfHfuX6MqumxVpfr0e', 'user'),
(0, 'mao ba', 'maoba@gmail.com', '$2y$10$ASMc2Oe2We8gmCXloUZ8xewIpf5lPaY9ASqyxmklH3bIodd4c10yG', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
