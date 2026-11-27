-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 02:22 PM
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
-- Table structure for table `prj_requisition_bom`
--

CREATE TABLE `prj_requisition_bom` (
  `id` int(11) NOT NULL,
  `reqno` varchar(100) NOT NULL,
  `material_name` varchar(100) NOT NULL,
  `project_qty` varchar(100) NOT NULL,
  `req_qty` varchar(100) NOT NULL,
  `uom` varchar(100) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `rate` varchar(100) NOT NULL,
  `specs` varchar(100) NOT NULL,
  `reqd_qty` varchar(100) NOT NULL,
  `inventory_name` varchar(100) NOT NULL,
  `material_qty` int(11) NOT NULL,
  `final_qty` varchar(100) NOT NULL,
  `unique_id` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_requisition_bom`
--

INSERT INTO `prj_requisition_bom` (`id`, `reqno`, `material_name`, `project_qty`, `req_qty`, `uom`, `supplier_name`, `rate`, `specs`, `reqd_qty`, `inventory_name`, `material_qty`, `final_qty`, `unique_id`, `created_on`, `status`) VALUES
(1, '1', '305', '540', '250', 'Mtr', 'ANKITA POLYTUBES PVT.LTD', '440', 'As per CIPET', '250', '1', 200, '50', '6188', '2019-10-09 13:29:07', '1'),
(2, '1', '307', '510', '120', 'NOS', 'TRANSIT PVT LTD', '253', 'As per CIPET', '120', '1', 0, '120', '6188', '2019-10-09 13:29:07', '1'),
(3, '1', '176', '17', '60', 'NOS', 'ANKITA POLYTUBES PVT.LTD', '25', 'As per CIPET', '60', '1', 60, '60', '6188', '2019-10-09 13:29:07', '1'),
(4, '2', '70', '366', '300', 'PCS', 'DUKE PLASTO TECHNIQUE PVT.LTD', '498', 'ISI', '300', '1', 0, '300', '8015', '2019-11-19 18:21:47', '1'),
(5, '3', '154', '96', '60', 'BAG', 'ADITYA STEEL INDUSTRIES', '455', 'ISI', '60', '17', 30, '30', '9178', '2019-11-27 12:11:52', '1'),
(6, '3', '190', '17', '44', 'NOS', 'POWERLINE SYSTEMS', '7500', 'As per CIPET', '44', '0', 0, '44', '9178', '2019-11-27 12:11:52', '1'),
(7, '3', '316', '78', '68', 'BAG', 'INLINE CONTROL & EQUIPMENT', '564', 'ISI', '68', '0', 0, '68', '9178', '2019-11-27 12:11:52', '1'),
(8, '3', '38', '680', '80', 'BAG', 'ULTRATECH CEMENT LTD', '375', 'ISI', '80', '0', 0, '80', '9178', '2019-11-27 12:11:52', '1'),
(9, '3', '323', '1', '1', 'Nos', 'TORRENT POLYMER', '9', 'ISI', '1', '0', 0, '40', '9178', '2019-11-27 12:11:52', '1'),
(10, '4', '317', '1', '65', 'Nos', 'SHAKTI PUMPS IND. LTD', '54000', 'DC SUBMERSIBLE', '65', '0', 0, '65', '7896', '2019-12-23 14:31:09', '1'),
(11, '5', '317', '1', '65', 'Nos', 'SHAKTI PUMPS IND. LTD', '54000', 'DC SUBMERSIBLE', '65', '0', 0, '65', '8727', '2019-12-23 14:58:24', '1'),
(12, '6', '21', '37', '65', 'Nos', 'OM ENTERPRISE', '44.25', '3 CORE COPPER CABLE', '65', '0', 0, '65', '3392', '2019-12-23 18:23:41', '1'),
(13, '7', '305', '1248', '200', 'MTR', 'ANKITA POLYTUBES PVT.LTD', '440', 'NEW MATERIAL', '200', '1', 150, '50', '9483', '2020-01-23 11:01:46', '1'),
(14, '7', '306', '2496', '120', 'MTR', 'ANKITA POLYTUBES PVT.LTD', '207', 'TESTING', '120', '0', 0, '120', '9483', '2020-01-23 11:01:46', '1'),
(15, '7', '186', '26', '60', 'NOS', 'BIHAR TUBEWELL INDUSTRIES', '3030', 'OUT', '60', '0', 0, '60', '9483', '2020-01-23 11:01:46', '1'),
(16, '7', '194', '2600', '50', 'MTR', 'KKKKK', '35', '', '50', '0', 0, '50', '9483', '2020-01-23 11:01:46', '1'),
(17, '7', '176', '26', '250', 'NOS', 'ANKITA POLYTUBES PVT.LTD', '25', '', '250', '0', 0, '250', '9483', '2020-01-23 11:01:46', '1'),
(18, '8', '305', '1248', '120', 'MTR', 'ANKITA POLYTUBES PVT.LTD', '440', '', '120', '1', 20, '100', '6761', '2020-01-29 12:42:50', '1'),
(19, '8', '180', '0', '35', 'MTR', 'ANKITA POLYTUBES PVT.LTD', '0', '', '35', '0', 0, '35', '6761', '2020-01-29 12:42:50', '1'),
(20, '8', '186', '26', '500', 'NOS', 'BIHAR TUBEWELL INDUSTRIES', '3030', '', '500', '0', 0, '500', '6761', '2020-01-29 12:42:50', '1'),
(21, '8', '275', '39', '230', 'NOS', 'MM ENGG', '1200', '', '230', '0', 0, '230', '6761', '2020-01-29 12:42:50', '1'),
(22, '9', '317', '1', '120', 'Nos', 'SHAKTI PUMPS IND. LTD', '54000', 'DC SUBMERSIBLE', '120', '0', 0, '120', '4042', '2020-02-04 10:39:01', '1'),
(23, '9', '164', '6', '5', 'Nos', 'PV POWER TECHNOLOGIES PVT.LTD', '7800', '300Wp POLY', '5', '0', 0, '5', '4042', '2020-02-04 10:39:01', '1'),
(24, '9', '21', '37', '35', 'Nos', 'OM ENTERPRISE', '44.25', '3 CORE COPPER CABLE', '35', '0', 0, '35', '4042', '2020-02-04 10:39:01', '1'),
(25, '9', '207', '2', '50', 'Nos', 'MITTAL ENTERPRISES', '55', '50MM GI', '50', '0', 0, '50', '4042', '2020-02-04 10:39:01', '1'),
(26, '9', '323', '1', '100', 'Nos', 'TORRENT POLYMER', '9', 'ISI', '100', '0', 0, '100', '4042', '2020-02-04 10:39:01', '1'),
(27, '10', '162', '1', '100', 'Nos', 'PV POWER TECHNOLOGIES PVT.LTD', '1500', 'Poly crystalline', '100', '0', 0, '100', '3814', '2020-02-18 10:32:22', '1'),
(28, '10', '2', '1', '65', 'Nos', 'NED ENERGIAA LIMITED', '4500', '12v, 40Ah, Tubular gel', '65', '0', 0, '65', '3814', '2020-02-18 10:32:22', '1'),
(29, '10', '326', '1', '75', 'Nos', 'ETERNITY POWER SOLUTIONS PRIVATE LTD', '1000', '12W', '75', '0', 0, '75', '3814', '2020-02-18 10:32:22', '1'),
(30, '10', '327', '1', '93', 'Nos', 'DC PLASTICS', '175', 'IP 65', '93', '0', 0, '93', '3814', '2020-02-18 10:32:22', '1'),
(31, '10', '328', '1', '66', 'Nos', 'SURYA INDUSTRIS', '3432', '4.5 MTR', '66', '0', 0, '66', '3814', '2020-02-18 10:32:22', '1'),
(32, '10', '329', '1', '35', 'Nos', 'P.P PLASTIC', '35', 'NYLON', '35', '0', 0, '35', '3814', '2020-02-18 10:32:22', '1'),
(33, '10', '330', '1', '700', 'Nos', 'JSS MEDIA', '20', 'sticker', '700', '0', 0, '700', '3814', '2020-02-18 10:32:22', '1'),
(34, '10', '325', '1', '55', 'Nos', 'KKKKK', '1300', 'qq', '55', '0', 0, '55', '3814', '2020-02-18 10:32:22', '1'),
(35, '11', '308', '20', '120', 'MTR', 'ADWYN CHEMICALS PVT.LTD', '2360', 'BDS', '120', '0', 0, '120', '2448', '2020-03-09 11:06:05', '1'),
(36, '11', '288', '13008', '52', 'MTR', 'SURYA INDUSTRIS', '12.5', '', '52', '0', 0, '52', '2448', '2020-03-09 11:06:05', '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
