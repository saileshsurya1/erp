-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2020 at 04:43 PM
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
-- Table structure for table `pur_address`
--

CREATE TABLE `pur_address` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `addrss_type` varchar(255) NOT NULL,
  `sid` int(11) NOT NULL,
  `did` int(11) NOT NULL,
  `addrs_1` varchar(255) NOT NULL,
  `addrs_2` varchar(255) NOT NULL,
  `addrs_3` varchar(255) NOT NULL,
  `gst_no` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pur_address`
--

INSERT INTO `pur_address` (`id`, `org_id`, `addrss_type`, `sid`, `did`, `addrs_1`, `addrs_2`, `addrs_3`, `gst_no`, `created_on`, `status`) VALUES
(1, 2, 'Billing Address', 1, 1, 'a', 'b', 'c', '12ewsdfgtr54rft', '2020-05-23 13:44:21', '1'),
(2, 2, 'Shipping Address', 2, 15, 'asa', 'sasa', 'asa', '12wedsawdsbv432', '2020-05-25 08:30:18', '1'),
(3, 2, 'Shipping Address', 1, 3, 'aa', 'bb', 'cc', '21ewsdew345trfg', '2020-06-05 08:13:43', '1'),
(4, 1, 'Shipping Address', 1, 1, '435', '123', '31324', '43edswer54rfder', '2020-06-08 11:16:10', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pur_address`
--
ALTER TABLE `pur_address`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `restrict_duplicate` (`gst_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pur_address`
--
ALTER TABLE `pur_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
