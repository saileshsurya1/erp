-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2024 at 07:59 AM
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
-- Table structure for table `prj_dispatch`
--

CREATE TABLE `prj_dispatch` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(100) NOT NULL,
  `project_id` int(11) NOT NULL,
  `sp_name` int(11) NOT NULL,
  `po_no` varchar(100) NOT NULL,
  `suplr_name` text NOT NULL,
  `dispatch_date` datetime NOT NULL,
  `dispatch_mode` text NOT NULL,
  `transport` varchar(255) NOT NULL,
  `dispatch_from` varchar(255) NOT NULL,
  `cntct_book` varchar(200) NOT NULL,
  `dispatch_to` varchar(200) NOT NULL,
  `cntct_dstn` varchar(200) NOT NULL,
  `vehicleno` varchar(200) NOT NULL,
  `docket_no` varchar(200) NOT NULL,
  `freight` varchar(200) NOT NULL,
  `freight_amt` varchar(200) NOT NULL,
  `advance_amt` varchar(200) NOT NULL,
  `blnc_amt` varchar(200) NOT NULL,
  `expct_date` datetime NOT NULL,
  `current_position` text NOT NULL,
  `reach_date` datetime NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_dispatch`
--

INSERT INTO `prj_dispatch` (`id`, `unique_id`, `project_id`, `sp_name`, `po_no`, `suplr_name`, `dispatch_date`, `dispatch_mode`, `transport`, `dispatch_from`, `cntct_book`, `dispatch_to`, `cntct_dstn`, `vehicleno`, `docket_no`, `freight`, `freight_amt`, `advance_amt`, `blnc_amt`, `expct_date`, `current_position`, `reach_date`, `created_on`, `status`) VALUES
(1, '942349', 61, 222, '16', 'Lalit Kumar Barik', '2020-03-26 00:00:00', 'truck', '1', 'BBS', '897767687', 'CTC', '57657657', 'HD5444D', 'FDF666', 'to_pay', '50000', '25000', '25000', '2020-04-23 00:00:00', 'PURI', '2020-04-30 00:00:00', '2020-03-06 16:59:57', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
