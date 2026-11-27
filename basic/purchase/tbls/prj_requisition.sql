-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 02:15 PM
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
-- Table structure for table `prj_requisition`
--

CREATE TABLE `prj_requisition` (
  `id` int(11) NOT NULL,
  `reqno` int(10) NOT NULL DEFAULT '0',
  `placed_by` int(11) NOT NULL,
  `req_date` date NOT NULL,
  `project_name` varchar(100) NOT NULL,
  `sp_id` int(11) NOT NULL,
  `sub_work` varchar(100) NOT NULL,
  `sub_work_qty` varchar(100) NOT NULL,
  `billing_address_name` int(11) NOT NULL,
  `billing_address` text NOT NULL,
  `shipping_address_name` int(11) NOT NULL,
  `shipping_address` text NOT NULL,
  `req_address` varchar(200) NOT NULL,
  `req_person` varchar(100) NOT NULL,
  `req_phone` varchar(15) NOT NULL,
  `created_on` datetime NOT NULL,
  `unique_id` varchar(100) NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_requisition`
--

INSERT INTO `prj_requisition` (`id`, `reqno`, `placed_by`, `req_date`, `project_name`, `sp_id`, `sub_work`, `sub_work_qty`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `req_address`, `req_person`, `req_phone`, `created_on`, `unique_id`, `status`) VALUES
(2, 2, 215, '2019-11-30', '39', 137, '94', '22', 0, '', 0, '', 'BBS', '215', '54624500', '2019-11-19 18:21:47', '8015', '1'),
(3, 3, 215, '2019-12-05', '40', 1, '95', '400', 0, '', 0, '', 'BBS', '215', '654785500', '2019-11-27 12:11:52', '9178', '1'),
(4, 4, 215, '2019-12-26', '31', 221, '36', '65', 0, '', 0, '', 'BBS', '64', '545635', '2019-12-23 14:31:09', '7896', '1'),
(5, 5, 90, '2019-12-25', '31', 221, '36', '65', 0, '', 0, '', 'dsfs', '64', '45454', '2019-12-23 14:58:24', '8727', '1'),
(6, 6, 215, '2019-12-25', '31', 221, '36', '65', 0, '', 0, '', 'ffdfd', '19', '54545454', '2019-12-23 18:23:41', '3392', '1'),
(7, 7, 215, '2020-01-25', '38', 218, '86', '200', 1, 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 2, '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'BBS', '215', '7854369520', '2020-01-23 11:01:46', '9483', '1'),
(8, 8, 215, '2020-02-12', '38', 218, '86', '20', 1, 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 2, '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'BBS', '215', '7440012167', '2020-01-29 12:42:50', '6761', '1'),
(9, 9, 215, '2020-02-20', '31', 221, '36', '200', 1, 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 2, '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'BBS', '215', '88899988', '2020-02-04 10:39:01', '4042', '1'),
(10, 10, 215, '2020-02-28', '32', 222, '48', '250', 1, 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 2, '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'BBS', '215', '7854693652', '2020-02-18 10:32:22', '3814', '1'),
(11, 11, 215, '2020-03-26', '29', 210, '53', '20', 1, 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 2, '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'BBS', '215', '78945230', '2020-03-09 11:06:05', '2448', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
