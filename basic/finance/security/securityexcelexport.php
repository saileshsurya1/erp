<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL Security report. 
# About Page: This page is used for All Security report listing excel download
# Creation By: Sreedhar Panigrahi
# Creation Date: 
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): for the Security report 
# Database Tables: 
//======================================================================================
require_once('../../auth.php');
require_once('../../config.php');
include "securityFunctions.php";
$db = new Dbfunctions($con);
if (isset($_REQUEST['action'])) {
      $orgns = $_REQUEST['organisation_id'];
      $fmdate = $_REQUEST['frm_date'];
      $fdts = date("Y-m-d", strtotime($fmdate));
      $todate = $_REQUEST['t_date'];
      $tdts = date("Y-m-d", strtotime($todate));
      $orgns = $_REQUEST['orgns'];
      if ($orgns == '') {
            $orgcondition = '';
            $orgnname = 'All';
      } else {
            $orgcondition = "AND `organisation` = '" . $_REQUEST['orgns'] . "'";
            $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
            if ($orgnname == '' || $orgnname == null) {
                  $orgnname = 'Not Available';
            }
      }
      if ($_REQUEST['action'] == 'alldetails') {
            $lineData2 = array('From ', $fdts, 'To ', $tdts, '', " ", "", "", 'Organisation : -', $orgnname, '');
            $lineData3 = array("S/N", "Purpose", "In Shape Of", "Security Number", "Security Amount", "Department Name", "State", "Bank Name", "Prepare Date", "Expire Date", "Cancelled Date", "Remarks", "Amendment Date", "Returned Credit Amount", "Returned Credit Dt");
            $filename = "alltype_security_report" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData2);
            fputcsv($file, $lineData3);
            $result =  mysqli_query($con, "SELECT `id`,`fd_id`,`type` AS `type`,`secrettype`,`security_no`,`security_amount`,`organisation`,`state`,`department`,`fd_amount`,`fd_usedamt`,`remaing_fdamt`,`created_on`,`status` FROM `fin_fd_useddetail` WHERE `created_on` BETWEEN '" . $fdts . "' AND '" . $tdts . "' UNION SELECT `id`, `fd_id`, 'BG' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_bg_useddetail` WHERE `created_on` BETWEEN '" . $fdts . "' AND '" . $tdts . "' UNION SELECT `id`, `fd_id`, 'DD' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_dd_useddetail` WHERE `created_on` BETWEEN '" . $fdts . "' AND '" . $tdts . "' $orgcondition ");
      } else if ($_REQUEST['action'] == 'fddetails') {
            $lineData2 = array('From ', $fdts, 'To ', $tdts, '', " ", "", "", 'Organisation : -', $orgnname, '');
            $lineData3 = array("S/N", "Purpose", "Security Number", "Security Amount", "Department Name", "State", "Bank Name", "Prepare Date", "Expire Date", "Cancelled Date", "Remarks", "Amendment Date", "Returned Credit Amount", "Returned Credit Dt");
            $filename = "fd_security_report" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData2);
            fputcsv($file, $lineData3);
            $result = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE   `created_on` between '" . $fdts . "' AND '" . $tdts . "' $orgcondition ORDER BY `id` DESC");
      } else if ($_REQUEST['action'] == 'dddetails') {
            $lineData2 = array('From ', $fdts, 'To ', $tdts, '', " ", "", "", 'Organisation : -', $orgnname, '');
            $lineData3 = array("S/N", "Purpose", "Security Number", "Security Amount", "Department Name", "State", "Bank Name", "Prepare Date", "Expire Date", "Cancelled Date", "Remarks", "Amendment Date", "Returned Credit Amount", "Returned Credit Dt");
            $filename = "dd_security_report" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData2);
            fputcsv($file, $lineData3);
            $result = mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE  `created_on` between '" . $fdts . "' AND '" . $tdts . "' $orgcondition ORDER BY `id` DESC");
      } else if ($_REQUEST['action'] == 'bgdetails') {
            $lineData2 = array('From ', $fdts, 'To ', $tdts, '', " ", "", "", 'Organisation : -', $orgnname, '');
            $lineData3 = array("S/N", "Purpose", "Security Number", "Security Amount", "FD NO Against BG", "FD Amount Against BG", "Department Name", "State", "Bank Name", "Prepare Date", "Expire Date", "Claim Date", "Cancelled Date", "Remarks", "Amendment Date", "Returned Credit Amount", "Returned Credit Dt");
            $filename = "bg_security_report" . time() . ".csv";
            $file = fopen($filename, "w");
            fputcsv($file, $lineData2);
            fputcsv($file, $lineData3);
            $result = mysqli_query($con, "SELECT * FROM `fin_bg_useddetail` WHERE  `created_on` between '" . $fdts . "' AND '" . $tdts . "' $orgcondition ORDER BY `id` DESC");
      }
      $i = 1;
      if ($row = mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                  $dept = $fetch->department;
                  $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dept'");
                  $getnmdprts = mysqli_fetch_object($getdpr);
                  $department = $getnmdprts->department;
                  $state = $fetch->state;
                  $getstate = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$state'");
                  $getstatedtl = mysqli_fetch_object($getstate);
                  $statename = $getstatedtl->sname;
                  if ($fetch->type == 'FD') {
                        $getfddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetch->fd_id'");
                        while ($getfddtl = mysqli_fetch_object($getfddetails)) {
                              $bankname = $getfddtl->fd_banknm;
                              $preparedate = $getfddtl->fd_date;
                              $expirydate = $getfddtl->fdexpr_date;
                        }
                  } elseif ($fetch->type == 'BG') {
                        $getfddetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetch->fd_id'");
                        $getfddtl = mysqli_fetch_object($getfddetails);
                        $bankname = $getfddtl->bg_bnknm;
                        $preparedate = $getfddtl->bgpreprd_dt;
                        $expirydate = $getfddtl->bgexpr_dt;
                  } elseif ($fetch->type == 'DD') {
                        $getfddetails = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetch->fd_id'");
                        $getfddtl = mysqli_fetch_object($getfddetails);
                        $bankname = $getfddtl->dd_banknm;
                        $preparedate = $getfddtl->dd_date;
                        $expirydate = $getfddtl->ddexpr_date;
                  }
                  $i++;
                  $department = empty($department) ? 'Not Available' : $department;
                  $statename = empty($statename) ? 'Not Available' : $statename;
                  $bankname = empty($bankname) ? 'Not Available' : $bankname;
                  $preparedate = empty($preparedate) ? 'Not Available' : $preparedate;
                  $expirydate = empty($expirydate) ? 'Not Available' : $expirydate;
                  if ($_REQUEST['action'] == 'alldetails') {
                        $lineData4 = array($i, $fetch->secrettype, $fetch->type, $fetch->security_no, $fetch->security_amount,  $department, $statename, $bankname, $preparedate, $expirydate, "--", "--", "--", "--", "--");
                  } else if ($_REQUEST['action'] == 'bgdetails') {
                        $lineData4 = array($i, $fetch->secrettype, $fetch->security_no, $fetch->security_amount, '--', '--',  $department, $statename, $bankname, $preparedate, $expirydate, "--", "--", "--", "--", "--", "--");
                  } else {
                        $lineData4 = array($i, $fetch->secrettype, $fetch->security_no, $fetch->security_amount,  $department, $statename, $bankname, $preparedate, $expirydate, "--", "--", "--", "--", "--");
                  }
                  fputcsv($file, $lineData4);
            }
      } else {
            $lineData4 = array('', '', '', '', '',  '', '', '', '', "No results found for your current filters.", "", "", "", "", "", "", "");
            fputcsv($file, $lineData4);
      }
      if ($file) {
            fclose($file);
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=" . $filename);
            header("Content-Type: application/csv");
            header("Content-Length: " . filesize($filename));
            ob_clean();
            flush();
            readfile($filename);
            unlink($filename);
            exit();
      }
}
