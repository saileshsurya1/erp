-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 16, 2024 at 01:11 AM
-- Server version: 10.3.39-MariaDB
-- PHP Version: 8.1.26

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
-- Table structure for table `hr_addional_holidays`
--

CREATE TABLE `hr_addional_holidays` (
  `id` int(11) NOT NULL,
  `dated` date NOT NULL,
  `day` varchar(40) NOT NULL,
  `program` varchar(40) NOT NULL,
  `holiday_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_addional_holidays`
--

INSERT INTO `hr_addional_holidays` (`id`, `dated`, `day`, `program`, `holiday_id`) VALUES
(1, '2021-02-13', 'Wednesday', 'ctc strike', 1),
(2, '2021-02-20', 'Saturday', 'ssd', 1),
(3, '2021-02-17', 'Wednesday', 'puriholiday', 2),
(4, '2021-02-16', 'Tuesday', 'saraswati puja', 1),
(5, '2022-05-14', 'Saturday', 'Second Saturday ', 5),
(6, '2022-05-28', 'Saturday', '4th Saturday', 5),
(7, '2022-06-11', 'Saturday', '2nd Saturday', 5),
(8, '2022-06-25', 'Saturday', '4TH SATURDAY', 5),
(9, '2022-07-09', 'Saturday', '2ND Saturday', 5),
(10, '2022-07-23', 'Saturday', '4th Saturday', 5),
(11, '2022-08-13', 'Saturday', '2ND SATURDAY', 5),
(12, '2022-08-27', 'Saturday', '4TH SATURDAY', 5),
(13, '2022-12-30', 'Friday', 'Office Picnic', 5),
(14, '2022-12-31', 'Saturday', 'Office Picnic', 5),
(15, '2023-04-14', 'Friday', 'Factory Pujan', 6),
(16, '2023-04-14', 'Friday', 'Factory Pujan', 7),
(17, '2023-09-12', 'Tuesday', 'local festival', 8),
(18, '2023-09-15', 'Friday', 'local festival', 8),
(19, '2023-09-18', 'Monday', 'local festival', 8),
(20, '2023-09-20', 'Wednesday', 'local festival', 8),
(21, '2023-09-23', 'Saturday', 'TEST1', 13),
(22, '2023-09-09', 'Saturday', 'LOCAL FEST', 6),
(23, '2023-09-06', 'Wednesday', 'LOCAL FEST', 6),
(24, '2023-09-06', 'Wednesday', 'RTR', 6),
(26, '2023-07-05', 'Wednesday', 'xyz', 15),
(27, '2023-07-21', 'Friday', 'nnvnh', 15),
(28, '2024-01-16', 'Tuesday', 'extra', 22);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_addional_holidays`
--
ALTER TABLE `hr_addional_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_addional_holidays`
--
ALTER TABLE `hr_addional_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
