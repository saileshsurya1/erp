-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2021 at 12:35 PM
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
-- Database: `erpsurya`
--

-- --------------------------------------------------------

--
-- Table structure for table `coll_collection`
--

CREATE TABLE `coll_collection` (
  `id` int(11) NOT NULL,
  `unique_id` varchar(150) NOT NULL,
  `bill_id` int(11) NOT NULL,
  `coll_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `basi_value` decimal(15,2) NOT NULL,
  `gst_value` decimal(15,2) NOT NULL,
  `coll_amount` decimal(15,2) NOT NULL,
  `cash_rcv` decimal(10,0) NOT NULL,
  `deduction` decimal(15,2) NOT NULL,
  `bank` varchar(150) NOT NULL,
  `paymode` varchar(150) NOT NULL,
  `chq_no` varchar(150) NOT NULL,
  `non_collt_total` decimal(15,2) NOT NULL,
  `collt_total` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `coll_collection`
--

INSERT INTO `coll_collection` (`id`, `unique_id`, `bill_id`, `coll_date`, `amount`, `basi_value`, `gst_value`, `coll_amount`, `cash_rcv`, `deduction`, `bank`, `paymode`, `chq_no`, `non_collt_total`, `collt_total`) VALUES
(1, '20210727110003', 3, '2021-07-27', '67200.00', '60000.00', '7200.00', '7200.00', '5000', '2200.00', 'sbi', 'debit', 'dqdqdqeqed1231', '2000.00', '200.00'),
(2, '20210727110206', 3, '2021-07-28', '67200.00', '60000.00', '7200.00', '40000.00', '30000', '10000.00', 'abdra', 'debit', 'adffggg', '5000.00', '5000.00'),
(3, '20210727111212', 3, '2021-07-28', '67200.00', '60000.00', '7200.00', '2000.00', '1000', '1000.00', 'axis', 'credit', 'dadadadadd21', '1000.00', '0.00'),
(4, '20210727111339', 3, '2021-07-30', '67200.00', '60000.00', '7200.00', '18000.00', '15000', '3000.00', 'hdfc', 'devit', '213asdad', '2000.00', '1000.00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `coll_collection`
--
ALTER TABLE `coll_collection`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `coll_collection`
--
ALTER TABLE `coll_collection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
