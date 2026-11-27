-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2026 at 03:24 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.0.31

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
-- Table structure for table `fin_beneficiary_virtual_prefixdtls_hstry`
--

CREATE TABLE `fin_beneficiary_virtual_prefixdtls_hstry` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `msg` text NOT NULL,
  `ip_address` varchar(55) DEFAULT NULL,
  `updated_by` int(11) NOT NULL,
  `updated_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fin_beneficiary_virtual_prefixdtls_hstry`
--
ALTER TABLE `fin_beneficiary_virtual_prefixdtls_hstry`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fin_beneficiary_virtual_prefixdtls_hstry`
--
ALTER TABLE `fin_beneficiary_virtual_prefixdtls_hstry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fin_beneficiary_virtual_prefixdtls_hstry`
--
ALTER TABLE `fin_beneficiary_virtual_prefixdtls_hstry`
  ADD CONSTRAINT `fin_beneficiary_virtual_prefixdtls_hstry_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `fin_beneficiary_virtual_prefixdtls` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
