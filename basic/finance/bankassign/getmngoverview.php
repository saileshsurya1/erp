<?php
require_once('../../config.php');
require_once('../../auth.php');

include('../../approvalmatrixfunction.php');
include('../commonFunctReflctLedger.php');


?>
<?php

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
   $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) {
      $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
}
// if (session_id() == "") {
//   session_start();
// }
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
   if ($_POST['page'] > 1) {
      $start = (($_POST['page'] - 1) * $limit);
      $page = $_POST['page'];
   } else {
      $start = 0;
   }
} else if (isset($_SESSION['pgNum'])) {
   if ($_POST['start'] == 0) {
      $start = 0;
   } else {
      $start = (($_SESSION['pgNum'] - 1) * $limit);
      $page = $_SESSION['pgNum'];
   }
} else {
   $start = 0;
}
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$bnkacc = $_POST['bankaccid'];
if ($pageName == "mngpayoverview") {
   if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {

         $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
         $paymntid = $fetch->paymntid ? $fetch->paymntid : "Not Given";
         $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
         $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
         $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
         $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
         $reference = $fetch->reference ? $fetch->reference : "Not Given";
         if ($fetch->transac_type == "Credit") {
            $amt = "&#8377; " . $fetch->transac_amt;
            $amt2 = "&#8377; " . "0.00";
         } else {
            $amt = "&#8377; " . "0.00";
            $amt2 = "&#8377; " . $fetch->transac_amt;
         }
         $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
         $fthpay = mysqli_fetch_object($chckqr);
         $empid = $_SESSION['ERP_SESS_ID'];
         /* for temporary expense section*/
         if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
            $tablenmmm = 'exp_payment_request';
            $reqnum = 'req_no';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others' || $fthpay->trnscto == 'GST' || $fthpay->trnscto == 'Operator' || $fthpay->trnscto == 'Collection' || $fthpay->trnscto == 'Collection_1') {
            $tablenmmm = 'fin_all_pay_request';
            $reqnum = 'pr_num';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
            $tablenmmm = 'hr_employee_salary_report';
            $reqnum = 'req_id';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Arrear_Assignment') {
            $tablenmmm = 'hr_employee_salary_arrear_report';
            $reqnum = 'req_id';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Bill_Discounting') {
            $tablenmmm = 'fin_rxil_discounting';
            $reqnum = 'discount_req_no';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Cheque' || $fthpay->trnscto == 'Cheque Processing') {
            $tablenmmm = 'chqissueentry';
            $reqnum = 'chq_request_number';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'DD') {
            $tablenmmm = 'fin_ddtls';
            $reqnum = 'dd_no';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Direct_Customer') {
            $tablenmmm = 'tbl_dc_customer';
            $reqnum = 'unq_id';
            $recsts = 'status';
         } elseif ($fthpay->trnscto == 'Expense') {
            $tablenmmm = 'exp_payment_request';
            $reqnum = 'req_no';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'FD') {
            $tablenmmm = 'fin_fddtls';
            $reqnum = 'fd_no';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'FNF') {
            $tablenmmm = 'hr_fnf_settlements';
            $reqnum = 'fnf_unique_id';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'LC_Processing') {
            $tablenmmm = 'fin_lc_discunt';
            $reqnum = 'lcd_uniqueId';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Patty_Cash') {
            $tablenmmm = 'fin_patty_cash_request';
            $reqnum = 'unique_id';
            $recsts = 'payment_status';
         } elseif ($fthpay->trnscto == 'Rent') {
            $tablenmmm = 'fin_payment_request_rent_details';
            $reqnum = 'rnt_rqst_num';
            $recsts = 'payment_status';
         }else{
            $tablenmmm = 'fin_all_pay_request';
            $reqnum = 'pr_num';
            $recsts = 'payment_status';
         }
         
         $prnumber = mysqli_query($con, "SELECT * FROM $tablenmmm WHERE $recsts = '2' AND $reqnum = '" . $prnum . "'");
         $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'initial payment assign' AND type = '0'");
         $resultqry = mysqli_fetch_object($qry);
         $initial_approver = $resultqry->employees;
         $str = str_replace(' ', '', $initial_approver);
         $array = explode(',', $str);
         $inAppID = array_map('trim', $array);
         //print_r($inAppID);
         if (in_array($empid, $inAppID)) {
            if (empty($fetch->pr_num)) {
               $btn = "<button type='button' name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open(\"../payment_assign/payassign.php?bimpid=$fetch->paymntid&accid=$bnkacc\",\"width=600, height=500\");'><strong>Manual Assign</strong></button>";
            } else {
               $chckqr = mysqli_query($con, "SELECT id,pay_approval_stat FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `preqnum`='$fetch->pr_num' AND `status`='1'");
               $fthpay = mysqli_fetch_object($chckqr);
               if (mysqli_num_rows($chckqr) == 0) {
                  $btn = "<button type='button' name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open(\"../payment_assign/payassign.php?bimpid=$fetch->paymntid&accid=$bnkacc\",\"width=600, height=500\");'><strong>Manual Assign</strong></button>";
               } else {
                  if ($fthpay->pay_approval_stat == '6') {
                     $btn = "Backend rejected due to some causes";
                  } else {
                     $btn = "<button type='button' name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open(\"../payment_assign/autopayassign.php?bimpid=$fetch->paymntid&peid=$fthpay->id&accid=$bnkacc\",\"width=1100, height=800\");'><strong>Auto Assigned</strong></button>";
                  }
               }
            }
         }
         $output .= '<tr>';
         $output .= '<td class="text-center">' . $i . '</td>';
         $output .= '<td class="text-center">' . $paymntid . '</td>';
         $output .= '<td class="text-center">' . $tdt . '</td>
               <td class="text-center">' . $prnum . '</td>
               <td class="text-center">' . $pynm . '</td>
               <td class="text-center">' . $accnum . '</td>
               <td class="text-center">' . $trtype . '</td>
               <td class="text-center">' . $amt . '</td>
               <td class="text-center">' . $amt2 . '</td>
               <td class="text-center">' . $reference . '</td>
               <td class="text-center">' . $btn . '</td>
               </tr>';

         $i++;
      }
   } else {
      $noRes = "No Records Found";
      $output .= '<tr>';

      $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>
   
         </tr>';
   }
} else if ($pageName == "confirmation") {
   if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {

         if ($fetch->trnscto == 'Others') {
            $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->id . "'");
            $fetcho = mysqli_fetch_object($resultd);
            $subgroupingtype = $fetcho->othrhd;
            $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
            $fetchor = mysqli_fetch_object($beneresult);
         }

         $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
         $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
         $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
         $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
         $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
         $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";

         // rani 
         if ($fetch->trnscto == 'Bank Transfer') {
            $trnsc_to = 'Bank Transfer / Internal Fund Transfer';
         } else {
            $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
         }
         
         if ($fetch->transac_type == "Credit") {
            $amt = "&#8377; " . $fetch->transac_amt;
            $amt2 = "&#8377; " . "0.00";
         } else {
            $amt = "&#8377; " . "0.00";
            $amt2 = "&#8377; " . $fetch->transac_amt;
         }
         $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
         $fthpay = mysqli_fetch_object($chckqr);
         $empid = $_SESSION['ERP_SESS_ID'];
         /* for temporary expense section*/
         if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
            $tablenmmm = 'exp_payment_request';
            $reqnum = 'req_no';
         } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others') {
            $tablenmmm = 'fin_all_pay_request';
            $reqnum = 'pr_num';
         } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
            $tablenmmm = 'hr_employee_salary_report';
            $reqnum = 'req_id';
         }
         $prnumber = mysqli_query($con, "SELECT * FROM $tablenmmm WHERE `payment_status` ='2' AND $reqnum = '" . $prnum . "'");

         $fin_payment = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '" . $prnum . "' AND pay_approval_stat !='1'");
         $prcount = mysqli_num_rows($prnumber);
         $fincount = mysqli_num_rows($fin_payment);
         if ($prcount == 0) {
            if ($fincount == 0) {
               $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid&accid=" . htmlspecialchars($bnkacc) . "&rvw' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>View</b></a>";
            } else {
               $btn = 'Offline payment Done';
            }
         } else {
            $btn = ' Online payment Done';
         }
         $stat = $fetch->confirmation_status;
         if ($stat == '0') {
            $status = 'Request Raised';
            $color = 'color: Orange';
         } elseif ($stat != '1') {
            $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
            $color = 'color: Red';
            $status = $status;
         } elseif ($stat == '1') {
            $status = 'Approved';
            $color = 'color: green';
         }
         $url = "finance/bankassign/confirmation_approval.php";
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $fetch->confirmation_stage;
         $prjid = '';
         $sprjid = '';
         $request_amount = '';
         $dtlstable = "payment_assign_cnfm_htry"; // history table name
         $dtlsrefidcol = "parent_id"; // history table foreign key
         $getfield_id = "stat_msg_by"; // history table approval id store feild
         $dtlsstatuscol = "status"; // history table approval status
         $tblid = "id"; // primary key of main table
         $refid = $fetch->payentid;
         $stageColumnHistory = "aprvstg";
         $org_id = '';
         if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
         } else {
            $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
         }
         $output .= '<tr>';
         $output .= '<td class="text-center">' . $i . '</td>';
         $output .= '<td class="text-center">' . $tdt . '</td>
                <td class="text-center">' . $trnsc_to . '</td>
               <td class="text-center">' . $prnum . '</td>
               <td class="text-center">' . $fetchor->subtypenm . '</td>
               <td class="text-center">' . $pynm . '</td>
               <td class="text-center">' . $accnum . '</td>
               <td class="text-center">' . $trtype . '</td>
               <td class="text-center">' . $amt . '</td>
               <td class="text-center">' . $amt2 . '</td>
               <td class="text-center"><span style="' . $color . ';font-weight:600;">' . $status . '</span></td>
               <td class="text-center">' . $data . '</td>
               <td class="text-center">' . $btn . '</td>
               </tr>';

         $i++;
      }
   } else {
      $noRes = "No Records Found";
      $output .= '<tr>';

      $output .= '<td class="text-center" colspan="10">' . $noRes . '</td>
   
         </tr>';
   }
} else if ($pageName == "final") {
    //==================Calculate Running balance ===================
    //--- Base opening balance
    $balResult    = mysqli_query($con, "SELECT accamount FROM fin_bankaccount WHERE id = '$bnkacc' LIMIT 1");
    $balRow       = mysqli_fetch_assoc($balResult);
    $base_balance = $balRow ? floatval($balRow['accamount']) : 0.00;

    //--- from_date POST 
    $pre_from = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';

    // --- Running balance = base + (before from_date txns) + (before current page txns)
    $running_balance = $base_balance;

    // ---- before from_date balance 
    if (!empty($pre_from)) {
        $preStmt = mysqli_query($con,"SELECT y.transac_type, y.transac_amt FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id
               WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$bnkacc' AND y.transac_dt < '$pre_from' ORDER BY y.transac_dt ASC, y.`id` ASC"
        );
        if ($preStmt && mysqli_num_rows($preStmt) > 0) {
            while ($preRow = mysqli_fetch_assoc($preStmt)) {
                if ($preRow['transac_type'] == 'Credit') {
                    $running_balance += floatval($preRow['transac_amt']);
                } else {
                    $running_balance -= floatval($preRow['transac_amt']);
                }
            }
        }
    }

    //--- Calculate the balance of filtered records before the current page ──
    // $start = how many records are skip (page 2 = 10, page 3 = 20, etc.)
    
    if ($start > 0) {
        $prev_query = $query . ' LIMIT 0, ' . $start; // from start to current record
        $prevStmt   = mysqli_query($con, $prev_query);
        if ($prevStmt && mysqli_num_rows($prevStmt) > 0) {
            while ($prevRow = mysqli_fetch_assoc($prevStmt)) {
                if ($prevRow['transac_type'] == 'Credit') {
                    $running_balance += floatval($prevRow['transac_amt']);
                } else {
                    $running_balance -= floatval($prevRow['transac_amt']);
                }
            }
        }
    }
    //==================Calculate final running balance ===================
    // --- Last Running Balance ---
    // Calculated from all filtered records (without LIMIT),
    // starting from base_balance and applying all transactions
    $final_running = $base_balance;

    // add Pre_from balance 
    if (!empty($pre_from)) {
        $preStmt2 = mysqli_query($con, "SELECT y.transac_type, y.transac_amt FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id 
        WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$bnkacc' AND y.transac_dt < '$pre_from' ORDER BY y.transac_dt ASC, y.`id` ASC" );
        if ($preStmt2 && mysqli_num_rows($preStmt2) > 0) {
            while ($r = mysqli_fetch_assoc($preStmt2)) {
                if ($r['transac_type'] == 'Credit') {
                    $final_running += floatval($r['transac_amt']);
                } else {
                    $final_running -= floatval($r['transac_amt']);
                }
            }
        }
    }

    // --- Calculated from all filtered records (without LIMIT) get last balance
    $allStmt = mysqli_query($con, $query); // without LIMIT query
    if ($allStmt && mysqli_num_rows($allStmt) > 0) {
        while ($allRow = mysqli_fetch_assoc($allStmt)) {
            if ($allRow['transac_type'] == 'Credit') {
                $final_running += floatval($allRow['transac_amt']);
            } else {
                $final_running -= floatval($allRow['transac_amt']);
            }
        }
    }

    // get last page balance 
    $last_open_bal = number_format($final_running, 2);
    
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
            $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given"; //Import request num
            $preqnum = $fetch->preqnum ? $fetch->preqnum : "Not Given"; //Assign request number
            $pmt_no = $fetch->pmt_no ? $fetch->pmt_no : "Not Given";
            $import_id = $fetch->bnkimprt_id ? $fetch->bnkimprt_id : "Not Given";
            $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
            $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
            $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
            $tranfor = $fetch->trnscto ? $fetch->trnscto : "Not Given";
            $payentid = $fetch->payentid;
            if ($fetch->transac_type == "Credit") {
                $amt = "&#8377; " . $fetch->transac_amt;
                $amt2 = "&#8377; " . "0.00";
            } else {
                $amt = "&#8377; " . "0.00";
                $amt2 = "&#8377; " . $fetch->transac_amt;
            }
         
            //=======================================================
            /*if ($running_balance === null) {
                $running_balance = floatval($fetch->accamount);
            }
            
            //  Credit = add, Debit = minus — running balance update
            if ($fetch->transac_type == "Credit") {
                $running_balance += floatval($fetch->transac_amt);
                $amt  = "&#8377; " . number_format($fetch->transac_amt, 2);
                $amt2 = "&#8377; 0.00";
            } else {
                $running_balance -= floatval($fetch->transac_amt);
                $amt  = "&#8377; 0.00";
                $amt2 = "&#8377; " . number_format($fetch->transac_amt, 2);
            }
            
            //-- closing balance
            $open_bal = number_format($running_balance, 2);*/
            //=========================================================
            // Running balance: Credit = +, Debit = –
            if ($fetch->transac_type == "Credit") {
                $running_balance += floatval($fetch->transac_amt);
            } else {
                $running_balance -= floatval($fetch->transac_amt);
            }

            $open_bal      = number_format($running_balance, 2);
            //--------------------------
         
         
            /*if ($fetch->transac_type == "Credit") {
                $open_bal = $fetch->accamount;
                $curr_amt = $open_bal + $fetch->transac_amt;
                $open_bal = number_format($curr_amt, 2);
            } else {
                $open_bal = $fetch->accamount;
                $curr_amt = $open_bal - $fetch->transac_amt;
                $open_bal = number_format($curr_amt, 2);
            }*/
            $payment_mode = $fetch->payment_mode ? $fetch->payment_mode : "Not Given";
            // if ($payment_mode == "Online" || $payment_mode == "online") {
            //     $approval = 'Babita Singh';
            // } else if ($payment_mode == "offline" || $payment_mode == "Offline") {
            //     $approval = 'Babaji Gouda';
            // } else {
            //     $approval = 'Not Available';
            // }
            
            //Approval Section Modified by Alok-------------------
            $stat = $fetch->confirmation_status;

            if (($payment_mode == "Online" || $payment_mode == "online") && ($trtype=='Credit' || $trtype=='credit')){
               $stmt_map_id = getDtls($con, 'id', 'fin_coll_stmt_map', 'txn_id', $pmt_no);
               if(!empty($stmt_map_id)){
                  $entry_coll_id = getDtls($con, 'id', 'fin_payment_entry_collection', 'payent_id', $payentid);
                  if(!empty($entry_coll_id)){
                    $approve_res  = mysqli_fetch_object(mysqli_query($con, "SELECT approve_by FROM fin_coll_stmt_map_hstry WHERE parent_id='$stmt_map_id' AND hstry_status='1' ORDER BY id DESC LIMIT 1"));
                    $approve_by_id = $approve_res->approve_by;
                    $approval = getDtls($con, 'fullname', 'mstr_emp', 'id', $approve_by_id);
                  }
               }
            }
            else if ($payment_mode == "Online" || $payment_mode == "online" || $trtype=='Debit' || $trtype=='debit') {
               $approval = 'Babita Singh';
            } else if ($payment_mode == "offline" || $payment_mode == "Offline") {
               // $approval = 'Babaji Gouda';
               $approval = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by');
            } else {
               $approval = 'Not Available';
            }
            //--------------
            $reflectLedger = getBobPendingPayments($fetch->trnscto, $con,$payentid); //-- Reflect in Ledger
            //--------------
            $btn = "<a href='vwpaydetails.php?bimpid=$fetch->bnkimpid&peid=$fetch->payentid' style='text-decoration: none;' class='btn btn-primary btn-xs'><b>View</b></a>";
            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . $payentid . '</td>';
            $output .= '<td class="text-center">' . $import_id . '</td>
                    <td class="text-center" style="color:blue;font-weight:600px;">' . $payment_mode . '</td>
                    <td class="text-center">' . $tdt . '</td>
                    <td class="text-center">' . $tranfor . '</td>
                    <td class="text-center">' . $pynm . '</td>
                    <td class="text-center">' . $pmt_no . '</td>
                    
                    <td class="text-center">' . $prnum . '</td>
                    <td class="text-center">' . $preqnum . '</td>
                    <td class="text-center">' . $accnum . '</td>
                    <td class="text-center">' . $trtype . '</td>
                    <td class="text-center">' . $amt . '</td>
                    <td class="text-center">' . $amt2 . '</td>
                    <td class="text-center">' . $open_bal . '</td>
                    <td class="text-center">' . $reflectLedger. '</td>
                    <td class="text-center">' . $approval . '</td>
                    <td class="text-center">' . $btn . '</td>
                </tr>';
            $i++;
        }
   } else {
      $noRes = "No Records Found";
      $output .= '<tr>';
      $output .= '<td class="text-center" colspan="10">' . $noRes . '</td>
            </tr>';
   }
}
else if ($pageName == "reject") {
   // Fetch all rows without LIMIT to calculate correct total
   $statementAll = mysqli_query($con, $query);
   $allValidRows = [];

   while ($fetch = mysqli_fetch_object($statementAll)) {

      // Handle subgroup type if trnscto = Others
    //   $fetchor = (object)['subtypenm' => "Not Given"];
    //   if ($fetch->trnscto == 'Others') {
    //      $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->id . "'");
    //      $fetcho = mysqli_fetch_object($resultd);
    //      if ($fetcho) {
    //         $subgroupingtype = $fetcho->othrhd;
    //         $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
    //         $fetchor = mysqli_fetch_object($beneresult);
    //      }
    //   }

      $trnsc_to = $fetch->trnscto;
      $prnum = $fetch->pr_num;

      // Select proper table for validation
      if ($trnsc_to == 'Expense' || $trnsc_to == 'expense') {
         $tablenmmm = 'exp_payment_request';
         $reqnum = 'req_no';
      } elseif (in_array($trnsc_to, ['Supplier', 'Transporter', 'Vendor', 'Others'])) {
         $tablenmmm = 'fin_all_pay_request';
         $reqnum = 'pr_num';
      } elseif ($trnsc_to == 'HR' || $trnsc_to == 'Hr') {
         $tablenmmm = 'hr_employee_salary_report';
         $reqnum = 'req_id';
      } else {
         $tablenmmm = '';
         $reqnum = '';
      }

      $prnumber = $tablenmmm ? mysqli_query($con, "SELECT * FROM $tablenmmm WHERE `payment_status` ='2' AND $reqnum = '" . $prnum . "'") : false;
      
      $fin_payment = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE preqnum = '" . $prnum . "' AND pay_approval_stat ='3' AND reassign_status = '0'");

      if ((!$prnumber || mysqli_num_rows($prnumber) == 0) && mysqli_num_rows($fin_payment) > 0) {
         // Keep only valid rows, but also attach subtype info
         $fetch->fetchor = $fetchor;
         $allValidRows[] = $fetch;
         // echo "SELECT * FROM fin_payment_entry WHERE preqnum = '" . $prnum . "' AND pay_approval_stat ='3'";
         // exit;
      }
   }

   // Total valid rows for pagination
   $validRowsTotal = count($allValidRows);

   // Slice only the rows needed for this page
   $pagedValidRows = array_slice($allValidRows, $start, $limit);

   if ($validRowsTotal > 0) {
      $i = $start + 1;
      foreach ($pagedValidRows as $fetch) {

         $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
         $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
         $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
         $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
         $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
         $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
         $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->preview_id' AND `bnkimprt_id`='$fetch->bnkimpid' AND `status`='1'");
         $fthpay = mysqli_fetch_object($chckqr);
         $empid = $_SESSION['ERP_SESS_ID'];
         if ($fetch->trnscto == 'Others') {
            $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fthpay->id . "'");
            $fetcho = mysqli_fetch_object($resultd);
            $subgroupingtype = $fetcho->othrhd;
            $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
            $fetchor = mysqli_fetch_object($beneresult);
            $sub_type = !empty($fetchor->subtypenm) ? $fetchor->subtypenm : 'Not Available';
        }else{
            $sub_type = 'Not Available';
            $qry = "";
        }

         if ($fetch->transac_type == "Credit") {
            $amt = "&#8377; " . $fetch->transac_amt;
            $amt2 = "&#8377; 0.00";
         } else {
            $amt = "&#8377; 0.00";
            $amt2 = "&#8377; " . $fetch->transac_amt;
         }

         // ðŸ”¹ Status handling
         $stat = $fetch->confirmation_status;
         if($fetch->pay_approval_stat == '3' || $stat == '6'){
             $status = 'Reject';
             $color = 'color: Red';
         }else{
            if ($stat == '0') {
                $status = 'Request Raised';
                $color = 'color: Orange';
             } elseif ($stat != '1') {
                $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
                $color = 'color: Red';
             } else {
                $status = 'Approved';
                $color = 'color: Green';
             } 
         }

         // Approval workflow
         $url = "finance/bankassign/confirmation_approval.php";
         $menuid = getMenuById($con, $url);
         $empid = $_SESSION['ERP_SESS_ID'];
         $emplid = $fetch->frst_apprv;
         $deptid = getdeptid($con, $emplid);
         $stage_no = $fetch->confirmation_stage;
         $dtlstable = "payment_assign_cnfm_htry";
         $dtlsrefidcol = "parent_id";
         $getfield_id = "stat_msg_by";
         $dtlsstatuscol = "status";
         $tblid = "id";
         $refid = $fetch->payentid;
         $stageColumnHistory = "aprvstg";
         $org_id = '';
         $hstry_chk = mysqli_query($con,"SELECT id FROM payment_assign_cnfm_htry WHERE parent_id = '$fetch->payentid'");
         if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
         } else if(mysqli_num_rows($hstry_chk) < 1){
            $data = 'No history recorded'; 
         }else {
            $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
         }   

         

         // View button
         $btn = "<a href='vwpaydetails.php?bimpid={$fetch->bnkimpid}&peid={$fetch->payentid}&accid=" . htmlspecialchars($bnkacc) . "&rvw' class='btn btn-primary btn-xs'><b>View</b></a>";

         // Build row output
         $output .= "<tr>
            <td class='text-center'>{$i}</td>
            <td class='text-center'>{$tdt}</td>
            <td class='text-center'>{$trnsc_to}</td>
            <td class='text-center'>{$prnum}</td>
            <td class='text-center'>{$sub_type}</td>
            <td class='text-center'>{$pynm}</td>
            <td class='text-center'>{$accnum}</td>
            <td class='text-center'>{$trtype}</td>
            <td class='text-center'>{$amt}</td>
            <td class='text-center'>{$amt2}</td>
            <td class='text-center'><span style='{$color};font-weight:600;'>{$status}</span></td>
            <td class='text-center'>{$data}</td>
            <td class='text-center'>{$btn}</td>
         </tr>";

         $i++;
      }
   } else {
      $output .= "<tr><td class='text-center' colspan='13'>No Records Found</td></tr>";
   }
}
//Pagination 
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
$output1 .= '
   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
         <nav>
            <ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
   if ($page < 5) {
      for ($count = 1; $count <= 5; $count++) {
         $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
   } else {
      $end_limit = $total_links - 5;
      if ($page > $end_limit) {
         $page_array[] = 1;
         $page_array[] = '...';
         for ($count = $end_limit; $count <= $total_links; $count++) {
            $page_array[] = $count;
         }
      } else {
         $page_array[] = 1;
         $page_array[] = '...';
         for ($count = $page - 1; $count <= $page + 1; $count++) {
            $page_array[] = $count;
         }
         $page_array[] = '...';
         $page_array[] = $total_links;
      }
   }
} else {
   for ($count = 1; $count <= $total_links; $count++) {
      $page_array[] = $count;
   }
}
$page_array = $page_array ?? [];

for ($count = 0; $count < count($page_array); $count++) {
   if ($page == $page_array[$count]) {
      $page_link .= '
         <li class="page-item active">
         <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
         </li>
         ';
      $previous_id = $page_array[$count] - 1;
      if ($previous_id > 0) {
         $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
      } else {
         $previous_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Previous</a>
            </li>
            ';
      }
      $next_id = $page_array[$count] + 1;
      if ($next_id >= $total_links) {
         $next_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Next</a>
            </li>
               ';
      } else {
         $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
      }
   } else {
      if ($page_array[$count] == '...') {
         $page_link .= '
            <li class="page-item disabled">
               <a class="page-link" href="#">...</a>
            </li>
            ';
      } else {
         $page_link .= '
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
            ';
      }
   }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
         </nav>
      </div>
   </div>';
$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "") {
   $response["pgHtml"] = '';
} else {
   $response["pgHtml"] = $output1;
   if ($pageName == "final") {
       $response["last_running_bal"] = $last_open_bal;
   }
}
echo json_encode($response);
?>