-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 04, 2024 at 01:32 PM
-- Server version: 10.6.19-MariaDB
-- PHP Version: 8.3.8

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
-- Table structure for table `hr_jd_action_msg`
--

DROP TABLE IF EXISTS `hr_jd_action_msg`;
CREATE TABLE `hr_jd_action_msg` (
  `id` int(11) NOT NULL,
  `jd_id` int(11) NOT NULL,
  `message` varchar(250) NOT NULL,
  `message_by` int(11) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `stage` int(11) NOT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `status` enum('1','0') NOT NULL,
  `stage_remark` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_jd_action_msg`
--

INSERT INTO `hr_jd_action_msg` (`id`, `jd_id`, `message`, `message_by`, `created_on`, `stage`, `approval_status`, `status`, `stage_remark`) VALUES
(1, 1, 'Sint officiis molest', 723, '2023-12-21 19:44:35', 0, 0, '1', NULL),
(2, 99757, 'approved by final approver', 2, '2023-12-21 20:47:09', 0, 1, '1', NULL),
(3, 2, 'Ab voluptate corpori', 723, '2023-12-21 21:20:03', 0, 0, '1', NULL),
(4, 21229, 'check again', 427, '2023-12-26 17:38:11', 0, 3, '1', NULL),
(5, 56257, 'ggtgt', 723, '2023-12-26 20:32:08', 0, 0, '1', NULL),
(6, 4, 'we need a new requirement of business development manager. ', 724, '2024-01-08 23:34:34', 0, 0, '1', NULL),
(7, 5, 'xgdfgfgd', 724, '2024-01-11 20:57:21', 0, 0, '1', NULL),
(8, 6, 'okay', 724, '2024-01-11 21:09:22', 0, 0, '1', NULL),
(9, 46250, 'ok', 24, '2024-01-12 20:59:43', 0, 1, '1', NULL),
(10, 59118, 'okay', 24, '2024-01-12 21:09:26', 0, 1, '1', NULL),
(11, 7, 'okay ', 724, '2024-01-12 21:16:11', 0, 0, '1', NULL),
(12, 53364, 'recheck ', 724, '2024-01-12 21:24:58', 0, 3, '1', NULL),
(13, 8, 'ok', 724, '2024-01-13 20:21:57', 0, 0, '1', NULL),
(14, 25572, 'recheck', 24, '2024-01-13 20:25:45', 0, 3, '1', NULL),
(15, 15945, 'okay', 24, '2024-01-13 20:35:13', 0, 1, '1', NULL),
(16, 56257, 'okay', 24, '2024-01-13 20:36:23', 0, 1, '1', NULL),
(17, 91357, 'scs', 24, '2024-01-13 22:40:49', 0, 0, '1', NULL),
(18, 91357, 'ok', 24, '2024-01-13 23:12:30', 2, 3, '1', NULL),
(19, 10, 'ok', 24, '2024-01-13 23:39:33', 0, 0, '1', NULL),
(20, 46647, 'ok', 24, '2024-01-13 23:40:44', 0, 3, '1', NULL),
(21, 46647, 'final approved', 24, '2024-01-13 23:42:35', 0, 1, '1', NULL),
(22, 11, 'okay', 723, '2024-01-13 23:50:11', 0, 0, '1', NULL),
(23, 61200, 'recheck', 24, '2024-01-13 23:53:32', 0, 3, '1', NULL),
(24, 61200, 'okay', 24, '2024-01-13 23:57:59', 0, 1, '1', NULL),
(25, 65655, 'okokookok', 723, '2024-01-15 20:09:12', 0, 0, '1', NULL),
(26, 11165, 'ok', 723, '2024-01-17 23:59:58', 0, 0, '1', NULL),
(27, 11165, 'Cancelled', 427, '2024-01-18 00:09:20', 1, 6, '1', NULL),
(28, 25444, 'klindly confirm the jd', 723, '2024-02-03 21:15:18', 0, 0, '1', NULL),
(29, 15, 'asfasdf kindly approve', 724, '2024-02-03 21:18:25', 0, 0, '1', NULL),
(30, 16, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaabbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb', 723, '2024-02-03 21:22:44', 0, 0, '1', NULL),
(31, 60364, 'ok hold on', 24, '2024-02-03 21:36:16', 0, 3, '1', NULL),
(32, 16561, 'asaas', 24, '2024-02-03 21:38:02', 0, 3, '1', NULL),
(33, 60364, 'wait', 1, '2024-02-03 22:19:59', 1, 3, '1', NULL),
(34, 60364, 'wait', 584, '2024-02-03 22:24:17', 2, 3, '1', NULL),
(35, 60364, 'asdfasdf', 427, '2024-02-03 22:28:40', 3, 3, '1', NULL),
(36, 60364, 'zczcxvzc', 427, '2024-02-03 22:35:01', 0, 1, '1', NULL),
(37, 60995, 'testing123', 723, '2024-02-03 22:45:36', 0, 0, '1', NULL),
(38, 65655, 'dfzvadf', 24, '2024-02-03 22:48:58', 0, 6, '1', NULL),
(39, 60995, 'gsdfgvsfd', 24, '2024-02-03 22:52:00', 0, 6, '1', NULL),
(40, 25444, 'oklksdnkl', 1, '2024-02-03 23:09:17', 1, 6, '1', NULL),
(41, 25444, 'Cancelled', 427, '2024-02-05 16:01:24', 1, 6, '1', NULL),
(42, 32712, 'sdfcaSEfsa', 724, '2024-02-05 17:33:19', 0, 0, '1', NULL),
(43, 31475, 'testing 234567890', 724, '2024-02-06 00:06:41', 0, 0, '1', NULL),
(44, 57174, 'okkk', 723, '2024-02-07 16:54:30', 0, 0, '1', NULL),
(45, 18533, 'TESTING 123', 724, '2024-02-07 17:45:28', 0, 0, '1', NULL),
(46, 81655, 'KINDLY CO OPERATE', 724, '2024-02-07 17:57:24', 0, 0, '1', NULL),
(47, 60364, 'Cancelled', 1, '2024-02-21 22:16:42', 0, 6, '1', NULL),
(48, 59964, 'done', 24, '2024-02-27 23:26:22', 0, 0, '1', 'Raised'),
(49, 59964, 'eefef', 74, '2024-02-27 23:29:50', 0, 3, '1', 'Recheck Request'),
(50, 69293, 'okkkk', 24, '2024-02-27 23:48:55', 0, 0, '1', 'Raised'),
(51, 19875, 'iuloiloi', 24, '2024-02-28 17:08:23', 0, 0, '1', 'Raised'),
(52, 29595, 'hyt', 723, '2024-02-28 20:29:39', 0, 0, '1', 'Raised'),
(53, 19875, 'ereer', 74, '2024-02-28 20:30:40', 0, 3, '1', 'Recheck Request'),
(54, 19875, 'okkk', 74, '2024-02-28 20:53:56', 0, 3, '1', 'Recheck Request'),
(55, 29595, 'grgrt', 24, '2024-02-28 21:36:30', 0, 3, '1', 'Recheck Request'),
(56, 19875, 'tgtgtt', 74, '2024-02-28 21:38:30', 0, 3, '1', 'Recheck Request'),
(57, 19875, 'ededeede', 74, '2024-02-28 21:51:39', 0, 3, '1', 'Recheck Request'),
(58, 16632, 'MFXpg3TM4Q', 723, '2024-02-28 22:25:57', 0, 0, '1', 'Raised'),
(59, 19875, 'erfreerf', 74, '2024-02-28 22:26:57', 0, 3, '1', 'Recheck Request'),
(60, 80202, 'rUYlrrqQsv', 723, '2024-02-28 22:29:17', 0, 0, '1', 'Raised'),
(61, 89351, 'xjtY7q80Bi', 723, '2024-02-28 22:31:21', 0, 0, '1', 'Raised'),
(62, 89351, 'okkkk', 24, '2024-02-28 22:53:33', 0, 3, '1', 'Recheck Request'),
(63, 62724, 'egegregerggr', 723, '2024-02-28 22:57:18', 0, 0, '1', 'Raised'),
(64, 47254, 'rtreterter', 723, '2024-02-28 23:29:12', 0, 0, '1', 'Raised'),
(65, 47254, 'okkkkkk', 24, '2024-02-28 23:30:15', 0, 6, '1', 'Rejected'),
(66, 29595, 'yuiiuiu', 24, '2024-02-28 23:30:32', 1, 2, '1', 'in progress'),
(67, 51427, 'thrthr', 723, '2024-02-28 23:37:54', 0, 0, '1', 'Raised'),
(68, 51427, 'jukky', 24, '2024-02-28 23:38:53', 0, 3, '1', 'Recheck Request'),
(69, 51427, '', 723, '2024-02-28 23:39:40', 0, 0, '1', 'Raised'),
(70, 51427, 'hjhgjgh', 24, '2024-02-28 23:39:55', 0, 4, '1', 'Recheck Request'),
(71, 16632, 'dfdffg', 24, '2024-02-28 23:41:19', 1, 2, '1', 'in progress'),
(72, 59602, 'added new jd', 24, '2024-02-29 15:52:27', 0, 0, '1', 'Raised'),
(73, 59602, 'okkkkk', 74, '2024-02-29 06:30:59', 1, 2, '1', '1st Stage Approved'),
(74, 49538, 'testing by sabita', 724, '2024-02-29 16:35:38', 0, 0, '1', 'Raised'),
(75, 61658, 'asdfasd test', 723, '2024-02-29 16:38:17', 0, 0, '1', 'Raised'),
(76, 59602, 'ok', 579, '2024-02-29 17:03:51', 1, 2, '1', '2nd Stage Approved'),
(77, 59602, 'okkkkkkkkkkkkkkkkkkk', 1, '2024-02-29 17:06:45', 1, 2, '1', '3rd Stage Approved'),
(78, 59602, 'fgdfghtdf', 427, '2024-02-29 17:07:29', 0, 1, '1', 'Final Stage Approved'),
(79, 49538, 'zcxzcxc', 579, '2024-02-29 17:21:34', 1, 2, '1', '1st Stage Approved'),
(80, 61658, 'zcxvzxvsed', 579, '2024-02-29 17:21:56', 0, 4, '1', 'Recheck Request'),
(81, 49538, 'zxcvzxc', 545, '2024-02-29 17:24:15', 1, 3, '1', 'Recheck Request'),
(82, 49538, '', 724, '2024-02-29 17:25:44', 0, 0, '1', 'Raised'),
(83, 61658, 'zdv dfvadff', 579, '2024-02-29 17:32:35', 1, 2, '1', '1st Stage Approved'),
(84, 61658, 'dsfda', 545, '2024-02-29 17:33:33', 1, 4, '1', 'Recheck Request'),
(85, 61658, 'adfasf', 545, '2024-02-29 17:34:19', 1, 2, '1', '2nd Stage Approved'),
(86, 49538, 'zcvzdads', 579, '2024-02-29 17:35:33', 1, 2, '1', '1st Stage Approved'),
(87, 61658, 'test', 1, '2024-02-29 17:39:00', 2, 4, '1', 'Recheck Request'),
(88, 61658, 'adsfas', 1, '2024-02-29 17:39:34', 1, 2, '1', '3rd Stage Approved'),
(89, 61658, 'asdfasd', 24, '2024-02-29 17:40:09', 3, 4, '1', 'Recheck Request'),
(90, 61658, 'adsfads', 24, '2024-02-29 17:40:33', 0, 1, '1', 'Final Stage Approved'),
(91, 49538, 'adfaewf', 545, '2024-02-29 17:44:05', 1, 3, '1', 'Recheck Request'),
(92, 49538, '', 724, '2024-02-29 17:44:41', 0, 0, '1', 'Raised'),
(93, 49538, '', 724, '2024-02-29 17:44:41', 0, 0, '1', 'Raised'),
(94, 49538, 'sdfasd', 579, '2024-02-29 17:46:21', 1, 2, '1', '1st Stage Approved'),
(95, 49538, 'asdfasdf', 545, '2024-02-29 17:46:49', 1, 2, '1', '2nd Stage Approved'),
(96, 49538, 'sdzfgsd', 1, '2024-02-29 17:47:18', 2, 3, '1', 'Recheck Request'),
(97, 49538, '', 724, '2024-02-29 17:47:33', 0, 0, '1', 'Raised'),
(98, 49538, 'dsfasdf', 579, '2024-02-29 17:48:06', 1, 2, '1', '1st Stage Approved'),
(99, 49538, 'sdfads', 545, '2024-02-29 17:48:23', 1, 2, '1', '2nd Stage Approved'),
(100, 49538, 'fdsgsdfg', 1, '2024-02-29 17:49:14', 1, 2, '1', '3rd Stage Approved'),
(101, 49538, 'dfsdfg', 24, '2024-02-29 17:49:34', 3, 3, '1', 'Recheck Request'),
(102, 54557, 'zcxvzxc', 723, '2024-02-29 17:50:41', 0, 0, '1', 'Raised'),
(103, 29174, 'fdvsdfv', 723, '2024-02-29 17:51:37', 0, 0, '1', 'Raised'),
(104, 58279, 'adsfads', 724, '2024-02-29 17:53:07', 0, 0, '1', 'Raised'),
(105, 55575, 'adsfa', 724, '2024-02-29 17:53:26', 0, 0, '1', 'Raised'),
(106, 54557, 'asdfa', 579, '2024-02-29 17:53:56', 1, 2, '1', '1st Stage Approved'),
(107, 29174, 'sdavasd', 579, '2024-02-29 17:54:09', 1, 2, '1', '1st Stage Approved'),
(108, 58279, 'dfsgsdf', 579, '2024-02-29 17:54:19', 1, 2, '1', '1st Stage Approved'),
(109, 55575, 'sdfgsdf', 579, '2024-02-29 17:54:33', 0, 6, '1', 'Rejected'),
(110, 54557, 'adsfad', 545, '2024-02-29 17:54:59', 1, 2, '1', '2nd Stage Approved'),
(111, 58279, 'asdfasd', 545, '2024-02-29 17:55:12', 1, 2, '1', '2nd Stage Approved'),
(112, 29595, 'asdfas', 545, '2024-02-29 17:55:25', 1, 6, '1', 'Rejected'),
(113, 29174, 'asdfa', 545, '2024-02-29 17:55:37', 1, 6, '1', 'Rejected'),
(114, 54557, 'zdsvcads', 1, '2024-02-29 17:55:52', 1, 2, '1', '3rd Stage Approved'),
(115, 58279, 'dfvsdf', 1, '2024-02-29 17:56:23', 2, 6, '1', 'Rejected'),
(116, 54557, 'sdfgerasdf', 24, '2024-02-29 17:56:47', 3, 6, '1', 'Rejected'),
(117, 75570, 'dvs', 591, '2024-03-05 16:03:51', 0, 0, '1', 'Raised'),
(118, 75570, '6i7tjyrht', 24, '2024-03-05 16:06:32', 0, 1, '1', 'Final Stage Approved'),
(119, 92585, 'yretth', 591, '2024-03-05 17:17:45', 0, 0, '1', 'Raised'),
(120, 92585, 'r3w', 24, '2024-03-05 17:20:35', 0, 3, '1', 'Recheck Request'),
(121, 92585, '', 591, '2024-03-05 17:25:46', 0, 0, '1', 'Raised'),
(122, 92585, 'ok', 24, '2024-03-05 20:53:41', 0, 1, '1', 'Final Stage Approved'),
(123, 21229, 'ok', 24, '2024-04-18 15:51:05', 0, 1, '1', 'Final Stage Approved'),
(124, 53364, 'ok', 24, '2024-04-18 16:06:00', 0, 1, '1', 'Final Stage Approved'),
(125, 25572, '5525', 24, '2024-04-18 16:23:14', 0, 1, '1', 'Final Stage Approved'),
(126, 22426, 'pp', 723, '2024-05-29 11:59:00', 0, 0, '1', 'Raised'),
(127, 38665, 'rgrgfr', 723, '2024-05-29 12:02:29', 0, 0, '1', 'Raised'),
(128, 32712, 'okkk', 24, '2024-06-05 15:46:59', 0, 1, '1', 'Final Stage Approved'),
(129, 38665, 'okkk', 24, '2024-06-25 14:44:38', 0, 1, '1', 'Final Stage Approved'),
(130, 22426, 'okkk', 24, '2024-06-25 14:44:49', 0, 1, '1', 'Final Stage Approved'),
(131, 39736, 'okkkkk', 723, '2024-06-25 14:58:31', 0, 0, '1', 'Raised'),
(132, 39736, 'ok', 24, '2024-06-25 14:59:20', 0, 1, '1', 'Final Stage Approved'),
(133, 93270, 'fgfh', 723, '2024-06-25 16:45:42', 0, 0, '1', 'Raised'),
(134, 93270, 'okkkk', 24, '2024-06-25 16:46:31', 0, 1, '1', 'Final Stage Approved'),
(135, 87644, 'TEST', 723, '2024-07-15 12:10:20', 0, 0, '1', 'Raised'),
(136, 87644, 'OK', 24, '2024-07-15 12:11:20', 0, 1, '1', 'Final Stage Approved'),
(137, 78526, 'D', 723, '2024-07-15 12:12:12', 0, 0, '1', 'Raised'),
(138, 72196, 'test', 591, '2024-07-15 12:41:48', 0, 0, '1', 'Raised'),
(139, 72196, 'ok', 24, '2024-07-15 12:42:12', 0, 1, '1', 'Final Stage Approved'),
(140, 48094, 'okkk', 723, '2024-07-15 12:43:05', 0, 0, '1', 'Raised'),
(141, 48094, 'okkk', 24, '2024-07-15 12:44:52', 0, 1, '1', 'Final Stage Approved'),
(142, 96331, 'okokok', 591, '2024-07-26 16:35:00', 0, 0, '1', 'Raised'),
(143, 96331, 'okkkkkk', 24, '2024-07-26 16:36:56', 0, 1, '1', 'Final Stage Approved'),
(144, 85879, 'TEST', 723, '2024-08-17 16:30:18', 0, 0, '1', 'Raised'),
(145, 85879, 'DDD', 24, '2024-08-17 16:30:41', 0, 1, '1', 'Final Stage Approved'),
(146, 32587, 'ddw', 24, '2024-09-03 17:50:37', 0, 0, '1', 'Raised'),
(147, 94124, 'hjh', 24, '2024-09-04 06:26:55', 0, 0, '1', 'Raised');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_jd_action_msg`
--
ALTER TABLE `hr_jd_action_msg`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_jd_action_msg`
--
ALTER TABLE `hr_jd_action_msg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
