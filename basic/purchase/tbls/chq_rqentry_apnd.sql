-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 01, 2024 at 05:26 AM
-- Server version: 10.6.19-MariaDB
-- PHP Version: 8.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `devtesterpco_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `chq_rqentry_apnd`
--

CREATE TABLE `chq_rqentry_apnd` (
  `id` int(11) NOT NULL,
  `chq_rqentryid` int(11) NOT NULL DEFAULT 0,
  `pono` varchar(250) DEFAULT NULL,
  `project` varchar(250) DEFAULT NULL,
  `totl_po_amnt` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `prj_po_order_pounid` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chq_rqentry_apnd`
--

INSERT INTO `chq_rqentry_apnd` (`id`, `chq_rqentryid`, `pono`, `project`, `totl_po_amnt`, `total`, `prj_po_order_pounid`) VALUES
(1, 1, 'C/3', '87', 0.00, 0.00, ''),
(2, 2, 'C/289', '121', 0.00, 0.00, ''),
(3, 3, 'C/363', '131', 0.00, 0.00, ''),
(5, 4, 'C/27', '87', 0.00, 0.00, ''),
(6, 6, 'B/2454', '77', 0.00, 0.00, ''),
(7, 7, 'C/27', '87', 0.00, 0.00, ''),
(8, 8, 'C/192', '87', 0.00, 0.00, ''),
(9, 13, 'B/2583', '84', 0.00, 0.00, ''),
(10, 14, 'C/192', '87', 0.00, 0.00, ''),
(23, 16, 'C/3', '87', 117003.00, 0.00, ''),
(24, 16, 'C/27', '87', 189906.00, 0.00, ''),
(25, 17, 'C/3', '87', 117003.00, 0.00, ''),
(27, 19, 'C/272', '125', 147915.00, 0.00, ''),
(29, 23, 'C/183', '87', 3010770.00, 0.00, ''),
(30, 24, 'C/27', '87', 228000.00, 0.00, ''),
(32, 26, 'C/3', '87', 110000.00, 0.00, ''),
(35, 28, 'C/6', '87', 172233.00, 0.00, ''),
(37, 31, 'C/417', '136', 15930.00, 0.00, ''),
(38, 32, 'C/392', '123', 22656.00, 0.00, ''),
(39, 33, 'C/754', '125', 310496.00, 0.00, ''),
(40, 34, 'C/490', '125', 915600.00, 0.00, ''),
(41, 35, 'C/313', '87', 107616.00, 0.00, ''),
(42, 35, 'C/314', '87', 53808.00, 0.00, ''),
(43, 36, 'C/192', '87', 116997.00, 0.00, ''),
(44, 37, 'C/208', '87', 168150.00, 0.00, ''),
(45, 37, 'C/210', '87', 8555.00, 0.00, ''),
(46, 37, 'C/211', '87', 8555.00, 0.00, ''),
(47, 38, 'C/234', '44', 338072.00, 0.00, ''),
(48, 39, 'C/721', '129', 257040.00, 0.00, ''),
(49, 39, 'C/722', '126', 171360.00, 0.00, ''),
(50, 40, 'C/489', '121', 244160.00, 0.00, ''),
(51, 41, 'B/2776', '69', 480260.00, 0.00, ''),
(52, 42, 'C/3', '87', 107003.00, 0.00, ''),
(53, 43, 'C/3', '87', 107003.00, 0.00, ''),
(56, 46, 'C/107', '71', 187400.00, 0.00, ''),
(61, 50, 'C/760', '130', 115500.00, 0.00, '20220816022526'),
(62, 53, 'C/1130', '148', 43660.00, 3000.00, '20221228104352'),
(63, 54, 'C/1130', '148', 43660.00, 1000.00, '20221228104352'),
(64, 52, 'C/2532', '230', 50.00, 25.00, '20240920041933'),
(65, 53, 'B/2784', '230', 6899.20, 500.00, '20240923063308'),
(66, 54, 'C/2528', '125', 53277.00, 50000.00, '20240708022755');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chq_rqentry_apnd`
--
ALTER TABLE `chq_rqentry_apnd`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chq_rqentry_apnd`
--
ALTER TABLE `chq_rqentry_apnd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
