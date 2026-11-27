-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 03, 2024 at 06:55 AM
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
-- Table structure for table `hr_manpower_requisition`
--

DROP TABLE IF EXISTS `hr_manpower_requisition`;
CREATE TABLE `hr_manpower_requisition` (
  `id` int(11) NOT NULL,
  `jrno` int(11) DEFAULT NULL,
  `req_meb_id` int(11) DEFAULT NULL,
  `justi_req` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `indept_prom` varchar(255) DEFAULT NULL,
  `who_promotion` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `repo_person_id` int(11) DEFAULT NULL,
  `job_loc_id` int(11) DEFAULT 0,
  `created_on` datetime DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `expected_ctc` varchar(255) DEFAULT NULL,
  `high_qual` varchar(255) DEFAULT NULL,
  `experience` varchar(255) DEFAULT NULL,
  `expertise` varchar(255) DEFAULT NULL,
  `hier_level` varchar(255) DEFAULT NULL,
  `no_of_pos` int(11) DEFAULT NULL,
  `unique_id` varchar(200) DEFAULT NULL,
  `apprv_status` varchar(50) DEFAULT NULL,
  `status` enum('0','1') DEFAULT NULL,
  `is_job_des_added` varchar(30) DEFAULT NULL,
  `aprove_stage` int(11) DEFAULT NULL COMMENT '1= 1st,2=2nd,0=none',
  `approve_by` int(11) DEFAULT 0,
  `cancel_status` enum('0','1') NOT NULL DEFAULT '0',
  `cancel_by` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hr_manpower_requisition`
--

INSERT INTO `hr_manpower_requisition` (`id`, `jrno`, `req_meb_id`, `justi_req`, `location`, `indept_prom`, `who_promotion`, `dept_id`, `repo_person_id`, `job_loc_id`, `created_on`, `job_title`, `expected_ctc`, `high_qual`, `experience`, `expertise`, `hier_level`, `no_of_pos`, `unique_id`, `apprv_status`, `status`, `is_job_des_added`, `aprove_stage`, `approve_by`, `cancel_status`, `cancel_by`) VALUES
(1, 1, 427, ' dfdsfd', '1', 'New', 0, 2, 74, 0, '2023-09-18 12:14:37', 'sdfdsf', '23456', 'fdsfds', '1', 'frff', '4', 23, '94212', '6', '1', '', 0, 427, '0', NULL),
(2, 2, 2, 'Debitis ullamco anim', '20', 'New', 0, 7, 1, 0, '2023-09-18 17:49:34', 'Aut cupidatat pariat', 'Ipsum reiciendis se', 'Aperiam ut dolore om', 'Duis sed reprehender', 'Voluptatem Nam asper', '54', 8, '63533', '1', '1', 'Pending', 0, 2, '0', NULL),
(3, 3, 545, ' DFDF', '1', 'New', 0, 1, 0, 0, '2023-09-18 18:30:49', 'SFFSF', '10000', 'DFDF', '1', 'VFCV', '3', 1, '61185', '1', '1', 'Completed', 0, 724, '0', NULL),
(4, 4, 724, ' DFHDF', '1', 'New', 0, 1, 0, 0, '2023-09-18 18:36:18', 'DFEF', 'FERFE', 'FDF', 'DF', 'FGE', '2', 3, '82613', '1', '1', 'Completed', 0, 724, '0', NULL),
(5, 5, 482, 'Delectus praesentiu ', '8', 'New', 0, 2, 74, 0, '2023-09-18 19:11:46', 'Nulla tempor tempora', 'Culpa qui consectet', 'Autem esse aut quod', 'Omnis elit aliqua ', 'Rerum maiores totam ', '96', 2, '55836', '6', '1', '', 0, 427, '0', NULL),
(6, 6, 482, 'Quia qui harum ratio', '13', 'New', 0, 20, 74, 0, '2023-09-19 10:25:06', 'Dolor placeat cum i', 'Nesciunt culpa dolo', 'At eligendi rem eos ', 'Omnis expedita solut', 'Delectus dolor quis', '5', 7, '44150', '1', '1', '', 0, 724, '0', NULL),
(7, 7, 74, 'Quis aut ipsam neces', '16', 'New', 0, 14, 2, 0, '2023-09-19 11:06:19', 'Unde voluptates ad q', 'Ut explicabo Nemo a', 'Soluta ex accusantiu', 'Ad sequi ut eiusmod ', 'Earum ratione lorem ', '80', 15000, '69318', '1', '1', '', 0, 2, '0', NULL),
(8, 8, 2, 'Fugit officiis volu', '18', 'New', 0, 5, 2, 0, '2023-09-19 11:20:36', 'Aut nulla et molesti', 'Eos reiciendis tempo', 'Minim accusantium al', 'Est deserunt magnam', 'Cum neque labore dol', '72', 6, '62343', '1', '1', 'Pending', 0, 2, '0', NULL),
(9, 9, 482, 'Provident distincti', '7', 'New', 0, 18, 74, 0, '2023-09-19 17:02:24', 'Error ut anim molest', '66666', 'Eveniet quis in quo', 'Amet consectetur c', 'Fugiat autem eos r', '30', 8, '46067', '1', '1', '', 0, 1, '0', NULL),
(10, 10, 545, ' test', '1', 'New', 0, 1, 0, 0, '2023-09-22 10:07:38', 'graduate trainee', '15000', 'graduate', 'a+', 'excel', '3', 0, '71958', '1', '1', '', 0, 724, '0', NULL),
(11, 11, 545, ' tfrr', '2', 'New', 0, 6, 84, 0, '2023-09-22 10:30:42', 'fdff', '19000', '10th', 'c', 'fdgge', '1', 1, '51524', '1', '1', 'Completed', 0, 545, '0', NULL),
(12, 12, 72, ' ', '', 'New', 0, 0, 0, 0, '2023-09-26 10:20:27', '', '', '', '', '', '', 0, '23121', '1', '1', 'Pending', 0, 724, '0', NULL),
(13, 13, 72, ' test', '1', 'New', 0, 7, 0, 0, '2023-09-26 10:21:06', 'test for approval', '33', 'test', '21321', 'test', '3', 3, '57306', '6', '1', 'Cancelled', 0, 427, '0', NULL),
(14, 14, 2, ' ', '', 'New', 0, 0, 1, 0, '2023-09-26 11:30:24', '', '', '', '', '', '', 0, '92077', '1', '1', '', 0, 724, '0', NULL),
(15, 15, 74, 'Cillum magnam minus ', '7', 'New', 0, 2, 2, 0, '2023-09-26 12:10:22', 'Vel saepe minim sit ', 'Ipsum nisi dolor od', 'Dolores laudantium ', '10', 'Labore nostrum aut l', 'In molestiae quisqua', 86, '22697', '1', '1', 'Completed', 0, 2, '0', NULL),
(16, 16, 482, ' new jstification requirement  ', '1', 'New', 0, 6, 74, 0, '2023-09-29 10:52:08', 'php developer', '454545', 'btech', 'high', 'php', '77', 12, '11336', '1', '1', 'Pending', 0, 2, '0', NULL),
(17, 17, 427, 'Amet assumenda culp', '19', 'New', 0, 16, 74, 0, '2023-09-29 12:48:26', 'Pariatur Qui cupida', 'Est veritatis velit', 'Et non dicta nihil e', 'Sed ducimus delenit', 'Facere nemo aut illo', '9', 5, '72584', '1', '1', 'Completed', 0, 2, '0', NULL),
(18, 18, 427, ' new test', '13', 'New', 0, 7, 74, 0, '2023-09-29 14:38:46', 'test job', '90909090', 'test', 'test', 'test', '90', 0, '71617', '1', '1', 'Completed', 0, 2, '0', NULL),
(19, 19, 427, 'aaaaaaaaaaa', '22', 'New', 0, 15, 74, 0, '2023-09-30 10:11:20', 'aaaaaaa', '111111', 'aaaaaaaa', 'aaa', 'aaaa', '11', 11, '99620', '1', '1', 'Pending', 0, 2, '0', NULL),
(20, 20, 74, ' new test', '11', 'New', 0, 12, 2, 0, '2023-10-03 10:28:59', 'php developer', '10000', 'btech', 'high', 'php', '10', 10, '18056', '1', '1', 'Completed', 0, 2, '0', NULL),
(21, 21, 545, ' test ', '1', 'New', 0, 11, 84, 0, '2023-10-03 17:16:53', 'tttest', '24000', 'master', 'a+', 'mba', '3', 3, '43256', '6', '1', '', 1, 1, '0', NULL),
(22, 22, 545, ' for requirement', '3', 'New', 0, 18, 84, 0, '2023-10-06 16:52:13', 'test', '17000', 'graduation', '2', 'ok', '3', 0, '56080', '1', '1', 'Pending', 0, 545, '0', NULL),
(23, 23, 545, 'TEST ', '3', 'New', 0, 6, 84, 0, '2023-10-06 17:13:08', 'VOLUNTEER', '15000', '10TH', 'TEST', 'GOOD BEHAVIOUR', '3', 0, '84390', '1', '1', 'Pending', 0, 84, '0', NULL),
(24, 24, 545, ' for the IT department    in one week', '1', 'New', 0, 1, 84, 0, '2023-10-21 11:04:00', 'Graduate Trainee', '15000', '+3', 'a', 'excel with word', '3', 2, '62788', '1', '1', 'Completed', 0, 1, '0', NULL),
(25, 25, 545, 'Need a Develper', '1', 'New', 0, 5, 72, 0, '2023-10-21 11:06:21', 'PHP Devloper', '20000', 'MCA', 'aa', 'PHP', '2', 1, '43464', '1', '1', 'Pending', 0, 724, '0', NULL),
(26, 26, 545, ' test', '1', 'New', 0, 0, 84, 0, '2023-10-21 13:16:51', 'test1', '25000', 'graduate', 'h', 'html', '5', 3, '66982', '6', '1', '', 0, 84, '0', NULL),
(27, 27, 74, 'test requirement', '1', 'New', 0, 1, 545, 0, '2023-11-06 14:23:45', 'php developer', '15000', 'btech', 'high', 'php', '11', 12, '25527', '1', '1', '', 0, 724, '0', NULL),
(28, 28, 74, ' urgent requirement test', '1', 'New', 0, 1, 2, 0, '2023-11-14 12:32:39', 'python developer', '100000', 'mca', '20 months', 'python', 'High', 100, '83536', '1', '1', 'Pending', 0, 1, '0', NULL),
(29, 29, 74, 'Eligendi commodi exp', '14', 'New', 0, 11, 90, 0, '2023-11-21 16:30:29', 'Consectetur sed repr', 'Distinctio Ad anim ', 'Voluptas sed amet d', '7', 'Et voluptatem evenie', 'Aute nobis laboriosa', 19, '80865', '6', '1', '', 1, 545, '0', NULL),
(30, 30, 74, 'Voluptatum est verit ', '5', 'New', 0, 14, 74, 0, '2023-11-21 17:40:27', 'In laboris nobis sit', 'Libero id tempor rer', 'Est sit omnis elit', '1', 'Minima incidunt qua', 'Nostrud dolores perf', 6, '73867', '1', '1', 'Completed', 0, 2, '0', NULL),
(31, 31, 74, 'dfvg ', '8', 'New', 0, 0, 2, 0, '2023-12-01 10:27:31', 'dfg', '5', 'df', 'ds', 'df', 'df', 2, '70570', '3', '1', '', 3, 724, '0', NULL),
(32, 32, 74, ' sdfsdfdsfdsf', '1', 'New', NULL, 1, 2, 1, '2023-12-20 17:43:35', 'dfdf', 'df', 'df', 'ffffffffffffffff', 'dfgdd', 'df', 5, '89222', '6', '1', '', 0, 584, '0', NULL),
(33, 33, 74, ' sddsfdsf', '1', 'New', NULL, 1, 2, 0, '2023-12-20 18:01:44', 'sdfsdfdsfsd', 'dff', 'fsdfsdf', 'sdfdsfdsf', 'sdfsdf', 'fffdfgfd', 2, '92671', '6', '1', '', 0, 584, '0', NULL),
(34, 34, 74, ' sddsfdsf', '1', 'New', NULL, 1, 2, 0, '2023-12-20 18:02:14', 'sdfsdfdsfsd', 'dff', 'fsdfsdf', 'sdfdsfdsf', 'sdfsdf', 'fffdfgfd', 2, '95542', '6', '1', '', 0, 584, '0', NULL),
(35, 35, 74, ' sdfsdfdsf', '1', 'New', NULL, 1, 55, 0, '2023-12-22 14:25:56', 'sddfsdfsdf', 'df', 'sdfsdf', 'sdfsdfdsf', 'sdfsdfsdf', 'sdfdsfdsf', 5, '10320', '6', '1', 'Pending', 0, 584, '0', NULL),
(36, 36, 74, ' sdfsdfdsf', '1', 'New', NULL, 1, 0, 0, '2023-12-22 14:31:25', 'sddfsdfsdf', 'df', 'sdfsdf', 'sdfsdfdsf', 'sdfsdfsdf', 'sdfdsfdsf', 5, '40254', '6', '1', 'Pending', 2, 1, '0', NULL),
(37, 37, 74, 'Est necessitatibus r', '22', 'New', NULL, 19, 0, 0, '2023-12-22 14:56:58', 'Adipisci dolores nul', 'Ut tempore do neque', 'Voluptatem Doloribu', '7', 'Ab veniam reiciendi', 'Repudiandae dolor ve', 37, '48139', '4', '1', 'Pending', 0, 2, '0', NULL),
(38, 38, 723, 'manpower required for epc', '5', 'New', NULL, 6, 0, 0, '2023-12-27 13:01:56', 'engineer', '200000', 'btech', '12', 'civi;l', 'high', 1, '27936', '1', '1', 'Pending', 0, 24, '0', NULL),
(39, 39, 723, ' manpower required for nbi dept', '1', 'New', NULL, 18, 0, 0, '2023-12-27 13:34:53', 'GET', '16000', 'BTECH', '0', 'NA', 'HIGH', 2, '26363', '1', '1', 'Completed', 0, 24, '0', NULL),
(40, 40, 74, ' manpower required for finance', '1', 'New', NULL, 2, 0, 0, '2023-12-27 14:36:49', 'TRAINEE', '20000', 'M.COM', '0', 'FINANCE', 'HIGH', 4, '23749', '1', '1', 'Completed', 0, 74, '0', NULL),
(41, 41, 74, ' Cillum magnam minus', '9', 'New', NULL, 7, 0, 0, '2024-01-09 12:09:38', 'abc', '20000', 'bca', '24month', 'fgdfgdfg', 'medium', 2, '10410', '1', '1', 'Pending', 0, 724, '0', NULL),
(42, 42, 545, ' ygjhg', '10', 'New', NULL, 10, 0, 0, '2024-01-09 12:14:19', 'cbvcbv', '20000', 'bca', '12', 'php', 'high', 3, '82284', '1', '1', 'Completed', 0, 724, '0', NULL),
(43, 43, 723, ' test', '4', 'New', NULL, 4, 723, 0, '2024-01-17 18:51:07', 'test', '4444', 'test', 'test', 'test', 'test', 88, '94652', '6', '1', 'Cancelled', 0, 427, '0', NULL),
(44, 44, 74, 'test 22-01-2024', '1', 'New', NULL, 1, 74, 0, '2024-01-22 19:02:28', 'ok', '22', 'jhk', 'vhjk', 'vhkj', 'fdgsfg', 1, '14054', '1', '1', 'Pending', 0, 579, '0', NULL),
(45, 45, 74, ' manpower require for trainee', '1', 'New', NULL, 5, 74, 0, '2024-01-31 11:41:42', 'MT', '20000', 'PG', '0', 'management', 'HIGH', 2, '27402', '6', '1', 'Pending', 1, 545, '0', NULL),
(46, 46, 74, 'manpower required for dj', '1', 'New', NULL, 15, 74, 0, '2024-01-31 11:44:00', 'production incharge', '30000', 'BE', '48', 'MODULE LINE PRODUCTION', 'HIGH', 1, '14265', '3', '1', 'Pending', 1, 545, '0', NULL),
(47, 47, 723, ' gfgfg', '1', 'New', NULL, 15, 723, 0, '2024-01-31 12:06:13', 'nsgjhsjfen', '2000', 'NFENJ', 'NDGJFN', 'DFNDJF', 'HIFN', 1, '80549', '1', '1', 'Pending', 0, 724, '0', NULL),
(48, 48, 74, ' fhfdjd', '1', 'New', NULL, 15, 74, 0, '2024-01-31 12:27:57', 'dhdhd', '300000', 'ssg', '34', 'fgdfg', 'cbd', 1, '78296', '6', '1', 'Pending', 0, 584, '0', NULL),
(49, 49, 74, ' hdshdj', '1', 'New', NULL, 11, 74, 0, '2024-01-31 12:34:07', 'shsh', '3000', 'pg', '45', 'dhd', 'cgg', 1, '15664', '3', '1', 'Pending', 1, 545, '0', NULL),
(50, 50, 74, ' dhdhd', '1', 'New', NULL, 6, 74, 0, '2024-01-31 12:41:10', 'fjef', '20000', 'njnk', '78', 'qkfk', 'vnkfnq', 2, '42416', '3', '1', 'Pending', 1, 545, '0', NULL),
(51, 51, 591, ' gdgg', '1', 'New', NULL, 5, 591, 0, '2024-01-31 12:45:13', 'bjvbh', '30000', 'bncjnvj', '56', 'ndjvhj', 'vnjdfn', 2, '15339', '1', '1', 'Pending', 0, 723, '0', NULL),
(52, 52, 591, ' sdkbvisdj', '1', 'New', NULL, 15, 591, 0, '2024-02-01 10:33:10', 'DJFNEK', '2999999', 'DDKFK', '67', 'KJIJ', 'njjNVMK', 2, '56409', '3', '1', 'Pending', 1, 591, '0', NULL),
(53, 53, 591, ' EFJHFGH', '1', 'New', NULL, 15, 591, 0, '2024-02-01 10:34:09', 'QUALITY', '30000', 'BE', '24', 'QC', 'KJJH', 3, '47147', '3', '1', 'Pending', 0, 723, '0', NULL),
(54, 54, 591, ' fvbfvbn', '1', 'New', NULL, 6, 591, 0, '2024-02-01 10:52:42', 'Junior eng', '20000', 'be', '12', 'h', 'hj', 1, '90235', '1', '1', 'Pending', 0, 723, '0', NULL),
(55, 55, 591, ' DHEHER', '1', 'New', NULL, 15, 591, 0, '2024-02-01 11:01:53', 'SHIFT INCHARGE', '30000', 'BE/DIPLOMA', '36', 'PRPDUCTION LINE', 'HIGH', 1, '31667', '6', '1', 'Pending', 0, 723, '0', NULL),
(57, 57, 74, ' test', '4', 'New', NULL, 6, 74, 0, '2024-02-02 18:01:00', 'xczvc', '25000', 'vzvzx', '2', 'sdfsd', 'a', 2, '23421', '3', '1', 'Pending', 0, 584, '0', NULL),
(58, 58, 74, 'need 2 sales executive for sales team ', '14', 'New', NULL, 12, 74, 0, '2024-02-03 10:34:15', 'sales executive', '20000', 'graduate', '1 year', '1.5', 'a', 2, '18595', '3', '1', 'Pending', 0, 584, '0', NULL),
(59, 59, 74, ' test', '9', 'New', NULL, 2, 74, 0, '2024-02-03 11:52:57', 'abcdefgh', '25000', '10 th', '5', 'high', 'a', 4, '19246', '6', '1', 'Pending', 0, 584, '0', NULL),
(61, 61, 74, ' zdsv', '7', 'New', NULL, 6, 74, 0, '2024-02-03 12:33:11', 'sDV ', '2323123', 'zxcv ', '2', 'dsvad', 'ear3wr', 32, '69580', '6', '1', 'Cancelled', 0, 427, '0', NULL),
(62, 62, 74, ' dsfgvsd', '4', 'New', NULL, 5, 74, 0, '2024-02-03 12:38:46', 'tete', '23000', 'asdf', '3', 'dsafv', 'zd', 3, '85944', '6', '1', 'Pending', 1, 545, '0', NULL),
(63, 63, 591, ' gkjjk', '1', 'New', NULL, 15, 591, 0, '2024-02-03 12:50:07', 'trainee', '30000', 'be', '23', 'bhh', 'huigh', 1, '41859', '3', '1', 'Pending', 0, 723, '0', NULL),
(64, 64, 591, ' dhdhdhdhdh', '1', 'New', NULL, 11, 591, 0, '2024-02-03 13:04:31', 'executive hr', '24000', 'mba', '24', 'HHJ', 'BGHB', 1, '41480', '3', '1', 'Pending', 0, 723, '0', NULL),
(65, 65, 74, ' rtsgfvs', '3', 'New', NULL, 10, 74, 0, '2024-02-03 13:08:39', 'sdf', '121212', 'af', '4', 'dafa', 'zdc', 3, '87911', '6', '1', 'Pending', 3, 724, '0', NULL),
(66, 66, 591, ' VFFG', '1', 'New', NULL, 2, 591, 0, '2024-02-03 13:10:17', 'MANAGER', '46000', 'M.COM', '56', 'GH', 'HJN', 5, '72473', '3', '1', 'Pending', 1, 724, '0', NULL),
(67, 67, 74, ' cv ', '2', 'New', NULL, 6, 74, 0, '2024-02-03 14:37:15', 'refqae', '2342434', 'asdfa', '324243134', 'edefcae', '13sdc', 2, '36868', '1', '1', 'Completed', 0, 724, '0', NULL),
(68, 68, 74, ' arfvsdf', '5', 'New', NULL, 5, 74, 0, '2024-02-03 14:37:48', 'sdfv', '234543213', 'dfsvsd', '3asdf', 'asdf', 'sdfa', 3, '79352', '6', '1', 'Cancelled', 0, 1, '0', NULL),
(69, 69, 74, ' ASDFG', '6', 'New', NULL, 18, 74, 0, '2024-02-03 14:38:19', 'ASZDFGV', '2345', 'SD', 'ERFGHN', 'WERT', 'QASWDF', 4, '31614', '1', '1', 'Completed', 0, 724, '0', NULL),
(70, 70, 74, ' rtesdf', '1', 'New', NULL, 5, 74, 0, '2024-02-06 10:32:21', 'trest', '10000', 'grsfudf', '3', 'dsfgs', 'a', 2, '95033', '3', '1', 'Pending', 0, 545, '0', NULL),
(71, 71, 74, ' dfs', '3', 'New', NULL, 5, 74, 0, '2024-02-06 10:42:09', 'asdf', '34234', 'asf', 'asd', 'asf', 'da', 3, '99325', '3', '1', 'Pending', 0, 584, '0', NULL),
(73, 73, 74, 'Esse aut ipsum eligrg', '47', 'New', NULL, 12, 74, 0, '2024-02-06 11:45:50', 'Maiores qui non eum ', 'Accusamus eos volupt', 'Nobis enim rerum cum', '12', 'Ea aut quae cillum u', 'Cumque dolorem tempo', 36, '33007', '3', '1', 'Pending', 0, 545, '0', NULL),
(74, 74, 74, 'Quia id laboriosam ', '55', 'New', NULL, 7, 74, 0, '2024-02-06 12:03:17', 'Mollit quas sunt mo', 'Nisi consequatur Du', 'Ut totam nisi irure ', '8', 'Dolor aliquid blandi', 'Fugiat commodo fuga', 41, '45348', '3', '1', 'Pending', 0, 545, '0', NULL),
(75, 75, 74, 'ededded', '43', 'New', NULL, 4, 74, 0, '2024-02-06 12:30:05', 'Mollitia quas except', 'Pariatur Qui id per', 'Velit reprehenderit', '3', 'Sint delectus illo ', 'Quia amet et sed no', 45, '68456', '2', '1', 'Pending', 2, 545, '0', NULL),
(76, 76, 545, 'Debitis omnis magna ', '22', 'New', NULL, 16, 545, 0, '2024-02-06 12:42:21', 'Anim eum iste praese', 'Aliquam eos alias u', 'Et nostrud recusanda', '4', 'Velit unde vero proi', 'Facere distinctio S', 100, '63154', '6', '1', 'Pending', 0, 74, '0', NULL),
(77, 77, 74, 'ssssss', '20', 'New', NULL, 11, 74, 0, '2024-02-06 12:58:25', 'Est laboris facere m', 'Lorem quae voluptate', 'Non repellendus Qua', '6', 'Eum et in minima min', 'Dolore et molestiae ', 8, '52486', '6', '1', 'Pending', 2, 427, '0', NULL),
(78, 78, 74, 'ssaattyyaa', '16', 'New', NULL, 1, 74, 0, '2024-02-06 13:11:12', 'Totam in amet ipsum', 'Reprehenderit tempor', 'Sunt eaque assumenda', '3', 'Necessitatibus modi ', 'Non est unde except', 43, '40947', '1', '1', 'Pending', 0, 24, '0', NULL),
(79, 79, 74, 'testing 123456 testing ok', '3', 'New', NULL, 3, 74, 0, '2024-02-06 14:53:14', 'sfg', '35000', 'sfbg', 'fss433', 'sdfg', 'd', 3, '50566', '1', '1', 'Pending', 0, 724, '0', NULL),
(80, 80, 74, ' ACSDCAS', '1', 'New', NULL, 3, 74, 0, '2024-02-07 12:54:13', 'XZC', '213245', 'ZXCZX', 'DXCX', 'ZDVZ', 'zxC', 2, '78777', '1', '1', 'Pending', 0, 724, '0', NULL),
(81, 81, 74, 'Ut dolorem quia ad t ', '9', 'New', NULL, 1, 74, 0, '2024-02-15 16:43:39', 'Omnis ad neque ab a ', 'Quis aliquip velit ', 'Obcaecati et itaque ', '11', 'Voluptate et a accus', 'Distinctio Repellen', 60, '40938', '1', '1', 'Pending', 0, 723, '0', NULL),
(82, 82, 74, 'Cumque nisi cupidita', '45', 'New', NULL, 6, 74, 0, '2024-02-17 10:40:24', 'Velit libero est es', 'Provident fugit la', 'Sunt vitae esse et', '6', 'Tempora enim quibusd', 'Ea ratione veritatis', 72, '80765', '4', '1', 'Pending', 0, 1, '0', NULL),
(83, 83, 74, 'aaaaaaaaaaaa  asdfadsf', '1', 'New', NULL, 1, 74, 0, '2024-02-17 10:52:45', 'aaaaaaaaa', '1111', 'aaaaaaaa', 'aq', 'aaaaaa', 'aaaa', 11, '60020', '0', '1', 'Pending', 0, 2, '0', NULL),
(84, 84, 74, 'Iste ullamco eligend ', '41', 'New', NULL, 15, 74, 0, '2024-02-17 11:09:27', 'Incidunt duis autem', 'Corporis aut possimu', 'Sint enim cillum lab', '11', 'Minima iste architec', 'Inventore aut et ver', 72, '45924', '0', '1', 'Pending', 0, 1, '0', NULL),
(85, 85, 74, ' uiuy', '3', 'New', NULL, 4, 74, 0, '2024-02-17 12:30:35', 'yuytuty', '87878', 'yutyuy', 'yuytu', 'yutyt', 'ggug', 78, '73732', '0', '1', 'Pending', 0, 0, '0', NULL),
(86, 86, 74, ' tyt', '4', 'New', NULL, 3, 74, 0, '2024-02-17 12:31:14', 'fgtyty', '77787', 'ytrtyr', 'ytrtr', 'tyrt', 'gyfy', 88, '84095', '0', '1', 'Pending', 0, 0, '0', NULL),
(87, 87, 74, ' hyu ', '5', 'New', NULL, 2, 74, 0, '2024-02-17 12:48:51', 'tuytr', '88686', 'tyut', 'tyutt', 'utt', 'ftgtyhfgy', 89, '91470', '0', '1', 'Pending', 0, 74, '0', NULL),
(88, 88, 74, ' gfjf', '3', 'New', NULL, 2, 74, 0, '2024-02-17 12:50:56', 'fgj', '12', 'fg', 'fg', 'fg', 'fgj', 20, '92112', '0', '1', 'Pending', 0, 0, '0', NULL),
(89, 89, 74, ' drg', '3', 'New', NULL, 2, 74, 0, '2024-02-17 12:52:47', 'sdgs', '10', 'gdh', 'gj', 'dfg', '14', 20, '88989', '6', '1', 'Pending', 1, 2, '0', NULL),
(90, 90, 74, ' dsg ', '4', 'New', NULL, 1, 74, 0, '2024-02-17 12:55:19', 'af', '10', 'sd', 'sd', 'sadf', 'zdg', 20, '57890', '0', '1', 'Pending', 0, 2, '0', NULL),
(91, 91, 74, ' sdg', '4', 'New', NULL, 3, 74, 0, '2024-02-17 12:56:06', 'sdg', '221', 'asf', 'sd', 'sdg', 'trt', 1, '32036', '1', '1', 'Pending', 0, 723, '0', NULL),
(92, 92, 74, ' gd', '5', 'New', NULL, 2, 74, 0, '2024-02-17 12:56:38', 'dg', '100', 'sd', 'sdg', 'sdg', 'sdg', 20, '53735', '0', '1', 'Pending', 0, 0, '0', NULL),
(93, 93, 74, ' sgfdg', '4', 'New', NULL, 3, 74, 0, '2024-02-17 12:57:14', 'sfg', '100', 'sfg', 'fg', 'sfg', 'df', 20, '28296', '2', '1', 'Pending', 1, 74, '0', NULL),
(94, 94, 74, ' aedtgsd ', '5', 'New', NULL, 4, 74, 0, '2024-02-17 12:57:55', 'sdfhgdf', '02', 'dfh', 'dfsh', 'dfh', 'dsfh', 10, '90153', '0', '1', 'Pending', 0, 1, '0', NULL),
(95, 95, 74, ' zfdhxbfg', '4', 'New', NULL, 4, 74, 0, '2024-02-17 12:58:27', 'dsfh', '200', 'dfh', 'dsfh', 'dfh', 'dfh', 10, '41517', '0', '1', 'Pending', 0, 0, '0', NULL),
(96, 96, 74, ' adfh', '4', 'New', NULL, 4, 74, 0, '2024-02-17 12:58:55', 'sdfh', '14', 'dfh', 'dsfh', 'dfh', 'dhf', 10, '60950', '0', '1', 'Pending', 0, 0, '0', NULL),
(97, 97, 74, ' awrfsd ', '5', 'New', NULL, 4, 74, 0, '2024-02-17 13:04:34', 'sdg', '100', 'df', 'sdfg', 'sdg', 'sdsa', 20, '60882', '0', '1', 'Pending', 0, 74, '0', NULL),
(98, 98, 74, ' dfrf', '8', 'New', NULL, 7, 74, 0, '2024-02-17 17:06:59', 'PMxRmKSvqT', 'i3riVMb6YT', 'GBr6PvzThQ', '93N4e3ePo9', 'GuoFPjg9co', 'A6xMtfix8l', 334619, '17151', '3', '1', 'Pending', 1, 545, '0', NULL),
(99, 99, 74, ' dfrf', '8', 'New', NULL, 7, 74, 0, '2024-02-17 17:07:10', 'PMxRmKSvqT', 'i3riVMb6YT', 'GBr6PvzThQ', '93N4e3ePo9', 'GuoFPjg9co', 'A6xMtfix8l', 334619, '64389', '2', '1', 'Pending', 1, 545, '0', NULL),
(100, 100, 74, ' deded', '8', 'New', NULL, 11, 74, 0, '2024-02-17 17:09:03', 'uiRrFBpy2P', 'nVupWBlH9D', '76qdaZfIpf', 'iTgXeVWlBZ', 'Pc4AREKinz', 'QPvAtrIwg1', 638895, '60797', '2', '1', 'Pending', 1, 74, '0', NULL),
(101, 101, 74, ' dfrgr ', '8', 'New', NULL, 11, 74, 0, '2024-02-17 17:13:04', 'ZCpwekFxBp', 'tGE7kUNYLS', 'kmsQLxYvmG', 'zsYu6n0nj4', 'V1aNn5dMy7', 'Raz2lel19Y', 405572, '86179', '0', '1', 'Pending', 0, 74, '0', NULL),
(102, 102, 74, ' dfrgr ', '8', 'New', NULL, 11, 74, 0, '2024-02-17 17:13:09', 'ZCpwekFxBp', 'tGE7kUNYLS', 'kmsQLxYvmG', 'zsYu6n0nj4', 'V1aNn5dMy7', 'Raz2lel19Y', 405572, '20852', '4', '1', 'Pending', 0, 2, '0', NULL),
(103, 103, 74, ' dfdefere ', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:38:26', '7nofAerdjy', 'pMqDJQdjSr', 'u5vf85qzrJ', 'RZlIqNSUn2', 'XrW7lrVhjM', 'N4V3cYNQfo', 628527, '85756', '0', '1', 'Pending', 0, 74, '0', NULL),
(104, 104, 74, ' dwdwdw ', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:42:25', 'swdqdgxWxR', 'PtYnHQiKVj', 'r8CIt2JIdg', 'TusiZvm6Sj', 'ITSjgbxxUJ', 'RrfxSEgtoi', 146221, '32769', '0', '1', 'Pending', 0, 74, '0', NULL),
(105, 105, 74, ' efrwe', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:42:39', 'ukypsqyDUd', '0yy1itIlAK', 'cNkTEtDKXz', 'cjgdeioguT', '60CxXexR9H', 'vQVZaYZb0U', 239487, '67826', '2', '1', 'Pending', 2, 545, '0', NULL),
(106, 106, 74, ' frwef', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:44:00', 'ilh0x759cH', 'lgpfkOsGEB', '5KXsIjbb7P', 'Vxpx2WWs6q', '0O0FqBNumO', 'zRvcvt3QmW', 180085, '88999', '4', '1', 'Pending', 1, 545, '0', NULL),
(107, 107, 74, ' efef', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:45:47', 'tEpCpE95m2', 'm4Lwmr4bHe', 'nIVomiZ4o9', 'tleeoD49t2', 'GbHLrbpn1k', 'd6WxYfhdWd', 616879, '63533', '4', '1', 'Pending', 0, 1, '0', NULL),
(108, 108, 74, ' efewfr', '8', 'New', NULL, 11, 74, 0, '2024-02-17 18:48:52', 'php dev', 'OdBLWzTo1w', 'CYSvGMpygJ', 'vuyaSTU7mA', 'xT1zjPP356', 'ZUu3a1rEaf', 925279, '49768', '6', '1', 'Pending', 3, 1, '0', NULL),
(109, 109, 74, 'Est magni quia quod', '44', 'New', NULL, 7, 74, 0, '2024-02-19 11:50:20', 'Distinctio Rerum ac', 'Tempore qui a illum', 'Animi tempora verit', '1', 'Sunt rem ea fugiat ', 'In dolores earum adi', 22, '36521', '3', '1', 'Pending', 1, 545, '0', NULL),
(110, 110, 74, 'Necessitatibus est q', '53', 'New', NULL, 14, 74, 0, '2024-02-19 11:55:41', 'Ea et repellendus T', '545343', 'Tempora voluptate si', '10', 'Sit ut laboriosam ', 'Nisi aliqua Omnis n', 32, '82194', '1', '1', 'Pending', 0, 2, '0', NULL),
(111, 111, 74, 'Molestiae consequatu', '54', 'New', NULL, 13, 74, 0, '2024-02-19 12:00:02', 'Est accusamus ipsa ', 'Minima quod omnis an', 'Qui voluptatem possi', '4', 'Dolores accusantium ', 'Mollitia ea qui cum ', 13, '49137', '1', '1', 'Pending', 0, 1, '0', NULL),
(112, 112, 74, 'zxfdsefwes ', '6', 'New', NULL, 2, 74, 0, '2024-02-19 12:02:17', 'efrewr', '34543543', 'erewr', 'erew', 'erewr', 'fsdef', 2332, '57917', '1', '1', 'Pending', 0, 723, '0', NULL),
(113, 113, 74, 'In in sed corporis r ', '52', 'New', NULL, 2, 74, 0, '2024-02-19 12:22:50', 'Illum reiciendis cu', 'Quisquam commodi dic', 'Aliquip dolores duci', '9', 'Voluptatem Corrupti', 'Necessitatibus commo', 45, '83836', '6', '1', 'Pending', 0, 1, '0', NULL),
(114, 114, 74, 'vfdgfd ', '20', 'New', NULL, 2, 74, 0, '2024-02-19 12:24:14', 'fbfgfg', '565', 'gfgfg', 'gfrgfrgf', 'trtr ', 'tgtgy', 88888, '78388', '6', '1', 'Pending', 1, 2, '0', NULL),
(115, 115, 74, 'Corporis veniam pra', '67', 'New', NULL, 14, 74, 0, '2024-02-19 14:38:28', 'Vero illo incidunt ', 'Ut culpa atque quae', 'Veritatis et nisi la', '3', 'Fugiat aliquam sint', 'Praesentium aute dol', 51, '35141', '1', '1', 'Pending', 0, 723, '0', NULL),
(116, 116, 74, 'Accusamus sit fugiat', '10', 'New', NULL, 12, 74, 0, '2024-02-19 15:15:20', 'In quo in dolor culp', '2222', 'Qui laudantium cupi', '6', 'Non velit sit even', 'In et itaque ipsam r', 70, '98800', '1', '1', 'Pending', 0, 723, '0', NULL),
(117, 117, 74, 'Consectetur in quis ', '9', 'New', NULL, 7, 74, 0, '2024-02-19 15:48:52', 'Dicta et duis sint m', 'Consectetur delenit', 'Laudantium odio nes', '4', 'Esse fugiat dolores', 'Enim consectetur eve', 59, '40351', '1', '1', 'Pending', 0, 723, '0', NULL),
(118, 118, 74, 'Qui deleniti quo sae ', '17', 'New', NULL, 9, 74, 0, '2024-02-19 16:46:24', 'Recusandae Iste vel', '34534', 'Facilis qui amet vo', '8', 'Est esse sequi culpa', 'Ipsam odit labore sa', 91, '25286', '6', '1', 'Cancelled', 0, 2, '0', NULL),
(119, 119, 74, ' ssss dddd ', '1', 'New', NULL, 1, 74, 0, '2024-02-19 17:21:48', 'PHP Developing', '800000', '10th pass', '72', '800000', '5', 5, '80290', '1', '1', 'Pending', 0, 1, '0', NULL),
(120, 120, 74, 'asdfg ', '2', 'New', NULL, 5, 74, 0, '2024-02-19 17:55:49', 'asdvgsd', '100', 'asdfgasd', 'asdfgasdg', 'dcjhfgh', 'ZXDvgdf', 20, '14381', '1', '1', 'Pending', 0, 1, '0', NULL),
(121, 121, 74, ' efewfe', '8', 'New', NULL, 11, 74, 0, '2024-02-20 11:53:32', 'php dev', 'lcXvvGFGHc', 'aZotDqSNNO', 'DPSm08OHjI', '2aTIvsG1Qm', 'HAl3EEjRfA', 309047, '47037', '6', '1', 'Cancelled', 0, 2, '0', NULL),
(122, 122, 74, ' efef ', '8', 'New', NULL, 11, 74, 0, '2024-02-20 17:38:50', 'php dev', 'zvBBSdCuD6', 'f2ys0x7PCL', 'F2oN7Ck3Bo', 'j25UnfMf69', 'EXitjAK3WD', 775934, '87239', '6', '1', 'Pending', 1, 579, '0', NULL),
(123, 123, 74, ' dferfer', '8', 'New', NULL, 11, 74, 0, '2024-02-20 18:17:14', 'php dev', '7XORPirjp5', 'sX92PYCAAK', 'iT385al10p', 'ZlZbv14tVQ', 'oVz1D3AtQS', 541901, '55246', '1', '1', 'Pending', 0, 2, '0', NULL),
(124, 124, 74, ' test require  ', '8', 'New', NULL, 11, 74, 0, '2024-02-20 18:37:46', 'php dev', 'NFpYjtCCFy', '9xWG0YxCvD', 'OHcHva8Fhv', 'hXsbXUsHtT', 'g5APhxRJXI', 446536, '71594', '1', '1', 'Cancelled', 0, 2, '0', NULL),
(125, 125, 74, ' tesing purpose', '6', 'New', NULL, 2, 74, 0, '2024-02-21 11:19:02', 'accountant', '25000', 'bcom', '2 years', 'test', 'a', 4, '39067', '1', '1', 'Pending', 0, 1, '0', NULL),
(126, 126, 74, ' tdfvad     ', '5', 'New', NULL, 7, 74, 0, '2024-02-21 11:19:40', 'adfa', '20000', 'adfa', 'adf', 'asdf', 'k', 2, '24738', '1', '1', 'Pending', 0, 2, '0', NULL),
(127, 127, 74, ' kindly confirm oir', '3', 'New', NULL, 2, 74, 0, '2024-02-21 11:20:43', 'dsfasd', '15000', 'adfa', 'dagergv', 'egdsfv', 'b', 3, '30319', '6', '1', 'Pending', 0, 545, '0', NULL),
(128, 128, 74, ' erwgsvsfv', '1', 'New', NULL, 15, 74, 0, '2024-02-21 11:29:16', 'dgaedfa', '27000', 'adsdf', 'sgadf', 'adfasd', 'de', 3, '18730', '1', '1', 'Pending', 0, 2, '0', NULL),
(129, 129, 74, ' asdf', '3', 'New', NULL, 2, 74, 0, '2024-02-21 12:35:08', 'asdf', '221323', 'asdf', 'asd', '3dsfgvdf', 'adfad', 3, '23781', '1', '1', 'Pending', 0, 1, '0', NULL),
(130, 130, 74, ' adsfads', '7', 'New', NULL, 9, 74, 0, '2024-02-21 12:35:34', 'ADSF', '1234123', 'ASDF', 'QWEDSAX', '3EDFACZX', 'DSFA', 2, '64099', '6', '1', 'Pending', 1, 579, '0', NULL),
(131, 131, 74, ' ADFADS', '5', 'New', NULL, 6, 74, 0, '2024-02-21 12:36:02', 'ADSF', '234432', 'ADF', 'ASF', 'ADFA', 'DSFA', 2, '75542', '1', '1', 'Pending', 0, 1, '0', NULL),
(132, 132, 74, ' fre', '8', 'New', NULL, 11, 74, 0, '2024-02-21 13:09:33', 'php dev', 'UesVt1bueW', 'itlQnGfxvT', 'YaDQRl3eea', 'v2FIcW3ZPn', 'mfvCZYpvKs', 782011, '20291', '6', '1', 'Pending', 3, 1, '0', NULL),
(133, 133, 74, ' adffsdgda', '5', 'New', NULL, 6, 74, 0, '2024-02-21 13:13:11', 'asdfa', '2234231', 'adsf', 'afd', 'asdf', 'dfazdf', 2, '56726', '1', '1', 'Pending', 0, 1, '0', NULL),
(134, 134, 74, ' ytresadcv', '2', 'New', NULL, 13, 74, 0, '2024-02-21 13:13:39', 'sdfg', '23454332', 'arfvad', 'fasdfa', 'sdfsdear', 'dfg', 4, '33886', '1', '1', 'Pending', 0, 1, '0', NULL),
(135, 135, 1, ' fegert', '7', 'New', NULL, 4, 1, 0, '2024-02-21 14:24:01', 'rgreg', '545454', 'rgreg', 'rgerg', 'ergreg', 'gfdgdf', 46656, '59828', '6', '1', 'Pending', 0, 74, '0', NULL),
(136, 136, 74, ' rrgregerger', '6', 'New', NULL, 5, 74, 0, '2024-02-21 15:08:56', 'rgrege', '343434', 'ergerg', 'reger', 'ergreg', 'dfvdfg', 436, '96174', '1', '1', 'Pending', 0, 520, '0', NULL),
(137, 137, 74, ' dfvsdv', '3', 'New', NULL, 5, 74, 0, '2024-02-21 16:39:10', 'sdfgvsdfv', '123423', 'rgsbvdf', 'aerfvd', 'dfvsdfv', 'fvf', 3, '30139', '6', '1', 'Pending', 3, 1, '0', NULL),
(138, 138, 74, ' adfsasd', '3', 'New', NULL, 6, 74, 0, '2024-02-21 16:39:39', 'asdfasd', '21345678', 'asdcasd', 'dscasd', 'asdcasd', 'asfa', 4, '28656', '3', '1', 'Pending', 3, 1, '0', NULL),
(139, 139, 74, ' asfasd', '10', 'New', NULL, 14, 74, 0, '2024-02-21 16:40:06', 'asdfasd', '123456', 'asdfa', 'dsfasdf', 'dscdsc', 'dsfva', 4, '77589', '1', '1', 'Pending', 0, 1, '0', NULL),
(140, 140, 74, ' sdfadsf', '11', 'New', NULL, 15, 74, 0, '2024-02-21 16:40:56', 'adsf', '20000', 'dsf', 'sdf', 'sdfwer', 'sdfad', 2, '48448', '1', '1', 'Completed', 0, 1, '0', NULL),
(141, 141, 545, ' testing purpose    ', '1', 'New', NULL, 1, 545, 0, '2024-02-23 15:06:30', 'sales executive', '18000', '+3', '2 years', 'test', 'a', 2, '65057', '1', '1', 'Pending', 0, 1, '0', NULL),
(142, 142, 545, ' testing purpose', '3', 'New', NULL, 3, 545, 0, '2024-02-23 15:08:29', 'testing', '25000', 'graduate', '3 year', 'lsjkdfgk', 'jdfkl', 2, '88158', '1', '1', 'Pending', 0, 1, '0', NULL),
(143, 143, 545, ' testing purpose  done', '19', 'New', NULL, 11, 545, 0, '2024-02-23 15:09:37', 'dsfgsddf', '10000', 'sfdv', '6 month', '897897789q', 's', 2, '49724', '6', '1', 'Cancelled', 0, 1, '0', NULL),
(144, 144, 545, ' testing purpose', '8', 'New', NULL, 9, 545, 0, '2024-02-23 15:10:26', 'adfa', '20000', 'dfad', 'adf', 'dfa', 'asdfa', 4, '98367', '1', '1', 'Pending', 0, 1, '0', NULL),
(145, 145, 545, ' testing purpose', '11', 'New', NULL, 7, 545, 0, '2024-02-23 15:12:50', 'asdfa', '15000', 'adf', 'adsfads', 'asdfas', 'asdfas', 2, '92454', '1', '1', 'Cancelled', 0, 1, '0', NULL),
(146, 146, 24, ' GVUDWCVYDS', '1', 'New', NULL, 0, 24, 0, '2024-02-24 10:27:06', 'FCC', '2000', 'FEFE', 'FCFCE', 'FCCFE', 'FCE', 10, '51325', '3', '1', 'Pending', 0, 74, '0', NULL),
(147, 147, 545, 'adeafwesc', '4', 'New', NULL, 7, 545, 0, '2024-02-29 09:59:39', ' janmejay 1 ', '15000', 'graduate', 'asdfas', 'asdfas', 'adfa', 3, '60585', '1', '1', 'Completed', 0, 1, '0', NULL),
(148, 148, 545, 'dsafa', '1', 'New', NULL, 6, 545, 0, '2024-02-29 10:00:26', ' janmejay 2 ', '17000', 'fdav', '4', 'asdfas', 'edfwe', 2, '10772', '1', '1', 'Cancelled', 0, 1, '0', NULL),
(149, 149, 545, ' asdfas', '4', 'New', NULL, 4, 545, 0, '2024-02-29 10:01:15', 'janmejay 3', '17000', 'dlfadl;k', ';ldffa', ';lfdkl;ak', 'dlsfkaw;', 2, '95859', '1', '1', 'Pending', 0, 1, '0', NULL),
(150, 150, 545, ' dfasd', '6', 'New', NULL, 9, 545, 0, '2024-02-29 10:02:34', ' janmejay 4', '15000', 'adsfa', '5', 'dsfa', 'adsf', 2, '78260', '1', '1', 'Cancelled', 0, 1, '0', NULL),
(151, 151, 74, 'dev urgent requuremnrt  ', '5', 'New', NULL, 5, 74, 0, '2024-02-29 10:21:25', 'php developer', '1000000', 'btech', '6 months', 'php', 'high', 1000, '66075', '1', '1', 'Completed', 0, 2, '0', NULL),
(152, 152, 545, ' dfg  sdfg', '14', 'New', NULL, 7, 545, 0, '2024-02-29 10:47:16', 'janmejay 5', '16000', 'asd', 'sdf', 'sdf', 'dsaf', 2, '14708', '1', '1', 'Cancelled', 0, 1, '0', NULL),
(153, 153, 545, ' dff', '6', 'New', NULL, 5, 545, 0, '2024-02-29 11:18:45', 'janmejay 5', '15000', 'lkdsj', 'lkawe', 'ldkfls', 'lalk', 2, '40816', '1', '1', 'Pending', 0, 1, '0', NULL),
(154, 154, 545, ' efcaws', '19', 'New', NULL, 9, 545, 0, '2024-02-29 11:19:39', 'janmejay 7', '25000', 'kjajd', 'kjak', 'skldj', 'kjasn', 2, '69214', '1', '1', 'Cancelled', 0, 1, '0', NULL),
(155, 155, 74, ' wdw ', '4', 'New', NULL, 1, 74, 0, '2024-03-01 18:56:27', 'ddddw', '3323', 'ddwdwdwdw', 'dwdwdwd', 'wdwdwdwd', 'sdsdsds', 331, '73676', '2', '1', 'Pending', 1, 74, '0', ''),
(156, 156, 74, ' RECRUITMENT FOR HR ROLE', '1', 'New', NULL, 11, 74, 0, '2024-03-04 10:51:59', 'HR MANAGER', '500000', 'GRADUATE', '6 MONTHS', 'SELL', 'HIGH', 50000, '49552', '1', '1', 'Pending', 0, 2, '0', ''),
(157, 157, 74, ' okkkk ', '3', 'New', NULL, 2, 74, 0, '2024-03-05 10:08:58', 'pjp', '5656', 'hhhh', '10 yrs', 'php', 'high', 8888, '43778', '1', '1', 'Pending', 0, 24, '0', ''),
(158, 158, 545, ' TEST 01', '1', 'New', NULL, 2, 545, 0, '2024-03-05 10:34:40', 'TEST ENGG', '2545', 'XII', '2', 'OTHER', 'BHSC JBH', 2, '16671', '1', '1', 'Cancelled', 0, 24, '1', '74'),
(159, 159, 545, 'TEST 02', '1', 'New', NULL, 2, 545, 0, '2024-03-05 10:36:13', 'TEST 150', '520', 'DC', '45', 'KBJSDB', 'HJBCED', 2, '41238', '1', '1', 'Completed', 0, 24, '0', ''),
(160, 160, 74, ' TEST 023', '1', 'New', NULL, 1, 74, 0, '2024-03-05 11:46:59', 'TEST 15', '1235', 'DSCS ', '452', 'WDDXZ', 'S', 23, '17326', '1', '1', 'Pending', 0, 24, '0', ''),
(161, 161, 545, ' test', '1', 'New', NULL, 0, 545, 0, '2024-03-05 12:07:53', 'fvsd', '524', 'fs', '2', 'hdgdb', 'uyuy', 525, '57964', '1', '1', 'Completed', 0, 24, '0', ''),
(162, 162, 723, ' dhyjnxxxxxrrjareejea ', '1', 'New', NULL, 4, 723, 0, '2024-03-05 15:07:32', 'dgtnjdest', '65444', 'dzsnhsryrw', '6', 'xdfghxn', 'yhsr', 2, '80029', '1', '1', 'Pending', 0, 24, '0', ''),
(163, 163, 591, ' fyhusrtjmytdesn fdyt', '1', 'New', NULL, 4, 591, 0, '2024-03-05 15:19:56', 'chgsryyhgndsy', '52345525', 'dxhyjasvnj hytttt', '46', 'vgsrhtyrazg', 'dsht', 1, '73126', '6', '1', 'Pending', 0, 74, '0', ''),
(164, 164, 74, ' Test engg', '1', 'New', NULL, 0, 74, 0, '2024-07-15 11:49:54', 'TEST ENGG 01', '745845', 'MCA', '2', '2', 'TEST', 3, '28902', '1', '1', 'Completed', 0, 24, '0', ''),
(165, 165, 74, ' GFVFVRFDR', '1', 'New', NULL, 1, 74, 0, '2024-07-15 11:56:24', 'WERADS', '123', 'EVFWDsx', 'dfsvadCSX', 'D FSVDACSa', ' BFDVDSACS', 5, '84341', '2', '1', 'Pending', 1, 74, '0', ''),
(166, 166, 723, ' TEST 01', '1', 'New', NULL, 2, 723, 0, '2024-07-15 12:23:53', 'CFO', '54022', 'TEST', '5', 'TEST', 'TEST', 5, '65746', '1', '1', 'Completed', 0, 24, '0', ''),
(167, 167, 74, ' TEST', '1', 'New', NULL, 0, 74, 0, '2024-08-17 16:15:50', 'JANM 01', '200000', 'MBA', '12', '1', 'TEST', 2, '24357', '1', '1', 'Completed', 0, 24, '0', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hr_manpower_requisition`
--
ALTER TABLE `hr_manpower_requisition`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hr_manpower_requisition`
--
ALTER TABLE `hr_manpower_requisition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
