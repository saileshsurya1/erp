-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2024 at 11:27 AM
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
-- Database: `surya`
--

-- --------------------------------------------------------

--
-- Table structure for table `po_all_amount`
--

CREATE TABLE `po_all_amount` (
  `id` int(11) NOT NULL,
  `po_no` varchar(200) DEFAULT NULL,
  `total_sum_all` varchar(50) NOT NULL,
  `lc_amnt` decimal(15,2) NOT NULL,
  `lc_days` varchar(50) DEFAULT NULL,
  `chque_amnt` decimal(15,2) NOT NULL,
  `chque_days` varchar(50) DEFAULT NULL,
  `crdt_amnt` decimal(15,2) NOT NULL,
  `crdt_days` varchar(50) DEFAULT NULL,
  `advnc_amt` decimal(15,2) NOT NULL,
  `intrm_amt` decimal(15,2) NOT NULL,
  `final_amt` decimal(15,2) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by` int(50) DEFAULT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `po_all_amount`
--
ALTER TABLE `po_all_amount`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `po_all_amount`
--
ALTER TABLE `po_all_amount`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
