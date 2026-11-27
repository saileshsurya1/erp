-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 01:36 PM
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
-- Database: `erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `hr_common_holidays`
--

CREATE TABLE `hr_common_holidays` (
  `id` int(11) NOT NULL,
  `dated` date DEFAULT NULL,
  `day` varchar(40) DEFAULT NULL,
  `program` varchar(40) DEFAULT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hr_common_holidays`
--

INSERT INTO `hr_common_holidays` (`id`, `dated`, `day`, `program`, `unique_id`, `status`) VALUES
(4, '2028-04-13', 'Thursday', 'nv', '20240518125744', 6),
(5, '2028-04-25', 'Tuesday', 'mv', '20240518125744', 6),
(6, '2024-05-19', 'Friday', 'sdgtd', '20240517161630', 0),
(7, '2024-05-22', 'Wednesday', 'asfsd', '20240517161630', 0),
(13, '2026-04-01', 'Wednesday', 'afsd', '20240518125453', 0),
(14, '2026-04-03', 'Friday', 'xchfg', '20240518125453', 0),
(15, '2026-04-10', 'Friday', '1', '20240518125453', 0),
(16, '2025-04-22', 'Tuesday', 'xcfvb', '20240518122849', 1),
(17, '2025-04-24', 'Thursday', 'awedt', '20240518122849', 1),
(18, '2025-04-12', 'Saturday', 'wertyre', '20240518122849', 1),
(19, '2027-04-08', 'Thursday', 'rsetyre', '20240528154138', 1),
(20, '2027-04-07', 'Wednesday', 'ertre', '20240528154138', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_common_holidays`
--
ALTER TABLE `hr_common_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_common_holidays`
--
ALTER TABLE `hr_common_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
