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
-- Table structure for table `hr_common_holidays`
--

CREATE TABLE `hr_common_holidays` (
  `id` int(11) NOT NULL,
  `dated` date NOT NULL,
  `day` varchar(40) NOT NULL,
  `program` varchar(40) NOT NULL,
  `unique_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hr_common_holidays`
--

INSERT INTO `hr_common_holidays` (`id`, `dated`, `day`, `program`, `unique_id`) VALUES
(1, '2021-02-15', 'Monday', 'holi', '20210215124246'),
(2, '2021-02-17', 'Wednesday', 'puja', '20210215124246'),
(3, '2021-02-18', 'Thursday', 'dola', '20210216120001'),
(4, '2021-02-17', 'Wednesday', 'petyer dnc', '20210217114731'),
(5, '2021-01-26', 'Tuesday', 'REPUBLIC DAY', '20210220102710'),
(6, '2021-03-11', 'Thursday', 'MAHA SHIV RATRI', '20210220102710'),
(7, '2021-03-29', 'Monday', 'HOLI', '20210220102710'),
(8, '2021-06-15', 'Tuesday', 'RAJA SANKRANTI', '20210220102710'),
(9, '2021-07-12', 'Monday', 'RATH YATRA', '20210220102710'),
(10, '2021-09-10', 'Friday', 'GANESH CHATURTHI', '20210220102710'),
(11, '2021-10-02', 'Saturday', 'GANDHI & SHASTRI JAYANTI', '20210220102710'),
(12, '2021-10-14', 'Thursday', 'MAHA NAVAMI', '20210220102710'),
(13, '2021-10-15', 'Friday', 'VIJAYA DASAMI', '20210220102710'),
(14, '2021-11-04', 'Thursday', 'DIWALI', '20210220102710'),
(15, '2022-01-26', 'Wednesday', 'Republic Day', '20220430182335'),
(16, '2022-03-01', 'Tuesday', 'Maha Siva Ratri', '20220430182335'),
(17, '2022-03-19', 'Saturday', 'Holi', '20220430182335'),
(18, '2022-06-15', 'Wednesday', 'Raja Sankranti', '20220430182335'),
(19, '2022-07-01', 'Friday', 'Ratha Yatra', '20220430182335'),
(20, '2022-08-15', 'Monday', 'Independence Day', '20220430182335'),
(21, '2022-08-31', 'Wednesday', 'Ganesh Chaturthy', '20220430182335'),
(22, '2022-10-04', 'Tuesday', 'Maha Navami', '20220430182335'),
(23, '2022-10-05', 'Wednesday', 'Vijaya Dasami', '20220430182335'),
(24, '2022-10-24', 'Tuesday', 'Diwali', '20220430182335'),
(25, '2023-01-26', 'Thursday', 'Republic Day', '20230127161559'),
(26, '2023-02-18', 'Saturday', 'Maha Shivratri', '20230127161559'),
(27, '2023-03-08', 'Wednesday', 'Holi', '20230127161559'),
(28, '2023-06-20', 'Tuesday', 'Ratha Yatra', '20230127161559'),
(29, '2023-08-15', 'Tuesday', 'Independence Day', '20230127161559'),
(30, '2023-10-02', 'Monday', 'Gandhi Jayanti', '20230127161559'),
(31, '2023-10-23', 'Monday', 'Maha Navami', '20230127161559'),
(32, '2023-10-24', 'Tuesday', 'Vijay Dasami', '20230127161559'),
(33, '2023-01-26', 'Thursday', 'Republic Day', '20230206194014'),
(34, '2023-02-18', 'Saturday', 'Maha Shiva Ratri', '20230206194014'),
(35, '2023-03-08', 'Wednesday', 'Holi', '20230206194014'),
(36, '2023-06-20', 'Tuesday', 'Ratha Yatra', '20230206194014'),
(37, '2023-08-15', 'Tuesday', 'Independence Day', '20230206194014'),
(38, '2023-10-02', 'Monday', 'Gandhi Jayanti', '20230206194014'),
(39, '2023-10-23', 'Monday', 'Maha Navami', '20230206194014'),
(40, '2023-10-24', 'Tuesday', 'Viajay Dasami', '20230206194014'),
(41, '2023-09-07', 'Thursday', 'local festival', '20230921165641'),
(42, '2023-09-08', 'Friday', 'local festival', '20230921174708'),
(43, '2023-09-15', 'Friday', 'local festival', '20230921174708'),
(44, '2023-09-19', 'Tuesday', 'local festival', '20230921174708'),
(45, '2023-09-04', 'Monday', 'local festival', '20230921174708'),
(46, '2023-09-05', 'Tuesday', 'local festival', '20230921175051'),
(47, '2023-09-21', 'Thursday', 'local festival', '20230921175051'),
(48, '2023-09-09', 'Saturday', 'local festival', '20230921175051'),
(49, '2023-09-19', 'Tuesday', 'local festival', '20230921175051'),
(50, '2023-09-05', 'Tuesday', 'local festival', '20230921175053'),
(51, '2023-09-21', 'Thursday', 'local festival', '20230921175053'),
(52, '2023-09-09', 'Saturday', 'local festival', '20230921175053'),
(53, '2023-09-19', 'Tuesday', 'local festival', '20230921175053'),
(54, '2023-09-05', 'Tuesday', 'local festival', '20230921175158'),
(55, '2023-09-13', 'Wednesday', 'local festival', '20230921175158'),
(56, '2023-09-18', 'Monday', 'local festival', '20230921175158'),
(57, '2023-09-21', 'Thursday', 'local festival', '20230921175158'),
(58, '2023-09-06', 'Wednesday', 'TEST', '20230926155115'),
(59, '2023-09-12', 'Tuesday', 'TEST', '20230926163948'),
(60, '2023-09-09', 'Saturday', 'test', '20230926164134'),
(61, '2023-10-02', 'Monday', 'GANDHI JAYANTI', '20231019120631'),
(62, '2023-10-16', 'Monday', 'DASAHARA', '20231019120803'),
(63, '2023-10-02', 'Monday', 'GANDHI JAYANTI', '20231019121424'),
(64, '2023-11-13', 'Monday', 'local fest', '20231114163029'),
(65, '2023-11-13', 'Monday', 'test', '20231114171940'),
(66, '2023-11-13', 'Monday', 'ok', '20231114172240'),
(67, '2024-01-15', 'Monday', 'makar sankranti', '20240115122656');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_common_holidays`
--
ALTER TABLE `hr_common_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_common_holidays`
--
ALTER TABLE `hr_common_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
