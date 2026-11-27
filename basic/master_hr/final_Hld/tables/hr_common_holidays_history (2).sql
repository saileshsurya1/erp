-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 01:37 PM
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
-- Table structure for table `hr_common_holidays_history`
--

CREATE TABLE `hr_common_holidays_history` (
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
-- Dumping data for table `hr_common_holidays_history`
--

INSERT INTO `hr_common_holidays_history` (`id`, `lo_id`, `action_by`, `status`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `ip_add`) VALUES
(1, 1, 74, 1, 0, NULL, NULL, NULL, '2024-05-17 16:16:30', 0x3a3a31),
(2, 6, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 12:56:14', 0x3a3a31),
(3, 7, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 12:57:44', 0x3a3a31),
(4, 7, 74, NULL, 1, 1, 'ok', '1st stage', '2024-05-18 14:25:43', 0x3a3a31),
(5, 7, 2, NULL, 4, 1, 'ster', NULL, '2024-05-18 14:47:06', 0x3132372e302e302e31),
(6, 7, 2, NULL, 6, 1, 'ersdf', NULL, '2024-05-18 14:47:36', 0x3132372e302e302e31),
(7, 1, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 16:30:44', 0x3a3a31),
(8, 6, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 16:32:54', 0x3a3a31),
(9, 6, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 16:53:12', 0x3a3a31),
(10, 6, 74, 1, 0, NULL, NULL, NULL, '2024-05-18 16:53:24', 0x3a3a31),
(11, 9, 74, 1, 0, NULL, NULL, NULL, '2024-05-28 15:29:06', 0x3a3a31),
(12, 9, 74, NULL, 1, 1, 'rgtrew', '1st stage', '2024-05-28 15:29:16', 0x3a3a31),
(13, 9, 2, NULL, 1, 0, 'dfgh', 'Final', '2024-05-28 15:30:49', 0x3132372e302e302e31),
(14, 10, 74, 1, 0, NULL, NULL, NULL, '2024-05-28 15:41:38', 0x3a3a31),
(15, 10, 74, NULL, 1, 1, 'waetg', '1st stage', '2024-05-28 15:41:46', 0x3a3a31),
(16, 10, 2, NULL, 1, 0, 'sdtgdsf', 'Final', '2024-05-28 15:42:14', 0x3132372e302e302e31),
(17, 10, 2, NULL, 1, 0, 'etre', 'Final', '2024-05-28 15:51:50', 0x3132372e302e302e31);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_common_holidays_history`
--
ALTER TABLE `hr_common_holidays_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_common_holidays_history`
--
ALTER TABLE `hr_common_holidays_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
