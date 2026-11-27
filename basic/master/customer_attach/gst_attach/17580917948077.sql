-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 09, 2025 at 05:23 PM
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
-- Table structure for table `fin_direct_payments`
--

DROP TABLE IF EXISTS `fin_direct_payments`;
CREATE TABLE `fin_direct_payments` (
  `id` int NOT NULL,
  `paymentType` varchar(250) NOT NULL,
  `paymentType_code` tinyint DEFAULT NULL COMMENT '1:Direct PO 2:Direct PO With Ledger 3:Direct JO 4: Direct JO With Ledger 5:Direct Leadger	',
  `createdBy` int NOT NULL,
  `createdDt` datetime DEFAULT CURRENT_TIMESTAMP,
  `reqNo` varchar(250) NOT NULL COMMENT 'Created while Submit',
  `orgId` int NOT NULL,
  `prjId` int NOT NULL,
  `sprjId` int NOT NULL,
  `paymentTpyTo` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL COMMENT 'for which it pay JO / PO',
  `paymentTypTo_no` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL COMMENT 'prj_po_order = po_no,               prj_joborder_req= jon',
  `paymentLdrHdId` int DEFAULT NULL,
  `paymentLedgerTo` varchar(250) DEFAULT NULL COMMENT 'supplier, vendor',
  `paymentLedgerTo_no` int DEFAULT NULL COMMENT 'prj_supplier = id,           prj_vendor = id',
  `reqAmount` decimal(18,2) NOT NULL,
  `attachment` varchar(250) DEFAULT NULL,
  `status` int DEFAULT NULL COMMENT '1:Approved,   0:Raised, 2:Pending,  3:Recheck,  4:Hold , 6:Reject',
  `stageNo` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fin_direct_payments`
--
ALTER TABLE `fin_direct_payments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fin_direct_payments`
--
ALTER TABLE `fin_direct_payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
