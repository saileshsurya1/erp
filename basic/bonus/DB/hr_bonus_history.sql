-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2023 at 09:15 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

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
-- Table structure for table `hr_bonus_history`
--

CREATE TABLE `hr_bonus_history` (
  `id` int(11) NOT NULL,
  `bns_id` int(11) NOT NULL,
  `bh_date` date DEFAULT NULL,
  `bh_type` varchar(20) DEFAULT NULL,
  `bh_on` varchar(15) DEFAULT NULL,
  `bh_mode` varchar(20) DEFAULT NULL,
  `bh_applicable` varchar(12) DEFAULT NULL,
  `bh_per` varchar(7) DEFAULT NULL,
  `bh_based_on` varchar(20) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `action_by` int(11) DEFAULT NULL,
  `action_on` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `stage_no` int(11) DEFAULT NULL,
  `bh_hold_day` int(11) DEFAULT NULL,
  `bh_hold_end_day` date DEFAULT NULL,
  `act_status` int(11) DEFAULT NULL,
  `reason` text,
  `remarks` text,
  `ip_addr` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hr_bonus_history`
--

INSERT INTO `hr_bonus_history` (`id`, `bns_id`, `bh_date`, `bh_type`, `bh_on`, `bh_mode`, `bh_applicable`, `bh_per`, `bh_based_on`, `created_by`, `action_by`, `action_on`, `stage_no`, `bh_hold_day`, `bh_hold_end_day`, `act_status`, `reason`, `remarks`, `ip_addr`) VALUES
(1, 1, NULL, 'diwali', 'CTC', 'quarterly', '12/2023', '50', 'Attendance', 74, 74, '2023-10-06 05:24:49', 1, NULL, NULL, 2, 'zcsdsadasdasd', '1st Stage Approved', '::1'),
(2, 1, NULL, 'diwali', 'CTC', 'quarterly', '12/2023', '50', 'Attendance', 74, 74, '2023-10-06 05:35:33', 0, NULL, NULL, 3, 'asdasdasd', 'Recheck', '::1'),
(3, 1, NULL, 'diwali', 'CTC', 'quarterly', '12/2023', '50', 'Attendance', 74, 88, '2023-10-06 06:18:25', 1, NULL, NULL, 2, '1st Approved my site \"Ajaya Sahani\".', '1st Stage Approved', '::1'),
(4, 1, NULL, 'diwali', 'CTC', 'quarterly', '12/2023', '50', 'Attendance', 74, 399, '2023-10-06 06:43:36', 2, NULL, NULL, 2, '2nd Approved from my site (Ajajya Kumar).', '2nd Stage Approved', '::1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_bonus_history`
--
ALTER TABLE `hr_bonus_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_bonus_history`
--
ALTER TABLE `hr_bonus_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
