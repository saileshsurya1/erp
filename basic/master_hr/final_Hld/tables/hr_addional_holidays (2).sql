-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2024 at 01:37 PM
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
-- Table structure for table `hr_addional_holidays`
--

CREATE TABLE `hr_addional_holidays` (
  `id` int(11) NOT NULL,
  `dated` date DEFAULT NULL,
  `day` varchar(40) DEFAULT NULL,
  `program` varchar(40) DEFAULT NULL,
  `holiday_id` int(11) DEFAULT NULL,
  `unique_id` varchar(20) DEFAULT NULL,
  `status` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hr_addional_holidays`
--

INSERT INTO `hr_addional_holidays` (`id`, `dated`, `day`, `program`, `holiday_id`, `unique_id`, `status`) VALUES
(1, '2024-05-18', 'Saturday', 'sdafgds', 2, '20240517161630', 0),
(2, '2024-05-28', 'Tuesday', 'aetfgs', 2, '20240517161630', 6),
(3, '2024-05-24', 'Friday', 'asfsd', 3, '20240517161630', 0),
(7, '2026-04-09', 'Thursday', 'dfgdf', 5, '20240518125453', 1),
(8, '2026-04-23', 'Thursday', 'sdtgdf', 5, '20240518125453', 1),
(14, '2025-04-10', 'Thursday', 'sdgfd', 4, '20240518122849', 1),
(15, '2025-04-16', 'Wednesday', 'dfgd', 4, '20240518122849', 1),
(16, '2025-04-17', 'Thursday', 'sdagtf', 4, '20240518122849', 1),
(17, '2025-04-18', 'Friday', 'eruyht', 4, '20240518122849', 1),
(18, '2028-04-19', 'Wednesday', 'wetfgws', 8, '20240518125744', 0),
(19, '2028-05-18', 'Thursday', '102', 8, '20240518125744', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_addional_holidays`
--
ALTER TABLE `hr_addional_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_addional_holidays`
--
ALTER TABLE `hr_addional_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
