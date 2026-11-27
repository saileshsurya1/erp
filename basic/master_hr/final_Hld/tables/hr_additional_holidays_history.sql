-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 01:38 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 5.6.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `hr_additional_holidays_history`
--

CREATE TABLE `hr_additional_holidays_history` (
  `id` int(11) NOT NULL,
  `lo_id` int(10) DEFAULT NULL,
  `action_by` int(20) DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `app_status` int(20) DEFAULT NULL,
  `stage_no` int(20) DEFAULT NULL,
  `msg` varchar(100) DEFAULT NULL,
  `stage_remark` varchar(100) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `ip_add` varbinary(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hr_additional_holidays_history`
--

INSERT INTO `hr_additional_holidays_history` (`id`, `lo_id`, `action_by`, `status`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `ip_add`) VALUES
(1, 2, 74, 1, 0, NULL, NULL, NULL, '2024-05-17 16:22:02', 0x3a3a31),
(2, 3, 74, 1, 0, NULL, NULL, NULL, '2024-05-17 16:23:41', 0x3a3a31),
(3, 4, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 12:28:49', 0x3a3a31),
(4, 5, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 12:54:53', 0x3a3a31),
(5, 8, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 12:58:49', 0x3a3a31),
(6, 8, 427, NULL, 1, 1, 'ok', '1st Stage', '2024-05-18 14:29:58', 0x3a3a31),
(7, 5, 427, NULL, 1, 1, 'ok', '1st Stage', '2024-05-18 14:36:29', 0x3a3a31),
(8, 8, 2, NULL, 3, 1, 'reefgrf', NULL, '2024-05-18 14:41:02', 0x3132372e302e302e31),
(9, 5, 2, NULL, 1, 0, 'pok', 'Final Stage', '2024-05-18 14:49:45', 0x3132372e302e302e31),
(10, 4, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 16:59:45', 0x3a3a31),
(11, 4, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 17:01:53', 0x3a3a31),
(12, 8, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 17:02:56', 0x3a3a31),
(13, 4, 427, NULL, 1, 1, 'hgdgh', '1st Stage', '2024-05-28 15:27:51', 0x3a3a31),
(14, 4, 2, NULL, 1, 0, 'dsgter', 'Final Stage', '2024-05-28 15:30:59', 0x3132372e302e302e31);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_additional_holidays_history`
--
ALTER TABLE `hr_additional_holidays_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_additional_holidays_history`
--
ALTER TABLE `hr_additional_holidays_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
