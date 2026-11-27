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
-- Table structure for table `hr_bonus`
--

CREATE TABLE `hr_bonus` (
  `id` int(11) NOT NULL,
  `b_date` date DEFAULT NULL,
  `b_type` varchar(20) DEFAULT NULL,
  `b_on` varchar(15) DEFAULT NULL,
  `b_mode` varchar(20) DEFAULT NULL,
  `applicable` varchar(15) DEFAULT NULL,
  `b_per` varchar(7) DEFAULT NULL,
  `based_on` varchar(20) DEFAULT NULL,
  `b_status` int(11) DEFAULT '0' COMMENT '0=Raise, 1=Approved, 2=Pending 3=Recheck, 4=Hold, 6=Reject',
  `pending_with` int(11) DEFAULT NULL,
  `stage_no` int(11) DEFAULT '0',
  `b_status_dt` datetime DEFAULT NULL,
  `status` int(11) DEFAULT '1',
  `created_by` int(11) DEFAULT NULL,
  `remarks` text,
  `created_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hr_bonus`
--

INSERT INTO `hr_bonus` (`id`, `b_date`, `b_type`, `b_on`, `b_mode`, `applicable`, `b_per`, `based_on`, `b_status`, `pending_with`, `stage_no`, `b_status_dt`, `status`, `created_by`, `remarks`, `created_on`) VALUES
(1, '2023-10-06', 'diwali', 'CTC', 'quarterly', '12/2023', '50', 'Attendance', 2, NULL, 2, NULL, 0, 74, 'DDD SSS 555 3333 0000', '2023-09-29 08:51:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_bonus`
--
ALTER TABLE `hr_bonus`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_bonus`
--
ALTER TABLE `hr_bonus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
