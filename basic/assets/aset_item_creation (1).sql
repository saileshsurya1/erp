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
-- Table structure for table `aset_item_creation`
--

CREATE TABLE `aset_item_creation` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `UOM` varchar(100) NOT NULL,
  `hsn` varchar(100) NOT NULL,
  `sub_type` varchar(100) NOT NULL,
  `consumable` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `asset_type` varchar(255) NOT NULL,
  `asset_code` varchar(255) NOT NULL,
  `prj_matid` int(11) NOT NULL COMMENT 'ID Link from prj_material table',
  `stage` int(10) NOT NULL,
  `status` int(100) NOT NULL COMMENT '0- rejected, 1- approved, 3-pending',
  `aprvl_stage` int(11) DEFAULT NULL,
  `final_aprval` int(11) DEFAULT NULL,
  `req_to` int(11) DEFAULT NULL,
  `reason` text,
  `created_on` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aset_item_creation`
--
ALTER TABLE `aset_item_creation`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aset_item_creation`
--
ALTER TABLE `aset_item_creation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
