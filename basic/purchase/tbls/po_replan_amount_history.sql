-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 01, 2024 at 05:26 AM
-- Server version: 10.6.19-MariaDB
-- PHP Version: 8.3.11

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
-- Table structure for table `po_replan_amount_history`
--

CREATE TABLE `po_replan_amount_history` (
  `id` int(11) NOT NULL,
  `replan_id` int(11) DEFAULT NULL,
  `raise_prsn` int(11) DEFAULT NULL,
  `approval_status` int(11) DEFAULT NULL,
  `approval_stage` int(11) DEFAULT NULL,
  `stage_remark` varchar(100) DEFAULT NULL,
  `message` varchar(200) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `po_replan_amount_history`
--

INSERT INTO `po_replan_amount_history` (`id`, `replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES
(1, 1, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-03 11:03:05', '1'),
(2, 1, 74, 2, 1, 'Authorized', 'first stage cleared', '115.246.161.170', '2024-06-03 11:08:59', '1'),
(3, 1, 1, 3, 1, 'Recheck', 'again check', '115.246.161.170', '2024-06-03 11:10:00', '1'),
(4, 1, 74, 0, 0, 'Verified', 'Replanning Amount Verified', '115.246.161.170', '2024-06-03 12:18:41', '1'),
(5, 1, 74, 3, 0, 'Recheck', 'not appropriate', '115.246.161.170', '2024-06-03 12:21:11', '1'),
(6, 1, 74, 0, 0, 'Verified', 'Replanning Amount Verified', '115.246.161.170', '2024-06-03 12:49:04', '1'),
(7, 1, 74, 2, 1, 'Authorized', 'okkk approved', '115.246.161.170', '2024-06-03 12:49:49', '1'),
(8, 1, 1, 4, 1, 'Hold', 'okkkk', '115.246.161.170', '2024-06-03 12:53:30', '1'),
(9, 1, 1, 1, 0, 'Approval', 'ok released', '115.246.161.170', '2024-06-03 12:55:30', '1'),
(10, 2, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 10:19:58', '1'),
(11, 2, 74, 2, 1, 'Authorized', 'okkkk', '115.246.161.170', '2024-06-05 10:23:45', '1'),
(12, 2, 1, 1, 0, 'Approval', 'okkkkk', '115.246.161.170', '2024-06-05 10:29:48', '1'),
(13, 3, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 12:45:14', '1'),
(14, 4, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 14:53:36', '1'),
(15, 5, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:26:29', '1'),
(16, 6, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:26:57', '1'),
(17, 7, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:27:31', '1'),
(18, 8, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:28:38', '1'),
(19, 9, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:29:17', '1'),
(20, 10, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:29:40', '1'),
(21, 11, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:29:58', '1'),
(22, 12, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:30:22', '1'),
(23, 13, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.170', '2024-06-05 15:30:41', '1'),
(24, 4, 74, 2, 1, 'Authorized', 'fgfgd', '115.246.161.170', '2024-06-05 15:32:10', '1'),
(25, 3, 74, 2, 1, 'Authorized', 'okkk', '115.246.161.170', '2024-06-05 16:53:23', '1'),
(26, 11, 74, 2, 1, 'Authorized', 'okkk', '115.246.161.170', '2024-06-05 16:54:09', '1'),
(27, 13, 74, 2, 1, 'Authorized', 'okkkkk', '115.246.161.170', '2024-06-05 17:02:49', '1'),
(28, 5, 74, 2, 1, 'Authorized', 'okkkk', '115.246.161.170', '2024-06-05 17:10:00', '1'),
(29, 10, 74, 2, 1, 'Authorized', 'okkkk', '115.246.161.170', '2024-06-05 17:39:52', '1'),
(30, 3, 1, 1, 0, 'Approval', 'okkk', '115.246.161.170', '2024-06-05 17:41:35', '1'),
(31, 13, 1, 1, 0, 'Approval', 'okkk', '115.246.161.170', '2024-06-05 17:42:34', '1'),
(32, 11, 1, 1, 0, 'Approval', 'okkkkk', '115.246.161.170', '2024-06-05 17:45:00', '1'),
(33, 14, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.171', '2024-07-03 14:30:06', '1'),
(34, 14, 74, 2, 1, 'Authorized', 'ok', '115.246.161.171', '2024-07-03 14:31:17', '1'),
(35, 14, 1, 1, 0, 'Approval', 'ok', '115.246.161.171', '2024-07-03 14:33:08', '1'),
(36, 15, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.171', '2024-07-08 17:01:09', '1'),
(37, 15, 74, 2, 1, 'Authorized', 'Ok', '115.246.161.171', '2024-07-08 17:01:41', '1'),
(38, 15, 1, 1, 0, 'Approval', 'Ok', '115.246.161.171', '2024-07-08 17:04:29', '1'),
(39, 16, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-07-12 18:29:12', '1'),
(40, 16, 74, 3, 0, 'Recheck', 'okkkk recheck again', '125.22.105.132', '2024-07-12 18:33:30', '1'),
(41, 16, 74, 0, 0, 'Verified', 'Replanning Amount Verified', '125.22.105.132', '2024-07-12 18:38:48', '1'),
(42, 16, 74, 2, 1, 'Authorized', 'ok', '125.22.105.132', '2024-07-12 18:40:54', '1'),
(43, 16, 1, 6, 1, 'Rejected', 'ok', '125.22.105.132', '2024-07-12 18:41:38', '1'),
(44, 17, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-07-12 19:03:43', '1'),
(45, 18, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-07-12 19:12:52', '1'),
(46, 17, 74, 2, 1, 'Authorized', 'okkkkk', '125.22.105.132', '2024-07-13 10:06:51', '1'),
(47, 19, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.171', '2024-08-27 19:08:49', '1'),
(48, 19, 74, 2, 1, 'Authorized', 'Ok', '115.246.161.171', '2024-08-27 19:09:54', '1'),
(49, 19, 1, 1, 0, 'Approval', 'ok', '115.246.161.171', '2024-08-27 19:11:18', '1'),
(50, 18, 74, 2, 1, 'Authorized', 'Ok', '115.246.161.171', '2024-09-02 13:24:46', '1'),
(51, 18, 1, 1, 0, 'Approval', 'Ok', '115.246.161.171', '2024-09-02 13:26:18', '1'),
(52, 20, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-09-24 12:15:10', '1'),
(53, 20, 1, 1, 0, 'Approval', 'ok', '125.22.105.132', '2024-09-24 12:18:18', '1'),
(54, 21, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-09-24 16:00:54', '1'),
(55, 21, 1, 1, 0, 'Approval', 'ok', '125.22.105.132', '2024-09-24 16:06:11', '1'),
(56, 22, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-09-24 16:17:25', '1'),
(57, 22, 1, 1, 0, 'Approval', 'ok', '125.22.105.132', '2024-09-24 16:31:23', '1'),
(58, 23, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '125.22.105.132', '2024-09-24 18:09:45', '1'),
(59, 23, 1, 1, 0, 'Approval', 'OK', '125.22.105.132', '2024-09-24 18:22:22', '1'),
(60, 24, 74, 0, 0, 'Raise', 'Replanning Amount Raised', '115.246.161.171', '2024-09-26 16:23:14', '1'),
(61, 24, 1, 1, 0, 'Approval', 'ok', '115.246.161.171', '2024-09-26 16:26:20', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `po_replan_amount_history`
--
ALTER TABLE `po_replan_amount_history`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `po_replan_amount_history`
--
ALTER TABLE `po_replan_amount_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
