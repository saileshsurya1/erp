-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2023 at 02:22 PM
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
-- Database: `erp_surya`
--

-- --------------------------------------------------------

--
-- Table structure for table `budget_achieve_detls`
--

DROP TABLE IF EXISTS `budget_achieve_detls`;
CREATE TABLE `budget_achieve_detls` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'budget_unique_id  of budget_target_inputter',
  `bsns_dtl_id` int(11) NOT NULL COMMENT 'id of budget_target_bsnsdetail',
  `achv_uniq_id` varchar(255) NOT NULL COMMENT 'achv_uniq_id of  budget_achieve_inputter',
  `jan_achv` decimal(15,2) NOT NULL,
  `feb_achv` decimal(15,2) NOT NULL,
  `march_achv` decimal(15,2) NOT NULL,
  `apr_achv` decimal(15,2) NOT NULL,
  `may_achv` decimal(15,2) NOT NULL,
  `june_achv` decimal(15,2) NOT NULL,
  `july_achv` decimal(15,2) NOT NULL,
  `aug_achv` decimal(15,2) NOT NULL,
  `sep_achv` decimal(15,2) NOT NULL,
  `oct_achv` decimal(15,2) NOT NULL,
  `nov_achv` decimal(15,2) NOT NULL,
  `dec_achv` decimal(15,2) NOT NULL,
  `tot_achv_mnth` decimal(15,2) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `budget_achieve_inputter`
--

DROP TABLE IF EXISTS `budget_achieve_inputter`;
CREATE TABLE `budget_achieve_inputter` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'budget_unique_id of budget_target_inputter',
  `select_year` varchar(255) NOT NULL,
  `collec_achiev` decimal(15,2) NOT NULL,
  `bill_PI_achiev` decimal(15,2) NOT NULL,
  `achv_uniq_id` varchar(255) NOT NULL,
  `jan_tot_achv` decimal(15,2) NOT NULL,
  `feb_tot_achv` decimal(15,2) NOT NULL,
  `march_tot_achv` decimal(15,2) NOT NULL,
  `april_tot_achv` decimal(15,2) NOT NULL,
  `may_tot_achv` decimal(15,2) NOT NULL,
  `june_tot_achv` decimal(15,2) NOT NULL,
  `july_tot_achv` decimal(15,2) NOT NULL,
  `aug_tot_achv` decimal(15,2) NOT NULL,
  `sep_tot_achv` decimal(15,2) NOT NULL,
  `oct_tot_achv` decimal(15,2) NOT NULL,
  `nov_tot_achv` decimal(15,2) NOT NULL,
  `dec_tot_achv` decimal(15,2) NOT NULL,
  `tot_achv_months` decimal(15,2) NOT NULL,
  `created_by` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `budget_target_bsnsdetail`
--

DROP TABLE IF EXISTS `budget_target_bsnsdetail`;
CREATE TABLE `budget_target_bsnsdetail` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'id of budget_target_inputter',
  `dept_name` int(11) NOT NULL COMMENT 'id of hr_department',
  `dept_owner_name` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `first_level_supervisor` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `sec_level_supervisor` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `amount` decimal(15,2) NOT NULL,
  `jan` decimal(15,2) NOT NULL,
  `feb` decimal(15,2) NOT NULL,
  `march` decimal(15,2) NOT NULL,
  `april` decimal(15,2) NOT NULL,
  `may` decimal(15,2) NOT NULL,
  `june` decimal(15,2) NOT NULL,
  `july` decimal(15,2) NOT NULL,
  `august` decimal(15,2) NOT NULL,
  `september` decimal(15,2) NOT NULL,
  `october` decimal(15,2) NOT NULL,
  `november` decimal(15,2) NOT NULL,
  `december` decimal(15,2) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `budget_target_bsnsdetail`
--

INSERT INTO `budget_target_bsnsdetail` (`id`, `budget_unique_id`, `dept_name`, `dept_owner_name`, `first_level_supervisor`, `sec_level_supervisor`, `amount`, `jan`, `feb`, `march`, `april`, `may`, `june`, `july`, `august`, `september`, `october`, `november`, `december`, `created_date`, `updated_date`) VALUES
(1, '20230614165520', 5, 11, 474, 409, '900.00', '10.00', '20.00', '30.00', '40.00', '50.00', '60.00', '70.00', '80.00', '90.00', '100.00', '150.00', '200.00', '2023-06-14 16:55:21', '2023-06-14 16:55:21'),
(2, '20230614165520', 14, 526, 486, 548, '960.00', '15.00', '25.00', '35.00', '45.00', '55.00', '65.00', '75.00', '85.00', '95.00', '105.00', '155.00', '205.00', '2023-06-14 16:55:21', '2023-06-14 16:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `budget_target_inputter`
--

DROP TABLE IF EXISTS `budget_target_inputter`;
CREATE TABLE `budget_target_inputter` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL,
  `year` varchar(11) NOT NULL,
  `zone_id` varchar(11) NOT NULL,
  `bsns_unit_id` int(11) NOT NULL COMMENT 'id of target_mstr_businessunit',
  `sub_bsns_unit_id` int(11) NOT NULL COMMENT 'id of target_mstr_subbusinessunit',
  `collection_target` decimal(15,2) NOT NULL,
  `billing_PI_target` decimal(15,2) NOT NULL,
  `expns_head_id` int(11) NOT NULL COMMENT 'id of target_mstr_expenseshead',
  `subexpns_head_id` int(11) NOT NULL COMMENT 'id of target_mstr_subexpense',
  `subsubexpns_head_id` int(11) NOT NULL COMMENT 'id of target_mstr_subsubhead',
  `paysent_cat` int(11) NOT NULL COMMENT 'id of target_mstr_paysentcategory',
  `responsible_office` varchar(15) NOT NULL,
  `owner_name` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `owner_dept` int(11) NOT NULL COMMENT 'id of hr_department',
  `first_lvl_supp` int(11) NOT NULL COMMENT 'd of mstr_emp',
  `secnd_lvl_supp` int(11) NOT NULL COMMENT 'd of mstr_emp',
  `tot_budget_amount` decimal(15,2) NOT NULL,
  `created_by` int(11) NOT NULL COMMENT 'id of mstr_emp',
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `budget_target_inputter`
--

INSERT INTO `budget_target_inputter` (`id`, `budget_unique_id`, `year`, `zone_id`, `bsns_unit_id`, `sub_bsns_unit_id`, `collection_target`, `billing_PI_target`, `expns_head_id`, `subexpns_head_id`, `subsubexpns_head_id`, `paysent_cat`, `responsible_office`, `owner_name`, `owner_dept`, `first_lvl_supp`, `secnd_lvl_supp`, `tot_budget_amount`, `created_by`, `created_date`, `updated_date`) VALUES
(1, '20230614165520', '2023-24', 'zone1', 3, 3, '800000.00', '600000.00', 11, 8, 18, 5, 'ZO', 24, 11, 582, 89, '1860.00', 84, '2023-06-14 16:55:20', '2023-06-14 17:37:44');

-- --------------------------------------------------------

--
-- Table structure for table `budget_target_month`
--

DROP TABLE IF EXISTS `budget_target_month`;
CREATE TABLE `budget_target_month` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'budget_unique_id of budget_target_inputter',
  `jan` decimal(15,2) NOT NULL,
  `feb` decimal(15,2) NOT NULL,
  `march` decimal(15,2) NOT NULL,
  `april` decimal(15,2) NOT NULL,
  `may` decimal(15,2) NOT NULL,
  `june` decimal(15,2) NOT NULL,
  `july` decimal(15,2) NOT NULL,
  `aug` decimal(15,2) NOT NULL,
  `sep` decimal(15,2) NOT NULL,
  `oct` decimal(15,2) NOT NULL,
  `nov` decimal(15,2) NOT NULL,
  `december` decimal(15,2) NOT NULL,
  `tot_budget_month` decimal(15,2) NOT NULL,
  `created_by` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `budget_target_month`
--

INSERT INTO `budget_target_month` (`id`, `budget_unique_id`, `jan`, `feb`, `march`, `april`, `may`, `june`, `july`, `aug`, `sep`, `oct`, `nov`, `december`, `tot_budget_month`, `created_by`, `updated_by`) VALUES
(1, '20230614165520', '25.00', '45.00', '65.00', '85.00', '105.00', '125.00', '145.00', '165.00', '185.00', '205.00', '305.00', '405.00', '1860.00', '2023-06-14 16:55:21', '2023-06-14 16:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `budget_variance_amount`
--

DROP TABLE IF EXISTS `budget_variance_amount`;
CREATE TABLE `budget_variance_amount` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'budget_unique_id  of budget_target_inputter',
  `achv_uniq_id` varchar(255) NOT NULL COMMENT 'achv_uniq_id of  budget_achieve_inputter',
  `jan_varnce_amnt` decimal(15,2) NOT NULL,
  `feb_varnce_amnt` decimal(15,2) NOT NULL,
  `march_varnce_amnt` decimal(15,2) NOT NULL,
  `apr_varnce_amnt` decimal(15,2) NOT NULL,
  `may_varnce_amnt` decimal(15,2) NOT NULL,
  `june_varnce_amnt` decimal(15,2) NOT NULL,
  `july_varnce_amnt` decimal(15,2) NOT NULL,
  `aug_varnce_amnt` decimal(15,2) NOT NULL,
  `sep_varnce_amnt` decimal(15,2) NOT NULL,
  `oct_varnce_amnt` decimal(15,2) NOT NULL,
  `nov_varnce_amnt` decimal(15,2) NOT NULL,
  `dec_varnce_amnt` decimal(15,2) NOT NULL,
  `tot_vrnce_amnt` decimal(15,2) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `budget_variance_percent`
--

DROP TABLE IF EXISTS `budget_variance_percent`;
CREATE TABLE `budget_variance_percent` (
  `id` int(11) NOT NULL,
  `budget_unique_id` varchar(15) NOT NULL COMMENT 'budget_unique_id  of budget_target_inputter',
  `achv_uniq_id` varchar(255) NOT NULL COMMENT 'achv_uniq_id of  budget_achieve_inputter',
  `jan_varnce_prcnt` decimal(15,2) NOT NULL,
  `feb_varnce_prcnt` decimal(15,2) NOT NULL,
  `march_varnce_prcnt` decimal(15,2) NOT NULL,
  `apr_varnce_prcnt` decimal(15,2) NOT NULL,
  `may_varnce_prcnt` decimal(15,2) NOT NULL,
  `june_varnce_prcnt` decimal(15,2) NOT NULL,
  `july_varnce_prcnt` decimal(15,2) NOT NULL,
  `aug_varnce_prcnt` decimal(15,2) NOT NULL,
  `sep_varnce_prcnt` decimal(15,2) NOT NULL,
  `oct_varnce_prcnt` decimal(15,2) NOT NULL,
  `nov_varnce_prcnt` decimal(15,2) NOT NULL,
  `dec_varnce_prcnt` decimal(15,2) NOT NULL,
  `tot_vrnce_prcnt` decimal(15,2) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `budget_achieve_detls`
--
ALTER TABLE `budget_achieve_detls`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `budget_achieve_inputter`
--
ALTER TABLE `budget_achieve_inputter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `achv_uniq_id` (`achv_uniq_id`);

--
-- Indexes for table `budget_target_bsnsdetail`
--
ALTER TABLE `budget_target_bsnsdetail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `budget_target_inputter`
--
ALTER TABLE `budget_target_inputter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budget_unique_id` (`budget_unique_id`);

--
-- Indexes for table `budget_target_month`
--
ALTER TABLE `budget_target_month`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `budget_variance_amount`
--
ALTER TABLE `budget_variance_amount`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `budget_variance_percent`
--
ALTER TABLE `budget_variance_percent`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `budget_achieve_detls`
--
ALTER TABLE `budget_achieve_detls`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budget_achieve_inputter`
--
ALTER TABLE `budget_achieve_inputter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budget_target_bsnsdetail`
--
ALTER TABLE `budget_target_bsnsdetail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `budget_target_inputter`
--
ALTER TABLE `budget_target_inputter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `budget_target_month`
--
ALTER TABLE `budget_target_month`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `budget_variance_amount`
--
ALTER TABLE `budget_variance_amount`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budget_variance_percent`
--
ALTER TABLE `budget_variance_percent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
