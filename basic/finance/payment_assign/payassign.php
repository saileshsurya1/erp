<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['payasgn'])) {

   $msg = '';
   $bnkimprt_id = $_GET['bimpid'];
   $acc_id = $_GET['accid'];
   $statement_id = mysqli_real_escape_string($con, $_POST['stmnt_prvw']);
   $bankacc_id = mysqli_real_escape_string($con, $_POST['bankacc_id']);
   $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']);
   $orgnsn_name = mysqli_real_escape_string($con, $_POST['pay_orgnstn']);
   $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
   $payee_nm = mysqli_real_escape_string($con, $_POST['payee_nm']);
   $paid_amnt = mysqli_real_escape_string($con, $_POST['paidamt']);
   //11-9-26 start
   if ($_FILES['fd_attch']['name'] != '' && !empty($_FILES['fd_attch']['name'])) {
      $fua = pathinfo($_FILES['fd_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uaext = pathinfo($_FILES['fd_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $fd_attch = $fua . '-' . time() . '.' . $uaext;
      $fd_attch = $fd_attch;
      $tempname = $_FILES["fd_attch"]["tmp_name"];
      $folder = "../images/fdattch/" . $fd_attch;
      move_uploaded_file($tempname, $folder);
   } else {
      $fd_attch = "";
   }
   //11-9-26 end
   $transaction_date = mysqli_real_escape_string($con, $_POST['transaction_date']);
   if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Others" && $transaction_date > '2024-04-01') {
      $preqnum = mysqli_real_escape_string($con, $_POST['oth_req_num']);
      //   echo"$preqnum" ; exit();
      if ($preqnum != '') {
         $sql_oth = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '$preqnum' AND reassign_status = '0'");
         if (mysqli_num_rows($sql_oth) > 0) {
            echo "<script>alert('Request number $preqnum already assigned.');</script>";
            echo "<script>window.history.go(-1);</script>";
            exit;
         }
      }
   } else {
      $preqnum = mysqli_real_escape_string($con, $_POST['preqnum']);
   }
   $created_on = date('Y-m-d H:i:s');
   //$banimpt_id = mysqli_query($con,"SELECT id FROM fin_payment_entry WHERE bnkimprt_id = '$bnkimprt_id'");
   //$sql = "SELECT * FROM fin_payment_entry WHERE preqnum = '$preqnum'"; changed by gayatri . please discuss with me any one change.

   $banimpt_id = mysqli_query($con, "SELECT id FROM fin_payment_entry WHERE bnkimprt_id = '$bnkimprt_id' AND reassign_status = '0'");
   $sql = "SELECT * FROM fin_payment_entry WHERE preqnum = '$preqnum' AND reassign_status = '0'";
   $result = $con->query($sql);
   $chequedetails = mysqli_query($con, "SELECT y.*,y.id FROM `chqissueentry` y JOIN chq_rqentry x ON y.reqno=x.id WHERE y.status = '1' AND x.chquniqnm = '" . $preqnum . "'");
   $requnum_count_details = mysqli_num_rows($chequedetails);
   // backend validation for dd payment assign
   $ddno = mysqli_real_escape_string($con, $_POST['ddno']);
   $dd_num = mysqli_query($con, "SELECT x.*,y.dd_no FROM fin_payment_entry_dd x JOIN fin_ddtls y ON x.ddno = y.id WHERE x.ddno = '$ddno'");
   $dd_count = mysqli_num_rows($dd_num);
   // end dd
   //backend validation for fd payment assign
   $fdno = mysqli_real_escape_string($con, $_POST['fdno']);
   $fd_num = mysqli_query($con, "SELECT x.*,y.fd_no FROM fin_payment_entry_fd x JOIN fin_fddtls y ON x.fdno = y.id WHERE x.fdno = '$fdno'");
   $fd_count = mysqli_num_rows($fd_num);
   // end fd
   // supplier backend validation
   if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Supplier" && $transaction_date > '2024-04-01') {
      $duplicate_found = 0;
      // Validate PR Data
      if (!empty($_POST['pr_data'])) {
         foreach ($_POST['pr_data'] as $id) {
            $req_num_sup = mysqli_real_escape_string($con, $_POST['req_num_sup'][$id]);
            //$check_query = mysqli_query($con, "SELECT id FROM fin_payment_entry_supplier WHERE req_num = '$req_num_sup'"); changed by gayatri. please discuss with me if any changes required
            $check_query = mysqli_query($con, "SELECT a.id FROM fin_payment_entry a LEFT JOIN fin_payment_entry_supplier b ON a.id = b.payent_id WHERE b.req_num = '$req_num_sup' AND a.reassign_status = '0'");
            if (mysqli_num_rows($check_query) > 0) {
               echo "<script>alert('Request number $req_num_sup already assigned.');</script>";
               $duplicate_found++;
            }
         }
      }
      // Validate Transfer Data
      if (!empty($_POST['tr_data'])) {
         foreach ($_POST['tr_data'] as $id) {
            $req_num_sup_tr = mysqli_real_escape_string($con, $_POST['req_num_sup_tr'][$id]);
            //$check_query = mysqli_query($con, "SELECT id FROM fin_payment_entry_supplier WHERE req_num = '$req_num_sup_tr'");
            $check_query = mysqli_query($con, "SELECT a.id FROM fin_payment_entry a LEFT JOIN fin_payment_entry_supplier b ON a.id = b.payent_id WHERE b.req_num = '$req_num_sup' AND a.reassign_status = '0'");
            if (mysqli_num_rows($check_query) > 0) {
               echo "<script>alert('Request number $req_num_sup_tr already assigned.');</script>";
               $duplicate_found++;
            }
         }
      }
      // Exit only if any duplicate found
      if ($duplicate_found > 0) {
         echo "<script>window.history.go(-1);</script>";
         exit;
      }
   }
   // Santosh 16-09-2026
   if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Overseas_Supplier" && $transaction_date > '2024-04-01') {

      $duplicate_found = 0;

      // Validate Overseas PR Data
      if (!empty($_POST['req_num_sup'])) {
         foreach ($_POST['req_num_sup'] as $id => $req_num_sup) {
            $req_num_sup = mysqli_real_escape_string($con, $req_num_sup);

            $check_query = mysqli_query($con, "SELECT a.id FROM fin_payment_entry a LEFT JOIN fin_payment_entry_supplier b ON a.id = b.payent_id WHERE b.req_num = '$req_num_sup' AND a.reassign_status = '0'");

            if (mysqli_num_rows($check_query) > 0) {
               echo "<script>alert('Request number $req_num_sup already assigned.');</script>";
               $duplicate_found++;
            }
         }
      }

      // Validate Transfer Data
      if (!empty($_POST['tr_data'])) {
         foreach ($_POST['tr_data'] as $id) {
            $req_num_sup_tr = mysqli_real_escape_string($con, $_POST['req_num_sup_tr'][$id]);

            $check_query = mysqli_query($con, "SELECT a.id FROM fin_payment_entry a LEFT JOIN fin_payment_entry_supplier b ON a.id = b.payent_id WHERE b.req_num = '$req_num_sup_tr' AND a.reassign_status = '0'");

            if (mysqli_num_rows($check_query) > 0) {
               echo "<script>alert('Request number $req_num_sup_tr already assigned.');</script>";
               $duplicate_found++;
            }
         }
      }

      // Exit if duplicate found
      if ($duplicate_found > 0) {
         echo "<script>window.history.go(-1);</script>";
         exit;
      }
   }
   // Arrear Assignment validation
   if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Arrear_Assignment") {
      if (!empty($_POST['reqst_no'])) {
         $req_num_arr = mysqli_real_escape_string($con, $_POST['reqst_no']);
         $latest = mysqli_query($con, "SELECT fn.pay_approval_stat 
                                       FROM fin_payment_entry_arrear far 
                                       LEFT JOIN fin_payment_entry fn ON fn.id=far.payent_id 
                                       WHERE req_num = '$req_num_arr' 
                                       ORDER BY fn.id DESC LIMIT 1");
         $latest_row = mysqli_fetch_assoc($latest);
         if ($latest_row && $latest_row['pay_approval_stat'] != '3') {
            echo "<script>alert('Arrear request $req_num_arr already assign.'); window.history.go(-1);</script>";
            exit;
         }
      }
   }
   //End Arrear Assignment validation
   // end supplier

   //   Added by Alok-----14-10-26

   // Sreedhar Advance Rent Validation Start
   if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Advance Rent") {
      if (!empty($_POST['preqnum'])) {
         $preqnum = mysqli_real_escape_string($con, trim($_POST['preqnum']));

         $sql = "SELECT fn.id, fn.pay_approval_stat FROM fin_payment_entry_advance_rent AS far INNER JOIN fin_payment_entry AS fn  ON fn.id = far.payent_id WHERE fn.preqnum = '$preqnum' LIMIT 1";
         $result = mysqli_query($con, $sql);
         if (!$result) {
            die("Database query failed: " . mysqli_error($con));
            echo "<script> alert('Internal Server eror Query urn failed.'); window.history.back(); </script>";
            exit;
         }
         $latest_row = mysqli_fetch_assoc($result);
         if ($latest_row) {
            $pay_approval_stat = (int) $latest_row['pay_approval_stat'];
            if ($pay_approval_stat != 3) {
               echo "<script> alert('Advance Rent request " . htmlspecialchars($preqnum, ENT_QUOTES, 'UTF-8') . " is already assigned.'); window.history.back(); </script>";
               exit;
            }
         }
      }
   }
   // End of Sreedhar Validation Advance Rent

   if ($trnscto == "Loan Assignment") {
      $loanid = trim(mysqli_real_escape_string($con, $_POST['refno']));
      $query = mysqli_query($con, "SELECT SUM(cash_amt) AS totalamount FROM fin_payment_entry_term_loan_oth WHERE loan_id = '$loanid'");
      $total_payassing_result = mysqli_fetch_object($query);
      $totalCredit_loanPayAssign_amount = $total_payassing_result->totalamount ?? 0;
      $master_loan_query = mysqli_query($con, "SELECT loanamnt FROM fin_loan_master WHERE reffno = '$loanid'");
      $mstr_loanpay_result = mysqli_fetch_object($master_loan_query);
      $mstr_loan_amount = $mstr_loanpay_result->loanamnt;
   }
   if (mysqli_num_rows($banimpt_id) > 0) {
      echo "<script>alert('Already assigned');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "FD" && $fd_count > 0) {
      $fd_fh = mysqli_fetch_object($fd_num);
      $fd_n = $fd_fh->fd_no;
      echo "<script>alert('Payment request already entered for FD number: $fd_n');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "DD" && $dd_count > 0) {
      $dd_fh = mysqli_fetch_object($dd_num);
      $dd_n = $dd_fh->dd_no;
      echo "<script>alert('Payment request already entered for DD number: $dd_n');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else if (strtoupper($trnsc_type) == 'DEBIT' && $trnscto == "Cheque" && $result->num_rows == $requnum_count_details) {
      echo "<script>alert('Payment request already entered');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else if ($preqnum != '' && strtoupper($trnsc_type) == 'DEBIT' && $trnscto != "FD" && $trnscto != "Supplier" && $trnscto != "DD" && $trnscto != "Bank Transfer" && $trnscto != "Others" && $trnscto != "Cheque" && $trnscto != 'Bill_Discounting' && $trnscto != "Loan Assignment" && $result->num_rows > 0 && $transaction_date > '2024-04-01') {
      echo "<script>alert('Payment request number: $preqnum already exists!');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else if ($trnscto == "Loan Assignment" && ($totalCredit_loanPayAssign_amount >= $mstr_loan_amount)) {
      echo "<script>alert('Total loan amount has already paid');</script>";
      echo "<script>window.history.go(-1);</script>";
   } else {
      //echo "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`, `frst_apprv`, `frst_apprv_date`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id', '$preqnum', '$trnsc_type', 'offline', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '1', '1','$empid','$created_on')";exit;
      $insqry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `payment_mode`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`, `frst_apprv`, `frst_apprv_date`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id', '$preqnum', '$trnsc_type', 'offline', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '1', '1','$empid','$created_on')");
      $pentry_last_id = mysqli_insert_id($con);
      $pay_request_id = isset($_POST['pay_rqst_id']) ? mysqli_real_escape_string($con, $_POST['pay_rqst_id']) : 0;
      if ($insqry) {
         $updpeqr = mysqli_query($con, "UPDATE fin_banking_imports SET pr_num='$preqnum',is_pay_asgnd='1',is_pay_aprvd='1' WHERE id='$bnkimprt_id'");
         if ($trnscto == "Vendor") {
            $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
            $prjct_name = mysqli_real_escape_string($con, $_POST['prjct_name']);
            $jobodr_num = mysqli_real_escape_string($con, $_POST['jobodr_num']);
            $jobodr_val = mysqli_real_escape_string($con, $_POST['jobodr_val']);
            $subprjct_nm = mysqli_real_escape_string($con, $_POST['subprjct_nm']);
            $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
            $wrk_dscrptn = mysqli_real_escape_string($con, $_POST['wrk_dscrptn']);
            $subprjct_val = mysqli_real_escape_string($con, $_POST['subprjct_val']);
            $req_amt = mysqli_real_escape_string($con, $_POST['req_amt_v']);
            $othr_re = mysqli_real_escape_string($con, $_POST['other_reason']);
            $othr_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`, `bmsnm`, `wrk_dscrptn`, `subprjct_val`,`other_charges_id`,`other_charge_amt`,`rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$vndrnm', '$prjct_name', '$jobodr_num', '$jobodr_val', '$subprjct_nm', '$bmsnm', '$wrk_dscrptn', '$subprjct_val','$othr_re','$othr_amt', '$req_amt', '$paid_amnt', '1')");
            if ($vndrinqr) {
               echo "<script>alert('Vendor payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Supplier") {
            $suplrnm   = mysqli_real_escape_string($con, $_POST['suplrnm']);
            $prj_name  = mysqli_real_escape_string($con, $_POST['prj_name']);
            $ponum     = mysqli_real_escape_string($con, $_POST['ponum']);
            $podate    = mysqli_real_escape_string($con, $_POST['podate']);
            $poamnt    = mysqli_real_escape_string($con, $_POST['poamnt']);
            $spreq_typ = mysqli_real_escape_string($con, $_POST['spreq_typ']);
            $othr_re   = mysqli_real_escape_string($con, $_POST['other_reason']);
            $othr_amt  = mysqli_real_escape_string($con, $_POST['other_amt']);
            
            $is_usd_payment = mysqli_real_escape_string($con, $_POST['payment_currency'] ?? 'NO');
            $other_currency   = mysqli_real_escape_string($con, $_POST['other_currency']);
            $exchange_rate    = mysqli_real_escape_string($con, $_POST['exchange_rate']);
            
            
            if (!empty($_POST['pr_data'])) {
               foreach ($_POST['pr_data'] as $id) {
                  $pr_numbr = mysqli_real_escape_string($con, $_POST['pr_numbr'][$id]);
                  $subprj_nm = mysqli_real_escape_string($con, $_POST['subprj_nm'][$id]);
                  $req_num_sup = mysqli_real_escape_string($con, $_POST['req_num_sup'][$id]);
                  $subpr_id = mysqli_real_escape_string($con, $_POST['subprj_id'][$id]);
                  $bms_name = mysqli_real_escape_string($con, $_POST['bms_name'][$id]);
                  $pramnt = mysqli_real_escape_string($con, $_POST['pramnt'][$id]);
                  $pr_request_amt = mysqli_real_escape_string($con, $_POST['pr_reqamt'][$id]);
                  $trnsrsn = '';
                  $pr_paid_amnt = $paid_amnt;
                  $trns_paid_amnt = '';
                  $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`,`suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`,`subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`,`other_charges_id`,`other_charge_amt`, `request_amount`, `paid_amount`,`is_usd_payment`, `other_currency`, `exchange_rate`) VALUES ('$pentry_last_id', '$pay_request_id', '$req_num_sup', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm','$subpr_id','$bms_name', '$pramnt', '$pr_request_amt', '$pr_request_amt', '$trnsrsn', '0', '$trns_paid_amnt', '1','','','$pr_request_amt','$pr_paid_amnt','$is_usd_payment', '$other_currency', '$exchange_rate')");
               }
            }
            if (!empty($_POST['tr_data'])) {
               foreach ($_POST['tr_data'] as $id) {
                  $pr_numbr = '';
                  $subprj_nm = '';
                  $req_num_sup_tr = mysqli_real_escape_string($con, $_POST['req_num_sup_tr'][$id]);
                  $subpr_id = '';
                  $bms_name = '';
                  $pramnt = '';
                  $trnsrsn = mysqli_real_escape_string($con, $_POST['trnsrsn'][$id]);
                  $trns_rqst_amt = mysqli_real_escape_string($con, $_POST['trreqamt'][$id]);
                  $trns_paid_amnt = $paid_amnt;
                  $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`,`subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`,`other_charges_id`,`other_charge_amt`, `request_amount`, `paid_amount`,`is_usd_payment`, `other_currency`, `exchange_rate`) VALUES ('$pentry_last_id', '$pay_request_id', '$req_num_sup_tr','$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$subpr_id','$bms_name', '$pramnt', '', '', '$trnsrsn', '$trns_rqst_amt', '$trns_rqst_amt', '1','','','$trns_rqst_amt','$trns_paid_amnt','$is_usd_payment', '$other_currency', '$exchange_rate')");
               }
            }
            if ($othr_re != '') {
               $otherchrages = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `subprjid`,`bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`,`other_charges_id`,`other_charge_amt`, `request_amount`, `paid_amount`,`is_usd_payment`, `other_currency`, `exchange_rate`) VALUES ('$pentry_last_id', '$pay_request_id', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '','', '', '0', '0', '', '', '', '1','$othr_re','$othr_amt','$othr_amt','$paid_amnt','$is_usd_payment', '$other_currency', '$exchange_rate')");
            }
            if (empty($_POST['pr_data']) && empty($_POST['tr_data'])) {
               $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`,`subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`,`other_charges_id`,`other_charge_amt`, `request_amount`, `paid_amount`,`is_usd_payment`, `other_currency`, `exchange_rate`) VALUES ('$pentry_last_id', '', '','$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '','', '', '', '', '', '', '', '1','','','$paid_amnt','$paid_amnt','$is_usd_payment', '$other_currency', '$exchange_rate')");
            }
            echo "<script>alert('Supplier payment assign details successfully inserted')</script>";
         } // Santosh 16-09-2026 
         else if ($trnscto == "Overseas_Supplier") {

            $suplrnm   = mysqli_real_escape_string($con, $_POST['suplrnm']);
            $prj_name  = mysqli_real_escape_string($con, $_POST['prj_name']);
            $ponum     = mysqli_real_escape_string($con, $_POST['ponum']);
            $podate    = mysqli_real_escape_string($con, $_POST['podate']);
            $poamnt    = mysqli_real_escape_string($con, $_POST['poamnt']);
            $spreq_typ = mysqli_real_escape_string($con, $_POST['spreq_typ']);
            $othr_re   = mysqli_real_escape_string($con, $_POST['other_reason']);
            $othr_amt  = mysqli_real_escape_string($con, $_POST['other_amt']);
            $currency  = mysqli_real_escape_string($con, $_POST['currency']);

            // PR Data
            if (!empty($_POST['req_num_sup'])) {
               foreach ($_POST['req_num_sup'] as $id => $req_num_sup) {
                  $pr_numbr       = mysqli_real_escape_string($con, $_POST['pr_numbr'][$id]);
                  $subprj_nm      = mysqli_real_escape_string($con, $_POST['subprj_nm'][$id]);
                  $req_num_sup    = mysqli_real_escape_string($con, $req_num_sup);
                  $subpr_id       = mysqli_real_escape_string($con, $_POST['subprj_id'][$id]);
                  $bms_name       = mysqli_real_escape_string($con, $_POST['bms_name'][$id]);
                  $pramnt         = mysqli_real_escape_string($con, $_POST['pramnt'][$id]);
                  $pr_request_amt = mysqli_real_escape_string($con, $_POST['pr_reqamt'][$id]);

                  $trnsrsn = '';
                  $pr_paid_amnt = $paid_amnt;
                  $trns_paid_amnt = '';

                  $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `currency`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$pentry_last_id', '$pay_request_id', '$req_num_sup', '$currency', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$subpr_id', '$bms_name', '$pramnt', '$pr_request_amt', '$pr_request_amt', '$trnsrsn', '0', '$trns_paid_amnt', '1', '', '', '$pr_request_amt', '$pr_paid_amnt')");
               }
            }

            // Transfer Data
            if (!empty($_POST['tr_data'])) {
               foreach ($_POST['tr_data'] as $id) {
                  $pr_numbr = '';
                  $subprj_nm = '';
                  $req_num_sup_tr = mysqli_real_escape_string($con, $_POST['req_num_sup_tr'][$id]);
                  $subpr_id = '';
                  $bms_name = '';
                  $pramnt = '';

                  $trnsrsn = mysqli_real_escape_string($con, $_POST['trnsrsn'][$id]);
                  $trns_rqst_amt = mysqli_real_escape_string($con, $_POST['trreqamt'][$id]);
                  $trns_paid_amnt = $paid_amnt;

                  $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `currency`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$pentry_last_id', '$pay_request_id', '$req_num_sup_tr', '$currency', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$subpr_id', '$bms_name', '$pramnt', '', '', '$trnsrsn', '$trns_rqst_amt', '$trns_rqst_amt', '1', '', '', '$trns_rqst_amt', '$trns_paid_amnt')");
               }
            }

            // Other Charges
            if ($othr_re != '') {
               $otherchrages = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `currency`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$pentry_last_id', '$pay_request_id', '', '$currency', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '', '', '', '0', '0', '', '', '', '1', '$othr_re', '$othr_amt', '$othr_amt', '$paid_amnt')");
            }

            // No PR / No Transaction
            if (empty($_POST['req_num_sup']) && empty($_POST['tr_data'])) {
               $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `req_num`, `currency`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `subprjid`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`, `other_charges_id`, `other_charge_amt`, `request_amount`, `paid_amount`) VALUES ('$pentry_last_id', '$pay_request_id', '', '$currency', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '', '', '', '', '', '', '', '', '1', '', '', '$paid_amnt', '$paid_amnt')");
            }

            echo "<script>alert('Overseas supplier payment assign details successfully inserted')</script>";
         }
         //end
         else if ($trnscto == "Others") {
            $othrhead   = mysqli_real_escape_string($con, $_POST['othrhead']);
            $linkedwith = mysqli_real_escape_string($con, $_POST['linkedwith']);
            $othr_re    = mysqli_real_escape_string($con, $_POST['other_reason']);
            $othr_amt   = mysqli_real_escape_string($con, $_POST['other_amt']);
            
            $is_usd_payment = isset($_POST['other_currency_yn'])? mysqli_real_escape_string($con, $_POST['other_currency_yn']) : 'no';
            $other_currency = isset($_POST['other_currency'])? mysqli_real_escape_string($con, $_POST['other_currency']) : '';
            $exchange_rate = isset($_POST['exchange_rate'])? mysqli_real_escape_string($con, $_POST['exchange_rate']) : '';
            
            
            if ($othrhead == '166') {
               $gst_type_array = isset($_POST['gst_type']) ? $_POST['gst_type'] : [];
               $gst_type = mysqli_real_escape_string($con, implode(',', $gst_type_array));
               $state_id = mysqli_real_escape_string($con, $_POST['state_id']);
               $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
            } else {
               $gst_type = '';
               $state_id = '';
               $gstin = '';
            }
            if ($linkedwith == 'Indivisual') {
               $prjnm = mysqli_real_escape_string($con, $_POST['prjnm']);
               $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
            } else {
               $prjnm = mysqli_real_escape_string($con, $_POST['prjnm_req_num']);
               $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm_req_num']);
            }
            $paytcr = mysqli_real_escape_string($con, $_POST['paytcr']);
            $oth_req_num = mysqli_real_escape_string($con, $_POST['oth_req_num']);
            $requested_amt = mysqli_real_escape_string($con, $_POST['requested_amt']);
            $otheren = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`, `prj_name`, `sprj_name`, `particlr`,`other_charges_id`,`other_charge_amt`, `othr_req_amt`, `paid_othr_amt`, `status`,`is_usd_payment`,`other_currency`,`exchange_rate`) VALUES ('$pentry_last_id', '$pay_request_id', '$othrhead', '$prjnm', '$subprjnm', '$paytcr','$othr_re','$othr_amt', '$requested_amt','$paid_amnt','1','$is_usd_payment','$other_currency','$exchange_rate')");
            if ($otheren) {
               echo "<script>alert('Others payment assign details successfully inserted')</script>";
               echo "<script>window.location.href='../bankassign/mngpayoverview.php?accid=$acc_id';</script>";
            }
         } else if ($trnscto == "Operator") {
            $op_py_req_amt = mysqli_real_escape_string($con, $_POST['op_req_amt']);
            $op_py_req_num = mysqli_real_escape_string($con, $_POST['req_num']);
            $op_id = mysqli_real_escape_string($con, $_POST['op_id']);
            $op_accno = mysqli_real_escape_string($con, $_POST['op_accno']);
            $op_mnth = mysqli_real_escape_string($con, $_POST['op_mnth']);
            $op_rate = mysqli_real_escape_string($con, $_POST['op_rate']);
            $oprinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_operator` (`fin_pay_entry_id`, `pay_request_id`, `pay_req_num`, `operatorid`, `optraccno`, `rqsted_month`, `optr_rate`, `request_amt`, `amountpaid`, `entrydate`,`aprovalstate`) VALUES ('$pentry_last_id', '$pay_request_id', '$op_py_req_num', '$op_id', '$op_accno', '$op_mnth', '$op_rate', '$op_py_req_amt', '$paid_amnt', '$created_on', '0')");
            if ($oprinqr) {
               echo "<script>alert('Operator payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Transporter") {
            $trnsprtrnm = mysqli_real_escape_string($con, $_POST['trnsprtrnm']);
            $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
            $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
            $bmsnm = mysqli_real_escape_string($con, $_POST['bmsnm']);
            $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
            $place_from = mysqli_real_escape_string($con, $_POST['place_from']);
            $place_to = mysqli_real_escape_string($con, $_POST['place_to']);
            $distance = mysqli_real_escape_string($con, $_POST['distance']);
            $material_nm = mysqli_real_escape_string($con, $_POST['material_nm']);
            $mtrl_weight = mysqli_real_escape_string($con, $_POST['mtrl_weight']);
            $service_typ = mysqli_real_escape_string($con, $_POST['service_typ']);
            $lry_model = mysqli_real_escape_string($con, $_POST['lry_model']);
            $dala_typ = mysqli_real_escape_string($con, $_POST['dala_typ']);
            $carrycap = mysqli_real_escape_string($con, $_POST['carrycap']);
            $totalamnt = mysqli_real_escape_string($con, $_POST['totalamnt']);
            $rateper_km = mysqli_real_escape_string($con, $_POST['rateper_km']);
            $rateper_kg = mysqli_real_escape_string($con, $_POST['rateper_kg']);
            $adv_prcnt = mysqli_real_escape_string($con, $_POST['adv_prcnt']);
            $adv_amt = mysqli_real_escape_string($con, $_POST['adv_amt']);
            $final_amnt = mysqli_real_escape_string($con, $_POST['final_amnt']);
            $trnsp_req_amt = mysqli_real_escape_string($con, $_POST['trnsp_req_amt']);
            $othr_re = mysqli_real_escape_string($con, $_POST['other_reason']);
            $othr_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $trnsptqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`, `prjctnm`, `subprjnm`, `bmsnm`, `ponum`, `place_from`, `place_to`, `distance`, `material_nm`, `mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`, `adv_amt`, `final_amnt`,`other_charges_id`,`other_charge_amt`, `trns_req_amt`, `paidamnt`, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$trnsprtrnm', '$prjctnm', '$subprjnm', '$bmsnm', '$ponum', '$place_from', '$place_to', '$distance', '$material_nm', '$mtrl_weight', '$service_typ', '$lry_model', '$dala_typ', '$carrycap', '$totalamnt', '$rateper_km', '$rateper_kg', '$adv_prcnt', '$adv_amt', '$final_amnt','$othr_re','$othr_amt', '$trnsp_req_amt', '$paid_amnt', '1')");
            if ($trnsptqr) {
               echo "<script>alert('Transporter payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Salary Processing") {
            $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
            $location = mysqli_real_escape_string($con, $_POST['location']);
            $month = mysqli_real_escape_string($con, $_POST['month']);
            $year = mysqli_real_escape_string($con, $_POST['year']);
            $req_id = $preqnum;
            $orgname = $orgnsn_name;
            $sp_remarks = mysqli_real_escape_string($con, $_POST['sp_remarks']);
            $monthyr = $year . '-' . $month;
            $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$pentry_last_id', '$req_id', '$benif_acc', '$orgname', '$location', '$monthyr','$paid_amnt', '$sp_remarks', '1')");
            if ($empsqaf) {
               echo "<script>alert('Salary Processing payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Expense") {
            $expns_req_id        = mysqli_real_escape_string($con, $_POST['exp_payreq_id']);
            $expns_req_num       = $preqnum;
            $expns_for           = mysqli_real_escape_string($con, $_POST['expns_for']);
            $exp_for_empcode     = mysqli_real_escape_string($con, $_POST['exp_for_empcode']);
            $prjct               = mysqli_real_escape_string($con, $_POST['prjct']);
            $sub_prjct           = mysqli_real_escape_string($con, $_POST['sub_prjct']);
            $bmsnm               = mysqli_real_escape_string($con, $_POST['bmsnm']);
            $expns_req_amt       = mysqli_real_escape_string($con, $_POST['expns_req_amt']);
            $expns_other_charges = mysqli_real_escape_string($con, $_POST['exp_other_charges']);
            $expns_other_amt     = mysqli_real_escape_string($con, $_POST['exp_other_amt']);
            $expns_total_amt     = mysqli_real_escape_string($con, $_POST['expns_total_amt']);
            
            //---rani 
            $expns_remark = mysqli_real_escape_string($con, $_POST['expns_remark'] ?? '');
            $attachment_path = '';
            if (!empty($_FILES['expns_attachment']['name'])) {
               $upload_dir = "exp_pay_assign/uploads/";
               if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
               }
               $file_name = "EXP_" . time() . "_" . rand(1000, 9999) . "." . pathinfo($_FILES['expns_attachment']['name'], PATHINFO_EXTENSION);

               if (move_uploaded_file($_FILES['expns_attachment']['tmp_name'], $upload_dir . $file_name)) {
                  $attachment_path = $file_name;
               }
            }
            
            $expenen = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `expreqno`, `exp_req_amt`, `paid_exp_amt`,`other_charge`,`other_charge_amnt`,`total_amnt`,`status`,`remark`,
            `attachment`) VALUES ('$pentry_last_id', '$expns_req_id', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm','$expns_req_num','$expns_req_amt', '$paid_amnt','$expns_other_charges','$expns_other_amt','$expns_total_amt', '1','$expns_remark',
            '$attachment_path')");
            if ($expenen) {
               echo "<script>alert('Expense payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Direct_Customer") {
            $expns_req_num   = $preqnum;
            $expns_for       = mysqli_real_escape_string($con, $_POST['expns_for']);
            $exp_for_empcode = mysqli_real_escape_string($con, $_POST['exp_for_empcode']);
            $prjct           = mysqli_real_escape_string($con, $_POST['prjct']);
            $sub_prjct       = mysqli_real_escape_string($con, $_POST['sub_prjct']);
            $bmsnm           = mysqli_real_escape_string($con, $_POST['bmsnm']);
            $taxprefer       = mysqli_real_escape_string($con, $_POST['taxprefer']);
            $fn_bnkr_name    = mysqli_real_escape_string($con, $_POST['fn_bnkr_name']);
            $ref_no          = mysqli_real_escape_string($con, $_POST['ref_no']);

            // Insert main record
            $expenen = mysqli_query($con, "INSERT INTO `fin_payment_entry_dir_cstmr` 
               (`payent_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `taxprefer`, `fn_bnkr_name`, `ref_no`, `crd_amnt`, `status`) 
               VALUES 
               ('$pentry_last_id', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm', '$taxprefer', '$fn_bnkr_name', '$ref_no', '$paid_amnt', '1')");

            if ($expenen) {
               $main_inserted_id = mysqli_insert_id($con);

               // Handle multiple document uploads
               if (!empty($_FILES['sup_doc_file']['name'][0])) {

                  $upload_dir = dirname(__FILE__) . '/dir_cstmr_assign/uploads/';


                  if (!is_dir($upload_dir)) {
                     mkdir($upload_dir, 0777, true);
                  }

                  $total_files = count($_FILES['sup_doc_file']['name']);

                  for ($i = 0; $i < $total_files; $i++) {
                     $doc_name  = mysqli_real_escape_string($con, $_POST['sup_doc_name'][$i]);
                     $file_name = $_FILES['sup_doc_file']['name'][$i];
                     $file_tmp  = $_FILES['sup_doc_file']['tmp_name'][$i];
                     $file_err  = $_FILES['sup_doc_file']['error'][$i];

                     if ($file_err == 0 && $file_name != '') {
                        $new_file_name = time() . '_' . $i . '_' . basename($file_name);
                        $upload_path   = $upload_dir . $new_file_name;

                        if (move_uploaded_file($file_tmp, $upload_path)) {
                           mysqli_query($con, "INSERT INTO `fin_dir_cstmr_attachments` 
                                 (`par_id`, `attachment_name`, `attachment_file`) 
                                 VALUES 
                                 ('$main_inserted_id', '$doc_name', '$new_file_name')");
                        }
                     }
                  }
               }

               echo "<script>alert('Direct Customer payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Rent") { // If Transaction Type is 'Rent'
            $rent_yr = mysqli_real_escape_string($con, $_POST['year']);
            $preqnum_r = mysqli_real_escape_string($con, $_POST['preqnum']);
            $rnt_month = mysqli_real_escape_string($con, $_POST['month']);
            $rent_typ = mysqli_real_escape_string($con, $_POST['type']);
            $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
            if (!empty($_POST['selected_row'])) {
               $selected_index = mysqli_real_escape_string($con, $_POST['selected_row']);
               // Escape input values
               $prjct = mysqli_real_escape_string($con, $_POST['p_id'][$selected_index]);
               $sub_prj = mysqli_real_escape_string($con, $_POST['sp_id'][$selected_index]);
               $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code'][$selected_index]);
               $rnt_pymnt_dt = mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt'][$selected_index]);
               $client = mysqli_real_escape_string($con, $_POST['client'][$selected_index]);
               $rate = mysqli_real_escape_string($con, $_POST['rate'][$selected_index]);
               $rnt_dt = $created_on = date('Y-m-d H:i:s');
            } else {
               $prjct = mysqli_real_escape_string($con, $_POST['p_id']);
               $sub_prj = mysqli_real_escape_string($con, $_POST['sp_id']);
               $rnt_code = mysqli_real_escape_string($con, $_POST['rnt_code']);
               $rnt_pymnt_dt = mysqli_real_escape_string($con, $_POST['rnt_pymnt_dt']);
               $rent_req_amt = mysqli_real_escape_string($con, $_POST['rate']);
               $client = mysqli_real_escape_string($con, $_POST['client']);
               $rate = mysqli_real_escape_string($con, $_POST['rate']);
               $rnt_dt = $created_on = date('Y-m-d H:i:s');
            }
            //Details data to payment entry table
            $rentpaymententry = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`, `rnt_code`, `rnt_dt`, `client`, `prjct`, `sub_prj`, `rent_req_amt`, `paid_rent_amt`, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$orgnsn_name', '$rent_yr', '$rnt_month', '$rent_typ', '$purpose', '$rnt_code', '$rnt_pymnt_dt', '$client', '$prjct', '$sub_prj', '$rent_req_amt', '$paid_amnt', '1')");
            if ($rentpaymententry) {
               // rent code details inserting code
               $rentpaymentid = mysqli_insert_id($con);
               $rentdetailsentry = mysqli_query($con, "INSERT INTO `fin_payment_entry_rentdetails` (`rent_id`, `rent_code`, `owner_name`, `rent_amount`, `payment_assign_date`) VALUES ('$rentpaymentid','$rnt_code','$client', '$rate', '$rnt_dt')");
               if ($rentdetailsentry) {
                  $currentdate = date('d-m-y');
                  $payrequestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE org_id = '$orgnsn_name' AND year ='$rent_yr' AND month ='$rnt_month' AND type ='$rent_typ' AND purpose ='$purpose' AND payment_status = '0'");
                  $getreq = mysqli_fetch_object($payrequestdetails);
                  $payreq_id = $getreq->payreq_id;
                  $rentdeatils = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent_details` WHERE payreq_id = '$payreq_id'");
                  $getrent = mysqli_fetch_object($rentdeatils);
                  $rnt_code = $getrent->rnt_code;
                  // Update emi paid status
                  $updates = mysqli_query($con, "UPDATE rent_emi_details SET paid_status = '1',payment_date ='$currentdate' WHERE rent_code = '$rnt_code' AND year ='$rent_yr' AND month ='$rnt_month' AND rent_type ='$rent_typ' AND purpose ='$purpose'");
                  if ($updates) {
                     $updat = mysqli_query($con, "UPDATE fin_payment_request_rent SET payment_status = '1' WHERE org_id = '$orgnsn_name' AND year ='$rent_yr' AND month ='$rnt_month' AND type ='$rent_typ' AND purpose ='$purpose'");
                  }
               }
            }
            echo "<script>alert('Rent payment assign details successfully inserted')</script>";
         } else if ($trnscto == "FD") { // If Transaction Type is 'FD'
            $fdno = mysqli_real_escape_string($con, $_POST['fdno']);
            $fdpurpose = mysqli_real_escape_string($con, $_POST['fdpurpose']);
            $fdmessage = mysqli_real_escape_string($con, $_POST['fdmessage']);
            $fd_rqst_amt = mysqli_real_escape_string($con, $_POST['fd_rqst_amt']);
            $prj_name = mysqli_real_escape_string($con, $_POST['prj_name']);
            $sprj_name = mysqli_real_escape_string($con, $_POST['sprj_name']);
            //11-9-26 start 
            $other_reason = mysqli_real_escape_string($con, $_POST['other_reason']);
            $other_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']); //debit
            $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']); //credit
            $bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
            $acc_no = mysqli_real_escape_string($con, $_POST['acc_no']);
            $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);

            // trnsc_type
            // if($other_reason){
            //    if($total_amount ==$paid_amnt || $total_amt ==$paid_amnt){
            //    $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch')");
            //    }else{
            //       echo "<script>alert('Paid/Approved Amount Not Same as FD Amount')</script>";
            //    }
            // }else{
            //    if($trnsc_type== 'CREDIT'){
            //       if($total_amt ==$paid_amnt){
            //          $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch')");
            //       }else{
            //           echo "<script>alert('Paid/Approved Amount Not Same as FD Amount')</script>";
            //       }
            //    }else{
            //       $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch')");
            //    }
            // }
            $transaction_ids = $_POST['transaction_ids'] ?? [];

            if (!is_array($transaction_ids)) {
               $transaction_ids = [$transaction_ids];
            }



            $other_reason = mysqli_real_escape_string($con, $_POST['other_reason']);
            $other_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']); // debit
            $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']); // credit

            //if($other_reason){
            if ($total_amount == $paid_amnt || $total_amt == $paid_amnt) {
               if ($transaction_ids) {
                  foreach ($transaction_ids as $transaction_id) {
                     $transaction_id = $transaction_id;
                     $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`,`fd_transactions_id`,`bank_acc`, `bank_name`, `bank_ifsc`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch','$transaction_id','$acc_no','$bank_name','$acc_no')");
                  }
               } else {
                  $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`,`fd_transactions_id`,`bank_acc`, `bank_name`, `bank_ifsc`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch','$transaction_id','$acc_no','$bank_name','$acc_no')");
               }
            } else {
               echo "<script>alert('Paid/Approved Amount Not Same as FD Amount')</script>";
            }
            // }else{
            //    if($trnsc_type== 'CREDIT'){
            //       if($total_amt ==$paid_amnt){
            //          $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`,`fd_transactions_id`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch','$transaction_id')");
            //       }else{
            //           echo "<script>alert('Paid/Approved Amount Not Same as FD Amount')</script>";
            //       }
            //    }else{
            //       $empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`,`other_charges_id`,`other_charge_amt`, `paid_amnt`, `status`,`fd_attch`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt','$other_reason','$other_amt', '$paid_amnt', '1','$fd_attch')");
            //    }
            // }



            //11-9-26 end
            //$empsqfd = mysqli_query($con, "INSERT INTO `fin_payment_entry_fd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`,`prj_name`,`sprj_name`,`fdno`, `fdpurpose`, `fd_message`, `fd_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '','$prj_name','$sprj_name', '$fdno', '$fdpurpose', '$fdmessage', '$fd_rqst_amt', '$paid_amnt', '1')");
            if ($empsqfd) {
               echo "<script>alert('FD payment assign details successfully inserted')</script>";
            }
         }
         // else if ($trnscto == "Collection") 
         // { // If Transaction Type is 'Collection'
         //    $debtor_typ = mysqli_real_escape_string($con, $_POST['debtor_typ']);
         //    $clientnm = mysqli_real_escape_string($con, $_POST['clientnm']);
         //    $transaction_for = mysqli_real_escape_string($con, $_POST['transaction_for']);
         //    $unit_nmid = mysqli_real_escape_string($con, $_POST['unit_nmid']);
         //    $prj_name = mysqli_real_escape_string($con, $_POST['prj_name']);
         //    $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
         //    $col_requested_amt = mysqli_real_escape_string($con, $_POST['col_requested_amt']);
         //    $remark = mysqli_real_escape_string($con, $_POST['remark']);
         //    $colldqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `transaction_for`, `unit_nmid`, `prj_id`, `subprj_id`, `col_req_amt`, `paid_col_amt`,`remarks`,`status`, `created_date`) VALUES ('$pentry_last_id', '$pay_request_id', '$debtor_typ', '$clientnm', '$transaction_for', '$unit_nmid', '$prj_name','$sbprjctnm','$col_requested_amt', '$paid_amnt','$remark', '1', '$created_on')");
         //    if($colldqr)
         //    {
         //       echo "<script>alert('Collection payment assign details successfully inserted')</script>";
         //    }
         // }
         else if ($trnscto == "Collection") { // If Transaction Type is 'Collection'
            $debtor_typ        = mysqli_real_escape_string($con, $_POST['debtor_typ']);
            $clientnm          = mysqli_real_escape_string($con, $_POST['clientnm']);
            $transaction_for   = mysqli_real_escape_string($con, $_POST['transaction_for']);

            //$multiple_subproject = $_POST['multiple_subproject'] ?? [];
            $multi_subprj      = mysqli_real_escape_string($con, $_POST['multi_subprj']);

            $unit_nmid         = mysqli_real_escape_string($con, $_POST['unit_nmid']);
            $prj_name          = mysqli_real_escape_string($con, $_POST['prj_name']);
            $col_requested_amt = mysqli_real_escape_string($con, $_POST['col_requested_amt']);
            $remark            = mysqli_real_escape_string($con, $_POST['remark']);

            $is_multiple_project_array = is_array($_POST['multiple_project_ids']);
            // echo "<pre>";
            // echo "PROJECT IDS:\n";
            // print_r($_POST['multiple_project_ids']);
            // echo "\nSUB PROJECT IDS:\n";
            // print_r($_POST['multiple_subproject_ids']);
            // echo "\nSUB PROJECT AMOUNTS:\n";
            // print_r($_POST['multiple_subproject_amounts']);
            // echo "</pre>";
            // exit;

            if ($transaction_for === "EPC" && !empty($_POST['multiple_project_ids']) && $is_multiple_project_array) {
               $multiple_project_ids        = $_POST['multiple_project_ids'];
               $multiple_subproject_ids     = $_POST['multiple_subproject_ids'];
               $multiple_subproject_amounts = $_POST['multiple_subproject_amounts'];

               foreach ($multiple_project_ids as $projectIndex => $project_id) {
                  $project_id = mysqli_real_escape_string($con, $project_id);
                  // Get sub-projects for this project
                  if (isset($multiple_subproject_ids[$projectIndex]) && is_array($multiple_subproject_ids[$projectIndex])) {
                     foreach ($multiple_subproject_ids[$projectIndex] as $subIndex => $subprj_id) {

                        $subprj_id = mysqli_real_escape_string($con, $subprj_id);
                        $amount = $multiple_subproject_amounts[$projectIndex][$subIndex] ?? '';
                        $amount = mysqli_real_escape_string($con, $amount);

                        if (!empty($project_id) && !empty($subprj_id) && !empty($amount)) {
                           $colldqr = mysqli_query(
                              $con,
                              "INSERT INTO `fin_payment_entry_collection`
                                 (`payent_id`,`pay_rqst_id`,`debtor_typ`, `clientnm`,`transaction_for`, `unit_nmid`,`prj_id`, `subprj_id`, `col_req_amt`, `paid_col_amt`,`remarks`,`status`, `created_date`)
                                 VALUES
                                 ('$pentry_last_id','$pay_request_id', '$debtor_typ','$clientnm','$transaction_for','$unit_nmid','$project_id','$subprj_id','$col_requested_amt', '$amount','$remark','1','$created_on')"
                           );
                        }
                     }
                  }
               }

               echo "<script>
                     alert('Collection Payment Assign Details Successfully Inserted22')
               </script>";
               // Check if multiple subproject enabled
            } else if ($transaction_for === "EPC" && $multi_subprj == 'Yes' && !empty($_POST['subprj_ids']) && is_array($_POST['subprj_ids'])) {
               $subprj_ids = $_POST['subprj_ids'];
               $subprj_amounts = $_POST['subprj_amounts'];

               foreach ($subprj_ids as $idx => $subprj_id) {
                  $subprj_id = mysqli_real_escape_string($con, $subprj_id);
                  $col_requested_amt1 = mysqli_real_escape_string($con, $subprj_amounts[$idx]);

                  if (!empty($subprj_id) && !empty($col_requested_amt1)) {
                     $colldqr = mysqli_query($con, "
                           INSERT INTO `fin_payment_entry_collection` 
                           (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `transaction_for`, `unit_nmid`, `prj_id`, `subprj_id`, `col_req_amt`, `paid_col_amt`, `remarks`, `status`, `created_date`) 
                           VALUES 
                           ('$pentry_last_id', '$pay_request_id', '$debtor_typ', '$clientnm', '$transaction_for', '$unit_nmid', '$prj_name', '$subprj_id', '$col_requested_amt', '$col_requested_amt1', '$remark', '1', '$created_on')
                        ");
                  }
               }
               echo "<script>alert('Collection payment assign details successfully inserted')</script>";
            } else {
               $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
               $colldqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `transaction_for`, `unit_nmid`, `prj_id`, `subprj_id`, `col_req_amt`, `paid_col_amt`,`remarks`,`status`, `created_date`) VALUES ('$pentry_last_id', '$pay_request_id', '$debtor_typ', '$clientnm', '$transaction_for', '$unit_nmid', '$prj_name','$sbprjctnm','$col_requested_amt', '$paid_amnt','$remark', '1', '$created_on')");
               if ($colldqr) {
                  echo "<script>alert('Collection payment assign details successfully inserted')</script>";
               }
            }
         } else if ($trnscto == "GST") { // If Transaction Type is 'GST'
            $organisation = $orgnsn_name;
            $state_nm = mysqli_real_escape_string($con, $_POST['statenm']);
            $gstnum = mysqli_real_escape_string($con, $_POST['gstno']);
            $fromdate = mysqli_real_escape_string($con, $_POST['fromdate']);
            $todate = mysqli_real_escape_string($con, $_POST['todate']);
            $reqamt = mysqli_real_escape_string($con, $_POST['reqamt']);
            $gsttqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`payent_id`, `pay_rqst_id`, `organisation`, `state_nm`, `gstnum`, `gst_req_amt`, `fromdate`, `todate`, `paid_gst_amt`, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$organisation', '$state_nm', '$gstnum', '$reqamt', '$fromdate', '$todate', '$paid_amnt', '1')");
            if ($gsttqr) {
               echo "<script>alert('GST payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Withdraw") { // If Transaction Type is 'Withdraw'
            $wdrawer_nm = mysqli_real_escape_string($con, $_POST['drwrnm']);
            $reqamt = mysqli_real_escape_string($con, $_POST['reqamt']);
            $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$wdrawer_nm', '$reqamt', '$paid_amnt', '1')");
            if ($ownrwdqr) {
               echo "<script>alert('Withdraw payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Bank Transfer") {
            // rani code start 03-09-2026
            if (strtoupper($trnsc_type) == 'DEBIT') {
               // ======FROM DETAILS=================
               $org_nm    = mysqli_real_escape_string($con, $_POST['from_org_id'] ?? '');
               $bnkaccnt  = mysqli_real_escape_string($con, $_POST['from_bank_account'] ?? '');
               $bank_id   = mysqli_real_escape_string($con, $_POST['from_bankname'] ?? '');
               $prj_id    = mysqli_real_escape_string($con, $_POST['from_project'] ?? '');
               $subprj_id = mysqli_real_escape_string($con, $_POST['from_sub_project'] ?? '');
            } else if (strtoupper($trnsc_type) == 'CREDIT') {
               // =====TO DETAILS=======================
               $org_nm    = mysqli_real_escape_string($con, $_POST['to_org'] ?? '');
               $bnkaccnt  = mysqli_real_escape_string($con, $_POST['to_bank_account'] ?? '');
               $bank_id   = mysqli_real_escape_string($con, $_POST['to_bankname'] ?? '');
               $prj_id    = mysqli_real_escape_string($con, $_POST['to_project'] ?? '');
               $subprj_id = mysqli_real_escape_string($con, $_POST['to_sub_project'] ?? '');
            }

            $bnktrn_remarks         = mysqli_real_escape_string($con, $_POST['bnktrn_remarks'] ?? '');
            $other_charges_reason   = mysqli_real_escape_string($con, $_POST['other_charges_reason'] ?? '');
            $other_charges_amount   = mysqli_real_escape_string($con, $_POST['other_charges_amount'] ?? '0');
            $total_requested_amount = mysqli_real_escape_string($con, $_POST['total_requested_amount'] ?? $paid_amnt);
            $request_num            = mysqli_real_escape_string($con, $_POST['request_num'] ?? '');
            $request_id             = mysqli_real_escape_string($con, $_POST['request_id'] ?? '0');
            $transfer_amount        = mysqli_real_escape_string($con, $_POST['transfer_amount'] ?? '0');

            // --- File Upload Handling ---
            $attachment = '';
            if (isset($_FILES['bnktrn_attachment']) && $_FILES['bnktrn_attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
               if ($_FILES['bnktrn_attachment']['error'] !== UPLOAD_ERR_OK) {
                  die("Upload error code: " . $_FILES['bnktrn_attachment']['error']);
               }

               $upload_dir = __DIR__ . "/banktr_pay_assign/uploads/";
               if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
               }
               $extension = strtolower(pathinfo($_FILES['bnktrn_attachment']['name'], PATHINFO_EXTENSION));
               $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];

               if (!in_array($extension, $allowed_extensions)) {
                  die("Invalid file type.");
               }
               if ($_FILES['bnktrn_attachment']['size'] > 5 * 1024 * 1024) {
                  die("File size must not exceed 5MB.");
               }

               $file_name = "BANK_TRANSFER_" . time() . "_" . rand(1000, 9999) . "." . $extension;
               $target_file = $upload_dir . $file_name;
               if (move_uploaded_file(
                  $_FILES['bnktrn_attachment']['tmp_name'],
                  $target_file
               )) {
                  $attachment = $file_name;
               } else {
                  die("File upload failed.");
               }
            }

            $banktrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_bank_trans`(`payent_id`,`req_num_id`,`request_number`,`type`,`project`,`sub_project`,`bankname`,`transfer_amt`, `org_nm`,`bnkaccnt`, `paid_amnt`,`bnktrn_remarks`, `other_charges_reason`,`othercharge`,`attch`, `created_by`) VALUES ('$pentry_last_id', '$request_id','$request_num', '$trnsc_type', '$prj_id', '$subprj_id','$bank_id','$transfer_amount', '$org_nm','$bnkaccnt','$paid_amnt','$bnktrn_remarks', '$other_charges_reason','$other_charges_amount','$attachment', '$empid')");

            if ($banktrqr) {
               echo "<script> alert('Bank Transfer / Internal Fund Transfer payment Assign Details Successfully Inserted');</script>";
            } else {
               echo "<script>alert('Error while inserting Bank Transfer details: " . mysqli_error($con) . "'); </script>";
            }

            // rani code end 03-09-2026

            // If Transaction Type is 'Bank Transfer'
            // $org_nm = mysqli_real_escape_string($con, $_POST['org_nm']);
            // $bnkaccnt = mysqli_real_escape_string($con, $_POST['bnkaccnt']);
            // $bnktrn_remarks = mysqli_real_escape_string($con, $_POST['bnktrn_remarks']);             
            // $banktrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_bank_trans` (`payent_id`, `org_nm`, `bnkaccnt`,`paid_amnt`, `bnktrn_remarks`, `created_by`) VALUES ('$pentry_last_id', '$org_nm', '$bnkaccnt', '$paid_amnt', '$bnktrn_remarks', '$empid')");
            // if($banktrqr)
            // {
            //    echo "<script>alert('Bank transfer payment assign details successfully inserted')</script>";
            // }
         } else if ($trnscto == "Cheque") { // If Transaction Type is 'Cheque'
            $chqno = mysqli_real_escape_string($con, $_POST['chqno']);
            $chqpurpose = mysqli_real_escape_string($con, $_POST['chqpurpose']);
            $chqclient = mysqli_real_escape_string($con, $_POST['chqclient']);
            $chqmessage = mysqli_real_escape_string($con, $_POST['chqmessage']);
            $chq_rqst_amt = mysqli_real_escape_string($con, $_POST['chq_rqst_amt']);
            $req_by = mysqli_real_escape_string($con, $_POST['req_by']);
            $payrqstid = mysqli_real_escape_string($con, $_POST['payrqstid']);

            // added shiva prj_id,subprj_id
            $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']); // added shiva 
            $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']); // added shiva 
            $empsqchq = mysqli_query($con, "INSERT INTO `fin_payment_entry_chq` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `chqno`, `prj_id`,`subprj_id`,`purpose`, `chqclient`, `chqmessage`, `chq_rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '$payrqstid', '$preqnum', '$req_by', '', '$chqno','$prj_id','$subprj_id', '$chqpurpose', '$chqclient', '$chqmessage', '$chq_rqst_amt', '$paid_amnt', '1')");
            if ($empsqchq) {
               echo "<script>alert('Cheque payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Asset Finance") { // If Transaction Type is 'Asset Finance'
            $benif_acc = mysqli_real_escape_string($con, $_POST['benif_acc']);
            $af_message = mysqli_real_escape_string($con, $_POST['af_message']);
            $af_req_id = mysqli_real_escape_string($con, $_POST['af_req_id']);
            $af_purpose = mysqli_real_escape_string($con, $_POST['af_purpose']);
            $af_request_amount = mysqli_real_escape_string($con, $_POST['af_request_amount']);
            $af_finalid = $preqnum;
            $prj_id = mysqli_real_escape_string($con, $_POST['prj_name']);
            $sprj_id = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
            $assetfiquery = mysqli_query($con, "INSERT INTO `fin_payment_entry_asset_fin` (`payent_id`, `af_req_id`, `name_id`, `afl_amount`, `purpose`, `message`, `astfinl_id`,`prj_id`,`sprj_id`,`status`) VALUES ('$pentry_last_id', '$af_req_id', '$benif_acc', '$paid_amnt', '$af_purpose', '$af_message', '$af_finalid','$prj_id','$sprj_id','1')");
            if ($assetfiquery) {
               echo "<script>alert('Asset finance payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "DD") { // If Transaction Type is 'DD'
            $ddno = mysqli_real_escape_string($con, $_POST['ddno']);
            $ddpurpose = mysqli_real_escape_string($con, $_POST['ddpurpose']);
            $ddexprsn = mysqli_real_escape_string($con, $_POST['ddexprsn']);
            $ddbenificiary = mysqli_real_escape_string($con, $_POST['ddbenificiary']);
            $ddprjname = mysqli_real_escape_string($con, $_POST['prj_name']);
            $ddsubprjname = mysqli_real_escape_string($con, $_POST['sprj_name']);
            $ddmessage = mysqli_real_escape_string($con, $_POST['ddmessage']);
            $ddreqamt = mysqli_real_escape_string($con, $_POST['dd_rqst_amt']);
            $ddothid = mysqli_real_escape_string($con, $_POST['other_reason']);
            $ddothamt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $ddentryqry = mysqli_query($con, "INSERT INTO `fin_payment_entry_dd` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`, `empcode`, `ddno`, `prj_id`, `sprj_id`, `purpose`, `exprsn`, `benificiary`, `dd_message`, `dd_rqst_amt`, `other_charges_id`, `other_charge_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '0', '', '', '', '$ddno','$ddprjname','$ddsubprjname', '$ddpurpose', '$ddexprsn', '$ddbenificiary', '$ddmessage', '$ddreqamt','$ddothid','$ddothamt', '$paid_amnt', '1')");
            if ($ddentryqry) {
               echo "<script>alert('DD payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Loan Assignment") { // If Transaction Type is 'Loan Assignment'
            $type = mysqli_real_escape_string($con, $_POST['type']);
            if ($type == 'Cash') {
               $type_data = $type;
               $remark = mysqli_real_escape_string($con, $_POST['remark']);
            } else if ($type == 'Others') {
               $type_data = $type;
               $remark = '';
            } else {
               $type_data = 'EMI';
               $remark = '';
            }
            $prj = mysqli_real_escape_string($con, $_POST['loan_prj'] ?? '');
            $subprj = mysqli_real_escape_string($con, $_POST['loan_subprj'] ?? '');
            $loanid = mysqli_real_escape_string($con, $_POST['refno']);
            $account_no =  mysqli_real_escape_string($con, $_POST['account_no']);
            $nbfc_name = mysqli_real_escape_string($con, $_POST['nbfcname']);
            //$cash_amount = mysqli_real_escape_string($con, $_POST['cash_amount']);
            $other_crg_emi = mysqli_real_escape_string($con, $_POST['other_crg_emi']);
            $other_amt_emi = mysqli_real_escape_string($con, $_POST['other_amt_emi']);

            $total_amt = mysqli_real_escape_string($con, $_POST['total_amt']);
            $chkeminumb = count($_POST['chkemi'] ?? []);

            //Added by Alok-----
            $loan_amount = mysqli_real_escape_string($con, $_POST['loan_amount'] ?? '');
            $other_chrg_adjst = mysqli_real_escape_string($con, $_POST['other_chrg_adjst'] ?? '');
            if ($other_chrg_adjst == 'adtn') {
               $cash_amount = $total_amt - $other_amt_emi;
            } elseif ($other_chrg_adjst == 'minus') {
               $cash_amount = $total_amt + $other_amt_emi;
            }
            if (strtoupper($trnsc_type) == 'DEBIT') {
               for ($i = 0; $i < $chkeminumb; $i++) {
                  $chkemi = $_POST['chkemi'][$i];
                  $prexpld = explode("/", $chkemi);
                  $loan_id = $prexpld[0];
                  $emi_dt = $prexpld[1];
                  $emi_amt = $prexpld[2];
                  $emi_interest = $prexpld[3];
                  $emi_principal = $prexpld[4];
                  $emi_total = $prexpld[5];
                  $emi_outstanding = $prexpld[6];

                  $schq = mysqli_query($con, "SELECT `emi_amount` AS full_emi FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$loan_id' AND `emi_date`='$emi_dt' ORDER BY `id` ASC LIMIT 1");
                  if ($schq && ($schrow = mysqli_fetch_object($schq))) {
                     $emi_amt = number_format((float)$schrow->full_emi, 2, '.', '');
                  }

                  $emi_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan`(`payent_id`,`acc_no`,`loan_id`,`emi_dt`,`emi_amt`,`emi_interest`,`emi_principal`,`emi_total`,`emi_outstanding`, `paid_status`,`paid_dt`) VALUES ('$pentry_last_id','$account_no','$loan_id','$emi_dt', '$emi_amt', '$emi_interest', '$emi_principal', '$emi_total', '$emi_outstanding','1','$created_on')");
               }
            }
            //   $oth_entry = mysqli_query($con,"INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`loan_id`,`pay_type`,`prj_id`,`subprj_id`,`cash_amt`,`loan_amount`,`tot_amt`,`oth_char`,`othr_amt`,`remark`) VALUES ('$pentry_last_id','$loanid','$type_data','$prj','$subprj','$cash_amount','$loan_amount','$total_amt','$other_crg_emi','$other_amt_emi','$remark')");
            $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_term_loan_oth`(`payent_id`,`loan_id`,`pay_type`,`prj_id`,`subprj_id`,`cash_amt`,`loan_amount`,`tot_amt`,`oth_char`, `other_chrg_adjst`,`othr_amt`,`remark`) VALUES ('$pentry_last_id','$loanid','$type_data','$prj','$subprj','$cash_amount','$loan_amount','$total_amt','$other_crg_emi','$other_chrg_adjst','$other_amt_emi','$remark')");
            echo "<script>alert('Term loan details successfully inserted')</script>";
         } else if ($trnscto == "Loan Advance") { // If Transaction Type is 'Loan Advance'
            $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
            if (strtoupper($trnsc_type) == 'DEBIT') {
               $req_id = $preqnum;
            } else {
               $req_id = mysqli_real_escape_string($con, $_POST['req_num']);
            }
            $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
            $message = mysqli_real_escape_string($con, $_POST['message']);
            $l_amount = mysqli_real_escape_string($con, $_POST['loan_amount']);
            $loan_id = mysqli_real_escape_string($con, $_POST['loan_id']);
            $loanothid = mysqli_real_escape_string($con, $_POST['other_reason']);
            $loanothamt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $loanadventryqry = mysqli_query($con, "INSERT INTO `fin_payment_entry_loan_adv` (`payent_id`, `req_id`, `fullname_id`, `purpose`, `message`, `l_amount`, `loan_id`, `other_charges_id`, `other_charge_amt`, `status`) VALUES ('$pentry_last_id', '$req_id', '$emp_id', '$purpose', '$message', '$l_amount','$loan_id','$loanothid', '$loanothamt','1')");
            if ($loanadventryqry) {
               echo "<script>alert('Loan advance payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "Bill_Discounting") {
            mysqli_begin_transaction($con);
            try {

               $reqno        = mysqli_real_escape_string($con, $_POST['reqno']);
               $organisation = mysqli_real_escape_string($con, $_POST['organ']);
               $trader       = mysqli_real_escape_string($con, $_POST['financer']);
               $prj_id       = mysqli_real_escape_string($con, $_POST['project']);
               $subprj_id    = mysqli_real_escape_string($con, $_POST['subprj']);
               $createBy     = mysqli_real_escape_string($con, $_POST['fullname']); //--it will come from fin_rxil_discounting table
               $create_dt    = date('Y-m-d H:i:s', strtotime($_POST['creaton']));  //--it will come from fin_rxil_discounting table
               $create_dt    = mysqli_real_escape_string($con, $create_dt);

               $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
               $othercharge = mysqli_real_escape_string($con, $_POST['other_ch']);
               $other_reason = mysqli_real_escape_string($con, $_POST['other_reason']);
               if ($_POST['description'] !== '') {
                  $message = mysqli_real_escape_string($con, $_POST['description']);
               } else {
                  $message = mysqli_real_escape_string($con, $_POST['cr_description']);
               }


               $created_by   = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID']);
               $created_on   = date('Y-m-d H:i:s');

               //--When Payment request is present
               if (isset($_POST['reqno']) && !empty($_POST['reqno'])) {

                  $details_query = mysqli_query($con, "INSERT INTO `fin_payment_entry_rxil`(`payent_id`, `pay_rqst_id`, `req_no`, `organ_id`, `financer_id`, `prj_id`, `subprj_id`, `other_charge`, `total_amount`, `other_reason`,`message`, `created_by`, `created_on`, `status`, `type`) VALUES ('$pentry_last_id', '$pay_request_id', '$reqno', '$organisation', '$trader','$prj_id', '$subprj_id','$othercharge', '$total_amount', '$other_reason', '$message','$created_by', '$created_on', '1', '1')");

                  if (!$details_query) {
                     throw new Exception(mysqli_error($con));
                  }

                  $last_id = mysqli_insert_id($con);

                  if (!empty($_POST['inv_no'])) {
                     $inv_type_count = count($_POST['inv_no']);
                     $totamount = 0;

                     for ($i = 0; $i < $inv_type_count; $i++) {

                        $inv_no = mysqli_real_escape_string($con, $_POST['inv_no'][$i]);
                        $inv_type = mysqli_real_escape_string($con, $_POST['inv_type'][$i]);
                        $inv_name = mysqli_real_escape_string($con, $_POST['inv_name'][$i]);
                        $amount = mysqli_real_escape_string($con, $_POST['amount'][$i]);

                        // santosh
                        $currency      = mysqli_real_escape_string($con, $_POST['currency'][$i]);
                        $exchange_rate = mysqli_real_escape_string($con, $_POST['exchange_rate'][$i]);

                        $invdetails = mysqli_query($con, "INSERT INTO `fin_payment_entry_rxil_dtls`(`payEntRxil_id`, `payent_id`, `pay_rqst_id`, `inv_type`, `inv_name`, `inv_no`, `amount`, `created_on`, `currency`, `ex_rate`) VALUES ('$last_id', '$pentry_last_id', '$pay_request_id', '$inv_type', '$inv_name', '$inv_no', '$amount', '$create_dt', '$currency', '$exchange_rate')");

                        if (!$invdetails) {
                           throw new Exception(mysqli_error($con));
                        }

                        $totamount += $amount;
                     }

                     $query = mysqli_query($con, "UPDATE fin_payment_entry_rxil SET amount='$totamount' WHERE id='$last_id'");

                     if (!$query) {
                        throw new Exception(mysqli_error($con));
                     }
                  }
               } else if (empty($_POST['reqno'])) {
                  //--When Payment request not present
                  $paidamt     = mysqli_real_escape_string($con, $_POST['paidamt']);
                  $pay_orgnstn = mysqli_real_escape_string($con, $_POST['pay_orgnstn']);

                  $details_query = mysqli_query($con, "INSERT INTO `fin_payment_entry_rxil`(`payent_id`, `organ_id`, `financer_id`, `prj_id`, `subprj_id`, `amount`, `total_amount`, `message`, `created_by`, `created_on`, `status`, `type`) VALUES ('$pentry_last_id', '$pay_orgnstn', '$trader','$prj_id', '$subprj_id', '$paidamt', '$paidamt', '$message','$created_by', '$created_on', '1', '3')");

                  if (!$details_query) {
                     throw new Exception(mysqli_error($con));
                  }
               }

               mysqli_commit($con);

               echo "<script>alert('Bill Discounting Payment details successfully inserted');</script>";
            } catch (Exception $e) {

               mysqli_rollback($con);

               echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
            }
         } else if ($trnscto == "LC_Processing") {
            $reqno    = mysqli_real_escape_string($con, $_POST['lcno']);
            $lcdt     = mysqli_real_escape_string($con, $_POST['lcdt']);
            $lcamnt   = mysqli_real_escape_string($con, $_POST['lcamnt']);
            $organ    = mysqli_real_escape_string($con, $_POST['organ']);
            $project  = mysqli_real_escape_string($con, $_POST['project']);
            $subprj   = mysqli_real_escape_string($con, $_POST['subprj']);
            $supplier = mysqli_real_escape_string($con, $_POST['supplier']);
            $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
            $created_by = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID']);
            $created_on = date('Y-m-d H:i:s');
            $msg          = mysqli_real_escape_string($con, $_POST['description']);
            $total_amount = mysqli_real_escape_string($con, $_POST['total_amount']);
            $message      = mysqli_real_escape_string($con, $_POST['description']);
            $change_rate  = $_POST['change_rate_usd'] ?? 'no';
            $do_assign    = mysqli_real_escape_string($con, $change_rate);

            $details_query = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc` 
                                (`payent_id`,`pay_rqst_id`, `lc_id`, `client_id`, `transc_amt`, `transc_dt`, `total_amt`, `org_id`, `prj_id`, `subprj_id`, `request_by`, `request_dt`, `message`,`do_assign`) 
                                VALUES ('$pentry_last_id','$pay_request_id', '$reqno', '$supplier', '$lcamnt', '', '$total_amount', '$organ', '$project', '$subprj', '$fullname', '$created_on', '$msg','$do_assign')");

            $last_id = mysqli_insert_id($con);

            if (!empty($_POST['invoice_number'])) {
               $inv_no_count = count($_POST['invoice_number']);
               
               for ($i = 0; $i < $inv_no_count; $i++) {
                  $invc_no = mysqli_real_escape_string($con, $_POST['invoice_number'][$i]);
                  $invc_dt = mysqli_real_escape_string($con, $_POST['invcdt'][$i]);
                  $invc_amnt = mysqli_real_escape_string($con, $_POST['invcamnt'][$i]);

                    //rani add 24-10-2026 start
                    $currency = trim($_POST['currency'][$i] ?? '');
                    $posted_rate = trim($_POST['rate'][$i] ?? '');
                     if ($currency == 'INR') {
                        if ($change_rate == 'yes') {
                           $rate = (is_numeric($posted_rate) && $posted_rate > 0)? $posted_rate: '0';
                        } else {
                           $rate = '1';
                        }
                     } else {
                           $rate = (is_numeric($posted_rate) && $posted_rate > 0)? $posted_rate: '0';
                     }
                    $currency         = mysqli_real_escape_string($con, $currency);
                    $rate             = mysqli_real_escape_string($con, $rate);
                    $total_amount_inv = mysqli_real_escape_string($con, $_POST['invoice_total_amount'][$i] ?? '0');
                    //rani add  24-10-2026 end 

                  $inv_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc_inv_charg` (`lcp_id`, `inv_no`, `inv_dt`, `inv_amnt`,`currency`,`rate`,`total_amount_inv`) 
                                                     VALUES ('$last_id', '$invc_no', '$invc_dt', '$invc_amnt','$currency','$rate','$total_amount_inv')"); //rani add 24-10-2026
               }

               if (!empty($_POST['other_reason'])) {
                  $crgnumber = count($_POST['other_reason']);
                  for ($i = 0; $i < $crgnumber; $i++) {
                     $other_crg = mysqli_real_escape_string($con, $_POST['other_reason'][$i]);
                     $other_amt = mysqli_real_escape_string($con, $_POST['other_amt'][$i]);

                     $oth_entry = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc_oth_charg` (`lcp_id`, `other_crg`, `other_amt`) 
                                                         VALUES ('$last_id', '$other_crg', '$other_amt')");
                  }
               }
            } else {
               $details_query = mysqli_query($con, "INSERT INTO `fin_payment_entry_lc` 
                                 (`payent_id`,`pay_rqst_id`, `client_id`, `org_id`, `prj_id`, `subprj_id`, `request_by`, `request_dt`, `message`) 
                                 VALUES ('$pentry_last_id','$pay_request_id', '$supplier', '$organ', '$project', '$subprj', '$created_by', '$created_on', '$msg')");
            }

            if ($details_query) {
               echo "<script>alert('LC Discounting Payment assign details successfully inserted');</script>";
            } else {
               echo "<script>alert('Error occurred while inserting LC discounting details');</script>";
            }
         } else if ($trnscto == "Arrear_Assignment") {
            $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
            $org_name = mysqli_real_escape_string($con, $_POST['org_name']);
            $emplyee_name = mysqli_real_escape_string($con, $_POST['emplyee_name']);
            $emp_id = mysqli_real_escape_string($con, $_POST['emp_id']);
            $reqst_no = mysqli_real_escape_string($con, $_POST['reqst_no']);
            $emp_code = mysqli_real_escape_string($con, $_POST['emp_code']);
            $dept_nm = mysqli_real_escape_string($con, $_POST['dept_nm']);
            $dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
            $fromDate = mysqli_real_escape_string($con, $_POST['fromDate']);
            $toDate = mysqli_real_escape_string($con, $_POST['toDate']);
            $arr_apy_days = mysqli_real_escape_string($con, $_POST['arr_apy_days']);
            $arr_ctc_pay = mysqli_real_escape_string($con, $_POST['arr_ctc_pay']);
            $net_arr_pay = mysqli_real_escape_string($con, $_POST['net_arr_pay']);
            $arrmessage = mysqli_real_escape_string($con, $_POST['arrmessage']);
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_reason']);
            $other_charge_amt = mysqli_real_escape_string($con, $_POST['other_amt']);
            $created_on = date('Y-m-d H:i:s');
            $other_charges_id = !empty($other_charges_id) ? $other_charges_id : '0';
            $other_charge_amt = !empty($other_charge_amt) ? $other_charge_amt : '0';
            $otherchrages = mysqli_query($con, "INSERT INTO `fin_payment_entry_arrear` (`payent_id`, `pay_rqst_id`, `org_id`, `org_name`, `emp_id`, `emplyee_name`, `reqst_no`, `emp_code`, `dept_nm`, `dept_id`, `fromDate`, `toDate`,`arr_apy_days`, `arr_ctc_pay`, `net_arr_pay`,`other_charges_id`,`other_charge_amt`, `arrmessage`, `payment_status`,`created_on`) VALUES ('$pentry_last_id', '$pay_request_id', '$org_id', '$org_name', '$emp_id', '$emplyee_name', '$reqst_no', '$emp_code', '$dept_nm', '$dept_id','$fromDate', '$toDate', '$arr_apy_days', '$arr_ctc_pay', '$net_arr_pay', '$other_charges_id', '$other_charge_amt', '$arrmessage','0','$created_on')");
            if ($otherchrages) {
               echo "<script>alert('Arrear payment assign details successfully inserted')</script>";
            }
         } else if ($trnscto == "FNF") {

            $created_by = $_SESSION['ERP_SESS_ID'];
            $created_on = date('Y-m-d H:i:s');

            // --- 1. File Upload Handling ---
            $attachment_path = '';
            if (!empty($_FILES['fnf_attachment']['name'])) {
               $upload_dir = "fnf_pay_assign/uploads/";
               if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
               }

               $file_name = "FNF_" . time() . "_" . rand(1000, 9999) . "." .
                  pathinfo($_FILES['fnf_attachment']['name'], PATHINFO_EXTENSION);

               if (move_uploaded_file($_FILES['fnf_attachment']['tmp_name'], $upload_dir . $file_name)) {
                  $attachment_path = $file_name;
               }
            }

            // --- 2. Check if Settlement ID Exists ---
            if (isset($_POST['fnf_settlement_id']) && $_POST['fnf_settlement_id'] != '') {

               $fnf_settlement_id = mysqli_real_escape_string($con, $_POST['fnf_settlement_id']);
               $org_id     = mysqli_real_escape_string($con, $_POST['organization']);
               $prj_id     = mysqli_real_escape_string($con, $_POST['project_id']);
               $subprj_id  = mysqli_real_escape_string($con, $_POST['subproject_id']);
               $emp_id     = mysqli_real_escape_string($con, $_POST['emp_id']);
               $req_amount = (float)$_POST['final_amount'];
               $pr_num     = mysqli_real_escape_string($con, $_POST['preqnum']);


               $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_reason']);
               $other_charge_amt = (float)$_POST['other_charge_amount'];
               $total_req_amount = $req_amount + $other_charge_amt;
            } else {

               // --- Credit part Entry ---
               $fnf_settlement_id = 0;
               $pr_num            = 0;
               $org_id            = mysqli_real_escape_string($con, $_POST['org_id']);
               $prj_id            = mysqli_real_escape_string($con, $_POST['project_id']);
               $subprj_id         = mysqli_real_escape_string($con, $_POST['subproject_id']);
               $emp_id            = mysqli_real_escape_string($con, $_POST['emp_id']);
               $req_amount        = (float)$_POST['req_amount'];
               $other_charges_id  = 0;
               $other_charge_amt  = 0;
               $total_req_amount = $req_amount;
            }

            $remark = mysqli_real_escape_string($con, $_POST['fnf_remark']);


            // --- 3. Insert ---
            $sql_insert = "INSERT INTO `fin_payment_entry_fnf` 
               (`parent_id`, `pr_num`, `fnf_settlement_id`, `emp_id`, `org_id`, `prj_id`, `subprj_id`,
                  `request_amount`, `other_charge_amt`, `total_requested_amount`, `other_charges_reason_id`,
                  `remark`, `attachment`, `created_by`, `created_on`)
               VALUES
               ('$pentry_last_id', '$pr_num', '$fnf_settlement_id', '$emp_id', '$org_id', '$prj_id', '$subprj_id',
                  '$req_amount', '$other_charge_amt', '$total_req_amount', '$other_charges_id',
                  '$remark', '$attachment_path', '$created_by', '$created_on')";

            if (mysqli_query($con, $sql_insert)) {
               echo "<script>alert('FNF payment assignment details successfully inserted');</script>";
            } else {
               echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
            }
         }
         //patty cash
         else if ($trnscto == "Patty_Cash") {
            $created_by = $_SESSION['ERP_SESS_ID'];
            $created_on = date('Y-m-d H:i:s');

            // --- 1. File Upload Handling ---
            $attachment_path = '';
            if (!empty($_FILES['attachment']['name'])) {
               $upload_dir = "pattycash_pay_assign/uploads/";
               if (!is_dir($upload_dir)) {
                  mkdir($upload_dir, 0777, true);
               }
               $file_name = "PC_" . time() . "_" . rand(1000, 9999) . "." . pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
               if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_dir . $file_name)) {
                  $attachment_path = $file_name;
               }
            }


            if (isset($_POST['patty_req_primary_id']) && $_POST['patty_req_primary_id'] != '') {
               $pc_req_id = mysqli_real_escape_string($con, $_POST['patty_req_primary_id']);


               $orig_res = mysqli_query($con, "SELECT org_id, prj_id, subprj_id, payment_type, head, payment_creditor, req_amount FROM fin_patty_cash_request WHERE id = '$pc_req_id'");
               $orig = mysqli_fetch_assoc($orig_res);

               $org_id    = $orig['org_id'];
               $prj_id    = $orig['prj_id'];
               $subprj_id = $orig['subprj_id'];
               $p_type    = $orig['payment_type'];
               $head_id   = $orig['head'];
               $creditor  = $orig['payment_creditor'];
               $base_amt  = $orig['req_amount'];


               $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_reason']);
               $other_charge_amt = mysqli_real_escape_string($con, $_POST['other_charges_amount']);



               $total_amt = $base_amt + (float)$other_charge_amt;
            } else {
               //  Manual Entry (Form 2)
               $pc_req_id = 0;
               $org_id    = mysqli_real_escape_string($con, $_POST['org_id']);
               $prj_id    = mysqli_real_escape_string($con, $_POST['prj_id']);
               $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
               $p_type    = mysqli_real_escape_string($con, $_POST['payment_type']);
               $head_id   = mysqli_real_escape_string($con, $_POST['othrhead']);
               $creditor  = mysqli_real_escape_string($con, $_POST['payment_creditor']);
               $base_amt  = mysqli_real_escape_string($con, $_POST['req_amount']);


               $other_charges_id = 0;
               $other_charge_amt = 0;
               $total_amt        = $base_amt;
            }

            $remark = mysqli_real_escape_string($con, $_POST['patty_remark']);


            // --- 3.  Insert 
            $sql_insert = "INSERT INTO `fin_payment_entry_patty_cash` 
                (`parent_id`, `pc_req_id`, `org_id`, `prj_id`, `subprj_id`, `payment_type`, `head_id`, `payment_creditor`, 
                 `request_amount`, `other_charges_id`, `other_charge_amt`, `total_requested_amount`, `remark`, 
                 `attachment`, `created_by`, `created_on`) 
                VALUES 
                ('$pentry_last_id', '$pc_req_id', '$org_id', '$prj_id', '$subprj_id', '$p_type', '$head_id', '$creditor', 
                 '$base_amt', '$other_charges_id', '$other_charge_amt', '$total_amt', '$remark', 
                 '$attachment_path', '$created_by', '$created_on')";

            if (mysqli_query($con, $sql_insert)) {
               echo "<script>alert('Patty Cash details successfully inserted');</script>";
            } else {
               echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
            }
         } else if ($trnscto == "Bonus") {


            $benif_acc        = mysqli_real_escape_string($con, $_POST['benif_acc']);
            $location_id      = mysqli_real_escape_string($con, $_POST['location_id']);
            $month            = mysqli_real_escape_string($con, $_POST['month']);
            $year             = mysqli_real_escape_string($con, $_POST['year']);
            $req_id           = $preqnum;
            $orgId            = $orgnsn_name;
            $prjId            = mysqli_real_escape_string($con, $_POST['prjId']);
            $subprjId         = mysqli_real_escape_string($con, $_POST['subprjId']);
            $sp_remarks       = mysqli_real_escape_string($con, $_POST['sp_remarks']);
            $monthyr          = $year . '-' . $month;
            $other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_id']);
            $other_charge_amt = mysqli_real_escape_string($con, $_POST['other_amt']);

            if ($_FILES['atach_img']['name'] != '' && !empty($_FILES['atach_img']['name'])) {

               $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
               $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
               $atach_img = $bnkfile . '_' . time() . '.' . $bnkext;
               move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'bonus_pay_assign/bonus_img/' . $atach_img);
            } else {
               $atach_img = "";
            }
            /*$totl_bonus_req_amount = $paid_amnt;

                $qry_insrt = mysqli_query($con, "INSERT INTO `fin_payment_entry_bonus`(`payent_id`, `bonus_req_id`, `benif_acc`, `orgname`, `prjId`, `subprjId`, `location_id`, `month`, `totl_bonus_req_amount`, `other_charges_id`, `other_charge_amt`, `sp_remarks`, `request_by`, `request_date`, `status`) VALUES ('$pentry_last_id','$req_id','$benif_acc','$orgId','$prjId','$subprjId','$location_id','$monthyr','$totl_bonus_req_amount','$other_charges_id','$other_charge_amt','$sp_remarks','$empid','$created_on','1')");*/
            $req_amount = $paid_amnt;
            $qry_insrt = mysqli_query($con, "INSERT INTO `fin_payment_entry_bonus`(`payent_id`, `bonus_req_id`, `benif_acc`, `orgname`, `prjId`, `subprjId`, `location_id`, `month`, `req_amount`, `other_charges_id`, `other_charge_amt`, `totl_bonus_paid_amount`, `sp_remarks`, `atach_img`, `request_by`, `request_date`, `status`) VALUES ('$pentry_last_id','$req_id','$benif_acc','$orgId','$prjId','$subprjId','$location_id','$monthyr','$req_amount','$other_charges_id','$other_charge_amt', '$req_amount', '$sp_remarks', '$atach_img','$empid','$created_on','1')");
            if ($qry_insrt) {
               echo "<script>alert('Bonus payment assign details successfully inserted')</script>";
            }
         }
         //Charges payment Entry----------------
         else if ($trnscto == "Charges") {

            $subtype_id        = mysqli_real_escape_string($con, $_POST['othrhead']);
            $headsql = mysqli_query($con, "SELECT `linkhead_id` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
            $headres = mysqli_fetch_object($headsql);
            $linkhead_id = $headres->linkhead_id;
            $req_id           = $preqnum;
            $orgId            = $orgnsn_name;
            $prjId            = mysqli_real_escape_string($con, $_POST['prjnm_req_num']);
            $subprjId         = mysqli_real_escape_string($con, $_POST['subprjnm_req_num']);
            $charges_remark   = mysqli_real_escape_string($con, $_POST['charges_remark']);
            $pjordno   = mysqli_real_escape_string($con, $_POST['pjordno']);
            $paytcr   = mysqli_real_escape_string($con, $_POST['paytcr']);
            $explodefn = explode('-', $paytcr);
            $bankname = $explodefn[0];
            $bankacc = $explodefn[1];


            if ($_FILES['attachment']['name'] != '' && !empty($_FILES['attachment']['name'])) {
               $attachment = "Chrgs_" . time() . "_" . rand(1000, 9999) . "." . pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
               move_uploaded_file($_FILES["attachment"]["tmp_name"], 'charges_pay_assign/chrgs_img/' . $attachment);
            } else {
               $attachment = "";
            }


            $qry_insrt = mysqli_query($con, "INSERT INTO `fin_payment_entry_charges`(`payent_id`, `payreq_id`, `subtype_id`, `headlink_id`, `bank_name`, `bankacc_no`, `orderno`, `orgname`, `prjId`, `subprjId`,  `charges_remark`, `atach_img`, `request_by`, `request_date`, `paid_amnt`, `status`) VALUES ('$pentry_last_id','$req_id','$subtype_id', '$linkhead_id', '$bankname', '$bankacc', '$pjordno','$orgId','$prjId','$subprjId', '$charges_remark', '$attachment','$empid','$created_on','$paid_amnt','1')");
            if ($qry_insrt) {
               echo "<script>alert('Charges payment assign details successfully inserted')</script>";
            }
         }

         // Sreedhar Code New for the Advance Rent
         else if ($trnscto == "Advance Rent") {

            // Revert Function
            function ReverseTnrasction($con, $bnkimprt_id)
            {
               mysqli_query($con, "DELETE FROM `fin_payment_entry` WHERE bnkimprt_id = '$bnkimprt_id'");
               mysqli_query($con, "UPDATE `fin_banking_imports` SET pr_num='', is_pay_asgnd='0', is_pay_aprvd='0' WHERE id='$bnkimprt_id'");
            }
            if (strtoupper($trnsc_type) == 'DEBIT') {

               $preqData = json_decode($_POST['preqnum1'], true);
               $payRequestId = mysqli_real_escape_string($con, $preqData['payRequestId']);
               $prNum = mysqli_real_escape_string($con, $preqData['prNum']);

               $paidamt = isset($_POST['paidamt']) ? (float)$_POST['paidamt'] : 0.00;
               $re_organization = isset($_POST['re_organization']) ? mysqli_real_escape_string($con, $_POST['re_organization']) : '';
               $other_reason = isset($_POST['other_reason']) ? mysqli_real_escape_string($con, $_POST['other_reason']) : '';
               $other_amt = isset($_POST['other_amt']) ? (float)$_POST['other_amt'] : 0.00;

               // Fetch master request details
               $fetchDynamic = mysqli_query($con, "SELECT id, payreqid, reqNumber, rentVendor, orgId, totalReqAmount FROM `fin_payment_request_Advance_rent` WHERE payreqid = '$payRequestId' AND reqNumber = '$prNum'");

               if ($fetchDynamic && mysqli_num_rows($fetchDynamic) > 0) {
                  $reqData = mysqli_fetch_assoc($fetchDynamic);
                  $advRentId = $reqData['id'];
                  $orgId = $reqData['orgId'];
                  $totalReqAmount = (float)$reqData['totalReqAmount'];
                  $rentVendor = $reqData['rentVendor'];
                  $reqNumber = $reqData['reqNumber'];

                  // 1. Check if organization matches
                  if ($orgId != $re_organization) {
                     ReverseTnrasction($con, $bnkimprt_id);
                     echo "<script>alert('Organisation does not match with the request organisation.'); history.back();</script>";
                     exit;
                  }

                  // 2. Check if totalReqAmount + other_amt == paidamt
                  if (round(($totalReqAmount + $other_amt), 2) != round($paidamt, 2)) {
                     ReverseTnrasction($con, $bnkimprt_id);
                     echo "<script>alert('Total Request Amount + Other Amount does not equal Paid Amount.'); history.back();</script>";
                     exit;
                  }

                  // 3. Insert into fin_payment_entry_advance_rent
                  $insertMasterQuery = "INSERT INTO `fin_payment_entry_advance_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `client_id`, `prjct_id`, `sub_prj_id`, `sum_tot_rent_reqAmnt`, `other_charges_id`, `other_charge_amt`, `paid_amount`, `status`, `payreq_num`)  VALUES ('$pentry_last_id', '$payRequestId', '$orgId', '$rentVendor', '', '', '$totalReqAmount', '$other_reason', '$other_amt', '$paidamt', '1', '$reqNumber')";

                  $masterInsertSts = mysqli_query($con, $insertMasterQuery);

                  // IF MASTER INSERT FAILS
                  if (!$masterInsertSts) {
                     ReverseTnrasction($con, $bnkimprt_id);
                     echo "<script>alert('Failed to insert Master Advance Rent Record. Transaction reverted.'); history.back();</script>";
                     exit;
                  }

                  $lastInsertqueryId = mysqli_insert_id($con);

                  // 4. Fetch rent details
                  $fetchDynamicDtls = mysqli_query($con, "SELECT id AS rentEntDtlsid, rentEmiDtlsId, rentCode, rentEmiCode, prjId, sprjId, TotalEmiAmount, paidAmount, inpAmount, paymentType, reqAmount FROM `fin_payment_request_Advance_rentdtls` WHERE `AdvnceRentPay` = '$advRentId'");

                  $prjIdArray = [];
                  $sprjIdArray = [];

                  // 5. Loop through details, insert each row
                  if ($fetchDynamicDtls && mysqli_num_rows($fetchDynamicDtls) > 0) {
                     while ($dtls = mysqli_fetch_assoc($fetchDynamicDtls)) {
                        $rentEntDtlsid = $dtls['rentEntDtlsid'];
                        $rentEmiDtlsId = $dtls['rentEmiDtlsId'];
                        $rentCode = mysqli_real_escape_string($con, $dtls['rentCode']);
                        $rentEmiCode = mysqli_real_escape_string($con, $dtls['rentEmiCode']);
                        $prjId = $dtls['prjId'];
                        $sprjId = $dtls['sprjId'];
                        $dtlsTotalEmiAmount = $dtls['TotalEmiAmount'];
                        $reqAmount = $dtls['reqAmount'];
                        $paymentType = $dtls['paymentType'];

                        if (!empty($prjId) && !in_array($prjId, $prjIdArray)) {
                           $prjIdArray[] = $prjId;
                        }
                        if (!empty($sprjId) && !in_array($sprjId, $sprjIdArray)) {
                           $sprjIdArray[] = $sprjId;
                        }

                        $insertDtlsQuery = "INSERT INTO `fin_payment_entry_advance_rent_dtls` (`payent_id`, `payent_Adrent_id`, `rentEntDtlsid`, `rentEmiDtlsId`, `rentCode`, `rentEmiCode`, `prjId`, `sprjId`, `TotalEmiAmount`, `reqAmount`, `paymentType`, `AdvnceRentPay_id`)  VALUES  ('$pentry_last_id', '$lastInsertqueryId', '$rentEntDtlsid', '$rentEmiDtlsId', '$rentCode', '$rentEmiCode', '$prjId', '$sprjId', '$dtlsTotalEmiAmount', '$reqAmount', '$paymentType', '$advRentId')";

                        $dtlsInsertSts = mysqli_query($con, $insertDtlsQuery);

                        // IF DETAILS INSERT FAILS
                        if (!$dtlsInsertSts) {
                           // Delete partially inserted records before calling ReverseTnrasction
                           mysqli_query($con, "DELETE FROM `fin_payment_entry_advance_rent_dtls` WHERE `payent_Adrent_id` = '$lastInsertqueryId'");
                           mysqli_query($con, "DELETE FROM `fin_payment_entry_advance_rent` WHERE `id` = '$lastInsertqueryId'");

                           ReverseTnrasction($con, $bnkimprt_id);
                           echo "<script>alert('Failed to insert Detail Advance Rent Records. Transaction reverted.'); history.back();</script>";
                           exit;
                        }
                     }
                  }

                  // 6. Update Master table with comma-separated project and subproject IDs
                  $prjIdCsv = implode(',', $prjIdArray);
                  $sprjIdCsv = implode(',', $sprjIdArray);

                  $updateSts = mysqli_query($con, "UPDATE `fin_payment_entry_advance_rent` SET `prjct_id` = '$prjIdCsv', `sub_prj_id` = '$sprjIdCsv' WHERE id = '$lastInsertqueryId'");

                  // IF UPDATE FAILS
                  if (!$updateSts) {
                     mysqli_query($con, "DELETE FROM `fin_payment_entry_advance_rent_dtls` WHERE `payent_Adrent_id` = '$lastInsertqueryId'");
                     mysqli_query($con, "DELETE FROM `fin_payment_entry_advance_rent` WHERE `id` = '$lastInsertqueryId'");

                     ReverseTnrasction($con, $bnkimprt_id);
                     echo "<script>alert('Failed to update Project IDs. Transaction reverted.'); history.back();</script>";
                     exit;
                  }

                  // Update emi paid status
                  $updat = mysqli_query($con, "UPDATE fin_payment_request_Advance_rent SET payment_status = '1' WHERE payreqid = '$payRequestId' AND reqNumber = '$prNum'");
                  echo "<script>alert('Assignment Sucessfully Completed'); history.back();</script>";
                  echo "<script>window.location.href='../bankassign/mngpayoverview.php?accid=$acc_id';</script>";
               } else {
                  // Master record not found
                  ReverseTnrasction($con, $bnkimprt_id);
                  echo "<script>alert('Invalid Request Details.'); history.back();</script>";
                  exit;
               }
            } else {
               ReverseTnrasction($con, $bnkimprt_id);
            }
         }

         echo "<script>window.location.href='../bankassign/mngpayoverview.php?accid=$acc_id';</script>";
      } else {
         $msg = "<div class='alert alert-danger'>Error occurred while creating the payment entry. Please try again.</div>";
      }
   }
}
?>
<title><?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            echo "Update Payment Assignment";
         } else if (isset($_GET['bimpid'])) {
            echo "Add Payment Assignment";
         } ?> : Suryam Group</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<style>
   .form-control.selectize-control {
      height: 28px !important;
   }
</style>
<script>
   $(document).ready(function() {
      $('#request_num').selectize({
         sortField: 'text',
         searchField: ['text'],  // add rani 20-11-2026
         placeholder: '---Select Payment Request No.---',
         allowEmptyOption: false,
      });
      $('#trnscto').selectize({
         sortField: 'text'
      });
   });
</script>
<div id="page-wrapper" style="margin-left: 0;">
   <div class="row" style="margin-top: -35px;">
      <div class="col-lg-12">
         <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">
            <?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
               echo "Update Payment Assignment";
            } else if (isset($_GET['bimpid'])) {
               echo "Payment Assignment";
            } ?>
         </h3>
      </div>
      <!-- /.col-lg-12 -->
   </div>
   <!-- /.row -->
   <div class="row" style="margin: 10px;">
      <!-- Body Starts Here -->
      <?php if (isset($msg)) {
         echo "<i style=color:#33D15B;>" . $msg . "</i>";
      } ?>
      <form name="form" method="post" class="forms-sample" style="margin-left: 5px;" enctype="multipart/form-data" onsubmit="return validForm()">
         <legend>
            <h5 style="color: #008787;">Uploaded Payment Details</h5>
         </legend>
         <?php
         if (isset($_GET['bimpid'])) {
            $bimpid = $_GET['bimpid'];
            $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
            $fthimps = mysqli_fetch_object($dtlsqr);
            $pay_req_number = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE organisation_id='$fthimps->orgnstn_id'");
            $query = "SELECT request_for,pay_request_id,pr_num,organisation_id,payreq_amt FROM fin_all_pay_request WHERE FIND_IN_SET('$fthimps->pr_num', REPLACE(pr_num, '#', ','))";
            $result = mysqli_query($con, $query);
            $row1 = mysqli_fetch_object($result);
         }
         ?>
         <fieldset>
            <div class="row">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                     <label for="stmnt_prvw">Statement Preview ID</label>
                     <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                         echo $fthimps->preview_id;
                                                                                                      } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                     <label for="bankacc_id">Bank Account ID</label>
                     <input type="text" class="form-control" name="bankacc_id" id="bankacc_id" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                         echo $fthimps->bnkacc_id;
                                                                                                      } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="trnscto">Transaction To/Type</label>
                     <select class="form-control" name="trnscto" id="trnscto">
                        <?php
                        if (strtoupper($fthimps->transac_type) == 'DEBIT') { ?>
                           <option value="">--- Select Transaction To/Type ---</option>
                           <option value="Patty_Cash">Patty Cash</option>
                           <option value="FNF">Full And Final Settlement</option>
                           <option value="Supplier">Supplier</option>
                           <option value="Vendor">Vendor</option>
                           <option value="Transporter">Transporter</option>
                           <option value="Expense">Expense</option>
                           <option value="Operator">Operator Payment</option>
                           <option value="Salary Processing">Salary Processing</option>
                           <option value="Others">Others</option>
                           <option value="Collection">Collection</option>
                           <option value="Rent">Rent</option>
                           <option value="FD">FD</option>
                           <option value="GST">GST</option>
                           <option value="Withdraw">Withdraw</option>
                           <option value="Bank Transfer">Bank Transfer / Internal Fund Transfer</option>
                           <option value="Cheque">Cheque</option>
                           <option value="Asset Finance">Asset Finance</option>
                           <option value="DD">DD</option>
                           <option value="Loan Assignment">Loan Assignment</option>
                           <option value="Loan Advance">Employee Loan Advance</option>
                           <option value="Salary Advance">Salary Advance</option>
                           <option value="Bill_Discounting">Bill Discounting</option>
                           <option value="Arrear_Assignment">Arrear Assignment</option>
                           <option value="LC_Processing">LC Processing</option>
                           <option value="Bonus">Bonus</option>
                           <!--Sreedhar 29-08-2026-->
                           <option value="Advance Rent">Advance Rent</option>
                           <option value="Charges">Charges</option>
                           <!-- Santosh 16-09-2026-->
                           <option value="Overseas_Supplier">Overseas Supplier</option>
                        <?php } else if (strtoupper($fthimps->transac_type) == 'CREDIT') { ?>
                           <option value="">--- Select Transaction To/Type ---</option>
                           <option value="Patty_Cash">Patty Cash</option>
                           <option value="FNF">Full And Final Settlement</option>
                           <option value="Supplier">Supplier</option>
                           <option value="Vendor">Vendor</option>
                           <option value="Expense">Expense</option>
                           <option value="Direct_Customer">Direct Customer</option>
                           <option value="Operator">Operator Payment</option>
                           <option value="Transporter">Transporter</option>
                           <option value="Salary Processing">Salary Processing</option>
                           <option value="Others">Others</option>
                           <option value="Collection">Collection</option>
                           <option value="GST">GST</option>
                           <option value="Withdraw">Withdraw</option>
                           <option value="Rent">Rent</option>
                           <option value="FD">FD</option>
                           <option value="DD">DD</option>
                           <option value="Bank Transfer">Bank Transfer / Internal Fund Transfer</option>
                           <option value="Asset Finance">Asset Finance</option>
                           <option value="Loan Assignment">Loan Assignment</option>
                           <option value="Loan Advance">Employee Loan Advance</option>
                           <option value="Salary Advance">Salary Advance</option>
                           <option value="Bill_Discounting">Bill Discounting</option>
                           <option value="LC_Processing">LC Processing</option>
                           <option value="Bonus">Bonus</option>
                           <!--Sreedhar 29-08-2026-->
                           <option value="Advance Rent">Advance Rent</option>
                           <option value="Charges">Charges</option>
                        <?php } else { ?>
                           <option value="">--- Select Transaction To/Type ---</option>
                        <?php } ?>
                     </select>
                  </div>
               </div>
               <input type="hidden" name="preqnum" id="preqnum">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="pay_orgnstn">Payment Under Organisation</label>
                     <select class="form-control" name="pay_orgnstn" id="pay_orgnstn" readonly>
                        <?php
                        if (isset($_GET['bimpid'])) {
                           $orgnid = $fthimps->orgnstn_id;
                           $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgnid'");
                           $fthorg = mysqli_fetch_object($orgqr);
                           echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                        }
                        ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="pay_bnkacc">Payment Under Bank Account</label>
                     <select class="form-control" name="pay_bnkacc" id="pay_bnkacc" readonly>
                        <?php
                        if (isset($_GET['bimpid'])) {
                           $bnkaccid = $fthimps->bnkacc_id;
                           $bnkqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
                           $fthbacc = mysqli_fetch_object($bnkqr);
                           echo "<option value='" . $fthbacc->id . "'>" . $fthbacc->accnm . "</option>";
                        }
                        ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="trnsc_type">Payment Transaction Date</label>
                     <input type="text" class="form-control" name="transaction_date" id="transaction_date" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                                     echo $fthimps->transac_dt;
                                                                                                                  } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="preqnum">Payment Request No.<span style="color:red;display:none;" id="tran_text">* Not required when transaction date is before 2024-04-01. (if available then choose from drop down)</span></label>
                     <select class="form-control" name="preqnum1" id="request_num">
                        <option value="">---Select payment Request no.---</option>
                     </select>
                  </div>
               </div>
               <input type="hidden" id="payment_req_id">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="trnsc_type">Payment Transaction Type</label>
                     <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                         echo $fthimps->transac_type;
                                                                                                      } ?>" readonly>
                  </div>
               </div>

               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="payee_nm">Payee Name</label>
                     <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                      echo $fthimps->payee_name;
                                                                                                   } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                     <label for="paidamt">Paid/Approved Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                      echo $fthimps->transac_amt;
                                                                                                   } ?>" readonly>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mt-2">
                  <div class="form-group">
                     <label for="bnk_Refernce">Bank Reference</label>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="bnk_Refernce" id="bnk_Refernce" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                                  echo $fthimps->reference;
                                                                                                               } ?>" readonly>
                     </div>
                  </div>
               </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mt-2">
                    <div class="form-group">
                     <label for="descriptn">Description</label>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="descriptn" id="descriptn" value="<?php if (isset($_GET['bimpid'])) {
                                                                                                            echo $fthimps->dscrptn;
                                                                                                         } ?>" readonly>
                     </div>
                    </div>
                </div>
                <!--------------rani 20-11-2026 ----------------->
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 mt-2">
                  <div class="form-group">
                     <label>Payee Matched As</label>
                     <div id="payee_match_badge"
                           style="min-height:34px; display:flex; align-items:center; flex-wrap:wrap; gap:6px;">
                           <span style="color:#aaa; font-size:12px;">
                              <i class="fa fa-spinner fa-spin"></i> Checking…
                           </span>
                     </div>
                  </div>
                </div>
            </div>
            <div id="showPay" class="row">
            </div>
            <?php if ($fthimps->is_pay_aprvd == '0') { ?>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <div style="margin-top: 15px; margin-bottom: 30px; float: right;">
                           <input type="submit" name="payasgn" id="payasgn" value="ASSIGN" class="btn btn-success mr-2">
                        </div>
                     </div>
                  </div>
               </div>
            <?php } ?>
         </fieldset>
      </form>
      <!-- //Body Ends Here -->
   </div>
   <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<!-- Metis Menu Plugin JavaScript -->
<script>
   $(document).ready(function() {
      $("#trnscto").change(function() {
         const transaction_to = $(this).val();
         const organisation_id = $("#pay_orgnstn").val();
         const trnsctn_typ = $("#trnsc_type").val();
         const transaction_date = $("#transaction_date").val();
         const $select = $("#request_num")[0].selectize;
         $("#tran_text").hide();
         $select.clear();
         $select.clearOptions();
         $select.refreshOptions();
         $("#showPay").html('');
         $("#payment_req_id").val('');

         // NEW: hide/show the Payment Request No. field based on transaction type
         if (transaction_to === "Charges") {
            $("#request_num").closest(".col-lg-3").hide();
         } else {
            $("#request_num").closest(".col-lg-3").show();
         }

         //ranii 
         const creditAllowedForRequestNum = ["Bank Transfer", "Loan Assignment"]; // add more here later if needed
         if (trnsctn_typ.toUpperCase() == 'CREDIT') {
            if (creditAllowedForRequestNum.includes(transaction_to)) {
               $select.enable();
            } else {
               $select.disable();
            }
         } else {
            $select.enable(); // debit always keeps it enabled
         }

         //rani end 

         //$("#payasgn").prop("disabled", true); // Disable submit button
         // Define API endpoint mappings based on transaction type
         if ((trnsctn_typ.toUpperCase() == 'DEBIT' && transaction_date > '2024-04-01') || transaction_to == 'Cheque' || (trnsctn_typ.toUpperCase() == 'CREDIT' && transaction_to == 'Bank Transfer' && transaction_date > '2024-04-01') || (transaction_to == 'Loan Assignment')) {
            let requestpage;
            if ((trnsctn_typ.toUpperCase() == 'CREDIT' && transaction_to == 'Loan Assignment')) {
               requestpage = "loanass_pay_assign/cr_get_loan.php";
            } else {
               requestpage = "loanass_pay_assign/get_loan.php";
            }
            //   alert(requestpage)
            $("#tran_text").hide();
            const apiEndpoints = {
               "Supplier": "supplier_pay_assign/get_spl.php",
               "Vendor": "Vendor_pay_assign/get_ven.php",
               "Operator": "operator_pay_assign/get_opr.php",
               "Transporter": "transporter_pay_assign/get_tr.php",
               "Salary Processing": "salary_pay_assign/get_sal.php",
               "Others": "other_pay_assign/others_payasn.php",
               "Expense": "exp_pay_assign/get_exp.php",
               "Rent": "rent_pay_assign/get_rent.php",
               "Advance Rent": "advance_rent_pay_assign/get_rent.php",
               "FD": "fd_pay_assign/fd_payassign.php",
               "GST": "gst_pay_assign/get_gst.php",
               "Withdraw": "withdw_pay_assign/get_with.php",
               "Collection": "colctn_pay_assign/get_col.php",
               //"Bank Transfer": "banktr_pay_assign/banktr_payassign.php",
               "Cheque": "cheque_pay_assign/che_exp.php",
               "Asset Finance": "asset_finance/get_req.php",
               "DD": "dd_pay_assign/dd_payassign.php",
               "Loan Assignment": requestpage,
               "Loan Advance": "loan_advance/get_req_num.php",
               "Salary Advance": "salary_advance/get_req_num.php",
               "Bill_Discounting": "billdiscount_pay_assign/get_data.php",
               "Arrear_Assignment": "Arrear_Assignment/get_arrear.php",
               "Bonus": "bonus_pay_assign/get_bonus_req_num.php",
               "Patty_Cash": "pattycash_pay_assign/get_pattycash_reqs.php",
               "FNF": "fnf_pay_assign/get_fnf_reqs.php",
               "LC_Processing": "LC_processing_pay_assign/get_data.php",
               "Charges": "charges_pay_assign/cr_charges_payasn.php",
               "Bank Transfer": "banktr_pay_assign/get_internalfund_req.php",
               "Overseas_Supplier": "overseas_supplier/get_ovr_spl.php"
            };

            // Check if transaction_to exists in mapping
            if (!apiEndpoints[transaction_to]) {
               return;
            }
            let dataType = transaction_to === "FD" || transaction_to === "DD" || transaction_to === "Others" || transaction_to === "Charges" ? "html" : "json";
            // Fetch data dynamically
            $.ajax({
               url: apiEndpoints[transaction_to],
               data: {
                  trans_to: transaction_to,
                  organisation_id: organisation_id,
                  trnsc_type: trnsctn_typ
               },
               type: 'GET',
               dataType: dataType,
               success: function(response) {
                  if (transaction_to === "FD" || transaction_to === "DD" || transaction_to === "Others" || transaction_to === "Charges") {
                     var resp = $.trim(response);
                     $("#showPay").html(resp);
                  } else {
                     if (transaction_to === "Bill_Discounting" && response.length === 0) {
                        // Fallback: load the full Bill Discounting page
                        $.ajax({
                           url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/billdiscount_pay_assign/billdiscount_pay_assign.php",
                           type: "GET",
                           data: {
                              trnsctyp: trnsctn_typ,
                              orgnm: organisation_id,
                              bimpid: <?php echo $_GET['bimpid']; ?>
                           },
                           success: function(htmlResp) {
                              $("#showPay").html($.trim(htmlResp));
                              $("#payasgn").prop("disabled", false);
                           },
                           error: function() {
                              alert('Failed to load Bill Discounting details.');
                              $("#payasgn").prop("disabled", true);
                           }
                        });
                        return;
                     }
                     if (response.length === 0) {
                        $("#payasgn").prop("disabled", false); // Enable submit button after success
                        alert('No data available');
                        return;
                     }
                     handleResponse(response, $select, transaction_to);
                  }
                  $("#payasgn").prop("disabled", false); // Enable submit button after success
               },
               error: function() {
                  alert('Failed to fetch data1111');
                  $("#payasgn").prop("disabled", true); // Disable submit button after fail
               }
            });
         } else if (trnsctn_typ.toUpperCase() == 'DEBIT' && transaction_date < '2024-04-01' && transaction_to != 'Cheque') {

            // ---------------CASE 1 : Salary Processing---------
            if (transaction_to == "Salary Processing") {
               load_new_debit_page();
               $.ajax({
                  url: "salary_pay_assign/check_transaction_date.php",
                  type: "GET",
                  data: {
                     action: "payment_RequestNo",
                     organisation_id: organisation_id,
                     transaction_date: transaction_date,
                     transaction_to: transaction_to
                  },
                  dataType: 'json',
                  success: function(response) {
                     handleResponse(response, $select, transaction_to);
                  },
                  error: function() {
                     console.log("Error checking salary old data");
                     load_new_debit_page(); // fallback
                  }
               });
               return; // STOP HERE � DO NOT EXECUTE BELOW
            }
            // -----------CASE 2 : Any Other Transaction------------
            load_new_debit_page();
         } else if (trnsctn_typ.toUpperCase() == 'CREDIT') {
            const c_apiEndpoints = {
               "Supplier": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/supplier_pay_assign/cr_supplier_payasn.php",
               "Vendor": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/Vendor_pay_assign/cr_vendor_payasign.php",
               "Transporter": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/transporter_pay_assign/cr_transport_pay_assign.php",
               "Expense": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/exp_pay_assign/cr_exp_payassign.php",
               "Direct_Customer": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/dir_cstmr_assign/dir_cstmr_payassign.php",
               "Salary Processing": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/salary_pay_assign/cr_salary_payassign.php",
               "Others": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/cr_others_payasn.php",
               "Operator": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/operator_pay_assign/cr_operator_payasgn.php",
               "Rent": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/rent_pay_assign/cr_rent_payassign.php",
               "FD": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/fd_pay_assign/cr_fd_payassign.php",
               "Collection": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/cr_col_payassign.php",
               "GST": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/gst_pay_assign/cr_gst_payassign.php",
               "Withdraw": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/withdw_pay_assign/cr_withdrw_payassign.php",
               //"Bank Transfer": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/banktr_pay_assign/banktr_payassign.php",
               "Bank Transfer": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/banktr_pay_assign/banktr_payassign.php",
               "Asset Finance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/asset_finance/cr_pay_assign.php",
               "DD": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/dd_pay_assign/cr_dd_payassign.php",
               "Loan Assignment": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/loanass_pay_assign/cr_loan_payassign.php",
               "Loan Advance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/loan_advance/credit.php",
               "Salary Advance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/salary_advance/credit.php",
               "Bill_Discounting": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/billdiscount_pay_assign/billdiscount_pay_assign.php",
               "Patty_Cash": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/pattycash_pay_assign/cr_patty_payassign_form.php",
               "FNF": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/fnf_pay_assign/cr_fnf_payassign_form.php",
               "Bonus": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/bonus_pay_assign/cr_bonus_payassign.php",
               "LC_Processing": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/LC_processing_pay_assign/lcprocessing_pay_assign.php",
               "Charges": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/charges_pay_assign/cr_charges_payasn.php"

            };
            const c_data = {
               "Supplier": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  trnsctyp: trnsctn_typ
               },
               "Vendor": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Transporter": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Expense": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Direct_Customer": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Salary Processing": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Others": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Operator": {
                  bimpid: <?php echo $_GET['bimpid']; ?>
               },
               "Rent": {
                  bimpid: <?php echo $_GET['bimpid']; ?>
               },
               "FD": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Collection": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "GST": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Withdraw": {
                  bimpid: <?php echo $_GET['bimpid']; ?>
               },
               "Bank Transfer": {
                  bimpid: <?php echo $_GET['bimpid']; ?>
               },
               "Asset Finance": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "DD": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Loan Assignment": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Loan Advance": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Salary Advance": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Bill_Discounting": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  trnsctyp: trnsctn_typ,
                  orgnm: <?php echo $fthorg->id; ?>
               },
               "Bonus": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "Patty_Cash": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "FNF": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               },
               "LC_Processing": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  trnsctyp: trnsctn_typ,
                  orgnm: organisation_id
               },
               "Charges": {
                  bimpid: <?php echo $_GET['bimpid']; ?>,
                  org_id: <?php echo $fthorg->id; ?>
               }

            };
            if (!c_apiEndpoints[transaction_to]) {
               alert("Transaction to/type not available or not implemented");
               return;
            }
            $.ajax({
               url: c_apiEndpoints[transaction_to],
               data: c_data[transaction_to],
               type: 'GET',
               success: function(response) {
                  var resp = $.trim(response);
                  $("#showPay").html(resp);
                  $("#payasgn").prop("disabled", false); // Enable submit button after success
               },
               error: function() {
                  alert('Failed to fetch data');
                  $("#payasgn").prop("disabled", true); // disable submit button after fail
               }
            });
         }
      });

      function handleResponse(response, selectizeInstance, transaction_to) {
         response.forEach(function(item) {
            let prNums = [];

            if (transaction_to === "Salary Processing" || transaction_to === "Expense" || transaction_to === "Supplier" || transaction_to === "Bill_Discounting" || transaction_to === "Arrear_Assignment" || transaction_to === "Bonus" || transaction_to === "Patty_Cash" || transaction_to === "FNF" || transaction_to === "Bank Transfer" || transaction_to === "Loan Assignment") {
               prNums = [item.pr_num]; // Single value case
            } else {
               prNums = item.pr_num.split('#'); // Multiple values case
            }
            prNums.forEach(function(prNum) {
               if (prNum.trim() !== "") {
                   
                  // -- rani Expense: append the request-for name  20-11-2026
                  let displayText = prNum;
                    if (["Expense", "FNF", "Salary Advance", "Salary Processing", "LC_Processing","Supplier","Vendor","Transporter","Patty_Cash", "Overseas_Supplier", "Bill_Discounting","Asset Finance", "Bonus", "Arrear_Assignment"].includes(transaction_to) && item.req_for_name) {
                     displayText = prNum + " - " + item.req_for_name + " - " + item.total_amount;
                    }
                  // ----------------------------------------------
                  
                  
                  selectizeInstance.addOption({
                     value: JSON.stringify({
                        prNum: prNum,
                        payRequestId: item.pay_request_id || ''
                     }),
                     text: displayText //--rani change 20-11-2026
                  });
               }
            });
         });
         selectizeInstance.refreshOptions();
      }
      ////////////////////////////////////////////////////////////////////////////////////////////////////
      $("#request_num").change(function() {
         const selectedValue = $(this).val();

         // NEW CODE - when payment request unselect and Salary Processing 
         if (!selectedValue) {
            const trnsctn_typ = $("#trnsc_type").val();
            const transaction_to = $("#trnscto").val();
            const transaction_date = $("#transaction_date").val();
            const organisation_id = $("#pay_orgnstn").val();
            const $select = $("#request_num")[0].selectize;

            $("#showPay").html('');
            $("#preqnum").val('');
            $("#payment_req_id").val('');

            // when Salary Processing is date before transaction_date < '2024-04-01'
            if (transaction_to === "Salary Processing" && trnsctn_typ.toUpperCase() === 'DEBIT' && transaction_date < '2024-04-01') {

               load_new_debit_page();
               if ($select.options && Object.keys($select.options).length === 0) {
                  $.ajax({
                     url: "salary_pay_assign/check_transaction_date.php",
                     type: "GET",
                     data: {
                        action: "payment_RequestNo",
                        organisation_id: organisation_id,
                        transaction_date: transaction_date,
                        transaction_to: transaction_to
                     },
                     dataType: 'json',
                     success: function(response) {
                        if (response && response.length > 0) {
                           handleResponse(response, $select, transaction_to);
                        }
                     },
                     error: function() {
                        console.log("Error reloading payment request numbers");
                     }
                  });
               }
            }
            return;
         }

         // Jab value selected hai
         $("#showPay").html('');
         $("#preqnum").val('');

         const parsedValue = JSON.parse(selectedValue);
         const request_num = parsedValue.prNum;
         const pay_request_id = parsedValue.payRequestId || '';
         const trnsto = $("#trnscto").val();
         $("#payment_req_id").val(pay_request_id);
         $("#preqnum").val(request_num);

         // alert(trnsto);
         const trnstype = $("#trnsc_type").val();
         let loan_assignment_Endpoint;
         if (trnsto === "Loan Assignment" && trnstype.toUpperCase() === 'CREDIT') {
            loan_assignment_Endpoint = "loanass_pay_assign/credit_loan_payassign.php";
         } else {
            loan_assignment_Endpoint = "loanass_pay_assign/loan_payassign.php";
         }

         // Define API endpoint mappings based on transaction type
         const apiEndpoints = {
            "Supplier": "supplier_pay_assign/supplier_payasgn.php",
            "Vendor": "Vendor_pay_assign/vendor_payasign.php",
            "Operator": "operator_pay_assign/operator_payasgn.php",
            "Transporter": "transporter_pay_assign/transport_pay_assign.php",
            "Salary Processing": "salary_pay_assign/salary_payassign.php",
            "Others": "other_pay_assign/others_payasn.php",
            "Expense": "exp_pay_assign/exp_payassign.php",
            "Collection": "colctn_pay_assign/col_payassign.php",
            "Rent": "rent_pay_assign/rent_payassign.php",
            "Advance Rent": "advance_rent_pay_assign/Advance_rent_payassign.php",
            "GST": "gst_pay_assign/gst_payassign.php",
            "Withdraw": "withdw_pay_assign/withdrw_payassign.php",
            "Cheque": "cheque_pay_assign/che_payassign.php",
            "Asset Finance": "asset_finance/pay_assign.php",
            "Loan Assignment": loan_assignment_Endpoint,
            "Loan Advance": "loan_advance/debit.php",
            "Salary Advance": "salary_advance/debit.php",
            "Bill_Discounting": "billdiscount_pay_assign/billdiscount_pay_assign.php",
            "Arrear_Assignment": "Arrear_Assignment/get_arrear_details.php",
            "Bonus": "bonus_pay_assign/bonus_payassign.php",
            "Patty_Cash": "pattycash_pay_assign/patty_payassign_form.php",
            "FNF": "fnf_pay_assign/fnf_payassign_form.php",
            "LC_Processing": "LC_processing_pay_assign/lcprocessing_pay_assign.php",
            "Bank Transfer": "banktr_pay_assign/banktr_payassign.php",
            "Overseas_Supplier": "overseas_supplier/overseas_supplier_payasgn.php"

         };

         // Check if transaction type exists in mapping
         if (!apiEndpoints[trnsto]) return;

         // Prepare data payload
         const requestData = trnsto === "Salary Processing" || trnsto === "Expense" || trnsto === "Bonus" || trnsto === "Patty_Cash" || trnsto === "FNF" ? {
               request_num: request_num
            } // No pay_request_id for Salary Processing & Expense
            :
            {
               py_req_id: pay_request_id,
               request_num: request_num
            };

         // Perform AJAX request dynamically
         $.ajax({
            url: apiEndpoints[trnsto],
            data: requestData,
            type: 'GET',
            success: function(response) {
               $("#showPay").html($.trim(response));

               $("#payasgn").prop("disabled", false); // Enable submit button after success
            },
            error: function() {
               alert(`Failed to fetch ${trnsto.toLowerCase()} data`);
               $("#payasgn").prop("disabled", true); // Disable submit button after fail
            }
         });
      });
   });
   //////////////////////////////////////////////////////////////////////////////////////////////////////
   /*$("#request_num").change(function () {
     $("#showPay").html('');
     $("#preqnum").val('');
     const selectedValue = $(this).val();
     if (!selectedValue) return;
     const parsedValue = JSON.parse(selectedValue);
     const request_num = parsedValue.prNum;
     const pay_request_id = parsedValue.payRequestId || '';
     const trnsto = $("#trnscto").val();
     $("#payment_req_id").val(pay_request_id);
     $("#preqnum").val(request_num);

     // Define API endpoint mappings based on transaction type
     const apiEndpoints = {
       "Supplier": "supplier_pay_assign/supplier_payasgn.php",
       "Vendor": "Vendor_pay_assign/vendor_payasign.php",
       "Operator": "operator_pay_assign/operator_payasgn.php",
       "Transporter": "transporter_pay_assign/transport_pay_assign.php",
       "Salary Processing": "salary_pay_assign/salary_payassign.php",
       "Others": "other_pay_assign/others_payasn.php",
       "Expense": "exp_pay_assign/exp_payassign.php",
       "Collection": "colctn_pay_assign/col_payassign.php",
       "Rent": "rent_pay_assign/rent_payassign.php",
       "GST": "gst_pay_assign/gst_payassign.php",
       "Withdraw": "withdw_pay_assign/withdrw_payassign.php",
       "Cheque": "cheque_pay_assign/che_payassign.php",
       "Asset Finance": "asset_finance/pay_assign.php",
       "Loan Assignment": "loanass_pay_assign/loan_payassign.php",
       "Loan Advance": "loan_advance/debit.php",
       "Salary Advance": "salary_advance/debit.php",
       "Bill_Discounting": "billdiscount_pay_assign/billdiscount_pay_assign.php",
       "Arrear_Assignment": "Arrear_Assignment/get_arrear_details.php"
     };

     // Check if transaction type exists in mapping
     if (!apiEndpoints[trnsto]) return;

     // Prepare data payload
     const requestData = trnsto === "Salary Processing" || trnsto === "Expense"
       ? { request_num: request_num }  // No pay_request_id for Salary Processing & Expense
       : { py_req_id: pay_request_id, request_num: request_num };

         // Perform AJAX request dynamically
         $.ajax({
           url: apiEndpoints[trnsto],
           data: requestData,
           type: 'GET',
           success: function (response) {
               $("#showPay").html($.trim(response));
               
               $("#payasgn").prop("disabled", false); // Enable submit button after success
           },
           error: function () {
               alert(`Failed to fetch ${trnsto.toLowerCase()} data`);
               $("#payasgn").prop("disabled", true); // Disable submit button after fail
           }
         });
       });
   });*/
</script>
<script>
   function validForm() {
      var trnscto = document.getElementById('trnscto').value.trim();
      var request_num = document.getElementById('request_num').value.trim();
      var paidamt = parseFloat(document.getElementById('paidamt').value) || 0;
      var pay_orgnstn = document.getElementById('pay_orgnstn').value.trim();
      var trnsctn_typ = document.getElementById('trnsc_type').value;
      var trans_date = $("#transaction_date").val();
      var dbtr_typ_id = $("#dbtr_typ").val();
      var lnkwith = '';
      $.ajax({
         url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_lnkwith.php",
         data: {
            dbtr_typ: dbtr_typ_id
         },
         type: 'POST',
         dataType: 'json',
         async: false,
         success: function(response) {
            lnkwith = response.lnkwith;
         }
      });

      if (!trnscto) {
         alert('Please select transaction type');
         var selectizeControl = $('#trnscto')[0].selectize;
         $(selectizeControl.$control).css("border", "1px solid #ec1313");
         return false;
      } else {
         var selectizeControl = $('#trnscto')[0].selectize;
         $(selectizeControl.$control).css("border", "");
      }
      //Code by Rudra / 02-07-2026
      var isDirectCustomerCollection = (trnscto === "Collection" && lnkwith == "tbl_dc_customer");
      if ((trnsctn_typ.toUpperCase() == 'DEBIT' && trans_date > '2024-04-01') || trnscto == 'Cheque' || trnscto == 'FD' || trnscto == 'DD' || (trnsctn_typ.toUpperCase() == 'CREDIT' && trnscto == 'Bank Transfer' && trans_date > '2024-04-01') || (trnsctn_typ.toUpperCase() == 'DEBIT' && trnscto == 'Loan Assignment'))
      // End(Rudra's Code)
      {
         // alert(trnscto);
         if (!request_num && trnscto !== "FD" && trnscto !== "Bill_Discounting" && trnscto !== "Others" && trnscto !== "DD" && !isDirectCustomerCollection && trnscto !== "Charges") {
            alert("Please select request number");
            var selectizeReqnum = $('#request_num')[0].selectize;
            $(selectizeReqnum.$control).css("border", "1px solid #ec1313");
            return false;
         } else {
            var selectizeReqnum = $('#request_num')[0].selectize;
            $(selectizeReqnum.$control).css("border", "");
         }

         // Mapping transaction types to their respective total amount field IDs
         var amountFields = {
            "Supplier": "all_total",
            "Vendor": "all_total",
            "Operator": "all_total",
            "Transporter": "all_total",
            "Salary Processing": "all_total",
            "Expense": "all_total",
            "Rent": "rate_request_amount",
            "Advance Rent": "rate_request_amount",
            "FD": "amount",
            "Collection": "col_requested_amt",
            "GST": "reqamt",
            "Withdraw": "reqamt",
            "Cheque": "chqrqamnt",
            "Asset Finance": "requested_amt",
            "DD": "amount",
            //"Loan Assignment" : "total_amt_emi", Changes on 20.06.2025 due ti sushant sir instruction
            "Loan Advance": "loan_amt",
            "Salary Advance": "salary_adv_amount",
            "Bill_Discounting": "all_total",
            "Arrear_Assignment": "total_amt",
            "Bonus": "all_total_req",
            "Patty_Cash": "total_requested_amount",
            "FNF": "total_requested_amount",
            "LC_Processing": "all_total",
            "Bank Transfer": "total_requested_amount",
            "Overseas_Supplier": "all_total"
         };
         var errorMessages = {
            "Supplier": "Total request amount should match the paid amount",
            "Vendor": "Total request amount should match the paid amount",
            "Operator": "Total amount should match the paid amount",
            "Transporter": "Requested amount should match the paid amount",
            "Salary Processing": "Net payment should match the paid amount",
            "Expense": "Total payment should match the paid amount",
            "Rent": "Rent rate must match the paid amount",
            "Advance Rent": "Advance Rent rate must match the paid amount",
            "FD": "FD amount must match the paid amount",
            "Collection": "Requested amount must match the paid amount",
            "GST": "Amount must match the paid amount",
            "Withdraw": "Request amount must match the paid amount",
            "Cheque": "Request amount must match the paid amount",
            "Asset Finance": "Request amount must match the paid amount",
            "DD": "Total amount must match the paid amount",
            "Loan Assignment": "Total amount must match the paid amount",
            "Loan Advance": "Total Amount must match the paid amount",
            "Salary Advance": "Total Amount must match the paid amount",
            "Bill_Discounting": "Total payment should match the paid amount",
            "Arrear_Assignment": "NET ARR. PAY Amount must match the paid amount",
            "Bonus": "Total Requested amount should match the paid amount",
            "Patty_Cash": "Total Patty Cash requested amount must match the paid amount",
            "FNF": "Total FNF requested amount must match the paid amount",
            "LC_Processing": "Total payment should match the paid amount",
            "Bank Transfer": "Total payment should match the paid amount",
            "Overseas_Supplier": "Total payment should match the paid amount"
         };
         var bankTransferOrgField = (trnsctn_typ.toUpperCase() === 'CREDIT') ? "hidden_to_org" : "from_org_id"; // rani 27-10-2026
         var organ_fields = {
            "Supplier": "s_organization",
            "Vendor": "v_organization",
            "Operator": "o_organization",
            "Transporter": "t_organization",
            "Salary Processing": "sal_organization",
            "Others": "ot_organization",
            "Expense": "e_organization",
            "Collection": "co_organization",
            "Rent": "re_organization",
            "Advance Rent": "re_organization",
            "GST": "gst_organization",
            "Withdraw": "w_organization",
            "Cheque": "ch_organization",
            "Asset Finance": "asfi_organization",
            "Loan Assignment": "loan_organization",
            "Loan Advance": "loan_adv_organization",
            "Salary Advance": "sal_adv_organization",
            "DD": "org_name",
            "Bill_Discounting": "organ",
            "Arrear_Assignment": "org_id",
            "Bonus": "org_id",
            "Patty_Cash": "org_id",
            "FNF": "organization",
            "LC_Processing": "organ",
            "Bank Transfer": bankTransferOrgField, // rani 27-10-2026
            "Overseas_Supplier": "os_organization"
         };
         // Additional validation 
         if (trnscto === "Arrear_Assignment") {
            let message = document.getElementById("message").value;
            if (message == "") {
               alert("Please enter message");
               $("#message").css("border", "1px solid #ec1313");
               $("#message").focus();
               return false;
            } else {
               $("#message").css("border", "");
            }
         }
         // patty cash validation 
         if (trnscto === "Patty_Cash") {
            var remark = document.getElementById("patty_remark");
            var attachment = document.getElementById("patty_attachment");

            if (!remark || remark.value.trim() === "") {
               alert("Please enter a Remark for the Patty Cash assignment.");
               remark.style.border = "1px solid #ec1313"; // Highlight red
               remark.focus();
               return false; // Stop form submission
            } else {
               remark.style.border = ""; // Reset border if valid
            }
            if (attachment && attachment.files.length > 0) {
               var filePath = attachment.value;
               // Regex to allow only jpg, jpeg, and png
               var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(filePath)) {
                  alert("Invalid file type! For Patty Cash, only images (JPG, JPEG, PNG) are allowed.");
                  attachment.value = ''; // Clear the input
                  attachment.style.border = "1px solid #ec1313";
                  attachment.focus();
                  return false;
               } else {
                  attachment.style.border = ""; // Reset border if valid
               }

               // Optional: Check file size (Max 5MB)
               var fileSize = attachment.files[0].size / 1024 / 1024; // in MB
               if (fileSize > 5) {
                  alert("File size exceeds 5MB. Please upload a smaller image.");
                  attachment.value = '';
                  return false;
               }
            }
            var othReasonField = document.getElementById("othres");
            var othAmountField = document.getElementById("oth_amount");
            var othReason = othReasonField.value;
            var othAmount = parseFloat(othAmountField.value) || 0;

            if (othReason !== "" && othAmount <= 0) {
               alert("Please enter the 'Other Charges Amount' for the selected reason.");
               othAmountField.style.border = "1px solid #ec1313";
               othAmountField.focus();
               return false;
            } else {
               othAmountField.style.border = "";
            }

            // 4. Mutual Validation: If Amount is entered, Reason is mandatory
            if (othAmount > 0 && othReason === "") {
               alert("Please select an 'Other Charges Reason' for the entered amount.");
               othReasonField.style.border = "1px solid #ec1313";
               othReasonField.focus();
               return false;
            } else {
               othReasonField.style.border = "";
            }

         }

         if (trnscto === "FD") {
            const fd_fields = [{
                  id: 'fdno',
                  name: 'FD no.'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               },
               {
                  id: 'purpose',
                  name: 'Purpose'
               },
               {
                  id: 'message',
                  name: 'Message'
               }
            ];
            for (let fd_field of fd_fields) {
               let fd_value = document.getElementById(fd_field.id).value.trim();
               if (!fd_value) {
                  alert(`${fd_field.name} field is required!`);
                  return false;
               }
            }
         }
         if (trnscto === "Collection") {
            let prjctnm = document.getElementById("prjctnm").value;
            let sbprjctnm = document.getElementById("sbprjctnm").value;
            let remark = document.getElementById("remark").value;
            if (prjctnm == "") {
               alert("Please enter project");
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (sbprjctnm == "") {
               alert("Please enter sub project");
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (remark == "") {
               alert("Please enter remark");
               $("#remark").css("border", "1px solid #ec1313");
               $("#remark").focus();
               return false;
            } else {
               $("#remark").css("border", "");
            }
         }
        if (trnscto === "Bank Transfer") {
            var bankRemarks = document.getElementById("bnktrn_remarks");
            var attachment = document.getElementById("bnktrn_attachment");

            if (!bankRemarks || bankRemarks.value.trim() === '') {
               alert("Please enter Remarks.");
               if (bankRemarks) {
                  bankRemarks.style.border = "1px solid #ec1313";
                  bankRemarks.focus();
               }
               return false;
            } else {
               bankRemarks.style.border = "";
            }
            if (attachment && attachment.files.length > 0) {
               var filePath = attachment.value;
               // Allow only PDF, JPG, JPEG and PNG
               var allowedExtensions = /(\.pdf|\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(filePath)) {
                  alert("Invalid file type! For Bank Transfer, only PDF, JPG, JPEG and PNG files are allowed.");
                  attachment.value = '';
                  attachment.style.border = "1px solid #ec1313";
                  attachment.focus();
                  return false;
               } else {
                  attachment.style.border = "";
               }
               // Check file size (Max 5MB)
               var fileSize = attachment.files[0].size / 1024 / 1024;
               if (fileSize > 5) {
                  alert("File size exceeds 5MB. Please upload a smaller file.");
                  attachment.value = '';
                  attachment.style.border = "1px solid #ec1313";
                  attachment.focus();
                  return false;

               } else {
                  attachment.style.border = "";
               }
            }

            var othReasonField = document.getElementById("othres");
            var othAmountField = document.getElementById("oth_amount");
            var othReason = othReasonField.value;
            var othAmount = parseFloat(othAmountField.value) || 0;

            if (othReason !== "" && othAmount <= 0) {
               alert("Please enter the 'Other Charges Amount' for the selected reason.");
               othAmountField.style.border = "1px solid #ec1313";
               othAmountField.focus();
               return false;
            } else {
               othAmountField.style.border = "";
            }

            // 4. Validation: If Amount is entered, Reason is mandatory
            if (othAmount > 0 && othReason === "") {
               alert("Please select an 'Other Charges Reason.");
               $("#othres").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");

               // Open Select2 and focus it
               $("#othres").select2("open");
               return false;
            } else {
               // Remove Select2 red border
               $("#othres").siblings(".select2-container").find(".select2-selection").css("border", "");
            }

        }
         
         // =========20-11-2026======== EXPENSE VALIDATION =================
        if (trnscto === "Expense") {

            // ---- 1. Other Charges Reason / Amount mutual validation ----
            var othReasonField = document.getElementById("othres");
            var othAmountField = document.getElementById("oth_amount");

            var othReason = othReasonField ? othReasonField.value.trim() : "";
            var othAmount = parseFloat(othAmountField ? othAmountField.value : 0) || 0;

            // Reason selected → Amount must be > 0
            if (othReason !== "" && othAmount <= 0) {
               alert("Please enter the Other Charges Amount for the selected reason.");
               othAmountField.style.border = "1px solid #ec1313";
               othAmountField.focus();
               return false;
            } else {
               othAmountField.style.border = "";
            }

            // Amount entered → Reason must be selected
            if (othAmount > 0 && othReason === "") {
               alert("Please select an Other Charges Reason for the entered amount.");
               $("#othres").siblings(".select2-container").find(".select2-selection")
                     .css("border", "1px solid #ec1313");
               $("#othres").select2("open");
               return false;
            } else {
               $("#othres").siblings(".select2-container").find(".select2-selection")
                     .css("border", "");
            }

            // ---- 2. Remark (mandatory) ----
            var remark = document.getElementById("expns_remark");
            if (!remark || remark.value.trim() === "") {
               alert("Please enter a Remark.");
               remark.style.border = "1px solid #ec1313";
               remark.focus();
               return false;
            } else {
               remark.style.border = "";
            }

            // ---- 3. Attachment (optional, validate if provided) ----
            var attachment = document.getElementById("expns_attachment");
            if (attachment && attachment.files.length > 0) {
               var file = attachment.files[0];
               var allowedExtensions = /(\.pdf|\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(attachment.value)) {
                     alert("Invalid file type! Only PDF, JPG, JPEG and PNG are allowed.");
                     attachment.value = "";
                     attachment.style.border = "1px solid #ec1313";
                     attachment.focus();
                     return false;
               } else {
                     attachment.style.border = "";
               }

               if (file.size > 5 * 1024 * 1024) {
                     alert("Attachment size must not exceed 5 MB.");
                     attachment.value = "";
                     attachment.style.border = "1px solid #ec1313";
                     attachment.focus();
                     return false;
               } else {
                     attachment.style.border = "";
               }
            }
        }
        // ============== END EXPENSE VALIDATION ==============
         
         
        if (trnscto === "Cheque") {
            const ch_fields = [{
                  id: 'chqno',
                  name: 'Cheque No'
               },
               {
                  id: 'chqmessage',
                  name: 'Message'
               }
            ];
            for (let ch_field of ch_fields) {
               let ch_value = document.getElementById(ch_field.id).value.trim();
               let ch_id = document.getElementById(ch_field.id);
               if (!ch_value) {
                  alert(`${ch_field.name} field is required!`);
                  ch_id.style.border = '1px solid red';
                  return false;
               } else {
                  ch_id.style.border = ''; // Reset border if valid
               }
            }
         }
         if (trnscto === "Asset Finance") {
            const ass_fields = [{
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               }
            ];
            for (let ass_field of ass_fields) {
               let ass_value = document.getElementById(ass_field.id).value.trim();
               if (!ass_value) {
                  alert(`${ass_field.name} field is required!`);
                  $("#" + ass_field.id).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#" + ass_field.id).siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#" + ass_field.id).siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }
         }
         if (trnscto === "Others") {
            let head = document.getElementById('othrhead').value.trim();
            let linkwith = document.getElementById('linkedwith').value.trim();
            if (!head) {
               alert('Please select head');
               $("#othrhead").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
               $("#othrhead").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#othrhead").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (head == '166') {
               let gst_type = $('#gst_type').val();
               let state = document.getElementById('state').value.trim();
               if (!gst_type || gst_type.length === 0) {
                  alert('Please select GST Type');
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               if (gst_type.includes("IGST") && (gst_type.includes("SGST") || gst_type.includes("CGST"))) {
                  alert("IGST cannot be selected with SGST or CGST.");
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
                  return false;
               } else {
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               if (!state) {
                  alert('Please select billing state');
                  $("#state").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#state").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#state").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }

            if (linkwith == 'Indivisual') {
               let prjctnm = document.getElementById('prjctnm').value.trim();
               let sbprjctnm = document.getElementById('sbprjctnm').value.trim();
               if (!prjctnm) {
                  alert('Please select project')
                  $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#prjctnm").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               if (!sbprjctnm) {
                  alert('Please select sub project')
                  $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            } else {
               let otherReason = document.getElementById("othres").value;
               let otherAmount = document.getElementById("oth_amount").value.trim();
               if (otherReason !== "" && otherAmount === "") {
                  alert("Please enter Other Charges Amount if you selected an Other Reason.");
                  $("#oth_amount").css("border", "1px solid #ec1313");
                  $("#oth_amount").focus();
                  return false; // Prevent form submission
               } else {
                  $("#oth_amount").css("border", "");
               }
               let request_num_dr = document.getElementById('request_num_dr').value.trim();
               if (!request_num_dr) {
                  alert('Please request number')
                  $("#request_num_dr").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#request_num_dr").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#request_num_dr").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               // Compare total amount with paid amount
               let total_amt_oth = parseFloat(document.getElementById('requested_amt').value) || 0;
               let totalAmount = Number.isFinite(total_amt_oth) && total_amt_oth % 1 !== 0 ? Math.trunc(total_amt_oth) : total_amt_oth;
               let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
               var diff = Math.abs(totalAmount - paidAmount);
               if (totalAmount === paidAmount) {
                  $("#requested_amt").css("border", "");
                  return true;
               } else if (diff <= 5) {
                  alert("Note: Amount difference is within �5 rupees. Proceeding with caution.");
                  $("#requested_amt").css("border", "");
                  return true;
               } else {
                  alert("Requested Amount and Paid Amount must be the same!");
                  $("#requested_amt").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#requested_amt").focus();
                  return false;
               }
            }

         }
         if (trnscto === "FNF") {
            var remark = document.getElementsByName("fnf_remark")[0];
            var attachment = document.getElementsByName("fnf_attachment")[0];
            var othReasonField = document.getElementById("othres");
            var othAmountField = document.getElementById("oth_amount");

            // 1. Remark Validation (Mandatory)
            if (!remark || remark.value.trim() === "") {
               alert("Please enter a Remark for the FNF settlement.");
               if (remark) {
                  remark.style.border = "1px solid #ec1313";
                  remark.focus();
               }
               return false;
            } else {
               remark.style.border = "";
            }

            // 2. Attachment Validation (Optional, but check type if file exists)
            if (attachment && attachment.files.length > 0) {
               var filePath = attachment.value;
               var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(filePath)) {
                  alert("Invalid file type! For FNF, only images (JPG, JPEG, PNG) are allowed.");
                  attachment.value = '';
                  attachment.style.border = "1px solid #ec1313";
                  return false;
               } else {
                  attachment.style.border = "";
               }

               // Check file size (Max 5MB)
               var fileSize = attachment.files[0].size / 1024 / 1024;
               if (fileSize > 5) {
                  alert("File size exceeds 5MB. Please upload a smaller image.");
                  attachment.value = '';
                  return false;
               }
            }

            // 3. Other Charges Logic
            var othReason = othReasonField.value;
            var othAmount = parseFloat(othAmountField.value) || 0;

            // If Reason is selected, Amount must be > 0
            if (othReason !== "" && othAmount <= 0) {
               alert("Please enter the 'Other Charges Amount' for the selected reason.");
               othAmountField.style.border = "1px solid #ec1313";
               othAmountField.focus();
               return false;
            } else {
               othAmountField.style.border = "";
            }

            // If Amount is entered, Reason is mandatory
            if (othAmount > 0 && othReason === "") {
               alert("Please select an 'Other Charges Reason' for the entered amount.");
               // If using Selectize or Select2, you might need to target the container
               $(othReasonField).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
               othReasonField.focus();
               return false;
            } else {
               $(othReasonField).siblings(".select2-container").find(".select2-selection").css("border", "");
            }
         }
         if (trnscto === "Supplier" || trnscto === "Vendor" || trnscto === "Transporter" || trnscto === "DD" || trnscto === "Loan Assignment" || trnscto === "Loan Advance" || trnscto === "Salary Advance" || trnscto === "Arrear_Assignment" || trnscto === "Bonus" || trnscto === "Patty_Cash" || trnscto === "FNF") {
            let otherReason = document.getElementById("othres").value;
            let otherAmount = document.getElementById("oth_amount").value.trim();
            if (otherReason !== "" && otherAmount === "") {
               alert("Please enter Other Charges Amount if you selected an Other Reason.");
               $("#oth_amount").css("border", "1px solid #ec1313");
               $("#oth_amount").focus();
               return false; // Prevent form submission
            } else {
               $("#oth_amount").css("border", "");
            }
         }
         if (trnscto === "DD") {
            var ddbenificiary_name = $("#ddbenificiary_name").val();
            var ddbenificiary_fth = $("#ddbenificiary_fth").val();
            const dd_fields = [{
                  id: 'ddno',
                  name: 'DD no.'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               },
               {
                  id: 'purpose',
                  name: 'Purpose'
               },
               {
                  id: 'ddexprsn',
                  name: 'Expense Reasons'
               },
               {
                  id: 'ddbenificiary',
                  name: 'Benificiary'
               },
               {
                  id: 'message',
                  name: 'Message'
               }
            ];
            for (let dd_field of dd_fields) {
               let dd_value = document.getElementById(dd_field.id).value.trim();
               if (!dd_value) {
                  alert(`${dd_field.name} field is required!`);
                  return false;
               }
            }
            // if (ddbenificiary_name != ddbenificiary_fth) {
            //   alert('Beneficiary should be matched Beneficiary Name')
            //   $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
            //   $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").focus();
            //   $("#ddbenificiary_fth").css("border", "1px solid #ec1313");
            //   $("#ddbenificiary_fth").focus();
            //   return false;
            // }else{
            //   $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").css("border", "");
            //     $("#ddbenificiary_fth").css("border", "");
            // }
         }
         if (trnscto === "Bonus") {
            var sp_remark = document.getElementById("sp_remarks");
            var fileInput = document.getElementById('atach_img');
            //-- REMARK VALIDATION (Always runs) --
            if (!sp_remark || sp_remark.value.trim() === '') {
               alert("Message Field is require");
               sp_remark.style.border = '1px solid red';
               return false;
            } else {
               sp_remark.style.border = ''; // Reset border if valid
            }
            if (fileInput.files.length > 0) {
               var file = fileInput.files[0];

               //Validate File Type
               var validImageTypes = ["image/gif", "image/jpeg", "image/png", "image/jpg"];
               if ($.inArray(file.type, validImageTypes) < 0) {
                  alert("Invalid file type! Please upload an image (JPG, PNG, GIF).");
                  $("#atach_img").val('');
                  $("#atach_img").css("border", "1px solid #ec1313");
                  return false;
               }

               // B. Validate File Size
               var maxSizeMB = 2;
               var maxSizeBytes = maxSizeMB * 1024 * 1024;
               if (file.size > maxSizeBytes) {
                  alert(`File size is too large! Maximum allowed size is ${maxSizeMB}MB.`);
                  $("#atach_img").val('');
                  $("#atach_img").css("border", "1px solid #ec1313");
                  return false;
               }
               $("#atach_img").css("border", "");
            }
         }
         if (request_num != '' && (trnscto === "Bill_Discounting" || trnscto === "LC_Processing")) {
            var message = document.getElementById("description");
            if (!message || message.value.trim() === '') {
               alert("Message Field is require");
               message.style.border = '1px solid red';
               return false;
            } else {
               message.style.border = ''; // Reset border if valid
            }

            //---Only for Bill_Discounting
            if (trnscto === "Bill_Discounting") {
               var reqno = document.getElementById("reqno");
               var pay_orgnstn_data = document.getElementById("pay_orgnstn");
               var organ_data = document.getElementById("organ");
               var financer = document.getElementById("financer");
               var project = document.getElementById("project");
               var subprj = document.getElementById("subprj");
               var created_by = document.getElementById("fullname");

               if (!reqno || reqno.value.trim() === '') {
                  alert("Request No is required.");
                  $("#reqno").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#reqno").css("border", "");
               }

               //if (String(pay_orgnstn_data) !== String(organ_data)) {
               if (pay_orgnstn_data.value.trim() !== organ_data.value.trim()) {
                  alert("Payment Under Organisation must match Organisation.");
                  $("#organ").css("border", "1px solid #ec1313");
                  $("#organisation").css("border", "1px solid #ec1313");
                  $("#organisation").focus();
                  return false;
               } else {
                  $("#organisation").css("border", "");
               }
               if (!financer || financer.value.trim() === '') {
                  alert("Trader is required.");
                  $("#financer").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#financer").css("border", "");
               }

               //Project
               if (!project || project.value.trim() === '') {
                  alert("Project is required.");
                  $("#project").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#project").css("border", "");
               }

               // Sub Project
               if (!subprj || subprj.value.trim() === '') {
                  alert("Sub Project is required.");
                  $("#subprj").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#subprj").css("border", "");
               }

               // Created By
               if (!created_by || created_by.value.trim() === '') {
                  alert("Created By is required.");
                  $("#fullname").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#fullname").css("border", "");
               }

               var other_reason = document.getElementById("other_reason");
               var other_ch = document.getElementById("other_ch");
               var other_reason_val = other_reason ? other_reason.value.trim() : "";
               var other_ch_val = other_ch ? other_ch.value.trim() : "";

               //----Both must be filled together OR both must be empty
               if (other_reason_val !== "" && other_ch_val === "") {
                  //-- Reason selected but Amount is empty
                  alert("Please enter Other Charges Amount.");
                  $("#other_ch").css("border", "1px solid #ec1313");
                  $("#other_ch").focus();
                  return false;

               } else if (other_reason_val === "" && other_ch_val !== "") {
                  //-- Amount entered but Reason not selected
                  alert("Please select an Other Reason.");
                  $("#other_reason").css("border", "1px solid #ec1313");
                  $("#other_reason").focus();
                  return false;

               } else {
                  //--Both filled OR both empty — reset borders
                  $("#other_ch").css("border", "");
                  $("#other_reason").css("border", "");
               }

               const invoice_types_data = document.querySelectorAll('.invoice_type_data');
               const invoice_names_data = document.querySelectorAll('.invoice_name_data');
               const invoice_nos_data = document.querySelectorAll('.invoice_no_data');
               const amounts_data = document.querySelectorAll('.amount_data');

               for (let i = 0; i < invoice_types_data.length; i++) {

                  if (!invoice_types_data[i].value.trim()) {
                     alert(`Invoice Type is required in row ${i+1}`);
                     invoice_types_data[i].style.border = '1px solid red';
                     return false;
                  } else {
                     invoice_types_data[i].style.border = '';
                  }

                  if (!invoice_names_data[i].value.trim()) {
                     alert(`Invoice Name is required in row ${i+1}`);
                     invoice_names_data[i].style.border = '1px solid red';
                     return false;
                  } else {
                     invoice_names_data[i].style.border = '';
                  }

                  if (!invoice_nos_data[i].value.trim()) {
                     alert(`Invoice No is required in row ${i+1}`);
                     invoice_nos_data[i].style.border = '1px solid red';
                     return false;
                  } else {
                     invoice_nos_data[i].style.border = '';
                  }

                  if (!amounts_data[i].value.trim()) {
                     alert(`Amount is required in row ${i+1}`);
                     amounts_data[i].style.border = '1px solid red';
                     return false;
                  } else {
                     amounts_data[i].style.border = '';
                  }

                  if (isNaN(amounts_data[i].value) || Number(amounts_data[i].value) <= 0) {
                     alert(`Enter valid Amount in row ${i+1}`);
                     amounts_data[i].style.border = '1px solid red';
                     return false;
                  }
               }

            }
            // ================= LC PROCESSING VALIDATION  rani ================= 24-10-2026
            if (trnscto === "LC_Processing") {
                
                var changeRateYes = document.querySelector('input[name="change_rate_usd"][value="yes"]');
                if (changeRateYes && changeRateYes.checked) {
                  var rateFields = document.querySelectorAll('input[name="rate[]"]');
                  for (let i = 0; i < rateFields.length; i++) {
                        var rateField = rateFields[i];
                        var rateValue = parseFloat(rateField.value);
                        if (!rateField.value.trim() || isNaN(rateValue) || rateValue <= 0) {
                           alert("Please enter a valid Rate in row " + (i + 1) + " since you chose to change the rate.");
                           rateField.style.border = "1px solid #ec1313";
                           rateField.focus();
                           return false;
                        } else {
                           rateField.style.border = "";
                        }
                  }
               }

               var currencies = document.querySelectorAll('input[name="currency[]"]');
               var rates = document.querySelectorAll('input[name="rate[]"]');
               for (let i = 0; i < currencies.length; i++) {
                  var currency = currencies[i].value.trim().toUpperCase();
                  var rateField = rates[i];
                  // Currency is mandatory
                  if (currency === "") {
                     alert("Please add Currency in row " + (i + 1) + ".");
                     currencies[i].style.border = "1px solid #ec1313";
                     currencies[i].focus();
                     return false;
                  } else {
                     currencies[i].style.border = "";
                  }


                  if (currency === "USD") {
                     var rateValue = parseFloat(rateField.value);
                     // USD rate is mandatory
                     if (!rateField.value.trim() || isNaN(rateValue) || rateValue <= 0) {
                        alert("Please enter a valid Rate for USD in row " + (i + 1) + ".");
                        rateField.style.border = "1px solid #ec1313";
                        rateField.focus();
                        return false;
                     } else {
                        rateField.style.border = "";
                     }
                  } else {
                     rateField.style.border = "";
                  }
               }

               // 2. Other Amount / Other Reason validation
               // ------------------------------------------
               var otherReasonFields = document.querySelectorAll('select[name="other_reason[]"]');
               var otherAmountFields = document.querySelectorAll('input[name="other_amt[]"]');

               for (let i = 0; i < otherReasonFields.length; i++) {

                  var otherReason = otherReasonFields[i].value.trim();
                  var otherAmount = parseFloat(otherAmountFields[i].value) || 0;

                  // Amount entered -> Reason mandatory
                  if (otherAmount > 0 && otherReason === "") {
                     alert("Please select Other Charges Reason in row " + (i + 1) + ".");
                     $(otherReasonFields[i]).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
                     $(otherReasonFields[i]).select2("open");
                     return false;
                  }

                  // Reason selected -> Amount mandatory
                  if (otherReason !== "" && otherAmount <= 0) {
                     alert("Please enter Other Charges Amount in row " + (i + 1) + ".");
                     otherAmountFields[i].style.border = "1px solid #ec1313";
                     otherAmountFields[i].focus();
                     return false;
                  }
                  // Valid
                  $(otherReasonFields[i]).siblings(".select2-container").find(".select2-selection").css("border", "");
                  otherAmountFields[i].style.border = "";
               }
            }
            // ================= END LC PROCESSING VALIDATION ================= 24-10-2026

         }
         if (request_num == '' && trnscto === "Bill_Discounting") {
            const cutoff_date = '2024-04-01';
            //--- If date > cutoff, request_num is REQUIRED
            if (trans_date > cutoff_date) {
               alert('Request No is required for transactions after 01-Apr-2024!');
               document.getElementById('request_num').style.border = '1px solid red';
               return false;
            }
            const bill_fields = [{
                  id: 'cr_financer',
                  name: 'financer'
               },
               {
                  id: 'cr_proj',
                  name: 'project'
               },
               {
                  id: 'cr_subprj',
                  name: 'subprj'
               },
               {
                  id: 'cr_description',
                  name: 'description'
               },
            ];
            for (let bill_field of bill_fields) {
               let bill_value = document.getElementById(bill_field.id).value.trim();
               if (!bill_value) {
                  alert(`${bill_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         }
         if (organ_fields[trnscto]) {
            var orgaField = document.getElementById(organ_fields[trnscto]);

            if (!orgaField || isNaN(orgaField.value)) {
               alert("Organisation name is missing or invalid");
               return false;
            }

            var orgaName = orgaField.value || 0;

            if (orgaName !== pay_orgnstn) {
               alert("Organisation name should be matched");
               orgaField.style.border = '1px solid red';
               return false;
            } else {
               orgaField.style.border = ''; // Reset border if valid
            }
         }
         if (amountFields[trnscto]) {
            var totalAmountField = document.getElementById(amountFields[trnscto]);

            if (!totalAmountField || isNaN(parseFloat(totalAmountField.value))) {
               alert("Total amount field is missing or invalid");
               return false;
            }
            var totalAmountValue = parseFloat(totalAmountField.value) || 0;
            var totalAmount = Number.isFinite(totalAmountValue) && totalAmountValue % 1 !== 0 ? Math.trunc(totalAmountValue) : totalAmountValue;
            var paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            var diff = Math.abs(totalAmount - paidAmount);
            if (totalAmount === paidAmount) {
               totalAmountField.style.border = '';
            } else if (diff <= 5) {
               alert("Note: Amount difference is within �5 rupees. Proceeding with caution.");
               totalAmountField.style.border = '';

            } else {
               alert(errorMessages[trnscto]);
               totalAmountField.style.border = '1px solid red';
               return false;
            }
         }

         // Additional validation for Salary Processing
         if (trnscto === "Salary Processing") {
            var sp_remark = document.getElementById("sp_remarks");
            if (!sp_remark || sp_remark.value.trim() === '') {
               alert("Provide Remark");
               sp_remark.style.border = '1px solid red';
               return false;
            } else {
               sp_remark.style.border = ''; // Reset border if valid
            }
         }

         //Charges Validation---
         else if (trnscto === "Charges") {
            const fnf_manual_fields = [{
                  id: 'othrhead',
                  name: 'Head'
               },
               {
                  id: 'pjordno',
                  name: 'Order No'
               },
               {
                  id: 'ptcrt',
                  name: 'Payment Credit to'
               },
               {
                  id: 'prjctnm',
                  name: 'Project Name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project Nam'
               },
               {
                  id: 'charges_remark',
                  name: 'Remark'
               }
            ];

            for (let field of fnf_manual_fields) {
               let element = document.getElementsByName(field.id)[0] || document.getElementById(field.id);
               let val = element ? element.value.trim() : "";

               if (!val) {
                  alert(`${field.name} field is required!`);
                  if (element) element.focus();
                  return false;
               }
            }

            var attachment = document.getElementsByName("attachment")[0] || document.getElementById("attachment");
            if (attachment && attachment.files.length > 0) {
               var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.pdf)$/i;
               if (!allowedExtensions.exec(attachment.value)) {
                  alert("Invalid file type! Only JPG, JPEG, PNG, and PDF are allowed.");
                  attachment.value = '';
                  return false;
               }
               if (attachment.files[0].size > 2 * 1024 * 1024) {
                  alert("File is too large! Maximum size allowed is 2MB.");
                  return false;
               }
            }

            return true;
         }

         if (trnscto === "Loan Assignment") { //Added for Debit transaction by Alok(21-10-26)
            // 1. Loan Reference Number Validation
            let refno = $("#refno").val().trim();
            if (refno === "") {
               alert("Please select Loan Ref No.");
               $("#refno").focus();
               return false;
            }
            // 2. EMI Checkbox Validation
            let selectedEmis = $('input[name="chkemi[]"]:checked');
            if (selectedEmis.length === 0) {
               alert("Please select at least one EMI.");
               return false;
            }
            // 3. Other Charge Head Validation
            let other_res = $("#othres").val();
            let adjustment = $("#othresAdjs").val();
            let other_amount = $("#oth_amount").val().trim();

            if (other_res !== "") {
               if (adjustment === "") {
                  alert("Please select Adjustment Type (Addition or Minus).");
                  $("#othresAdjs").focus();
                  return false;
               }
               // Other Charges Amount Validation
               if (other_amount === "") {
                  alert("Please enter Other Charges Amount.");
                  $("#oth_amount").focus();
                  return false;
               }
               if (!/^\d+(\.\d{1,2})?$/.test(other_amount)) {
                  alert("Please enter a valid Charges Amount (maximum 2 decimal places).");
                  $("#oth_amount").focus();
                  return false;
               }

               let otherAmount = parseFloat(other_amount);
               if (!Number.isFinite(otherAmount) || otherAmount < 0) {
                  alert("Charges Amount must be greater or equal to zero.");
                  $("#oth_amount").focus();
                  return false;
               }
            }

            // . Total Amount Validation
            let totalInput = $("#total_amt_emi").val().trim();
            let total_amount = parseFloat(totalInput);
            let paid_amount = parseFloat(paidamt);

            if (totalInput === "") {
               alert("Please enter Total Amount.");
               $("#total_amt_emi").focus();
               return false;
            }

            if (!/^\d+(\.\d{1,2})?$/.test(totalInput)) {
               alert("Please enter a valid Total Amount.");
               $("#total_amt_emi").focus();
               return false;
            }

            if (!Number.isFinite(total_amount) || total_amount <= 0) {
               alert("Total Amount must be greater than zero.");
               $("#total_amt_emi").focus();
               return false;
            }

            // Paid Amount Validation
            if (!Number.isFinite(paid_amount) || paid_amount < 0) {
               alert("Please enter a valid Paid Amount.");
               return false;
            }

            // Total Amount and Paid Amount Comparison
            let totalAmount = Math.round(total_amount * 100);
            let paidAmount = Math.round(paid_amount * 100);

            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               $("#total_amt_emi").focus();
               return false;
            }
         }
         return true;
      } else if (trnsctn_typ.toUpperCase() == 'CREDIT' || (trnsctn_typ.toUpperCase() == 'DEBIT' && trans_date < '2024-04-01')) {
         if (trnscto === "FD" || trnscto === "DD") {
            let otherReason = document.getElementById("othres").value;
            let otherAmount = document.getElementById("oth_amount").value.trim();
            if (otherReason !== "" && otherAmount === "") {
               alert("Please enter Other Charges Amount if you selected an Other Reason.");
               $("#oth_amount").css("border", "1px solid #ec1313");
               $("#oth_amount").focus();
               return false; // Prevent form submission
            } else {
               $("#oth_amount").css("border", "");
            }
         }
         if (trnscto === "Supplier") {
            const fields = [{
                  id: 'suplrnm',
                  name: 'Supplier'
               },
               {
                  id: 'prj_name',
                  name: 'Project name'
               },
               {
                  id: 'ponum',
                  name: 'PO number'
               },
               {
                  id: 'podate',
                  name: 'PO date'
               },
               {
                  id: 'poamnt',
                  name: 'PO amount'
               }
            ];
            for (let field of fields) {
               let value = document.getElementById(field.id).value.trim();
               if (!value) {
                  alert(`${field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "Transporter") {
            const tr_fields = [{
                  id: 'trnsprtrnm',
                  name: 'Transporter'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'subprjnm',
                  name: 'Sub project name'
               },
               {
                  id: 'ponum',
                  name: 'PO number'
               }
            ];
            for (let tr_field of tr_fields) {
               let tr_value = document.getElementById(tr_field.id).value.trim();
               if (!tr_value) {
                  alert(`${tr_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "Others") {
            let head = document.getElementById('othrhead').value.trim();
            let linked_with = document.getElementById('linkedwith').value.trim();
            let pay_to_cr_to = document.getElementById('ptcrt').value.trim();
            if (!head) {
               alert('Please select head');
               $("#othrhead").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
               $("#othrhead").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#othrhead").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (linked_with != '') {
               if (!pay_to_cr_to) {
                  alert('Please select Payment to be Credit to');
                  $("#ptcrt").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#ptcrt").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#ptcrt").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }
            if (head == '166') {
               let gst_type = $('#gst_type').val();
               let state = document.getElementById('state').value.trim();
               if (!gst_type || gst_type.length === 0) {
                  alert('Please select GST Type');
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               if (gst_type.includes("IGST") && (gst_type.includes("SGST") || gst_type.includes("CGST"))) {
                  alert("IGST cannot be selected with SGST or CGST.");
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
                  return false;
               } else {
                  $("#gst_type").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
               if (!state) {
                  alert('Please select billing state');
                  $("#state").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#state").siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#state").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }
            let prjctnm = document.getElementById('prjctnm').value.trim();
            let sbprjctnm = document.getElementById('sbprjctnm').value.trim();
            if (!prjctnm) {
               alert('Please select project')
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (!sbprjctnm) {
               alert('Please select sub project')
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").focus();
               return false;
            } else {
               $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
         } else if (trnscto === "Vendor") {
            const vr_fields = [{
                  id: 'vndrnm',
                  name: 'Vendor name'
               },
               {
                  id: 'prjct_name',
                  name: 'Project name'
               },
               {
                  id: 'jobodr_num',
                  name: 'Job order number'
               },
               {
                  id: 'jobodr_val',
                  name: 'Job order value'
               },
               {
                  id: 'subprjct_nm',
                  name: 'Sub project name'
               },
               {
                  id: 'bmsnm',
                  name: 'BMS'
               },
               {
                  id: 'wrk_dscrptn',
                  name: 'Work description'
               },
               {
                  id: 'subprjct_val',
                  name: 'Sub project value'
               }
            ];
            for (let vr_field of vr_fields) {
               let vr_value = document.getElementById(vr_field.id).value.trim();
               if (!vr_value) {
                  alert(`${vr_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "Expense") {
            const ex_fields = [{
                  id: 'expns_for',
                  name: 'Expense for'
               },
               {
                  id: 'exp_for_empcode',
                  name: 'Employee Code'
               },
               {
                  id: 'prjct',
                  name: 'Project name'
               },
               {
                  id: 'sub_prjct',
                  name: 'Sub project name'
               },
               {
                  id: 'bmsnm',
                  name: 'Billing Milestone'
               }
            ];
            for (let ex_field of ex_fields) {
               let ex_value = document.getElementById(ex_field.id).value.trim();
               if (!ex_value) {
                  alert(`${ex_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "Operator") {
            const op_fields = [{
                  id: 'op_id',
                  name: 'Operator Name'
               },
               {
                  id: 'rate',
                  name: 'Rate'
               },
               {
                  id: 'month',
                  name: 'Month'
               },
               {
                  id: 'accnum',
                  name: 'Account Number'
               },
               {
                  id: 'total_amt',
                  name: 'Total Amount'
               }
            ];
            for (let op_field of op_fields) {
               let op_value = document.getElementById(op_field.id).value.trim();
               if (!op_value) {
                  alert(`${op_field.name} field is required!`);
                  return false;
               }
            }
            // Compare total amount with paid amount
            let total_amt = parseFloat(document.getElementById('total_amt').value) || 0;
            let totalAmount = Number.isFinite(total_amt) && total_amt % 1 !== 0 ? Math.trunc(total_amt) : total_amt;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               return false;
            }
            return true;
         } else if (trnscto === "Salary Processing") {
            const sp_fields = [{
                  id: 'benif_acc',
                  name: 'Benificiary A/c'
               },
               {
                  id: 'location',
                  name: 'Location name'
               },
               {
                  id: 'year',
                  name: 'Year'
               },
               {
                  id: 'month',
                  name: 'Month'
               },
               {
                  id: 'sp_remarks',
                  name: 'Remark'
               },
               {
                  id: 'transaction_date',
                  name: 'transaction_date'
               }
            ];
            for (let sp_field of sp_fields) {
               let sp_value = document.getElementById(sp_field.id).value.trim();
               if (!sp_value) {
                  alert(`${sp_field.name} field is required!`);
                  return false;
               }
            }
            // Check if year and month matches transaction date
            const transactionDate = document.getElementById('transaction_date').value;
            const transactionParts = transactionDate.split('-');
            const transactionYear = transactionParts[0]; // Extract year from YYYY-MM-DD
            const transactionMonth = transactionParts[1]; // Extract month from YYYY-MM-DD
            const selectedYear = document.getElementById('year').value;
            const selectedMonth = document.getElementById('month').value;


            if (transactionYear !== selectedYear) {
               alert(`Please select the same year as transaction date year of ${transactionYear}`);
               return false;
            }

            if (transactionMonth !== selectedMonth) {
               const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
               const monthName = monthNames[parseInt(transactionMonth) - 1];
               alert(`Please select the same month as transaction date month of ${monthName}`);
               return false;
            }

            return true;
         } else if (trnscto === "Collection") {
            let dbtr_typ = document.getElementById("dbtr_typ").value;
            let client_nm = document.getElementById("client_nm").value;
            let prjctnm = document.getElementById("prjctnm").value;
            let transaction_for = document.getElementById("transaction_for").value;
            let remark = document.getElementById("remark").value;
            let multi_subprj = document.getElementById("multi_subprj") ? document.getElementById("multi_subprj").value : "No";

            if (dbtr_typ == "") {
               alert("Please enter debtor type");
               $("#dbtr_typ").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#dbtr_typ").siblings(".select2-container").find(".select2-selection").css("border", "");
            }

            if (client_nm == "") {
               alert("Please enter client name");
               $("#client_nm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#client_nm").siblings(".select2-container").find(".select2-selection").css("border", "");
            }

            if (dbtr_typ == '12') {
               if (transaction_for == "") {
                  alert("Please enter transaction for");
                  $("#transaction_for").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#transaction_for").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }

            //===============================rani 25-08-2026===============================

            if (transaction_for.toUpperCase() === "EPC" && trnsctn_typ.toUpperCase() === "CREDIT") {
               let multi_project = $("#multi_project").val();
               if (multi_project === "") {
                  alert("Please select Multiple Project");
                  $("#multi_project").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#multi_project").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }

            // =============================================================
            if (transaction_for.toUpperCase() === "EPC" && $("#multi_project").val() === "Yes") {
               let multipleProjectValid = true;
               $("#multiple_project_container .multiple-project-row").each(function(index, row) {
                  let $row = $(row);

                  // ============1. PROJECT NAME========================================
                  let projectName = $row.find(".multiple_project_select").val();
                  if (projectName === "" || projectName === null) {
                     alert("Please select Project Name in row " + (index + 1));
                     let $projectSelect = $row.find(".multiple_project_select");
                     $projectSelect.siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                     multipleProjectValid = false;
                     return false;
                  } else {
                     $row.find(".multiple_project_select").siblings(".select2-container").find(".select2-selection").css("border", "");
                  }
                  // ============2. MULTIPLE SUB PROJECT - YES / NO======================================
                  let multipleSubProject = $row.find(".multiple_subproject_radio:checked").val();
                  if (!multipleSubProject) {
                     alert("Please select Multiple Sub Project in Project row " + (index + 1));
                     multipleProjectValid = false;
                     return false;
                  }
                  // ===========SUB PROJECT + AMOUNT===================================
                  let subProjectValid = true;
                  $row.find(".multiple-subproject-row").each(function(subIndex, subRow) {
                     let $subRow = $(subRow);
                     let subProject = $subRow.find(".multiple_subproject_select").val();
                     let amount = $subRow.find("input[name*='multiple_subproject_amounts']").val();

                     // ==========MULTIPLE SUB PROJECT = NO Only one Sub Project + Amount=====================
                     if (multipleSubProject === "No") {
                        if (subIndex === 0) {
                           // -------- SUB PROJECT --------
                           if (subProject === "" || subProject === null) {
                              alert("Please select Sub Project in Project row " + (index + 1));
                              let $subProjectSelect = $subRow.find(".multiple_subproject_select");
                              $subProjectSelect.siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                              subProjectValid = false;
                              return false;
                           } else {
                              $subRow.find(".multiple_subproject_select").siblings(".select2-container").find(".select2-selection").css("border", "");
                           }
                           // -------- AMOUNT --------
                           if (amount === "" || parseFloat(amount) <= 0) {
                              alert("Please enter valid Amount in Project row " + (index + 1));
                              $subRow.find("input[name*='multiple_subproject_amounts']").css("border", "1px solid #ec1313").focus();
                              subProjectValid = false;
                              return false;
                           } else {
                              $subRow.find("input[name*='multiple_subproject_amounts']").css("border", "");
                           }
                        }
                     }
                     // ==========MULTIPLE SUB PROJECT = YES Validate EVERY appended row====================
                     if (multipleSubProject === "Yes") {
                        // -------- SUB PROJECT --------
                        if (subProject === "" || subProject === null) {
                           alert("Please select Sub Project in Project row " + (index + 1) + ", Sub Project row " + (subIndex + 1));
                           let $subProjectSelect = $subRow.find(".multiple_subproject_select");
                           $subProjectSelect.siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                           subProjectValid = false;
                           return false;
                        } else {
                           $subRow.find(".multiple_subproject_select").siblings(".select2-container").find(".select2-selection").css("border", "");
                        }
                        // -------- AMOUNT --------
                        if (amount === "" || parseFloat(amount) <= 0) {
                           alert("Please enter valid Amount in Project row " + (index + 1) + ", Sub Project row " + (subIndex + 1));
                           $subRow.find("input[name*='multiple_subproject_amounts']").css("border", "1px solid #ec1313").focus();
                           subProjectValid = false;
                           return false;
                        } else {
                           $subRow.find("input[name*='multiple_subproject_amounts']").css("border", "");
                        }
                     }
                  });

                  if (!subProjectValid) {
                     multipleProjectValid = false;
                     return false;
                  }
               });
               if (!multipleProjectValid) {
                  return false;
               }
            }
            // ================CHECK TOTAL MULTIPLE PROJECT AMOUNT===========================================
            if (transaction_for.toUpperCase() === "EPC" && $("#multi_project").val() === "Yes") {
               let paidApprovedAmount = parseFloat($("#paidamt").val()) || 0;
               let totalMultipleProjectAmount = 0;

               $("#multiple_project_container input[name*='multiple_subproject_amounts']").each(function() {
                  totalMultipleProjectAmount += parseFloat($(this).val()) || 0;
               });
               if (totalMultipleProjectAmount > paidApprovedAmount) {
                  alert("Total Sub Project Amount (" + totalMultipleProjectAmount.toFixed(2) +
                     ") cannot be greater than Paid/Approved Amount (" + paidApprovedAmount.toFixed(2) + ")."
                  );
                  $("#multiple_project_container input[name*='multiple_subproject_amounts']").css("border", "1px solid #ec1313");
                  return false;
               }
            }
            //==============================rani end===============================================
            else {
               if (prjctnm == "") {
                  alert("Please enter project");
                  $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#prjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }

            if (transaction_for.toUpperCase() === "EPC" && $("#multi_project").val() === "Yes") {} else if (multi_subprj === "Yes") {
               let valid = true;
               $("#subprj_container .subprj_row").each(function(index, row) {
                  let subprj = $(row).find(".subprj_select").val();
                  let amt = $(row).find("input[name='subprj_amounts[]']").val();

                  if (subprj === "") {
                     alert("Please select sub project in row " + (index + 1));
                     $(row).find(".subprj_select").css("border", "1px solid #ec1313").focus();
                     valid = false;
                     return false; // break loop
                  } else {
                     $(row).find(".subprj_select").css("border", "");
                  }

                  if (amt === "" || parseFloat(amt) <= 0) {
                     alert("Please enter valid amount in row " + (index + 1));
                     $(row).find("input[name='subprj_amounts[]']").css("border", "1px solid #ec1313").focus();
                     valid = false;
                     return false; // break loop
                  } else {
                     $(row).find("input[name='subprj_amounts[]']").css("border", "");
                  }
               });

               if (!valid) return false;
            } else {
               let sbprjctnm = document.getElementById("sbprjctnm").value;
               if (sbprjctnm == "") {
                  alert("Please enter sub project");
                  $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
                  return false;
               } else {
                  $("#sbprjctnm").siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }
            // =================rani CREDIT COLLECTION REMARK VALIDATION =================
            if (trnsctn_typ.toUpperCase() === "CREDIT" && remark.trim() === "") {
               alert("Please enter remark");
               $("#remark").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#remark").css("border", "");
            }
         } else if (trnscto === "FD") {
            const fd_fields = [{
                  id: 'fdno',
                  name: 'FD no.'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               },
               {
                  id: 'purpose',
                  name: 'Purpose'
               },
               {
                  id: 'message',
                  name: 'Message'
               }
            ];
            for (let fd_field of fd_fields) {
               let fd_value = document.getElementById(fd_field.id).value.trim();
               if (!fd_value) {
                  alert(`${fd_field.name} field is required!`);
                  return false;
               }
            }
            // Compare fd amount with paid amount
            let fdamt = parseFloat(document.getElementById('amount').value) || 0;
            let totalAmount = Number.isFinite(fdamt) && fdamt % 1 !== 0 ? Math.trunc(fdamt) : fdamt;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               $("#amount").css("border", "1px solid #ec1313");
               $("#amount").focus();
               return false; // Prevent form submission
            } else {
               $("#amount").css("border", "");
            }
         } else if (trnscto === "GST") {
            const gst_fields = [{
                  id: 'statenm',
                  name: 'State name'
               },
               {
                  id: 'gstno',
                  name: 'GSTIN no.'
               },
               {
                  id: 'fromdt',
                  name: 'From date'
               },
               {
                  id: 'todt',
                  name: 'To date'
               },
               {
                  id: 'remark',
                  name: 'Ramark'
               }
            ];
            for (let gst_field of gst_fields) {
               let gst_value = document.getElementById(gst_field.id).value.trim();
               let gst_id = document.getElementById(gst_field.id);
               if (!gst_value) {
                  alert(`${gst_field.name} field is required!`);
                  gst_id.style.border = '1px solid red';
                  return false;
               } else {
                  gst_id.style.border = ''; // Reset border if valid
               }
            }
         } else if (trnscto === "Withdraw") {
            let with_value = document.getElementById('drwrnm').value.trim();
            if (!with_value) {
               alert('Name field is required!');
               return false;
            }
         } else if (trnscto === "Rent") {
            const rnt_fields = [{
                  id: 'year',
                  name: 'Year'
               },
               {
                  id: 'month',
                  name: 'Month'
               },
               {
                  id: 'type',
                  name: 'Type'
               },
               {
                  id: 'purpose',
                  name: 'Purpose'
               }
            ];
            for (let rnt_field of rnt_fields) {
               let rnt_value = document.getElementById(rnt_field.id).value.trim();
               if (!rnt_value) {
                  alert(`${rnt_field.name} field is required!`);
                  return false;
               }
            }
            let selected = document.querySelector('input[name="selected_row"]:checked');
            if (!selected) {
               alert("Please select one of the rent details.");
               return false; // Prevent form submission
            }
            // Extract the row index from selected radio button
            let index = selected.value;
            // Get the rate and paid amount fields
            let rate = parseFloat(document.getElementById(`rate${index}`).value) || 0;
            let totalAmount = Number.isFinite(rate) && rate % 1 !== 0 ? Math.trunc(rate) : rate;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (paidAmount !== totalAmount) {
               alert(`Paid amount must match the rate.`);
               return false;
            }

            //return true;
         } else if (trnscto === "Bank Transfer") {
            //rani code
            var bankRemarks = document.getElementById("bnktrn_remarks");
            var attachment = document.getElementById("bnktrn_attachment");

            if (!bankRemarks || bankRemarks.value.trim() === '') {
               alert("Please enter Remarks.");
               if (bankRemarks) {
                  bankRemarks.style.border = "1px solid #ec1313";
                  bankRemarks.focus();
               }
               return false;
            } else {
               bankRemarks.style.border = "";
            }
            if (attachment && attachment.files.length > 0) {
               var filePath = attachment.value;
               // Allow only PDF, JPG, JPEG and PNG
               var allowedExtensions = /(\.pdf|\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(filePath)) {
                  alert("Invalid file type! For Bank Transfer, only PDF, JPG, JPEG and PNG files are allowed.");
                  attachment.value = '';
                  attachment.style.border = "1px solid #ec1313";
                  attachment.focus();
                  return false;
               } else {
                  attachment.style.border = "";
               }
               // Check file size (Max 5MB)
               var fileSize = attachment.files[0].size / 1024 / 1024;
               if (fileSize > 5) {
                  alert("File size exceeds 5MB. Please upload a smaller file.");
                  attachment.value = '';
                  attachment.style.border = "1px solid #ec1313";
                  attachment.focus();
                  return false;

               } else {
                  attachment.style.border = "";
               }
            }

            var othReasonField = document.getElementById("othres");
            var othAmountField = document.getElementById("oth_amount");
            var othReason = othReasonField.value;
            var othAmount = parseFloat(othAmountField.value) || 0;

            if (othReason !== "" && othAmount <= 0) {
               alert("Please enter the 'Other Charges Amount' for the selected reason.");
               othAmountField.style.border = "1px solid #ec1313";
               othAmountField.focus();
               return false;
            } else {
               othAmountField.style.border = "";
            }

            // 4. Validation: If Amount is entered, Reason is mandatory
            if (othAmount > 0 && othReason === "") {
               alert("Please select an 'Other Charges Reason.");
               $("#othres").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");

               // Open Select2 and focus it
               $("#othres").select2("open");
               return false;
            } else {
               // Remove Select2 red border
               $("#othres").siblings(".select2-container").find(".select2-selection").css("border", "");
            }

            // --- ADD THIS: Total Amount vs Paid Amount check ---
            let total_amount_bt = parseFloat(document.getElementById('total_requested_amount').value) || 0;
            let totalAmount = Number.isFinite(total_amount_bt) && total_amount_bt % 1 !== 0 ? Math.trunc(total_amount_bt) : total_amount_bt;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;

            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               $("#total_requested_amount").css("border", "1px solid #ec1313");
               $("#total_requested_amount").focus();
               return false;
            } else {
               $("#total_requested_amount").css("border", "");
            }
            //rani code end
         } else if (trnscto === "Asset Finance") {
            const asset_fields = [{
                  id: 'benif_acc',
                  name: 'Benificiary A/c'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               }
            ];
            for (let asset_field of asset_fields) {
               let asset_value = document.getElementById(asset_field.id).value.trim();
               if (!asset_value) {
                  alert(`${asset_field.name} field is required!`);
                  $("#" + asset_field.id).siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                  $("#" + asset_field.id).siblings(".select2-container").find(".select2-selection").focus();
                  return false;
               } else {
                  $("#" + asset_field.id).siblings(".select2-container").find(".select2-selection").css("border", "");
               }
            }
         } else if (trnscto === "DD") {
            var ddbenificiary_name = $("#ddbenificiary_name").val();
            var ddbenificiary_fth = $("#ddbenificiary_fth").val();
            const dd_fields = [{
                  id: 'ddno',
                  name: 'DD no.'
               },
               {
                  id: 'prjctnm',
                  name: 'Project name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project name'
               },
               {
                  id: 'purpose',
                  name: 'Purpose'
               },
               {
                  id: 'ddexprsn',
                  name: 'Expense Reasons'
               },
               {
                  id: 'ddbenificiary',
                  name: 'Benificiary'
               },
               {
                  id: 'message',
                  name: 'Message'
               }
            ];
            for (let dd_field of dd_fields) {
               let dd_value = document.getElementById(dd_field.id).value.trim();
               if (!dd_value) {
                  alert(`${dd_field.name} field is required!`);
                  return false;
               }
            }
            //  if (ddbenificiary_name != ddbenificiary_fth) {
            //     alert('Beneficiary should be matched Beneficiary Name')
            //     $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313"); // Apply border to Select2 container
            //     $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").focus();
            //     $("#ddbenificiary_fth").css("border", "1px solid #ec1313");
            //     $("#ddbenificiary_fth").focus();
            //     return false;
            //  }else{
            //     $("#ddbenificiary").siblings(".select2-container").find(".select2-selection").css("border", "");
            //     $("#ddbenificiary_fth").css("border", "");
            //  }
            // Compare dd amount with paid amount
            let ddamt = parseFloat(document.getElementById('amount').value) || 0;
            let totalAmount = Number.isFinite(ddamt) && ddamt % 1 !== 0 ? Math.trunc(ddamt) : ddamt;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               $("#amount").css("border", "1px solid #ec1313");
               $("#amount").focus();
               return false; // Prevent form submission
            } else {
               $("#amount").css("border", "");
            }
         }
         //   else if(trnscto === "Loan Assignment") {
         //      let refno = document.getElementById("refno").value.trim();
         //      let type = document.getElementById("type").value.trim();
         //      let amount = document.getElementById("amount").value.trim();
         //      let other_res = document.getElementById("othres").value.trim();
         //      let other_amount = document.getElementById("oth_amount").value.trim();
         //      let remark = document.getElementById("remark").value.trim();
         //      let total_amount = parseFloat(document.getElementById("total_amount").value) || 0;
         //      let totalAmount = Number.isFinite(total_amount) && total_amount % 1 !== 0 ? Math.trunc(total_amount) : total_amount;
         //      let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
         //      if(refno === ""){
         //         alert("Please select Ref No.");
         //         $("#refno").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      }else{
         //         $("#refno").siblings(".select2-container").find(".select2-selection").css("border", "");
         //      }
         //      if(type === ""){
         //         alert("Please select type");
         //         $("#type").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      }else{
         //         $("#type").css("border", "");
         //      }
         //      if(type == 'Cash' && amount === ""){
         //         alert("Please enter amount");
         //         $("#amount").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      }else{
         //         $("#amount").css("border", "");
         //      }
         //      if(type == 'Cash' && other_res !== "" && other_amount === "") {
         //         alert("Please enter Other Charges Amount if you selected an Other Reason.");
         //         $("#oth_amount").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      } else {
         //         $("#oth_amount").css("border", "");
         //      }
         //      if(type == 'Others' && other_res == ""){
         //         alert("Please enter Other Charges Amount if you selected an Other Reason.");
         //         $("#refno").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      }else{
         //         $("#oth_amount").css("border", "");
         //      }
         //      if (totalAmount !== paidAmount) {
         //         alert("Total Amount and Paid Amount must be the same!");
         //         $("#total_amount").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      } else {
         //         $("#total_amount").css("border", "");
         //      }
         //      if(type == 'Cash' && remark == "") {
         //         alert("Please enter remark");
         //         $("#remark").css("border", "1px solid #ec1313").focus();
         //         return false;
         //      } else {
         //         $("#remark").css("border", "");
         //      }
         //   }
         else if (trnscto === "Loan Assignment") {
            let refno = document.getElementById("refno").value.trim();
            let other_res = document.getElementById("othres").value.trim();
            let adjustment = document.getElementById("othresAdjs").value.trim();
            let other_amount = document.getElementById("oth_amount").value.trim();
            let totalInput = document.getElementById("total_amt_emi").value.trim();
            let total_amount = parseFloat(totalInput);
            let paid_amount = parseFloat(paidamt);

            // 1. Loan Reference Number
            if (refno === "") {
               alert("Please select Loan Ref No.");
               $("#refno").focus();
               return false;
            }

            //Other Charge Head
            if (other_res === "") {
               alert("Please select Other Charge Head.");
               $("#othres").focus();
               return false;
            }

            // 3. Adjustment Type
            if (adjustment === "") {
               alert("Please select Adjustment Type (Addition or Minus).");
               $("#othresAdjs").focus();
               return false;
            }

            //Other Charges Amount
            if (other_amount === "") {
               alert("Please enter Other Charges Amount.");
               $("#oth_amount").focus();
               return false;
            }

            //Validate numeric amount
            if (!/^\d+(\.\d{1,2})?$/.test(other_amount)) {
               alert("Please enter a valid Charges Amount (maximum 2 decimal places).");
               $("#oth_amount").focus();
               return false;
            }

            let otherAmount = parseFloat(other_amount);

            //Amount must be greater than zero
            if (!Number.isFinite(otherAmount) || otherAmount <= 0) {
               alert("Charges Amount must be greater than zero.");
               $("#oth_amount").focus();
               return false;
            }

            //Total Amount cannot be empty
            if (totalInput === "") {
               alert("Please enter Total Amount.");
               $("#total_amt_emi").focus();
               return false;
            }

            //Validate Total Amount
            if (!/^\d+(\.\d{1,2})?$/.test(totalInput)) {
               alert("Please enter a valid Total Amount.");
               $("#total_amt_emi").focus();
               return false;
            }

            //Total Amount must be greater than zero
            if (!Number.isFinite(total_amount) || total_amount <= 0) {
               alert("Total Amount must be greater than zero.");
               $("#total_amt_emi").focus();
               return false;
            }

            // Validate Paid Amount
            if (!Number.isFinite(paid_amount) || paid_amount < 0) {
               alert("Please enter a valid Paid Amount.");
               return false;
            }

            // Compare Total Amount and Paid Amount
            let totalAmount = Math.round(total_amount * 100);
            let paidAmount = Math.round(paid_amount * 100);

            if (totalAmount !== paidAmount) {
               alert("Total Amount and Paid Amount must be the same!");
               $("#total_amt_emi").focus();
               return false;
            }

         } else if (trnscto === "Loan Advance") {
            let request_number = document.getElementById("request_number").value.trim();
            let total_amount = parseFloat(document.getElementById("loan_amount").value) || 0;
            let totalAmount = Number.isFinite(total_amount) && total_amount % 1 !== 0 ? Math.trunc(total_amount) : total_amount;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (request_number === "") {
               alert("Please select request number");
               $("#request_number").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#request_number").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (totalAmount !== paidAmount) {
               alert("Loan Amount and Paid Amount must be the same!");
               $("#loan_amount").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#loan_amount").css("border", "");
            }
         } else if (trnscto === "Salary Advance") {
            let request_number = document.getElementById("request_number").value.trim();
            let total_amount = parseFloat(document.getElementById("amount_paid").value) || 0;
            let totalAmount = Number.isFinite(total_amount) && total_amount % 1 !== 0 ? Math.trunc(total_amount) : total_amount;
            let paidAmount = Number.isFinite(paidamt) && paidamt % 1 !== 0 ? Math.trunc(paidamt) : paidamt;
            if (request_number === "") {
               alert("Please select request number");
               $("#request_number").siblings(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#request_number").siblings(".select2-container").find(".select2-selection").css("border", "");
            }
            if (totalAmount !== paidAmount) {
               alert("Salary Advance Amount and Paid Amount must be the same!");
               $("#amount_paid").css("border", "1px solid #ec1313").focus();
               return false;
            } else {
               $("#amount_paid").css("border", "");
            }
         } else if (trnscto === "Bill_Discounting") {
            const bill_fields = [{
                  id: 'cr_financer',
                  name: 'financer'
               },
               {
                  id: 'cr_proj',
                  name: 'project'
               },
               {
                  id: 'cr_subprj',
                  name: 'subprj'
               },
               {
                  id: 'cr_description',
                  name: 'description'
               },
            ];
            for (let bill_field of bill_fields) {
               let bill_value = document.getElementById(bill_field.id).value.trim();
               if (!bill_value) {
                  alert(`${bill_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "LC_Processing") {
            const lc_fields = [{
                  id: 'cr_supplier',
                  name: 'supplier'
               },
               {
                  id: 'cr_proj',
                  name: 'project'
               },
               {
                  id: 'cr_subprj',
                  name: 'subprj'
               },
               {
                  id: 'cr_description',
                  name: 'description'
               },
            ];
            for (let lc_field of lc_fields) {
               let lc_value = document.getElementById(lc_field.id).value.trim();
               if (!lc_value) {
                  alert(`${lc_field.name} field is required!`);
                  return false;
               }
            }
            return true;
         } else if (trnscto === "Bonus") {
            const sp_fields = [{
                  id: 'benif_acc',
                  name: 'Benificiary A/c'
               },
               {
                  id: 'location_id',
                  name: 'Location name'
               },
               {
                  id: 'year',
                  name: 'Year'
               },
               {
                  id: 'month',
                  name: 'Month'
               },
               {
                  id: 'sp_remarks',
                  name: 'Remark'
               },
               {
                  id: 'transaction_date',
                  name: 'transaction_date'
               }
            ];
            for (let sp_field of sp_fields) {
               let sp_value = document.getElementById(sp_field.id).value.trim();
               if (!sp_value) {
                  alert(`${sp_field.name} field is required!`);
                  return false;
               }
            }
            // Check if year and month matches transaction date
            const transactionDate = document.getElementById('transaction_date').value;
            const transactionParts = transactionDate.split('-');
            const transactionYear = transactionParts[0]; // Extract year from YYYY-MM-DD
            const transactionMonth = transactionParts[1]; // Extract month from YYYY-MM-DD
            const selectedYear = document.getElementById('year').value;
            const selectedMonth = document.getElementById('month').value;


            if (transactionYear !== selectedYear) {
               alert(`Please select the same year as transaction date year of ${transactionYear}`);
               return false;
            }

            if (transactionMonth !== selectedMonth) {
               const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
               const monthName = monthNames[parseInt(transactionMonth) - 1];
               alert(`Please select the same month as transaction date month of ${monthName}`);
               return false;
            }
            var fileInput = document.getElementById('atach_img');

            if (fileInput.files.length > 0) {
               var file = fileInput.files[0];

               // Validate File Type
               var validImageTypes = ["image/gif", "image/jpeg", "image/png"];
               if ($.inArray(file.type, validImageTypes) < 0) {
                  alert("Invalid file type! Please upload an image (JPG, PNG, GIF).");
                  $("#atach_img").val('');
                  $("#atach_img").css("border", "1px solid #ec1313");
                  return false;
               }

               // Validate File Size
               var maxSizeMB = 2;
               var maxSizeBytes = maxSizeMB * 1024 * 1024;

               if (file.size > maxSizeBytes) {
                  alert(`File size is too large! Maximum allowed size is ${maxSizeMB}MB.`);
                  $("#atach_img").val('');
                  $("#atach_img").css("border", "1px solid #ec1313");
                  return false;
               }
            }

            return true;
         } else if (trnscto === "Patty_Cash") {
            const pc_manual_fields = [{
                  id: 'org_id',
                  name: 'Organisation'
               },
               {
                  id: 'prj_id',
                  name: 'Project'
               },
               {
                  id: 'subprj_id',
                  name: 'Sub Project'
               },
               {
                  id: 'payment_type',
                  name: 'payment Type'
               },
               {
                  id: 'othrhead',
                  name: 'Head'
               },
               {
                  id: 'credit_to',
                  name: 'Payment Credited To'
               },
               {
                  id: 'req_amount',
                  name: 'Request Amount'
               },
               {
                  id: 'patty_remark',
                  name: 'Remark'
               }
            ];

            for (let field of pc_manual_fields) {
               let element = document.getElementsByName(field.id)[0] || document.getElementById(field.id);
               let val = element ? element.value.trim() : "";

               if (!val) {
                  alert(`${field.name} field is required!`);
                  if (element) element.focus(); // Focus the empty field
                  return false; // STOP the form here!
               }
            }
            // 2. Validate Attachment (ONLY if user selected a file)
            var attachment = document.getElementById("patty_attachment");
            if (attachment && attachment.files.length > 0) {
               var filePath = attachment.value;
               // Regex to allow only jpg, jpeg, and png (Strictly no PDF/Excel)
               var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

               if (!allowedExtensions.exec(filePath)) {
                  alert("Invalid file type! For Patty Cash, only images (JPG, JPEG, PNG) are allowed.");
                  attachment.value = ''; // Clear the file selection
                  attachment.style.border = "1px solid #ec1313";
                  return false;
               } else {
                  attachment.style.border = ""; // Reset border if valid
               }

               // Optional: Check file size (5MB limit)
               var fileSize = attachment.files[0].size / 1024 / 1024;
               if (fileSize > 5) {
                  alert("The image is too large! Maximum size allowed is 5MB.");
                  attachment.value = '';
                  return false;
               }
            }

            var reqAmtVal = parseFloat(document.getElementById('req_amount').value) || 0;
            if (paidamt.toFixed(2) !== reqAmtVal.toFixed(2)) {
               alert("Amount Mismatch!\nPaid Amount: ?" + paidamt.toFixed(2) +
                  "\nYour Request (?" + reqAmtVal.toFixed(2) + " + ?");

               document.getElementById('req_amount').style.border = "1px solid #ec1313";
               return false;
            } else {
               document.getElementById('req_amount').style.border = "";
            }
            return true;
         }
         // --- FNF Validation ---
         else if (trnscto === "FNF") {
            const fnf_manual_fields = [{
                  id: 'emp_id',
                  name: 'Employee Name'
               },
               {
                  id: 'req_amount',
                  name: 'Request Amount'
               },
               {
                  id: 'fnf_remark',
                  name: 'Remark'
               }
            ];

            for (let field of fnf_manual_fields) {
               let element = document.getElementsByName(field.id)[0] || document.getElementById(field.id);
               let val = element ? element.value.trim() : "";

               if (!val) {
                  alert(`${field.name} field is required!`);
                  if (element) element.focus();
                  return false;
               }
            }

            var attachment = document.getElementsByName("attachment")[0] || document.getElementById("attachment");
            if (attachment && attachment.files.length > 0) {
               var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.pdf)$/i;
               if (!allowedExtensions.exec(attachment.value)) {
                  alert("Invalid file type! Only JPG, JPEG, PNG, and PDF are allowed.");
                  attachment.value = '';
                  return false;
               }
               if (attachment.files[0].size > 5 * 1024 * 1024) {
                  alert("File is too large! Maximum size allowed is 5MB.");
                  return false;
               }
            }

            var reqAmtVal = parseFloat(document.getElementsByName('req_amount')[0].value) || 0;
            if (Math.abs(paidamt - reqAmtVal) > 0.01) {
               alert("Amount Mismatch!\nPaid Amount: ₹" + paidamt.toFixed(2) +
                  "\nRequest Amount: ₹" + reqAmtVal.toFixed(2));
               document.getElementsByName('req_amount')[0].style.border = "1px solid #ec1313";
               return false;
            }

            return true;
         }
         //Charges Validation---
         else if (trnscto === "Charges") {
            const fnf_manual_fields = [{
                  id: 'othrhead',
                  name: 'Head'
               },
               {
                  id: 'pjordno',
                  name: 'Order No'
               },
               {
                  id: 'ptcrt',
                  name: 'Payment Credit to'
               },
               {
                  id: 'prjctnm',
                  name: 'Project Name'
               },
               {
                  id: 'sbprjctnm',
                  name: 'Sub project Nam'
               },
               {
                  id: 'charges_remark',
                  name: 'Remark'
               }
            ];

            for (let field of fnf_manual_fields) {
               let element = document.getElementsByName(field.id)[0] || document.getElementById(field.id);
               let val = element ? element.value.trim() : "";

               if (!val) {
                  alert(`${field.name} field is required!`);
                  if (element) element.focus();
                  return false;
               }
            }

            var attachment = document.getElementsByName("attachment")[0] || document.getElementById("attachment");
            if (attachment && attachment.files.length > 0) {
               var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.pdf)$/i;
               if (!allowedExtensions.exec(attachment.value)) {
                  alert("Invalid file type! Only JPG, JPEG, PNG, and PDF are allowed.");
                  attachment.value = '';
                  return false;
               }
               if (attachment.files[0].size > 2 * 1024 * 1024) {
                  alert("File is too large! Maximum size allowed is 2MB.");
                  return false;
               }
            }

            return true;
         }
         return true;
      } else {
         alert("Payment Transaction Type is invalid")
         return false;
      }
   }

   // ================= COLLECTION CREDIT - REMOVE RED BORDER =================
   $(document).on("change", ".multiple_project_select", function() {
      if ($(this).val() !== "" && $(this).val() !== null) {
         $(this).siblings(".select2-container")
            .find(".select2-selection")
            .css("border", "");
      }
   });
   $(document).on("change", ".multiple_subproject_select", function() {
      if ($(this).val() !== "" && $(this).val() !== null) {
         $(this).siblings(".select2-container")
            .find(".select2-selection")
            .css("border", "");
      }
   });
   $(document).on("change", ".multiple_subproject_radio", function() {
      $(this)
         .closest(".multiple-project-row")
         .find(".multiple_subproject_radio")
         .css("outline", "");
   });
   $(document).on("input", "input[name*='multiple_subproject_amounts']", function() {
      if ($(this).val().trim() !== "" && parseFloat($(this).val()) > 0) {
         $(this).css("border", "");
      }
   });
</script>
<script>
   function load_new_debit_page() {
      const transaction_to = $('#trnscto').val();
      const organisation_id = $("#pay_orgnstn").val();
      const trnsctn_typ = $("#trnsc_type").val();
      const transaction_date = $("#transaction_date").val();
      const $select = $("#request_num")[0].selectize;
      $("#tran_text").hide();
      $select.clear();
      $select.clearOptions();
      $select.refreshOptions();
      $("#showPay").html('');
      $("#payment_req_id").val('');
      $("#tran_text").show();
      const d_apiEndpoints = {
         "Supplier": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/supplier_pay_assign/dr_sup_payasn.php",
         "Vendor": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/Vendor_pay_assign/dr_vendor_payassign.php",
         "Transporter": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/transporter_pay_assign/cr_transport_pay_assign.php",
         "Expense": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/exp_pay_assign/cr_exp_payassign.php",
         "Salary Processing": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/salary_pay_assign/cr_salary_payassign.php",
         "Others": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/cr_others_payasn.php",
         "Operator": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/operator_pay_assign/cr_operator_payasgn.php",
         "Rent": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/rent_pay_assign/cr_rent_payassign.php",
         "FD": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/fd_pay_assign/fd_payassign.php",
         "Collection": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/cr_col_payassign.php",
         "GST": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/gst_pay_assign/cr_gst_payassign.php",
         "Withdraw": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/withdw_pay_assign/cr_withdrw_payassign.php",
         "Bank Transfer": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/banktr_pay_assign/banktr_payassign.php",
         "Asset Finance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/asset_finance/cr_pay_assign.php",
         "DD": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/dd_pay_assign/dd_payassign.php",
         "Loan Assignment": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/loanass_pay_assign/cr_loan_payassign.php",
         "Loan Advance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/loan_advance/credit.php",
         "Salary Advance": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/salary_advance/credit.php",
         "Bill_Discounting": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/billdiscount_pay_assign/billdiscount_pay_assign.php",
         "Bonus": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/bonus_pay_assign/cr_bonus_payassign.php",
         "Charges": "<?php echo SITE_URL; ?>/basic/finance/payment_assign/charges_pay_assign/cr_charges_payasn.php"
      };
      const d_data = {
         "Supplier": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            trnsctyp: trnsctn_typ,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Vendor": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Transporter": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Expense": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Salary Processing": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Others": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Operator": {
            bimpid: <?php echo $_GET['bimpid']; ?>
         },
         "Rent": {
            bimpid: <?php echo $_GET['bimpid']; ?>
         },
         "FD": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            organisation_id: <?php echo $fthorg->id; ?>
         },
         "Collection": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "GST": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Withdraw": {
            bimpid: <?php echo $_GET['bimpid']; ?>
         },
         "Bank Transfer": {
            bimpid: <?php echo $_GET['bimpid']; ?>
         },
         "Asset Finance": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "DD": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            organisation_id: <?php echo $fthorg->id; ?>
         },
         "Loan Assignment": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Loan Advance": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Salary Advance": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Bill_Discounting": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            trnsctyp: trnsctn_typ,
            orgnm: <?php echo $fthorg->id; ?>
         },
         "Bonus": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         },
         "Charges": {
            bimpid: <?php echo $_GET['bimpid']; ?>,
            org_id: <?php echo $fthorg->id; ?>
         }
      };
      if (!d_apiEndpoints[transaction_to]) {
         alert("Transaction to/type not available or not implemented");
         return;
      }
      $.ajax({
         url: d_apiEndpoints[transaction_to],
         data: d_data[transaction_to],
         type: 'GET',
         success: function(response) {
            var resp = $.trim(response);
            $("#showPay").html(resp);
            $("#payasgn").prop("disabled", false); // Enable submit button after success
         },
         error: function() {
            alert('Failed to fetch data');
            $("#payasgn").prop("disabled", true); // disable submit button after fail
         }
      });
   }
</script>
<script>
   function checkPayeeName() {
    const payeeName = $('#payee_nm').val().trim();
    const orgId     = $('#pay_orgnstn').val();

    if (!payeeName) return;

    $.ajax({
        url: 'check_payee.php',
        type: 'GET',
        data: { payee_name: payeeName, org_id: orgId },
        dataType: 'json',
        success: function (res) {
            const $badge = $('#payee_match_badge').empty();

            // ---- Not found ----
            if (!res.found) {
                $badge.html(
                    '<span style="display:inline-flex;align-items:center;gap:6px;' +
                    'background:#f8f9fa;color:#888;border:1px dashed #ccc;' +
                    'padding:5px 10px;border-radius:20px;font-size:12px;">' +
                    '<i class="fa fa-info-circle"></i> Not in any master table' +
                    '</span>'
                );
                return;
            }

            // ---- Per-type theme (bg, fg, border, icon) ----
            const theme = {
                'Vendor':      { bg:'#e7f0ff', fg:'#0055cc', border:'#b6d0ff'},
                'Supplier':    { bg:'#e6f7ed', fg:'#1e7a3a', border:'#b2e2c1'},
                'Transporter': { bg:'#fff4e5', fg:'#a35b00', border:'#ffd8a8'},
                'Employee':    { bg:'#f3e8ff', fg:'#6b21a8', border:'#d8b4fe'},
                'Operator':    { bg:'#e6f9fb', fg:'#0e7490', border:'#a5e6ef'},
                'Customer':    { bg:'#fef3c7', fg:'#92400e', border:'#fde68a'}
            };
            const defaultTheme = { bg:'#f1f1f1', fg:'#333', border:'#ddd'};

            // ---- Found: one pill per match type ----
            res.types.forEach(function (type) {
                const t = theme[type] || defaultTheme;

                $badge.append(
                    '<span title="' + type + ' found in master" style="' +
                    'display:inline-flex;align-items:center;gap:6px;' +
                    'background:' + t.bg + ';color:' + t.fg + ';border:1px solid ' + t.border + ';' +
                    'padding:5px 12px;border-radius:20px;' +
                    'font-size:12px;font-weight:600;' +
                    'box-shadow:0 1px 2px rgba(0,0,0,0.05);">' +
                    '<i class="fa ' + t.icon + '"></i> ' + type +
                    '</span>'
                );
            });
        },
        error: function () {
            $('#payee_match_badge').html('<span style="color:#c00;font-size:12px;">Check failed</span>');
        }
    });
}

$(document).ready(function () {
    checkPayeeName();
});
</script>