-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 01:36 PM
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
-- Table structure for table `hr_holidays`
--

CREATE TABLE `hr_holidays` (
  `id` int(11) NOT NULL,
  `year` varchar(30) DEFAULT NULL,
  `office` int(11) DEFAULT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `comm_created_on` datetime DEFAULT NULL,
  `comm_created_by` int(40) DEFAULT NULL,
  `comm_app_status` int(11) DEFAULT NULL,
  `comm_stage` int(11) DEFAULT NULL,
  `add_created_on` datetime DEFAULT NULL,
  `add_created_by` int(11) DEFAULT NULL,
  `add_app_status` int(11) DEFAULT NULL,
  `add_stage` int(11) DEFAULT NULL,
  `holiday_status` int(11) NOT NULL COMMENT '1=common Hld,  2=Additional Hld',
  `comm_action_by` int(11) DEFAULT NULL,
  `add_action_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hr_holidays`
--

INSERT INTO `hr_holidays` (`id`, `year`, `office`, `unique_id`, `comm_created_on`, `comm_created_by`, `comm_app_status`, `comm_stage`, `add_created_on`, `add_created_by`, `add_app_status`, `add_stage`, `holiday_status`, `comm_action_by`, `add_action_by`) VALUES
(1, '2024', 1, '20240517161630', '2024-05-17 16:16:30', 74, 0, 0, NULL, NULL, NULL, NULL, 1, 0, 0),
(2, '2024', 1, '20240517161630', NULL, NULL, NULL, NULL, '2024-05-17 16:22:02', 74, 0, 0, 2, 0, 0),
(3, '2024', 1, '20240517161630', NULL, NULL, NULL, NULL, '2024-05-17 16:23:41', 74, 0, 0, 2, 0, 0),
(4, '2025', 3, '20240518122849', NULL, NULL, NULL, NULL, '2024-05-18 12:28:49', 74, 1, 11, 2, 0, 2),
(5, '2026', 2, '20240518125453', NULL, NULL, NULL, NULL, '2024-05-18 12:54:53', 74, 1, 11, 2, 0, 2),
(6, '2026', 2, '20240518125453', '2024-05-18 12:56:14', 74, 0, 0, NULL, NULL, NULL, NULL, 1, 0, 0),
(7, '2028', 3, '20240518125744', '2024-05-18 12:57:44', 74, 6, 1, NULL, NULL, NULL, NULL, 1, 2, 0),
(8, '2028', 3, '20240518125744', NULL, NULL, NULL, NULL, '2024-05-18 12:58:49', 74, 0, 0, 2, 0, 2),
(9, '2025', 3, '20240518122849', '2024-05-28 15:29:06', 74, 1, 11, NULL, NULL, NULL, NULL, 1, 2, NULL),
(10, '2027', 1, '20240528154138', '2024-05-28 15:41:38', 74, 1, 11, NULL, NULL, NULL, NULL, 1, 2, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_holidays`
--
ALTER TABLE `hr_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_holidays`
--
ALTER TABLE `hr_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
