-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 02:09 AM
-- Server version: 10.1.19-MariaDB
-- PHP Version: 7.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `royalhaven`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `room_type` varchar(100) NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `full_name`, `email`, `phone`, `check_in`, `check_out`, `room_type`, `adults`, `children`, `status`, `created_at`) VALUES
(1, 'saad ali', 'sid123@gmail.com', '03363990614', '2026-08-03', '2026-09-03', 'Executive Suite', 2, 1, 'pending', '2026-08-01 10:47:19'),
(2, 'sidra shaikh', 'sid123@gmail.com', '03363990614', '2026-08-15', '2026-08-26', 'Executive Suite', 1, 2, 'pending', '2026-08-01 12:13:24'),
(3, 'sameer', 'sameer@gmail.com', '03363990614', '2026-08-14', '2026-09-02', 'Deluxe Room', 2, 3, 'pending', '2026-08-01 12:15:01'),
(4, 'salik', 'salik129@gmail.com', '03363990614', '2026-09-05', '2026-08-21', 'Presidential Suite', 3, 3, 'pending', '2026-08-01 12:17:37'),
(5, 'sidzz', 'sid123@gmail.com', '03363290614', '2026-08-01', '2026-08-26', 'Executive Suite', 2, 1, 'pending', '2026-08-09 23:00:27'),
(6, 'sufi', 'sufi123@gmail.com', '03363990614', '2026-09-10', '2026-09-30', 'Deluxe Room', 3, 2, 'pending', '2026-09-06 17:59:17'),
(7, 'soha', 'soha@gmail.com', '03363990614', '2026-09-25', '2026-09-30', 'Presidential Suite', 2, 2, 'pending', '2026-09-06 18:02:30'),
(8, 'Salik', 'salik@gmail.com', '03363290614', '2026-09-25', '2026-10-06', 'Executive Suite', 2, 4, 'pending', '2026-09-14 09:46:35'),
(9, 'Safa', 'safa@gmail.com', '03363990614', '2026-10-12', '2026-10-08', 'Deluxe Room', 2, 2, 'pending', '2026-09-14 09:47:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
