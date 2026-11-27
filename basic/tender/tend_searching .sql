-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2020 at 10:14 AM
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
-- Database: `erpsurya`
--

-- --------------------------------------------------------

--
-- Table structure for table `tend_searching`
--

CREATE TABLE `tend_searching` (
  `id` int(11) NOT NULL,
  `unique_code` varchar(50) NOT NULL,
  `tndrname` text NOT NULL,
  `tndrcode` varchar(10) NOT NULL,
  `tndrnum` varchar(50) NOT NULL,
  `tndrid` varchar(200) NOT NULL,
  `onsubdt` datetime NOT NULL,
  `offsubdt` datetime NOT NULL,
  `searchdt` date NOT NULL,
  `searchby` int(10) NOT NULL,
  `segment` varchar(50) NOT NULL,
  `srcweb` varchar(200) NOT NULL,
  `eprcrweb` varchar(200) NOT NULL,
  `departweb` varchar(200) NOT NULL,
  `tndrtype` varchar(50) NOT NULL,
  `cntry` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `dprtmnt` int(10) NOT NULL,
  `address` text NOT NULL,
  `conprsn` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `conemail` varchar(100) NOT NULL,
  `pubdt` date NOT NULL,
  `bidmeetdt` datetime NOT NULL,
  `tndrsubmode` varchar(50) NOT NULL,
  `currency` varchar(50) NOT NULL,
  `inrecost` double(20,2) NOT NULL COMMENT 'in rupees',
  `estquan` int(10) NOT NULL,
  `secdpst` double(20,2) NOT NULL COMMENT 'in rupees',
  `tdoccost` double(20,2) NOT NULL COMMENT 'in rupees',
  `tprocfee` double(20,2) NOT NULL COMMENT 'in rupees',
  `emdshp` varchar(50) NOT NULL,
  `cstshpdoc` varchar(50) NOT NULL,
  `procshpfee` varchar(50) NOT NULL,
  `jvconsor` varchar(30) NOT NULL,
  `meetpqc` varchar(50) NOT NULL,
  `testrpt` varchar(70) NOT NULL,
  `innmof` varchar(200) NOT NULL,
  `tchbidodt` date NOT NULL,
  `finbidodt` date NOT NULL,
  `genelig` text NOT NULL,
  `techelig` text NOT NULL,
  `finelig` text NOT NULL,
  `geneligjv` text NOT NULL,
  `techeligjv` text NOT NULL,
  `fineligjv` text NOT NULL,
  `comperiod` varchar(100) NOT NULL,
  `othrcnd` text NOT NULL,
  `bidval` int(10) NOT NULL,
  `omperiod` int(10) NOT NULL,
  `penaltycls` varchar(200) NOT NULL,
  `omterms` varchar(200) NOT NULL,
  `tdocavl` varchar(20) NOT NULL,
  `bideng` int(10) NOT NULL,
  `costeng` int(10) NOT NULL,
  `testeng` int(10) NOT NULL,
  `is_bid_done` enum('0','1') NOT NULL,
  `approval_stage` enum('1','2','3','0') NOT NULL,
  `final_approval` enum('0','1') NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by` int(10) NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tend_searching`
--

INSERT INTO `tend_searching` (`id`, `unique_code`, `tndrname`, `tndrcode`, `tndrnum`, `tndrid`, `onsubdt`, `offsubdt`, `searchdt`, `searchby`, `segment`, `srcweb`, `eprcrweb`, `departweb`, `tndrtype`, `cntry`, `state`, `dprtmnt`, `address`, `conprsn`, `contact`, `conemail`, `pubdt`, `bidmeetdt`, `tndrsubmode`, `currency`, `inrecost`, `estquan`, `secdpst`, `tdoccost`, `tprocfee`, `emdshp`, `cstshpdoc`, `procshpfee`, `jvconsor`, `meetpqc`, `testrpt`, `innmof`, `tchbidodt`, `finbidodt`, `genelig`, `techelig`, `finelig`, `geneligjv`, `techeligjv`, `fineligjv`, `comperiod`, `othrcnd`, `bidval`, `omperiod`, `penaltycls`, `omterms`, `tdocavl`, `bideng`, `costeng`, `testeng`, `is_bid_done`, `approval_stage`, `final_approval`, `created_on`, `created_by`, `status`) VALUES
(2, 'T822END653ER', 'Meter Tender', '0001', 'TD89', 'TND56', '2020-10-19 00:01:00', '2020-10-19 23:59:00', '2020-10-16', 329, 'Meter', 'tertgred', 'hfdhfg', 'fghfg', 'Lowest One', 'India', '2', 3, 'Akshay Urja Bhawan, Plot No- 1, Sector 17, Panchkula, Haryana', 'Rusty McIntyre', '8467051344', 'royrusty@hareda.com', '2020-10-25', '2020-10-26 00:00:00', 'Online', 'The Indian Rupee (INR)', 435646.00, 565, 567.00, 7567.00, 56875.00, 'nhgjh', 'jgh', 'ghjgh', 'Allowed', 'Yes', 'Not Required', '0', '2020-10-25', '2020-10-26', 'hdfhdf', 'fdhfdg', 'hfdf', 'dfhd', 'dfgdg', 'gdgsf', '4*3*3', 'hgdsg', 5, 4, 'hddfh', 'htfdh', 'Yes', 329, 329, 330, '1', '3', '1', '2020-10-16 07:15:31', 329, '1'),
(7, 'T782END974ER', 'Tender 345', '0002', 'TD100', 'TD10', '2020-10-24 00:00:00', '2020-10-25 00:00:00', '2020-10-26', 329, 'Solar', 'dgdfhgfj', 'sfvdsgt', 'fghgfjhjh', 'EOI', 'INDIA', '1', 4, 'Outer Ring Road, King\'s Plaza, Guwahati, Assam', 'Roman Reigns', '4609837551', 'roman.thebigdog@treda.com', '2020-10-25', '2020-10-25 00:00:00', 'Online', 'The Indian Rupee (INR)', 2543564.00, 546757, 7568768.00, 64343.00, 5657.00, 'hgg', 'hnbhm', 'gvhbnvgjv', 'Allowed', 'Yes', 'Not Required', '0', '2020-10-26', '2020-10-26', 'ggjhk', 'jfgjg', 'hgjjkkj', 'jhkjhk', 'fghdfh', 'fghgfjh', '6*1*2', 'fdstgdr', 3, 1, 'rdgfg', 'estgtg', 'Yes', 329, 329, 330, '1', '3', '1', '2020-10-17 08:25:21', 329, '1'),
(9, 'T919END942ER', 'Solar Tender', '0003', 'TD67', 'T23D1', '2020-10-29 00:05:00', '2020-10-29 00:18:00', '2020-10-28', 329, 'Solar', 'cfgcgjhghj', 'dgfdchgfjhgjnbnb', 'sedsedstrdtfghvkjh', 'Rate Contract', 'India', '1', 3, 'Akshay Urja Bhawan, Plot No- 1, Sector 17, Panchkula, Haryana', 'Rusty McIntyre', '8467051344', 'royrusty@hareda.com', '2020-10-28', '2020-10-29 00:18:00', 'Online', 'The Indian Rupee (INR)', 3546.00, 89980, 23423.00, 767698.00, 878979.00, '3434', '68767', '56', 'Allowed', 'Yes', 'Not Required', '0', '2020-10-29', '2020-10-29', 'Govt approval , low cost ', 'Govt approval , low cost ', 'Govt approval , low cost ', 'Govt approval , low cost ', 'Govt approval , low cost ', 'Govt approval , low cost ', '1*2*2', 'No other condition', 5, 4, 'NO', 'in hand', 'Yes', 329, 329, 329, '1', '3', '1', '2020-10-28 06:29:43', 329, '1'),
(10, 'T229END977ER', '', '0004', '', '', '1970-01-01 01:00:00', '1970-01-01 01:00:00', '1970-01-01', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '1970-01-01', '1970-01-01 01:00:00', '', '', 0.00, 0, 0.00, 0.00, 0.00, '', '', '', '', '', '', '', '1970-01-01', '1970-01-01', '', '', '', '', '', '', '**', '', 0, 0, '', '', '', 0, 0, 0, '0', '1', '0', '2020-11-03 14:06:54', 329, '1'),
(11, 'T131END345ER', '', '0005', '', '', '1970-01-01 01:00:00', '1970-01-01 01:00:00', '1970-01-01', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '1970-01-01', '1970-01-01 01:00:00', '', '', 0.00, 0, 0.00, 0.00, 0.00, '', '', '', '', '', '', '', '1970-01-01', '0000-00-00', '', '', '', '', '', '', '**', '', 0, 0, '', '', '', 0, 0, 0, '0', '1', '0', '2020-11-03 14:15:03', 329, '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tend_searching`
--
ALTER TABLE `tend_searching`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tndrcode` (`tndrcode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tend_searching`
--
ALTER TABLE `tend_searching`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
