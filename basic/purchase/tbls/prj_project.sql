-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 01:47 PM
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
-- Table structure for table `prj_project`
--

CREATE TABLE `prj_project` (
  `id` int(11) NOT NULL,
  `pname` varchar(250) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_project`
--

INSERT INTO `prj_project` (`id`, `pname`, `created_on`, `status`) VALUES
(1, 'ADANI', '2019-07-13 10:51:41', '1'),
(2, 'Agriculture Dept. Odisha', '2019-07-13 10:51:41', '1'),
(3, 'Bank Loan', '2019-07-13 10:51:41', '1'),
(4, 'BHEL', '2019-07-13 10:51:41', '1'),
(5, 'CEL OTHERS', '2019-07-13 10:51:41', '1'),
(6, 'OFFICE EXPENSES', '2019-07-13 10:51:41', '1'),
(7, 'CEL RAIL 2 MW', '2019-07-13 10:51:41', '1'),
(8, 'Cel Upneda (Pump)', '2019-07-13 10:51:41', '1'),
(9, 'CEL Secundarabad', '2019-07-13 10:51:41', '1'),
(10, 'CEL Gorakhpur', '2019-07-13 10:51:41', '1'),
(11, 'Contra Inter Bank', '2019-07-13 10:51:41', '1'),
(12, 'EMD', '2019-07-13 10:51:41', '1'),
(13, 'ITDA DUAL PUMP', '2019-07-13 10:51:41', '1'),
(14, 'JAKSON', '2019-07-13 10:51:41', '1'),
(15, 'JREDA POWERPLANT', '2019-07-13 10:51:41', '1'),
(16, 'Koraput - DPMU', '2019-07-13 10:51:41', '1'),
(17, 'Machine Services', '2019-07-13 10:51:41', '1'),
(18, 'Nupada Dpmu - Nsic', '2019-07-13 10:51:41', '1'),
(19, 'OREDA DUAL PUMP - NSIC', '2019-07-13 10:51:41', '1'),
(20, 'PHED Bihar', '2019-07-13 10:51:41', '1'),
(21, 'Project-12 NSIC', '2019-07-13 10:51:41', '1'),
(22, 'Project-3 NSIC', '2019-07-13 10:51:41', '1'),
(23, 'Project-Bihar MPWSS Pump', '2019-07-13 10:51:41', '1'),
(24, 'RWSS-5HP(NSIC)', '2019-07-13 10:51:41', '1'),
(25, 'Tender Marketing', '2019-07-13 10:51:41', '1'),
(26, 'Vizayangaram Project', '2019-07-13 10:51:41', '1'),
(27, 'Creda  Chattisgarh', '2019-07-13 10:51:41', '1'),
(28, 'Operation and Maintenance', '2019-07-13 10:51:41', '1'),
(29, 'PHE DIVISION ASSAM', '2019-07-13 10:51:41', '1'),
(30, 'Project Jharkhand(Dws)', '2019-07-13 10:51:41', '1'),
(31, 'IPGCL PROJECT', '2019-07-13 10:51:41', '1'),
(32, 'Solar Roof Top', '2019-07-13 10:51:41', '1'),
(33, 'Solar Rooftop Grid', '2019-07-13 10:51:41', '1'),
(34, 'SECI PROJECT', '2019-07-13 10:51:41', '1'),
(35, 'Oreda Dual Pump (50kwp)', '2019-07-13 10:51:41', '1'),
(36, 'Sundaragarh -DRDA', '2019-07-13 10:51:41', '1'),
(37, 'TREDA Tripura', '2019-07-13 10:51:41', '1'),
(38, 'R & D  Department', '2019-07-13 10:51:41', '1'),
(39, 'Nuapada 2HP Pump', '2019-07-13 10:51:41', '1'),
(40, 'Nabarangapur 5hp Pump', '2019-07-13 10:51:41', '1'),
(41, 'BREDA', '2019-07-13 10:51:41', '1'),
(42, 'REIL (PPA) PROJECT', '2019-07-13 10:51:41', '1'),
(43, 'OREDA STREET LIGHT', '2019-07-13 10:51:41', '1'),
(44, 'WTP PHED BIHAR (NEW PROJECT )', '2019-07-13 10:51:41', '1'),
(45, 'Bhubaneswar New office work', '2019-07-13 10:51:41', '1'),
(46, 'TREDA 0.5HP PUMP- 62 ', '2019-07-24 10:54:40', '0'),
(47, 'TREDA PUMP', '2019-08-06 15:07:06', '1'),
(48, 'OREDA 5TH PHASE DUAL PUMP- MALKANGIRI', '2019-08-25 11:08:36', '0'),
(49, 'OREDA 5TH PHASE DUAL PUMP- KORAPUT', '2019-08-25 11:09:10', '0'),
(50, 'OREDA 5TH PHASE DUAL PUMP- ANUGUL', '2019-08-25 11:09:56', '0'),
(51, 'OREDA STREET LIGHT- KENDUJHAR', '2019-08-25 11:10:31', '0'),
(52, 'OREDA DUAL PUMP', '2019-08-25 11:12:19', '1'),
(53, 'WTP ARARIA', '2019-08-25 13:29:45', '1'),
(54, 'WTP KISHANGANJ', '2019-08-25 13:29:58', '1'),
(55, 'WTP PURNEA', '2019-08-25 13:30:08', '1'),
(56, 'WTP KATIHAR', '2019-08-25 13:30:17', '1'),
(57, 'WTP JAMUI', '2019-08-25 13:30:25', '1'),
(58, 'WTP LAKHISARAI', '2019-08-25 13:39:35', '1'),
(59, 'ASSAM 2HP', '2019-08-29 16:10:54', '1'),
(60, 'TREDA SLS 400', '2019-09-13 13:11:21', '1'),
(61, 'TREDA SLS', '2019-09-13 13:12:50', '1'),
(62, 'JAMUI-2', '2019-09-17 17:09:49', '1'),
(63, 'JAMUI-2', '2019-09-17 17:11:48', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
