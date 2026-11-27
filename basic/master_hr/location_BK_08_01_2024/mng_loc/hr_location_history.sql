-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2024 at 06:06 AM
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
-- Table structure for table `hr_location_history`
--

CREATE TABLE `hr_location_history` (
  `id` int(11) NOT NULL,
  `lo_id` int(10) NOT NULL,
  `action_by` int(20) NOT NULL,
  `status` int(10) NOT NULL,
  `app_status` int(20) NOT NULL,
  `stage_no` int(20) NOT NULL,
  `msg` varchar(100) DEFAULT NULL,
  `stage_remark` varchar(100) DEFAULT NULL,
  `created_on` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hr_location_history`
--

INSERT INTO `hr_location_history` (`id`, `lo_id`, `action_by`, `status`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`) VALUES
(1, 0, 74, 1, 0, 0, '', '', '2024-01-08 07:05:28.000000'),
(2, 48, 74, 1, 0, 0, '', '', '2024-01-08 07:06:24.000000'),
(3, 0, 74, 1, 0, 0, '', '', '2024-01-08 07:08:04.000000'),
(4, 0, 74, 1, 0, 0, '', '', '2024-01-08 07:08:24.000000'),
(5, 51, 74, 1, 0, 0, '', '', '2024-01-08 07:25:31.000000'),
(6, 48, 74, 1, 0, 0, '', '', '2024-01-08 08:01:20.000000'),
(7, 48, 74, 1, 0, 0, '', '', '2024-01-08 08:02:33.000000'),
(8, 52, 74, 1, 0, 0, '', '', '2024-01-08 08:20:48.000000'),
(9, 52, 74, 1, 0, 0, '', '', '2024-01-08 08:21:41.000000'),
(10, 44, 427, 0, 1, 1, 'done', '1st stage', '2024-01-08 14:50:57.000000'),
(11, 44, 2, 0, 1, 0, 'ok', 'Final stage', '2024-01-08 14:51:58.000000'),
(12, 53, 74, 1, 0, 0, '', '', '2024-01-08 10:27:03.000000'),
(13, 0, 74, 1, 0, 0, '', '', '2024-01-08 10:28:48.000000'),
(14, 55, 74, 1, 0, 0, '', '', '2024-01-08 10:31:23.000000'),
(15, 56, 427, 1, 0, 0, '', '', '2024-01-08 10:36:56.000000'),
(16, 57, 427, 1, 0, 0, '', '', '2024-01-08 10:40:56.000000'),
(17, 58, 427, 1, 0, 0, '', '', '2024-01-08 10:44:22.000000'),
(18, 59, 427, 1, 0, 0, '', '', '2024-01-08 10:46:49.000000'),
(19, 60, 427, 1, 0, 0, '', '', '2024-01-08 10:47:50.000000'),
(20, 61, 427, 1, 0, 0, '', '', '2024-01-08 10:51:29.000000'),
(21, 61, 427, 1, 0, 0, '', '', '2024-01-08 10:52:47.000000'),
(22, 56, 427, 0, 1, 1, 'ok', '1st stage', '2024-01-08 15:23:29.000000'),
(23, 56, 2, 0, 3, 1, 'check again', '', '2024-01-08 15:24:10.000000'),
(24, 56, 427, 1, 0, 0, '', '', '2024-01-08 10:54:58.000000'),
(25, 56, 427, 0, 6, 0, 'dsfyhrtgfyh', '', '2024-01-08 15:25:52.000000'),
(26, 61, 427, 0, 4, 0, 'hold', '', '2024-01-08 15:26:16.000000'),
(27, 61, 427, 0, 6, 0, 'dfhbfgc', '', '2024-01-08 15:27:28.000000'),
(28, 53, 427, 0, 1, 1, 'ok', '1st stage', '2024-01-08 15:33:28.000000'),
(29, 53, 2, 0, 1, 0, 'done', 'Final stage', '2024-01-08 15:33:47.000000'),
(30, 35, 427, 0, 3, 0, 'dfhfg', '', '2024-01-08 17:15:18.000000'),
(31, 60, 427, 0, 4, 0, 'sdtgry', '', '2024-01-08 17:16:08.000000'),
(32, 15, 427, 0, 1, 1, 'ok', '1st stage', '2024-01-08 17:38:37.000000'),
(33, 26, 427, 0, 3, 0, 'check\n', '', '2024-01-08 17:45:57.000000'),
(34, 48, 427, 0, 3, 0, 'check', '', '2024-01-08 18:15:45.000000'),
(35, 48, 74, 1, 0, 0, '', '', '2024-01-08 13:48:29.000000'),
(36, 62, 74, 1, 0, 0, '', '', '2024-01-09 08:46:45.000000'),
(37, 63, 74, 1, 0, 0, '', '', '2024-01-09 08:49:04.000000'),
(38, 62, 2, 0, 1, 1, 'ok', '1st stage', '2024-01-09 13:20:05.000000'),
(39, 62, 427, 0, 1, 0, 'ok', 'Final stage', '2024-01-09 13:21:39.000000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_location_history`
--
ALTER TABLE `hr_location_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_location_history`
--
ALTER TABLE `hr_location_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
