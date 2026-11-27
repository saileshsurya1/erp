-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2023 at 07:43 AM
-- Server version: 10.1.28-MariaDB
-- PHP Version: 5.6.32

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
-- Table structure for table `target_mstr_setting`
--

CREATE TABLE `target_mstr_setting` (
  `id` int(100) NOT NULL,
  `code` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `value` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `time` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `target_mstr_setting`
--

INSERT INTO `target_mstr_setting` (`id`, `code`, `title`, `value`, `created_by`, `time`) VALUES
(2, 'abc', 'hgfhghg', 'kjiyhkghk', 0, '2023-04-24 18:30:00.000000'),
(5, '', '', 'ggggg', 0, '2023-04-24 18:30:00.000000'),
(8, '', '', 'gggggg', 0, '2023-04-24 18:30:00.000000'),
(9, '', '', 'ffffffff', 0, '2023-04-24 18:30:00.000000'),
(10, '', '', 'fefefefef', 0, '2023-04-25 09:53:59.819830'),
(12, '', '', 'rrrrrrrrr', 0, '2023-04-25 10:06:04.725808'),
(15, '', '', 'dfdf', 0, '2023-04-25 10:40:52.529177'),
(16, '', '', 'rtertrt', 0, '2023-04-25 10:43:29.420524'),
(17, '', '', 'fdfdfdf', 0, '2023-04-25 10:44:05.854570'),
(18, '', '', 'jjjjjjjj', 0, '2023-04-25 10:47:47.060384'),
(19, '', '', 'East', 0, '2023-04-25 10:52:28.158418'),
(20, '', '', 'rerew', 0, '2023-04-25 10:55:49.435626'),
(21, '', '', 'zzzzzzzzzz', 0, '2023-04-25 11:24:40.757614'),
(22, '', '', 'mnbnmbn', 0, '2023-04-25 11:25:42.061120'),
(23, '', '', 'nnn', 0, '2023-04-25 11:40:02.554173'),
(24, '', '', 'ewyrtertuwertuer', 0, '2023-04-25 11:56:28.882164'),
(25, '', '', 'mmnmnmnb', 0, '2023-04-25 12:04:32.143692'),
(26, '', '', '', 0, '0000-00-00 00:00:00.000000'),
(27, '', '', '', 0, '0000-00-00 00:00:00.000000'),
(28, '', '', '', 0, '0000-00-00 00:00:00.000000'),
(29, '', '', '', 0, '0000-00-00 00:00:00.000000'),
(30, '', '', '', 0, '0000-00-00 00:00:00.000000'),
(31, '', '', '', 0, '2023-04-26 04:37:32.333538');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `target_mstr_setting`
--
ALTER TABLE `target_mstr_setting`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `target_mstr_setting`
--
ALTER TABLE `target_mstr_setting`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
