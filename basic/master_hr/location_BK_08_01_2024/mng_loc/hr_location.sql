-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2024 at 06:09 AM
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
-- Table structure for table `hr_location`
--

CREATE TABLE `hr_location` (
  `id` int(11) NOT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `app_status` int(10) NOT NULL,
  `stage` int(10) NOT NULL,
  `created_by` varchar(20) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `loc_type` varchar(40) NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hr_location`
--

INSERT INTO `hr_location` (`id`, `lname`, `app_status`, `stage`, `created_by`, `created_on`, `loc_type`, `status`) VALUES
(0, 'n/a', 1, 11, '74', '2021-04-05 11:40:39', 'project', '1'),
(1, 'Bhubaneswar', 1, 11, '74', '2019-09-07 18:52:07', 'office', '1'),
(2, 'Gurgaon', 1, 11, '74', '2019-09-07 18:52:16', 'office', '1'),
(3, 'Berhampur', 1, 11, '74', '2019-09-07 18:52:26', 'office', '1'),
(4, 'Bihar', 1, 11, '74', '2019-09-07 18:52:50', 'project', '1'),
(5, 'Jharkhand', 1, 11, '74', '2019-09-07 18:53:01', 'project', '1'),
(6, 'Assamm', 1, 11, '74', '2019-09-07 18:53:12', 'project', '1'),
(7, 'Tripura', 1, 11, '74', '2019-09-07 18:53:20', 'project', '1'),
(8, 'Mizoram', 1, 11, '74', '2019-09-07 18:53:31', 'project', '1'),
(9, 'Odisha', 1, 11, '74', '2020-02-29 15:02:49', 'project', '1'),
(10, 'Uttar Pradesh', 1, 11, '74', '2020-02-29 15:35:27', 'project', '1'),
(11, 'Chhattisgarh', 1, 11, '74', '2020-02-29 16:44:33', 'project', '1'),
(12, 'Others', 1, 11, '74', '2020-12-19 12:00:12', 'project', '1'),
(13, 'Kerala', 1, 11, '74', '2021-03-02 11:40:39', 'project', '1'),
(14, 'PUNJAB', 1, 11, '74', '2021-08-06 16:44:18', 'project', '1'),
(15, 'abc', 2, 1, '74', '2022-03-05 12:08:47', 'office', '0'),
(16, 'Coimbatore', 1, 11, '74', '2022-05-02 19:08:27', 'project', '1'),
(17, 'Kannur', 1, 11, '74', '2022-07-15 14:40:27', 'project', '1'),
(18, 'Kollam', 1, 11, '74', '2022-08-01 11:45:35', 'project', '1'),
(19, 'BALASORE', 1, 11, '74', '2023-05-24 12:14:27', 'office', '1'),
(20, 'Rajasthan', 1, 11, '74', '2023-07-12 16:29:20', 'project', '1'),
(21, 'GHILOT', 1, 11, '74', '2023-07-12 16:29:38', 'office', '1'),
(22, 'HARYANA', 1, 11, '74', '2023-07-12 16:30:27', 'project', '1'),
(23, 'HIMACHAL PRADESH\r\n', 1, 11, '74', '2023-07-12 16:30:44', 'project', '1'),
(26, 'buguda', 3, 0, '74', '2024-01-04 12:56:38', 'office', '0'),
(32, 'xcfhf', 0, 0, '74', '2024-01-05 07:59:29', 'project', '0'),
(34, 'fsdzghtrf', 0, 0, '74', '2024-01-05 08:11:16', 'project', '0'),
(35, 'bhanjanagar', 3, 0, '', '2024-01-06 09:58:02', 'office', '1'),
(43, 'shgdfsgf', 0, 0, '', '2024-01-06 10:15:00', 'office', '1'),
(44, 'asgaj', 1, 11, '74', '2024-01-06 10:31:10', 'project', '1'),
(45, 'gcjj', 0, 0, '74', '2024-01-08 06:28:25', 'office', '1'),
(48, 'dfhyfgjk', 0, 0, '74', '2024-01-08 07:06:24', 'project', '1'),
(51, 'dzfhgjh', 0, 0, '74', '2024-01-08 07:25:31', 'project', '1'),
(52, 'ganjam_buguda', 0, 0, '74', '2024-01-08 08:20:48', 'office', '1'),
(53, 'bhanjamdfs', 1, 11, '74', '2024-01-08 10:27:03', 'project', '1'),
(55, 'zdsfhjuy', 0, 0, '74', '2024-01-08 10:31:23', 'project', '1'),
(56, 'absdd', 6, 0, '427', '2024-01-08 10:36:56', 'project', '1'),
(57, 'sdzhjfjdrhfg', 0, 0, '427', '2024-01-08 10:40:56', 'office', '1'),
(58, 'zsdhgftgjhfh', 0, 0, '427', '2024-01-08 10:44:22', 'project', '1'),
(59, 'tyhuj', 0, 0, '427', '2024-01-08 10:46:49', 'office', '1'),
(60, 'dfhjf', 4, 0, '427', '2024-01-08 10:47:50', 'office', '1'),
(61, 'asfd', 6, 0, '427', '2024-01-08 10:51:29', 'project', '1'),
(62, 'aska', 1, 11, '74', '2024-01-09 08:46:45', 'office', '1'),
(63, 'â‚¬szdgdgh', 0, 0, '74', '2024-01-09 08:49:04', 'office', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_location`
--
ALTER TABLE `hr_location`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `restrict_duplicate` (`lname`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_location`
--
ALTER TABLE `hr_location`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
