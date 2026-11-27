-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 02:02 PM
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
-- Table structure for table `prj_organisation`
--

CREATE TABLE `prj_organisation` (
  `id` int(11) NOT NULL,
  `organisation` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `ltrhead_image` varchar(200) NOT NULL,
  `stmp_id_pic` varchar(200) NOT NULL,
  `cin_no` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_organisation`
--

INSERT INTO `prj_organisation` (`id`, `organisation`, `description`, `ltrhead_image`, `stmp_id_pic`, `cin_no`, `created_on`, `status`) VALUES
(0, 'Others', 'n/a', '', '', '', '2019-08-07 14:57:21', '1'),
(1, 'Surya International', 'Solar Company', 'image_surya-16564851145605.png', '', '', '2019-08-07 14:57:21', '1'),
(2, 'Suryam International Private Limited', 'Solar company', 'image_suryam-16564851329321.png', 'Suryam International Pvt Ltd-16944295766465.png', 'U40106OR2015PTC019480', '2019-08-07 15:12:53', '1'),
(3, 'Wattplus Energy Pvt Ltd', 'NA', 'wattplus-16564851507681.png', 'Wattplus Energy Pvt Ltd-16944296927125.png', 'U40108DL2017PTC323813', '2020-10-07 12:32:29', '1'),
(4, 'Surya International Enterprise Private Limited', 'Solar EPC Organisation', 'SIEPL-16941796587768.png', 'suryainternational-16941524917410.png', 'U41000OR2021PTC036281', '2021-06-01 13:07:52', '1'),
(5, 'IYRO INDUSTRIES PRIVATE LIMITED', 'Manufacturing', '', '', 'U25209TZ2021PTC036263', '2021-12-18 14:46:19', '1'),
(6, 'Moneymela Fintech pvt. Ltd', ' Fin-tech', '', '', 'U65990OR2019PTC031119', '2021-12-18 14:46:50', '1'),
(7, 'Solarative solution pvt ltd ', 'EPC', 'sloartive-16564851704133.png', '', 'U29309JH2019PTC012750', '2022-02-10 10:38:48', '1'),
(8, 'WATTPLUS INFRA PVT LTD', 'EPC', 'wattplus-16564851507681.png', '', 'U40300HR2018PTC076356', '2022-03-03 11:39:03', '1'),
(9, 'SURYA CEF JV', 'EPC', '', '', '', '2022-03-03 11:43:42', '1'),
(10, 'Surya Infrastructure', 'EPC', 'Surya Infrastructure-16572025453674.jpg', '', '', '2022-07-07 19:32:25', '1'),
(11, 'ASVA INNOVATION', 'VILL-RASALPUR, POST-MANPUR , BUNIYADGANJ, THANA- MUFFASIL, GAYA, BIHAR- 823003\r\nEmail: asva.innovation@gmail.com, Mob: 8308404568', '', '', '', '2022-08-20 17:16:49', '1'),
(12, 'SIIPL-SIEPL JV', 'JV OF STANDARD INFRATECH INDIA PRIVATE LIMITED & SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED', 'SIIPL SIEPL JV-16871798365536.png', '', '', '2023-06-19 18:33:56', '1'),
(13, 'surya', 'surya', '', '', '', '0000-00-00 00:00:00', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prj_organisation`
--
ALTER TABLE `prj_organisation`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prj_organisation`
--
ALTER TABLE `prj_organisation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
