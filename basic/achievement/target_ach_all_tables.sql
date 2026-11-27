-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2023 at 07:32 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 7.4.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
-- Table structure for table `target`
--

CREATE TABLE `target` (
  `id` int(11) NOT NULL,
  `tar_no` varchar(250) DEFAULT NULL,
  `emp_type` tinyint(1) NOT NULL COMMENT '1:office, 2:site, 3:factory',
  `tar_cat` tinyint(1) NOT NULL COMMENT '1:Physical, 2:Financial, 3:Timeline, 4:All',
  `emp_id` int(11) NOT NULL,
  `ofc_id` tinyint(2) NOT NULL COMMENT '1:Bbsr, 2:gurgaon, etc',
  `grade_id` varchar(10) NOT NULL,
  `supervisor` text DEFAULT NULL,
  `cost_cat` int(5) DEFAULT NULL,
  `cost_cent` int(5) DEFAULT NULL,
  `func` int(5) DEFAULT NULL,
  `vert` int(5) NOT NULL,
  `bu` int(5) NOT NULL,
  `skill` int(5) NOT NULL,
  `wrk_sft` int(5) NOT NULL,
  `sft_st_time` text DEFAULT NULL,
  `sft_end_time` text DEFAULT NULL,
  `fin_resp` text DEFAULT NULL,
  `travel` text DEFAULT NULL,
  `zone` int(5) NOT NULL,
  `state` int(11) NOT NULL,
  `district` int(11) NOT NULL,
  `total_weight_phy` int(3) NOT NULL,
  `total_weight_fin` int(11) NOT NULL,
  `created_by` int(5) NOT NULL,
  `created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `target_achieved`
--

CREATE TABLE `target_achieved` (
  `id` int(11) NOT NULL,
  `tar_id` int(11) NOT NULL,
  `tar_dtls_id` int(11) NOT NULL,
  `qnty` decimal(16,2) NOT NULL DEFAULT 0.00,
  `amnt` decimal(16,2) NOT NULL DEFAULT 0.00,
  `uom` varchar(15) NOT NULL,
  `date` datetime DEFAULT NULL,
  `ach_cent` int(4) NOT NULL,
  `wt_ach_cent` int(4) NOT NULL,
  `created` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `target_dtls`
--

CREATE TABLE `target_dtls` (
  `id` int(11) NOT NULL,
  `tar_id` int(11) NOT NULL COMMENT 'target.id',
  `cat` tinyint(1) NOT NULL COMMENT 'category',
  `descptn` text DEFAULT NULL COMMENT 'Description',
  `amnt` double(16,2) DEFAULT NULL,
  `frequency` text DEFAULT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `weight_cent` int(5) NOT NULL,
  `qnty` double(16,2) DEFAULT NULL,
  `uom` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_businessunit`
--

CREATE TABLE `target_mstr_businessunit` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_businessunit`
--

INSERT INTO `target_mstr_businessunit` (`id`, `name`) VALUES
(2, 'COMBINED'),
(3, 'EPC'),
(1, 'MANUFACTURING'),
(4, 'NBI');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_category`
--

CREATE TABLE `target_mstr_category` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_category`
--

INSERT INTO `target_mstr_category` (`id`, `name`) VALUES
(5, 'CMC'),
(7, 'CONSTRUCTION'),
(9, 'KWA'),
(4, 'OFFICE'),
(6, 'RESCO'),
(8, 'RWSS');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_center`
--

CREATE TABLE `target_mstr_center` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_center`
--

INSERT INTO `target_mstr_center` (`id`, `name`) VALUES
(1, 'BERHAMPUR'),
(2, 'BHUBNESWAR'),
(5, 'BIHAR'),
(7, 'BIHAR CMC'),
(4, 'COIMBATORE FACTORY'),
(3, 'GURGAON'),
(6, 'KERALA'),
(8, 'KWA KUNNUR');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_district`
--

CREATE TABLE `target_mstr_district` (
  `id` int(100) NOT NULL,
  `zone_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `target_mstr_district`
--

INSERT INTO `target_mstr_district` (`id`, `zone_id`, `state_id`, `name`) VALUES
(1, 1, 1, 'Athagarh'),
(2, 1, 1, 'Deogarh'),
(3, 1, 1, 'Khordha'),
(5, 1, 1, 'Gajapati'),
(8, 1, 2, 'Darrang'),
(10, 1, 1, 'jajpur'),
(11, 1, 2, 'sonipadi'),
(12, 1, 6, 'khadagpur');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_function`
--

CREATE TABLE `target_mstr_function` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_function`
--

INSERT INTO `target_mstr_function` (`id`, `name`) VALUES
(5, 'ACCOUNTS'),
(4, 'C&B '),
(8, 'FUNDING'),
(7, 'HR'),
(2, 'MAINTAINANCE'),
(10, 'MANAGEMENT'),
(1, 'SALES BERHAMPUR'),
(6, 'STATUTORY'),
(3, 'TECH BIDDING'),
(9, 'TENDER');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_grade`
--

CREATE TABLE `target_mstr_grade` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_grade`
--

INSERT INTO `target_mstr_grade` (`id`, `name`) VALUES
(7, 'E-07'),
(5, 'E-08'),
(4, 'E-09'),
(1, 'E-10'),
(2, 'E-11'),
(3, 'E-12'),
(6, 'E-13');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_skill`
--

CREATE TABLE `target_mstr_skill` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_skill`
--

INSERT INTO `target_mstr_skill` (`id`, `name`) VALUES
(8, 'COOKING'),
(5, 'COORDINATION'),
(2, 'FINANCE'),
(6, 'LISOINING'),
(4, 'MANAGEMENT'),
(9, 'OFFICE WORK'),
(7, 'RECRUITMENT'),
(1, 'SALES'),
(3, 'TECHNICAL');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_state`
--

CREATE TABLE `target_mstr_state` (
  `id` int(100) NOT NULL,
  `zone_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `target_mstr_state`
--

INSERT INTO `target_mstr_state` (`id`, `zone_id`, `name`) VALUES
(1, 1, 'Odisha'),
(4, 1, 'Tripura'),
(5, 1, 'Jharkhand'),
(6, 1, 'west bengal'),
(7, 3, 'Haryana'),
(8, 3, 'Punjab');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_vertical`
--

CREATE TABLE `target_mstr_vertical` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `target_mstr_vertical`
--

INSERT INTO `target_mstr_vertical` (`id`, `name`) VALUES
(7, 'CMC & COLL'),
(3, 'FINANCE'),
(5, 'HR'),
(8, 'IT'),
(6, 'MANAGEMENT'),
(10, 'MANUFACTURING'),
(9, 'PPC'),
(2, 'SALES'),
(4, 'TENDER');

-- --------------------------------------------------------

--
-- Table structure for table `target_mstr_zone`
--

CREATE TABLE `target_mstr_zone` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `target_mstr_zone`
--

INSERT INTO `target_mstr_zone` (`id`, `name`) VALUES
(1, 'East'),
(2, 'West'),
(3, 'North'),
(4, 'South'),
(5, 'North-East'),
(7, 'North-West');

-- --------------------------------------------------------

--
-- Table structure for table `target_totals`
--

CREATE TABLE `target_totals` (
  `id` int(11) NOT NULL,
  `tar_id` int(11) NOT NULL COMMENT 'target.id',
  `tar_qty` decimal(16,2) NOT NULL DEFAULT 0.00,
  `tar_amnt` decimal(16,2) NOT NULL DEFAULT 0.00,
  `phy_tar_wt_cent` decimal(4,2) NOT NULL DEFAULT 0.00,
  `fin_tar_wt_cent` decimal(4,2) NOT NULL DEFAULT 0.00,
  `ach_qty` decimal(16,2) NOT NULL DEFAULT 0.00,
  `ach_amnt` decimal(16,2) NOT NULL DEFAULT 0.00,
  `phy_ach_cent` decimal(4,2) NOT NULL DEFAULT 0.00,
  `phy_wt_ach_cent` decimal(4,2) NOT NULL DEFAULT 0.00,
  `fin_ach_cent` decimal(4,2) NOT NULL DEFAULT 0.00,
  `fin_wt_ach_cent` decimal(4,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `target`
--
ALTER TABLE `target`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `target_achieved`
--
ALTER TABLE `target_achieved`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_3` (`tar_id`);

--
-- Indexes for table `target_dtls`
--
ALTER TABLE `target_dtls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_1` (`tar_id`);

--
-- Indexes for table `target_mstr_businessunit`
--
ALTER TABLE `target_mstr_businessunit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_category`
--
ALTER TABLE `target_mstr_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_center`
--
ALTER TABLE `target_mstr_center`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_district`
--
ALTER TABLE `target_mstr_district`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_function`
--
ALTER TABLE `target_mstr_function`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_grade`
--
ALTER TABLE `target_mstr_grade`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_skill`
--
ALTER TABLE `target_mstr_skill`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_state`
--
ALTER TABLE `target_mstr_state`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_vertical`
--
ALTER TABLE `target_mstr_vertical`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `target_mstr_zone`
--
ALTER TABLE `target_mstr_zone`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `target_totals`
--
ALTER TABLE `target_totals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_2` (`tar_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `target`
--
ALTER TABLE `target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `target_achieved`
--
ALTER TABLE `target_achieved`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `target_dtls`
--
ALTER TABLE `target_dtls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `target_mstr_businessunit`
--
ALTER TABLE `target_mstr_businessunit`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `target_mstr_category`
--
ALTER TABLE `target_mstr_category`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `target_mstr_center`
--
ALTER TABLE `target_mstr_center`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `target_mstr_district`
--
ALTER TABLE `target_mstr_district`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `target_mstr_function`
--
ALTER TABLE `target_mstr_function`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `target_mstr_grade`
--
ALTER TABLE `target_mstr_grade`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `target_mstr_skill`
--
ALTER TABLE `target_mstr_skill`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `target_mstr_state`
--
ALTER TABLE `target_mstr_state`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `target_mstr_vertical`
--
ALTER TABLE `target_mstr_vertical`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `target_mstr_zone`
--
ALTER TABLE `target_mstr_zone`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `target_totals`
--
ALTER TABLE `target_totals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `target_achieved`
--
ALTER TABLE `target_achieved`
  ADD CONSTRAINT `FK_3` FOREIGN KEY (`tar_id`) REFERENCES `target` (`id`);

--
-- Constraints for table `target_dtls`
--
ALTER TABLE `target_dtls`
  ADD CONSTRAINT `FK_1` FOREIGN KEY (`tar_id`) REFERENCES `target` (`id`);

--
-- Constraints for table `target_totals`
--
ALTER TABLE `target_totals`
  ADD CONSTRAINT `FK_2` FOREIGN KEY (`tar_id`) REFERENCES `target` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;