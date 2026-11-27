-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2024 at 03:46 PM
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
-- Database: `new_erp_sj`
--

-- --------------------------------------------------------

--
-- Table structure for table `project_cr_limit`
--

CREATE TABLE `project_cr_limit` (
  `id` int(10) NOT NULL,
  `credit_type` varchar(250) DEFAULT NULL COMMENT '1:project,    2:sub-project',
  `project_id` int(6) DEFAULT NULL,
  `Orginal_value` varchar(250) DEFAULT NULL,
  `credit_prcnt` varchar(250) DEFAULT NULL,
  `credit_amount` varchar(50) DEFAULT NULL,
  `form_date` date DEFAULT NULL,
  `exp_date` date DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `stageNo` int(10) DEFAULT NULL,
  `created_by` int(10) DEFAULT NULL,
  `created_dt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `project_cr_limit`
--
ALTER TABLE `project_cr_limit`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `project_cr_limit`
--
ALTER TABLE `project_cr_limit`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
