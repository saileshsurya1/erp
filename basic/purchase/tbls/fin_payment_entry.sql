-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 01, 2024 at 07:33 AM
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
-- Table structure for table `fin_payment_entry`
--

CREATE TABLE `fin_payment_entry` (
  `id` int(11) NOT NULL,
  `pmt_no` varchar(255) DEFAULT NULL,
  `bnkimprt_id` int(11) DEFAULT NULL,
  `statement_id` int(11) DEFAULT NULL,
  `bankacc_id` int(10) DEFAULT NULL,
  `preqnum` varchar(100) DEFAULT NULL,
  `trnsc_type` varchar(100) DEFAULT NULL,
  `orgnsn_name` int(10) DEFAULT NULL,
  `trnscto` varchar(100) DEFAULT NULL,
  `payee_nm` varchar(200) DEFAULT NULL,
  `pay_assgn_stat` enum('0','1') DEFAULT NULL,
  `pay_approval_stat` enum('0','1','2','3') DEFAULT NULL,
  `frst_apprv` int(11) DEFAULT NULL,
  `sec_apprv` int(11) DEFAULT NULL,
  `frst_apprv_date` datetime DEFAULT current_timestamp(),
  `sec_apprv_date` datetime DEFAULT current_timestamp(),
  `status` enum('0','1') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `fin_payment_entry`
--

INSERT INTO `fin_payment_entry` (`id`, `pmt_no`, `bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `frst_apprv`, `sec_apprv`, `frst_apprv_date`, `sec_apprv_date`, `status`) VALUES
(2, NULL, 448, 2, 45, 'V/PR2', 'Debit', 2, 'Supplier', 'SURYA INTERNATIONAL ENTERPRISE PVT LTD', '1', '0', NULL, NULL, '2024-02-17 05:33:19', '2024-02-17 05:33:19', '1'),
(3, NULL, 482, 19, 50, '', 'Credit', 4, 'Supplier', 'Sushanta ku Mohapatra', '1', '2', NULL, NULL, '2024-02-20 04:01:35', '2024-02-20 04:01:35', '1'),
(4, NULL, 483, 19, 50, '', 'Debit', 4, 'Supplier', 'Omprakash Das', '1', '0', NULL, NULL, '2024-02-20 04:02:06', '2024-02-20 04:02:06', '1'),
(5, NULL, 477, 16, 50, '', 'Credit', 4, 'Vendor', 'Banita Kumari Swain', '1', '0', NULL, NULL, '2024-02-20 06:18:56', '2024-02-20 06:18:56', '1'),
(6, NULL, 486, 22, 45, 'E/PR206', 'Debit', 2, 'Expense', 'Manas Ranjan Jena', '1', '0', NULL, NULL, '2024-02-23 08:24:07', '2024-02-23 08:24:07', '1'),
(7, NULL, 487, 22, 45, 'E/PR205', 'Debit', 2, 'Expense', 'Bijay Behera', '1', '0', NULL, NULL, '2024-02-23 08:24:07', '2024-02-23 08:24:07', '1'),
(8, NULL, 488, 22, 45, 'E/PR204', 'Debit', 2, 'Expense', 'Sanjay Paswan', '1', '0', NULL, NULL, '2024-02-23 08:24:07', '2024-02-23 08:24:07', '1'),
(9, NULL, 489, 22, 45, 'E/PR178', 'Debit', 2, 'Expense', 'Vishal Kumar Gaurav', '1', '0', NULL, NULL, '2024-02-23 08:24:07', '2024-02-23 08:24:07', '1'),
(10, NULL, 490, 22, 45, 'E/PR176', 'Debit', 2, 'Expense', 'Subham Kumar', '1', '0', NULL, NULL, '2024-02-23 08:24:07', '2024-02-23 08:24:07', '1'),
(11, NULL, 493, 23, 45, '0', 'Debit', 2, 'Expense', 'Sanjay Paswan', '1', '0', NULL, NULL, '2024-02-23 08:43:34', '2024-02-23 08:43:34', '1'),
(12, NULL, 494, 23, 45, '0', 'Debit', 2, 'Expense', 'Vishal Kumar Gaurav', '1', '0', NULL, NULL, '2024-02-24 04:26:03', '2024-02-24 04:26:03', '1'),
(15, NULL, 495, 23, 45, '0', 'Debit', 2, 'LC', 'Subham Kumar', '1', '2', NULL, NULL, '2024-02-24 05:23:26', '2024-02-24 05:23:26', '1'),
(16, NULL, 515, 19, 50, '', 'Debit', 4, 'Supplier', 'Omprakash Das', '1', '0', NULL, NULL, '2024-02-20 04:02:06', '2024-02-20 04:02:06', '1'),
(19, NULL, 52526, 518, 22, 'OP/PR171', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:18:41', '2024-09-28 11:18:41', '1'),
(20, NULL, 52526, 518, 22, 'OP/PR171', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:26:43', '2024-09-28 11:26:43', '1'),
(21, NULL, 52526, 518, 22, 'OP/PR171', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:42:42', '2024-09-28 11:42:42', '1'),
(22, NULL, 52527, 518, 22, 'OP/PR174', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:42:42', '2024-09-28 11:42:42', '1'),
(23, NULL, 52526, 518, 22, 'OP/PR171', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:46:12', '2024-09-28 11:46:12', '1'),
(24, NULL, 52526, 518, 22, 'OP/PR171', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:53:02', '2024-09-28 11:53:02', '1'),
(25, NULL, 52527, 518, 22, 'OP/PR174', 'Debit', 2, 'Operator', 'INVOICEMART', '1', '0', NULL, NULL, '2024-09-28 11:53:02', '2024-09-28 11:53:02', '1'),
(26, NULL, 52568, 519, 45, 'CHQREQ-54', 'Credit', 2, 'Cheque Processing', 'THE INSPECTOR GENERAL OF PRISONS KENDRIYA', '1', '0', NULL, NULL, '2024-09-28 12:23:27', '2024-09-28 12:23:27', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fin_payment_entry`
--
ALTER TABLE `fin_payment_entry`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fin_payment_entry_bnkimprt_id_statement_id_pay_approval_stat` (`bnkimprt_id`,`statement_id`,`pay_approval_stat`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fin_payment_entry`
--
ALTER TABLE `fin_payment_entry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
