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
-- Table structure for table `chq_rqentry`
--

CREATE TABLE `chq_rqentry` (
  `id` int(11) NOT NULL,
  `enteredby` int(11) NOT NULL DEFAULT 0,
  `deparment_id` int(11) NOT NULL DEFAULT 0,
  `deparment_hed` int(11) NOT NULL DEFAULT 0,
  `entrydate` date DEFAULT NULL,
  `propstyp` enum('1','0') NOT NULL DEFAULT '1',
  `prpsnm` int(11) NOT NULL DEFAULT 0,
  `prpsother` varchar(250) DEFAULT NULL,
  `prtynm` varchar(250) NOT NULL DEFAULT '0',
  `prjct` varchar(11) DEFAULT NULL,
  `prtyother` varchar(250) DEFAULT NULL,
  `noofchq` int(11) NOT NULL DEFAULT 0,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `organisation` int(11) NOT NULL DEFAULT 0,
  `chqtyp` varchar(250) DEFAULT NULL,
  `descrip` varchar(250) DEFAULT NULL,
  `dprtmnt` int(11) NOT NULL DEFAULT 0,
  `chquniqnm` varchar(250) DEFAULT NULL,
  `aprvl_status` enum('0','1','2','3','4','6') NOT NULL DEFAULT '0',
  `aprvrnm` int(11) NOT NULL DEFAULT 0,
  `holdstatus` enum('0','1') NOT NULL DEFAULT '0',
  `created_by` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `atach_img` varchar(250) DEFAULT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1',
  `stage_no` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chq_rqentry`
--

INSERT INTO `chq_rqentry` (`id`, `enteredby`, `deparment_id`, `deparment_hed`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `prtyother`, `noofchq`, `amount`, `organisation`, `chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `aprvl_status`, `aprvrnm`, `holdstatus`, `created_by`, `created_on`, `atach_img`, `status`, `stage_no`) VALUES
(1, 74, 0, 0, '2022-07-11', '1', 1, '', '704', '0', '', 1, 119003.00, 4, 'PDC Cheque', 'demo', 10, 'CHQREQ-1', '3', 0, '0', 74, '2022-07-11 11:44:59', NULL, '1', 0),
(2, 52, 0, 0, '2022-07-11', '1', 1, '', '124', '0', '', 1, 10384.00, 2, 'Current Cheque', 'demo', 10, 'CHQREQ-2', '4', 0, '0', 52, '2022-07-11 11:47:59', NULL, '1', 0),
(3, 52, 0, 0, '2022-07-11', '1', 1, '', '708', '0', '', 3, 653625.00, 2, 'PDC Cheque', 'demo', 18, 'CHQREQ-3', '4', 0, '0', 52, '2022-07-11 11:49:15', NULL, '1', 0),
(4, 52, 0, 0, '2022-07-11', '1', 1, '', '704', '0', '', 1, 200000.00, 4, 'PDC Cheque', 'demo', 10, 'CHQREQ-4', '3', 0, '0', 52, '2022-07-11 11:49:54', NULL, '1', 0),
(5, 52, 0, 0, '2022-07-11', '0', 2, 'Solar Power Plant Insurance', '0', '0', 'United India Insurance Ltd', 1, 150000.00, 4, 'PDC Cheque', 'demo', 19, 'CHQREQ-5', '3', 0, '0', 52, '2022-07-11 11:50:46', NULL, '1', 0),
(6, 278, 0, 0, '2022-07-11', '1', 1, '', '682', '0', '', 1, 105000.00, 2, 'PDC Cheque', 'ok', 10, 'CHQREQ-6', '3', 0, '0', 278, '2022-07-11 12:53:16', NULL, '1', 0),
(7, 74, 0, 0, '2022-07-12', '1', 1, '', '704', '0', '', 1, 1000.00, 2, 'Security Deposit', 'test', 1, 'CHQREQ-7', '3', 0, '0', 74, '2022-07-12 17:17:53', NULL, '1', 0),
(8, 52, 0, 0, '2022-07-15', '1', 1, '', '704', '0', '', 1, 116997.00, 4, 'Current Cheque', 'demo', 10, 'CHQREQ-8', '3', 0, '0', 52, '2022-07-15 13:17:10', NULL, '1', 0),
(9, 20, 0, 0, '2022-07-15', '0', 4, 'Account Opening of Suryam', '0', '0', 'IndusInd Bank Ltd', 1, 50000.00, 2, 'Current Cheque', 'demo', 2, 'CHQREQ-9', '0', 0, '0', 20, '2022-07-15 13:19:46', NULL, '1', 0),
(10, 20, 0, 0, '2022-07-15', '0', 8, 'Vendor Work Payment', '0', '0', 'Surya Infra', 2, 500000.00, 4, 'Current Cheque', 'demo', 6, 'CHQREQ-10', '0', 0, '0', 20, '2022-07-15 13:20:49', NULL, '1', 0),
(11, 20, 0, 0, '2022-07-15', '0', 2, 'Solar Plant Insurance', '0', '0', 'New India Insurance Co Ltd', 1, 150000.00, 2, 'Current Cheque', 'demo', 19, 'CHQREQ-11', '0', 0, '0', 20, '2022-07-15 13:22:11', NULL, '1', 0),
(12, 20, 0, 0, '2022-07-15', '0', 10, 'Loan to employee', '0', '0', 'Pramod Mallick', 1, 40000.00, 4, 'Current Cheque', 'demo', 5, 'CHQREQ-12', '0', 0, '0', 20, '2022-07-15 13:23:35', NULL, '1', 0),
(13, 13, 2, 13, '2022-07-20', '1', 1, '', '696', '0', '', 5, 50000.00, 1, 'Current Cheque', 'test purpose', 6, 'CHQREQ-13', '3', 0, '0', 13, '2022-07-20 16:18:05', NULL, '1', 0),
(14, 20, 2, 13, '2022-07-20', '1', 1, '', '704', '0', '', 3, 56000.00, 2, 'PDC Cheque', 'demo', 6, 'CHQREQ-14', '3', 0, '0', 20, '2022-07-20 16:20:20', NULL, '1', 0),
(15, 74, 1, 2, '2022-07-20', '1', 1, '', '782', '0', '', 3, 10000.00, 2, 'PDC Cheque', 'demo ', 4, 'CHQREQ-15', '0', 0, '0', 74, '2022-07-20 16:23:59', NULL, '1', 0),
(16, 13, 2, 13, '2022-07-25', '1', 1, '', '704', '0', '', 5, 30000.00, 2, 'Current Cheque', 'test', 3, 'CHQREQ-16', '3', 0, '0', 13, '2022-07-25 17:31:43', NULL, '1', 0),
(17, 484, 1, 2, '2022-08-02', '1', 1, '', '704', '0', '', 2, 10000.00, 1, 'Security Deposit', 'test', 1, 'CHQREQ-17', '3', 0, '0', 484, '2022-08-02 12:28:33', NULL, '1', 0),
(18, 74, 1, 2, '2022-08-29', '1', 1, '', '704', '0', '', 1, 55205.00, 4, 'PDC Cheque', 'demo', 10, 'CHQREQ-18', '0', 0, '0', 74, '2022-08-29 13:18:42', NULL, '1', 0),
(19, 43, 2, 13, '2022-09-03', '1', 1, '', '284', '0', '', 1, 147915.36, 4, 'PDC Cheque', 'demo', 10, 'CHQREQ-19', '3', 0, '0', 43, '2022-09-03 16:06:23', NULL, '1', 0),
(20, 584, 2, 584, '2022-09-28', '0', 4, 'Bank account opening', '0', '0', 'Axis Bank Ltd', 1, 10000.00, 0, 'Current Cheque', 'demo request', 2, 'CHQREQ-20', '4', 0, '0', 584, '2022-09-28 14:37:47', NULL, '1', 0),
(21, 74, 1, 2, '2022-10-01', '1', 1, '', '235', '0', '', 1, 10425.00, 4, 'Current Cheque', 'demo', 5, 'CHQREQ-21', '0', 0, '0', 74, '2022-10-01 15:22:51', NULL, '1', 0),
(22, 20, 2, 584, '2022-10-01', '0', 2, 'Plant Insurance', '0', '0', 'United India Insurance', 1, 50000.00, 4, 'Current Cheque', '50000', 2, 'CHQREQ-22', '3', 0, '0', 20, '2022-10-01 15:25:29', NULL, '1', 0),
(23, 278, 10, 82, '2022-10-03', '1', 1, '', '447', '0', '', 2, 1000000.00, 4, 'Current Cheque', 'demo', 10, 'CHQREQ-23', '3', 0, '0', 278, '2022-10-03 10:28:36', NULL, '1', 0),
(24, 74, 1, 2, '2022-10-11', '1', 1, '', '704', '0', '', 2, 15000.00, 4, 'PDC Cheque', 'test', 1, 'CHQREQ-24', '3', 0, '0', 74, '2022-10-11 17:29:05', NULL, '1', 0),
(25, 74, 1, 2, '2022-10-11', '1', 1, '', '704', '0', '', 2, 15000.00, 4, 'PDC Cheque', 'test', 1, 'CHQREQ-25', '0', 0, '0', 74, '2022-10-11 17:30:22', NULL, '1', 0),
(26, 278, 10, 82, '2022-10-13', '1', 1, '', '704', '0', '', 1, 110000.00, 4, 'Current Cheque', 'demo', 10, 'CHQREQ-26', '3', 0, '0', 278, '2022-10-13 15:11:24', NULL, '1', 0),
(27, 18, 2, 584, '2022-10-13', '0', 3, 'demo', '0', '0', 'demo', 1, 50000.00, 4, 'Current Cheque', 'demo', 2, 'CHQREQ-27', '4', 0, '0', 18, '2022-10-13 15:16:36', NULL, '1', 0),
(28, 20, 2, 584, '2022-10-25', '1', 1, '', '284', '0', '', 1, 70000.00, 4, 'Security Deposit', 'TTYBV7894141', 2, 'CHQREQ-28', '3', 0, '0', 20, '2022-10-25 12:12:18', NULL, '1', 0),
(29, 20, 2, 584, '2022-10-25', '0', 2, 'kumun', '0', '0', 'bnkj', 1, 5000.00, 4, 'Security Deposit', 'iymun', 2, 'CHQREQ-29', '4', 0, '0', 20, '2022-10-25 14:35:20', NULL, '1', 0),
(30, 74, 1, 2, '2022-10-25', '1', 1, '', '704', '0', '', 10, 100000.00, 4, 'Security Deposit', 'test', 1, 'CHQREQ-30', '0', 0, '0', 74, '2022-10-25 15:34:34', NULL, '1', 0),
(31, 18, 2, 584, '2022-10-25', '1', 1, '', '704', '0', '', 10, 15000.00, 2, 'Security Deposit', 'test', 2, 'CHQREQ-31', '1', 0, '1', 18, '2022-10-25 15:41:24', NULL, '1', 0),
(32, 20, 2, 584, '2022-10-25', '1', 1, '', '284', '0', '', 2, 17000.00, 2, 'Security Deposit', 'vgcgh', 2, 'CHQREQ-32', '4', 0, '0', 20, '2022-10-25 16:29:13', NULL, '1', 0),
(33, 20, 2, 584, '2022-10-25', '1', 1, '', '284', '0', '', 2, 100000.00, 4, 'Current Cheque', 'gv hf', 2, 'CHQREQ-33', '0', 0, '0', 20, '2022-10-25 16:33:25', NULL, '1', 0),
(34, 20, 2, 584, '2022-10-27', '1', 1, '', '787', '0', '', 1, 371280.00, 4, 'PDC Cheque', 'PDC CHEQUE ISSUED', 10, 'CHQREQ-34', '0', 0, '0', 20, '2022-10-27 19:13:42', NULL, '1', 0),
(35, 20, 2, 584, '2022-10-31', '1', 1, '', '284', '0', '', 1, 161424.00, 4, 'PDC Cheque', 'RWQUEST FOR PDC CHQ ', 10, 'CHQREQ-35', '0', 0, '0', 20, '2022-10-31 11:03:12', NULL, '1', 0),
(36, 20, 2, 584, '2022-10-31', '1', 1, '', '704', '0', '', 1, 100000.00, 4, 'PDC Cheque', 'chq request for testing', 0, 'CHQREQ-36', '4', 0, '0', 20, '2022-10-31 11:17:40', NULL, '1', 0),
(37, 20, 2, 584, '2022-11-01', '1', 1, '', '284', '0', '', 1, 185260.00, 4, 'PDC Cheque', 'PDC CHEQUE ', 10, 'CHQREQ-37', '4', 0, '0', 20, '2022-11-01 18:32:47', NULL, '1', 0),
(38, 20, 2, 584, '2022-11-01', '1', 1, '', '447', '0', '', 1, 338071.00, 4, 'PDC Cheque', 'Please approve the Cheque of Rs-3,38,072/- to CHAIKA POLYMERS PVT. LTD. on 30 Days Credit from 02/02/2022 for supply of casing pipes & fittings items  having  Purchase Order No. C/234 (Surya International Enterprise Private Limited).\r\nCC- Katihar CMC', 10, 'CHQREQ-38', '4', 0, '0', 20, '2022-11-01 18:35:44', NULL, '1', 0),
(39, 20, 2, 584, '2022-11-01', '1', 1, '', '787', '0', '', 1, 428400.00, 4, 'PDC Cheque', 'Please approve the Cheque of Rs. 4,28,400/-/- to  MECWIN TECHNOLOGIES INDIA PVT. LTD on 30 Days Credit from 09/08/2022 for supply of 1HP DC V4 Submersible Pump to RWSS Athgarh & Angul having  Purchase Order No. C/721, C/722 (SURYA INTERNATIONAL ENTER', 10, 'CHQREQ-39', '1', 0, '1', 20, '2022-11-01 19:17:21', NULL, '1', 0),
(40, 20, 2, 584, '2022-11-01', '1', 1, '', '787', '0', '', 1, 244160.00, 4, 'PDC Cheque', 'Sir Please approve the Cheque of Rs. 244160/- to Mecwin Technologies India Pvt Ltd on 30 Days Credit from 20/09/2022 for supply of 1HP Dc Submersible Pump Set to RWSS Gajapati having Purchase Order No. C/829 (SURYA INTERNATIONAL ENTERPRISE PVT LTD)', 10, 'CHQREQ-40', '2', 0, '0', 20, '2022-11-01 19:19:23', NULL, '1', 0),
(41, 20, 2, 584, '2022-11-01', '1', 1, '', '760', '0', '', 1, 480260.00, 4, 'PDC Cheque', 'Please approve the Cheque of Rs.4,80,260/-to RCRS INNOVATIONS PVT LTD on 30 Days PDC from 27-08-2022 for supply of Battery & Cell having PO NO.B/2776  .Cc-EESL Tripura CMC\r\n(SURYAM INTERNATIONAL PRIVATE LIMITED)', 10, 'CHQREQ-41', '3', 0, '0', 20, '2022-11-01 19:22:45', NULL, '1', 0),
(42, 74, 1, 2, '2022-11-02', '1', 1, '', '704', '0', '', 1, 100000.00, 4, 'Security Deposit', 'testing', 1, 'CHQREQ-42', '2', 0, '0', 74, '2022-11-02 11:25:54', NULL, '1', 0),
(43, 74, 1, 2, '2022-11-03', '1', 1, '', '704', '0', '', 2, 100000.00, 4, 'Security Deposit', 'test', 1, 'CHQREQ-43', '2', 0, '0', 74, '2022-11-03 19:09:39', NULL, '1', 0),
(44, 74, 1, 2, '2022-12-29', '0', 3, 'Test', '0', '0', 'Testing Dept', 2, 5000.00, 4, 'Current Cheque', 'Testing of cheque', 2, 'CHQREQ-44', '4', 0, '0', 74, '2022-12-29 13:06:08', NULL, '1', 0),
(45, 74, 1, 2, '2022-12-29', '1', 1, '', '808', '0', '', 5, 40000.00, 4, 'Current Cheque', 'test', 6, 'CHQREQ-45', '0', 0, '1', 74, '2022-12-29 13:07:48', NULL, '1', 0),
(46, 20, 2, 584, '2023-01-18', '1', 1, '', '271', '0', '', 5, 17000.00, 2, 'Security Deposit', 'testing', 2, 'CHQREQ-46', '0', 0, '0', 20, '2023-01-18 11:16:33', NULL, '1', 0),
(47, 74, 1, 2, '2023-05-06', '1', 1, '', '871', '0', '', 4, 53899.97, 4, 'Security Deposit', 'hgfh', 1, 'CHQREQ-47', '0', 0, '0', 74, '2023-05-06 13:04:06', NULL, '1', 0),
(48, 90, 6, 16, '2023-06-01', '0', 9, 'for material despatch', '0', '0', 'lokesh roadways', 56, 2058.00, 4, 'PDC Cheque', 'gdvbehnmmm', 15, 'CHQREQ-48', '0', 0, '0', 90, '2023-06-01 14:44:51', NULL, '1', 0),
(49, 74, 1, 2, '2023-07-11', '0', 2, 'Purpose ', '0', '10', 'test Party Name', 1, 1234.00, 1, 'Security Deposit', 'test', 1, 'CHQREQ-49', '1', 0, '0', 74, '2023-07-11 17:03:45', NULL, '1', 0),
(50, 74, 1, 2, '2023-07-12', '1', 1, '', '871', '0', '', 1, 1000.00, 4, 'Current Cheque', 'test', 1, 'CHQREQ-50', '1', 0, '0', 74, '2023-07-12 14:24:53', NULL, '1', 0),
(51, 74, 1, 2, '2024-08-17', '0', 3, 'nmbnbv', '', '2', 'fcgfdh', 6, 4000.00, 2, 'Current Cheque', 'vnvbn', 2, 'CHQREQ-51', '0', 0, '0', 74, '2024-08-17 18:08:29', 'Screenshot 2024-07-15 165132-1723898309.png', '1', 0),
(52, 74, 1, 2, '2024-09-20', '1', 1, '', '2', '', '', 254, 25.00, 4, 'Security Deposit', 'ghghfg', 2, 'CHQREQ-52', '0', 0, '0', 74, '2024-09-20 17:03:28', '86-1726832008.jpg', '1', 0),
(53, 74, 1, 2, '2024-09-24', '1', 1, '', '1065', '', '', 2, 500.00, 2, 'Security Deposit', 'sde', 3, 'CHQREQ-53', '2', 0, '0', 74, '2024-09-24 17:03:24', '68-1727177604.png', '1', 0),
(54, 278, 10, 82, '2024-09-26', '1', 1, '', '355', '', '', 1, 50000.00, 4, 'PDC Cheque', 'Sir please approve the Cheque of amount Rs.53277/- to Anil Industries account for supplying J Bolts.\r\n\r\ncc-RWSS DEOGARH', 10, 'CHQREQ-54', '2', 0, '0', 278, '2024-09-26 17:08:10', 'Po_No-C_3640-1727350690.pdf', '1', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chq_rqentry`
--
ALTER TABLE `chq_rqentry`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chq_rqentry`
--
ALTER TABLE `chq_rqentry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
