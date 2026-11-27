-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 09, 2025 at 05:24 PM
-- Server version: 8.0.43
-- PHP Version: 8.1.33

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
-- Table structure for table `fin_direct_payments_his`
--

DROP TABLE IF EXISTS `fin_direct_payments_his`;
CREATE TABLE `fin_direct_payments_his` (
  `id` int NOT NULL,
  `directPayid` int NOT NULL,
  `createdBy` int DEFAULT NULL,
  `createdDt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int DEFAULT NULL,
  `stageNo` int DEFAULT NULL,
  `message` varchar(250) DEFAULT NULL,
  `dynamicRemark` varchar(250) DEFAULT NULL,
  `ip_address` varchar(250) DEFAULT NULL,
  `hold_days` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fin_direct_payments_his`
--
ALTER TABLE `fin_direct_payments_his`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fin_direct_payments_his`
--
ALTER TABLE `fin_direct_payments_his`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
