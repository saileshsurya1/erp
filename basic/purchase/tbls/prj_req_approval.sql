-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 02:20 PM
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
-- Table structure for table `prj_req_approval`
--

CREATE TABLE `prj_req_approval` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(50) NOT NULL,
  `reqno` varchar(50) NOT NULL,
  `approve` enum('0','1','2') NOT NULL,
  `approved_by` varchar(50) NOT NULL,
  `approval_date` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_req_approval`
--

INSERT INTO `prj_req_approval` (`id`, `unique_id`, `reqno`, `approve`, `approved_by`, `approval_date`, `created_on`, `status`) VALUES
(2, '8015', '2', '1', '215', '2019-11-19 18:31:55', '2019-11-19 18:21:47', '1'),
(3, '9178', '3', '1', '215', '2019-11-27 13:03:09', '2019-11-27 12:11:52', '1'),
(4, '7896', '4', '1', '215', '2019-12-24 12:09:40', '2019-12-23 14:31:09', '1'),
(5, '8727', '5', '1', '215', '2019-12-26 12:05:16', '2019-12-23 14:58:24', '1'),
(6, '3392', '6', '1', '215', '2019-12-26 12:05:14', '2019-12-23 18:23:41', '1'),
(7, '9483', '7', '1', '215', '2020-01-23 11:02:17', '2020-01-23 11:01:46', '1'),
(8, '6761', '8', '1', '215', '2020-01-29 12:43:02', '2020-01-29 12:42:50', '1'),
(9, '4042', '9', '0', '', '', '2020-02-04 10:39:01', '1'),
(10, '3814', '10', '1', '215', '2020-02-18 10:34:50', '2020-02-18 10:32:22', '1'),
(11, '2448', '11', '1', '215', '2020-03-09 11:06:31', '2020-03-09 11:06:05', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
