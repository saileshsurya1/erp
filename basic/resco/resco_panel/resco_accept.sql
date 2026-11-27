-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2021 at 08:31 AM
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
-- Table structure for table `resco_accept`
--

CREATE TABLE `resco_accept` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(255) NOT NULL,
  `attach_file` varchar(255) NOT NULL,
  `attach_other` varchar(255) NOT NULL,
  `accept_status` enum('0','1') NOT NULL,
  `remark` text NOT NULL,
  `status` enum('1','0') NOT NULL,
  `created_on` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `resco_accept`
--

INSERT INTO `resco_accept` (`id`, `unique_id`, `attach_file`, `attach_other`, `accept_status`, `remark`, `status`, `created_on`) VALUES
(2, '202106300940340', 'Adobe Scan 14-Jan-2021-1625058214.pdf', 'Akash Mohanty-1625058214.pdf', '1', 'ooooo', '1', '2021-06-30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `resco_accept`
--
ALTER TABLE `resco_accept`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `resco_accept`
--
ALTER TABLE `resco_accept`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
