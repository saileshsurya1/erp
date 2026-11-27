-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2024 at 06:21 AM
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
-- Table structure for table `pur_vendor_assessment_references`
--

CREATE TABLE `pur_vendor_assessment_references` (
  `id` int(11) NOT NULL,
  `main_ref_id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_info` varchar(255) NOT NULL,
  `client_relationship` varchar(255) NOT NULL,
  `project_details` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pur_vendor_assessment_references`
--

INSERT INTO `pur_vendor_assessment_references` (`id`, `main_ref_id`, `client_name`, `client_info`, `client_relationship`, `project_details`, `created_at`, `status`) VALUES
(5, 2, 'Herrod Melendez', 'In reprehenderit om', 'Harum labore anim es', 'Rerum officiis in do', '2024-11-23 11:31:07', '1'),
(6, 3, 'Wayne Deleon', 'Cupiditate et vero v', 'Voluptatem quia duc', 'Doloribus libero aut', '2024-11-23 11:34:57', '1'),
(7, 4, 'Clarke Buckley', 'Accusantium dolores ', 'Eum elit et facere ', 'Quisquam quia volupt', '2024-11-23 11:35:21', '1'),
(8, 5, 'Ocean Torres', 'Facilis provident i', 'Rerum magni quaerat ', 'Perspiciatis iste m', '2024-11-23 11:36:06', '1'),
(9, 6, 'Chava Rush', 'Blanditiis ullam ips', 'Commodo sunt enim e', 'Sit iure culpa quia ', '2024-11-23 11:43:17', '1'),
(10, 7, 'Chava Rush', 'Blanditiis ullam ips', 'Commodo sunt enim e', 'Sit iure culpa quia ', '2024-11-23 11:44:54', '1'),
(11, 8, 'Kirsten Orr', 'Quis excepturi incid', 'Omnis molestiae cons', 'Tempora assumenda ve', '2024-11-23 11:45:08', '1'),
(12, 9, 'Kevin Mcdowell', 'Soluta laudantium s', 'Nulla possimus maxi', 'Consectetur nihil co', '2024-11-25 05:31:22', '1'),
(13, 9, 'Hammett Lucas', 'Autem fuga Enim ips', 'Velit est ad anim ut', 'Modi est ab est qui ', '2024-11-25 05:31:23', '1'),
(14, 9, 'Julian Benton', 'Magni placeat quae ', 'Dolore dolorem digni', 'Reiciendis earum qui', '2024-11-25 05:31:23', '1'),
(15, 9, 'Rhoda Randall', 'Et et consequat Sus', 'Quaerat doloribus co', 'Nisi consectetur qu', '2024-11-25 05:31:23', '1'),
(16, 9, 'Claire Figueroa', 'In inventore ut repe', 'Officiis fugiat qui', 'Exercitationem iusto', '2024-11-25 05:31:23', '1'),
(17, 10, 'Hammett Lucas', 'Autem fuga Enim ips', 'Velit est ad anim ut', 'Modi est ab est qui ', '2024-11-25 06:27:16', '1'),
(18, 10, 'Julian Benton', 'Magni placeat quae ', 'Dolore dolorem digni', 'Reiciendis earum qui', '2024-11-25 06:27:16', '1'),
(19, 10, 'Rhoda Randall', 'Et et consequat Sus', 'Quaerat doloribus co', 'Nisi consectetur qu', '2024-11-25 06:27:16', '1'),
(20, 10, 'Claire Figueroa', 'In inventore ut repe', 'Officiis fugiat qui', 'Exercitationem iusto', '2024-11-25 06:27:16', '1'),
(21, 11, 'Julian Benton', 'Magni placeat quae ', 'Dolore dolorem digni', 'Reiciendis earum qui', '2024-11-25 06:41:06', '1'),
(22, 11, 'Rhoda Randall', 'Et et consequat Sus', 'Quaerat doloribus co', 'Nisi consectetur qu', '2024-11-25 06:41:06', '1'),
(23, 11, 'Claire Figueroa', 'In inventore ut repe', 'Officiis fugiat qui', 'Exercitationem iusto', '2024-11-25 06:41:06', '1'),
(24, 12, 'Mark Cardenas', 'Do cum sit molestiae', 'Rerum placeat esse ', 'Eligendi est aliqua', '2024-11-25 09:03:52', '1'),
(25, 12, 'Honorato Randall', 'Laborum inventore qu', 'Iure fugiat reprehe', 'Nihil ex non omnis c', '2024-11-25 09:03:53', '1'),
(26, 12, 'Paula Carr', 'Placeat dolorem qui', 'Quasi tempore nostr', 'Consequat Vero fugi', '2024-11-25 09:03:53', '1'),
(39, 13, 'Taylor Jennings', 'Consequatur Aliquid', 'Rerum maiores a tota', 'Elit molestiae cumq', '2024-11-26 09:04:41', '1'),
(40, 13, 'Tanisha Reynolds', 'Alias perspiciatis ', 'Voluptatem quia duc', 'gdfgfgfgfd', '2024-11-26 09:04:42', '1'),
(41, 13, 'Meredith Whitley', 'In reprehenderit om', 'Eum elit et facere ', 'ddddddddfg', '2024-11-26 09:04:42', '1'),
(42, 13, '', '', '', '', '2024-11-26 09:04:43', '1'),
(43, 13, '', '', '', '', '2024-11-26 09:04:44', '1'),
(44, 13, '', '', '', '', '2024-11-26 09:04:44', '1'),
(45, 1, 'Meredith Whitley', 'Alias perspiciatis ', 'Dolore voluptas aut ', 'Quae error quo aut p', '2024-11-26 09:17:55', '1'),
(46, 1, 'Fatima Wilkinson', 'Iste sunt ut labore ', 'Animi minima cumque', 'Impedit in repellen', '2024-11-26 09:17:56', '1'),
(47, 1, 'Wing Davenport', 'Omnis necessitatibus', 'Rerum tenetur maxime', 'Laborum Sed optio ', '2024-11-26 09:17:56', '1'),
(48, 1, 'Zenaida Camacho', 'Nisi qui excepteur r', 'Voluptatem unde eaqu', 'Consequatur exercita', '2024-11-26 09:17:57', '1'),
(49, 1, '', '', '', '', '2024-11-26 09:17:57', '1'),
(50, 14, 'Brock Roach', 'Quis consectetur inc', 'Sit aliquid reicien', 'Nisi excepteur sit v', '2024-11-27 04:56:30', '1'),
(51, 14, 'Clarke Buckley', 'Accusantium dolores ', 'Harum labore anim es', 'trytry', '2024-11-27 04:56:30', '1'),
(52, 14, 'Meredith Whitley', 'In reprehenderit om', 'Voluptatem quia duc', 'tytryrty', '2024-11-27 04:56:30', '1'),
(54, 15, 'Leroy Combs', 'Facilis molestias cu', 'Vel ipsum quia aliq', 'Eligendi modi fuga ', '2024-11-27 05:14:57', '1'),
(55, 15, '', '', '', '', '2024-11-27 05:14:57', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pur_vendor_assessment_references`
--
ALTER TABLE `pur_vendor_assessment_references`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pur_vendor_assessment_references`
--
ALTER TABLE `pur_vendor_assessment_references`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
