-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2023 at 11:26 AM
-- Server version: 10.1.9-MariaDB
-- PHP Version: 5.6.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
-- Table structure for table `aset_item_msg_dtls`
--

CREATE TABLE `aset_item_msg_dtls` (
  `id` int(100) NOT NULL,
  `aset_id` int(100) NOT NULL COMMENT 'id of hr_ aset_item_creation',
  `msg_by` int(100) NOT NULL,
  `app_status` int(100) NOT NULL,
  `stage_no` int(11) NOT NULL,
  `msg` varchar(11) NOT NULL,
  `stage_remark` varchar(100) NOT NULL,
  `created_on` datetime(6) NOT NULL,
  `status` int(100) NOT NULL,
  `emp_name` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aset_item_msg_dtls`
--
ALTER TABLE `aset_item_msg_dtls`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aset_item_msg_dtls`
--
ALTER TABLE `aset_item_msg_dtls`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
