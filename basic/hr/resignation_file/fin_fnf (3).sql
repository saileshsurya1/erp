-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2021 at 02:45 PM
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
-- Database: `erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `fin_fnf`
--

CREATE TABLE `fin_fnf` (
  `id` int(11) NOT NULL,
  `emp` int(11) NOT NULL,
  `joindt` date NOT NULL,
  `regndt` date NOT NULL,
  `lastdt` date NOT NULL,
  `noticeprd` int(10) NOT NULL COMMENT 'in days',
  `totalprd` varchar(100) NOT NULL COMMENT 'total period of service',
  `dsgntn` varchar(100) NOT NULL,
  `leaversn` varchar(200) NOT NULL,
  `created_by` int(10) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL,
  `srvc_reg_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `loc_id` int(11) NOT NULL,
  `noticeprd_apc` int(11) NOT NULL COMMENT 'in days',
  `attach_resig_file` varchar(200) NOT NULL,
  `widrw_date` date NOT NULL,
  `widrw_msg` varchar(200) NOT NULL,
  `extnsn_date` date NOT NULL,
  `extnsn_msg` varchar(200) NOT NULL,
  `fwidrw_date` date NOT NULL,
  `fwidrw_msg` varchar(200) NOT NULL,
  `closing_status` enum('1','0','2','3','4') NOT NULL COMMENT '1 for active, 0 for close, 2 for withdraw, 3 for forcefully withdraw, 4 for full and final closing'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fin_fnf`
--

INSERT INTO `fin_fnf` (`id`, `emp`, `joindt`, `regndt`, `lastdt`, `noticeprd`, `totalprd`, `dsgntn`, `leaversn`, `created_by`, `created_on`, `status`, `srvc_reg_id`, `dept_id`, `loc_id`, `noticeprd_apc`, `attach_resig_file`, `widrw_date`, `widrw_msg`, `extnsn_date`, `extnsn_msg`, `fwidrw_date`, `fwidrw_msg`, `closing_status`) VALUES
(1, 59, '2018-01-02', '2019-10-28', '2019-11-02', 5, '1 Years 9 Months 30 Days\', \'R & D Executive', 'R & D Executive', 'Jain in Another Company i.e Tronixware BBSR as an Embedded Engineer', 20, '2020-06-16 17:35:35', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(2, 81, '2018-07-23', '2019-05-17', '2019-06-01', 15, '10 Months 9 Days', 'Project Co-Coordinator', 'Due to Personal Issues', 20, '2020-06-16 17:44:57', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(3, 27, '2017-03-30', '2019-03-08', '2019-08-10', 155, '2 Years 4 Months 11 Days', 'Senior Project Engineer', 'For Preparing Govt. Job', 20, '2020-06-16 17:49:13', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(4, 230, '2018-07-16', '2019-08-31', '2019-09-15', 15, '1 Years 1 Months 30 Days', 'Site Engineer', 'Due to persona issue', 20, '2020-06-16 17:53:57', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(5, 209, '2018-12-01', '2019-10-03', '2019-10-03', 0, '10 Months 2 Days', 'Supervisor ', 'Personal Issue', 20, '2020-06-16 18:00:12', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(6, 173, '2015-11-07', '2019-05-28', '2019-05-28', 0, '3 Years 6 Months 20 Days', 'Executive Billing & Collection', 'Due to not interest work in Bihar location ', 20, '2020-06-16 18:11:13', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(7, 56, '2018-03-01', '2019-04-10', '2019-04-18', 8, '1 Years 1 Months 17 Days', 'Project Incharges', 'For Personal Issue', 20, '2020-06-16 18:47:02', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(8, 61, '2018-02-12', '2019-11-20', '2019-11-20', 0, '1 Years 9 Months 7 Days', 'Purchase Executive', 'Personal Issue ', 20, '2020-07-22 19:14:27', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(9, 31, '2017-04-10', '2019-01-02', '2019-01-08', 6, '1 Years 8 Months 29 Days', 'Project Engineer', 'Personal Issued', 20, '2020-07-22 19:27:15', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(10, 37, '2017-10-03', '2019-07-26', '2019-08-10', 15, '1 Years 10 Months 6 Days', 'Asst Sales Manager', 'Personal Issued', 20, '2020-07-22 19:32:51', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(11, 46, '2017-10-30', '2019-06-17', '2019-06-21', 4, '1 Years 7 Months 21 Days', 'Project Eng. Sales', 'Personal Issued', 20, '2020-07-22 19:36:07', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(12, 308, '2019-02-04', '2020-10-26', '2020-11-20', 25, '1 Years 9 Months 16 Days', 'PROJECT CO-ORDINATOR', 'JOINING A NEW COMPANY', 20, '2020-12-08 18:22:48', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(13, 286, '2019-12-23', '2020-11-11', '2020-11-26', 15, '11 Months 4 Days', ' JR.PROJECT CO-ORDINATOR', 'Due to some personal issue', 20, '2020-12-08 18:31:11', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(14, 68, '2018-07-27', '2021-02-19', '2021-03-02', 11, '2 Years 7 Months 5 Days', 'CMC', '.', 20, '2021-07-14 17:11:24', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(15, 103, '2017-04-24', '2020-06-11', '2020-06-10', -1, '3 Years 1 Months 17 Days', '.', '.', 20, '2021-07-14 17:14:19', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(16, 244, '2015-10-22', '2019-03-31', '2019-03-31', 0, '3 Years 5 Months 8 Days', 'SR PROJECT ENGINEER', '.', 20, '2021-07-14 17:24:09', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(17, 372, '2021-02-09', '2021-03-16', '2021-03-15', -1, '1 Months 4 Days', 'GET', '.', 20, '2021-07-14 17:26:09', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(18, 21, '2020-09-08', '2020-11-12', '2020-11-11', -1, '2 Months 3 Days', '.', '.', 20, '2021-07-14 17:27:51', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(19, 419, '2021-04-05', '2021-05-04', '2021-05-03', -1, '28 Days', '1', '.', 20, '2021-07-14 17:29:50', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(20, 197, '2019-01-05', '2021-04-16', '2021-04-20', 4, '2 Years 3 Months 14 Days', 'OPERATION & MAINTANANCE', '.PERSONAL ISSUE', 20, '2021-07-14 17:33:36', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(21, 294, '2019-12-23', '2021-04-15', '2021-04-19', 4, '1 Years 3 Months 26 Days', 'Purchase Executive', 'Personal Issue', 20, '2021-07-14 17:36:03', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(22, 356, '2020-09-21', '2021-02-16', '2021-03-03', 15, '5 Months 11 Days', 'MT', 'Personal Issue', 20, '2021-07-14 17:37:15', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(23, 314, '2020-06-01', '2021-02-11', '2021-02-28', 17, '8 Months 29 Days', 'site en-charges', 'personal issue', 20, '2021-07-14 17:38:25', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(24, 291, '2019-01-11', '2021-01-20', '2021-02-20', 31, '2 Years 1 Months 10 Days', 'NPD ENGINEER', 'PERSONAL ISSUE', 20, '2021-07-14 17:39:41', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(25, 387, '2021-01-20', '2021-02-25', '2021-02-25', 0, '1 Months 6 Days', 'AUTOCARD DESIGNER', 'PERSONAL ISSUE', 20, '2021-07-14 17:40:53', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(26, 81, '2018-07-23', '2019-05-17', '2019-06-01', 15, '10 Months 9 Days', 'PROJECT CO-ORIGINATOR', 'PERSONAL ISSUE', 20, '2021-07-14 17:42:01', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(27, 296, '2019-12-23', '2021-04-22', '2021-05-18', 26, '1 Years 4 Months 25 Days', 'DIGITAL MARKETING EXECUTIVE', 'PERSONAL ISSUE', 20, '2021-07-14 18:16:56', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(28, 302, '2021-02-22', '2021-05-17', '2021-05-31', 14, '3 Months 7 Days', 'GET', 'PERSONAL ISSUE', 20, '2021-07-14 18:18:24', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(29, 444, '2021-01-07', '2021-06-14', '2021-06-30', 16, '5 Months 22 Days', 'DIGITAL MARKETING', 'PERSONAL ISSUE', 20, '2021-07-14 18:22:13', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(30, 373, '2021-02-09', '2021-06-16', '2021-06-15', -1, '4 Months 4 Days', 'GET', 'PERSONAL ISSUE', 20, '2021-07-14 18:23:11', '1', 0, 0, 0, 0, '', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '4'),
(31, 211, '0000-00-00', '2021-09-09', '2021-09-09', 0, '0 Days', '', 'dfgdhgfd', 427, '2021-09-15 14:44:17', '1', 445, 0, 0, 56, '5_62736025468000018071.pdf', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fin_fnf`
--
ALTER TABLE `fin_fnf`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fin_fnf`
--
ALTER TABLE `fin_fnf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
