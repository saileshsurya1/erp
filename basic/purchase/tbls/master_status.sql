-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 17, 2024 at 10:40 AM
-- Server version: 10.6.18-MariaDB
-- PHP Version: 8.1.28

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
-- Table structure for table `master_status`
--

CREATE TABLE `master_status` (
  `id` int(11) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `master_status`
--

INSERT INTO `master_status` (`id`, `sname`, `created_on`, `status`) VALUES
(1, 'Open', '2018-11-08 16:36:09', '1'),
(2, 'On Hold', '2018-11-08 16:36:16', '1'),
(3, 'In Progress', '2018-11-08 16:36:27', '1'),
(4, 'Cancelled', '2018-11-08 16:36:39', '1'),
(5, 'Completed', '2018-11-08 16:36:44', '1'),
(6, 'Reopen', '2018-11-20 11:26:16', '1'),
(7, 'Pending', '2020-11-24 12:28:10', '1'),
(8, 'Closed', '2020-11-24 12:28:10', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
