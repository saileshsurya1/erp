-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2024 at 12:40 PM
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
-- Table structure for table `prj_quotation`
--

CREATE TABLE `prj_quotation` (
  `id` int(11) NOT NULL,
  `unique_id` int(11) NOT NULL,
  `po_type` varchar(100) NOT NULL,
  `quote_no` varchar(100) NOT NULL,
  `rfq_no` varchar(50) NOT NULL,
  `prj_id` int(11) NOT NULL,
  `sp_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `gst_no` varchar(100) NOT NULL,
  `project_contact` int(11) NOT NULL,
  `phone_no` varchar(100) NOT NULL,
  `mail_id` varchar(100) NOT NULL,
  `supl_name` varchar(100) NOT NULL,
  `supl_address` text NOT NULL,
  `supl_gst` varchar(100) NOT NULL,
  `supl_mail` varchar(100) NOT NULL,
  `supl_contact` varchar(50) NOT NULL,
  `transport` varchar(50) NOT NULL,
  `transport_rate` varchar(100) NOT NULL,
  `transport_gst_rate` varchar(100) NOT NULL,
  `transport_amount` varchar(100) NOT NULL,
  `transport_gst_amount` varchar(100) NOT NULL,
  `transport_total` varchar(50) NOT NULL,
  `inspection` varchar(50) NOT NULL,
  `inspection_rate` varchar(50) NOT NULL,
  `inspection_gst_rate` varchar(50) NOT NULL,
  `inspection_amount` varchar(50) NOT NULL,
  `inspection_gst_amount` varchar(50) NOT NULL,
  `inspection_total` varchar(50) NOT NULL,
  `total_sum_amount` varchar(50) NOT NULL,
  `total_sum_gst` varchar(50) NOT NULL,
  `total_sum_all` varchar(50) NOT NULL,
  `warranty` varchar(50) NOT NULL,
  `warranty_days` varchar(50) NOT NULL,
  `billing_address_name` text NOT NULL,
  `billing_address` text NOT NULL,
  `shipping_address_name` text NOT NULL,
  `shipping_address` text NOT NULL,
  `other_terms` text NOT NULL,
  `delivery_schedule` varchar(200) NOT NULL,
  `created_on` datetime NOT NULL,
  `approve` enum('0','1','2','3') NOT NULL,
  `approved_by` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `prj_quotation`
--

INSERT INTO `prj_quotation` (`id`, `unique_id`, `po_type`, `quote_no`, `rfq_no`, `prj_id`, `sp_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `other_terms`, `delivery_schedule`, `created_on`, `approve`, `approved_by`, `status`) VALUES
(3, 657254, 'po_order', '3', '2', 41, 137, 0, '21ADJFS6241H1Z6', 215, '54624500', 'test@abc.com', 'PRABHAT KUMAR PANI', 'BBS', 'JHFGDJH77H', 'prabhat@gmail.com', '789625100', 'Yes', '12560', '19', '12560.00', '2386.40', '14946.40', 'No', '0', '0', '0', '0', '0', '202160.00', '36514.40', '238674.40', 'Yes', '25', '0', '', '0', '', 'No extended warranty', 'Before Jan 2020', '2019-11-21 10:29:26', '0', 215, '1'),
(4, 890631, 'po_order', '4', '3', 1, 1, 0, '21ADJFS6241H1Z6', 215, '654785500', 'test@abc.com', 'Karan Singh', 'BBSR', 'SDHJ77JHG8', 'karan@gmail.com', '698752410', 'Yes', '12457', '18', '12457.00', '2242.26', '14699.26', 'No', '0', '0', '0', '0', '0', '235705.00', '44020.78', '279725.78', 'Yes', '25', '0', '', '0', '', 'ghjdsfjk fdfhfs', 'jhdf iewouriew dm,fjklfh ', '2019-12-02 13:14:59', '0', 215, '1'),
(5, 572164, 'po_order', '5', '4', 59, 221, 1, '18ADJFS6241H1ZT', 64, '545635', 'shanus11093@gmail.com', 'HJDF jdfsjhs', 'JDHSGF', 'jhfkhd33', 'sdjkh@hsj.cfd', '54542412', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '137865.00', '2757.30', '140622.30', 'No', '', '0', '', '0', '', 'fdsfdf', 'fdgfbvcbvnbvmjhhh hgggggjg', '2019-12-26 11:11:20', '0', 215, '1'),
(6, 497897, 'po_order', '6', '1', 58, 218, 1, '10ADJFS6241H1Z9', 215, '7440012167', 'test@abc.com', 'PRABHAT KUMAR PANI', 'BBS', 'JFG76576JH', 'prabhat@gmail.com', '458520054', 'Yes', '17750', '18', '17750.00', '3195.00', '20945.00', 'No', '0', '0', '0', '0', '0', '299200.00', '63378.00', '362578.00', 'Yes', '20', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'hdsfg sjhgfsjkhfgsjls sfysudfsi sscscs d', 'To be delivered before Dec 31st.', '2020-01-29 12:51:52', '0', 0, '1'),
(7, 422393, 'po_order', '7', '2', 58, 218, 2, '10ADJFS6241H1Z9', 215, '7440012167', 'test@abc.com', 'fgdgdf', 'fdgfdg', 'fdgfdg', 'fd@fd.hg', '444444', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '440.00', '107.60', '547.60', 'No', '', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'fgdggsfg', 'uyyyyyyyyyyyyyyy', '2020-02-01 16:42:15', '0', 0, '1'),
(8, 358480, 'po_order', '8', '2', 58, 218, 2, '10ADJFS6241H1Z9', 215, '7440012167', 'test@abc.com', 'NEWTEST', 'BBS', 'HSGDA77', 'test@gmail.com', '888888888', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '3200.00', '197.00', '3397.00', 'No', '', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'sdfsfcsdf', 'dfdsfsdf', '2020-02-01 17:39:45', '0', 0, '1'),
(9, 844515, 'po_order', '9', '2', 58, 218, 2, '10ADJFS6241H1Z9', 215, '7440012167', 'test@abc.com', 'qwerty', 'bbs', 'ggjfdg77', 'hgsdh@jhg.cd', '54545445', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '2875.00', '577.50', '3452.50', 'No', '', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'fdgdgfgfd', '3222222222', '2020-02-03 10:14:12', '1', 215, '1'),
(10, 489273, 'po_order', '10', '17', 61, 222, 1, '16ADJFS6241H1ZX', 215, '7854693652', 'test@abc.com', 'Lalit Kumar Barik', 'Bhubaneswar', 'JHFDSJH665HH', 'lalit@gmail.com', '825632100', 'Yes', '15500', '21', '15500.00', '3255.00', '18755.00', 'No', '0', '0', '0', '0', '0', '77308.60', '15578.66', '92887.26', 'Yes', '20', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'Extra Transportation Charges', 'Delivered before April 10,2020', '2020-02-18 10:40:37', '1', 215, '1'),
(11, 274517, 'po_order', '11', '17', 61, 222, 1, '16ADJFS6241H1ZX', 215, '7854693652', 'test@abc.com', 'Abhishek Pradhan', 'Cuttack', 'FDSF8787JJ', 'abhishek@gmail.com', '457865500', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '67960.20', '13791.99', '81752.19', 'Yes', '25', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'No Extra Transportation Charges', 'Delivered before March 10,2020', '2020-02-18 10:44:24', '0', 0, '1'),
(12, 384820, 'po_order', '12', '19', 54, 210, 1, '10ADJFS6241H1Z9', 215, '78945230', 'test@abc.com', 'Nicolas Cage', 'BBSR', '45754454211', 'test1@gmail.com', '784512100', 'Yes', '12466', '15', '12466.00', '1869.90', '14335.90', 'No', '0', '0', '0', '0', '0', '18742.00', '2879.58', '21621.58', 'Yes', '20', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'No Advance', 'Delivered before April 10,2020', '2020-03-09 12:17:33', '0', 0, '1'),
(13, 227359, 'po_order', '13', '19', 54, 210, 1, '10ADJFS6241H1Z9', 215, '78945230', 'test@abc.com', 'Bradd Pit', 'CTC', 'DSG8787687HDSG', 'test2@gmail.com', '965421300', 'Yes', '17822', '15', '17822.00', '2673.30', '20495.30', 'No', '0', '0', '0', '0', '0', '28553.20', '4536.08', '33089.28', 'Yes', '25', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'No Advance', 'Delivered before May 10,2020', '2020-03-09 12:19:38', '2', 215, '1'),
(15, 950314, 'po_order', '15', '22', 54, 210, 1, '10ADJFS6241H1Z9', 215, '78945230', 'test@abc.com', 'Test ABC', 'BBS', 'HSGDA77', 'test1@gmail.com', '57884555', 'No', '0', '0', '0', '0', '0', 'No', '0', '0', '0', '0', '0', '3672.00', '314.64', '3986.64', 'No', '', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'no', 'No', '2020-03-12 11:53:33', '0', 0, '1'),
(16, 614187, 'po_order', '16', '28', 54, 210, 1, '10ADJFS6241H1Z9', 215, '52524400', 'test1@abc.com', 'TESTING 1', 'BBS', 'HGDJSHG88', 'test1@gmail.com', '999555990', 'Yes', '12500', '19', '12500.00', '2375.00', '14875.00', 'No', '0', '0', '0', '0', '0', '41300.00', '7559.00', '48859.00', 'Yes', '20', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'dsjhfk sdfjhsdjkfh sdfjkhsdfjkshdjkfh', 'Before Jan 2020', '2020-03-20 11:32:08', '1', 215, '1'),
(17, 208078, 'po_order', '17', '28', 54, 210, 1, '10ADJFS6241H1Z9', 215, '78945230', 'test2@abc.com', 'TESTING 2', 'CTC', 'HGDFHJGF99', 'test2@gmail.com', '85475200', 'Yes', '8500', '21', '8500.00', '1785.00', '10285.00', 'No', '0', '0', '0', '0', '0', '15762.00', '3191.22', '18953.22', 'Yes', '25', 'Surya International', 'A/24, BDA HIG Duplex, Anant Vihar Phase 2, Pokhariput, Bhubaneswar, Odisha 751020', 'Suryam International', '2ND LINE, GHANDHI NAGAR, NEAR KALKI MANDIR, BERHAMPUR', 'hjsdfgsd fhsjdgfhjsdg djhfgshdjgfhsdgfhsjdfgdshj fgsdhjfgsdjhg', 'Delivered before May 10,2020', '2020-03-20 11:33:31', '0', 0, '1');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
