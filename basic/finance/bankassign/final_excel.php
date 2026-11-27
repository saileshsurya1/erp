<?php
require_once('../../auth.php'); 
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('../commonFunctReflctLedger.php');

    $filename = 'final.csv';
    $file = fopen($filename, 'w');
    //$column_headers = array("Sl.No.","Payment Mode","Payment Under Organisation","Payment Under Bank Account Name","Transaction Date","PR No","Pmt Number","Payee Name","Account No", "Transaction Type","Deposits","Withdrawals","Running Balance","Reflect in Ledger");
    $column_headers = array("Sl.No.", "Import Id", "Payment Mode", "Transaction Date", "Transaction For", "Import Payee Name", "Pmt Number", "Import Request No.", "Assign Request No.", "Account No", "Transaction Type", "Deposits", "Withdrawals", "Running Balance", "Reflect in Ledger", "Final Approve By");

    fputcsv($file, $column_headers);

    $date1       = $_GET['from_date'];
    $date2       = $_GET['to_date'];
    $payee_name  = $_GET['payee_name'];
    $account_num = $_GET['account_num'];
    $pmt_no      = $_GET['pmt_no'];
    $transac_type= $_GET['transac_type'];
    $altbsurch   = $_GET['altbsurch'];
    $id          = $_GET['bankaccid'];
    $payment_type= $_GET['payment_type'];
    $transaction_for= $_GET['transaction_for'];

    if($date1 != '' && $date2 != ''){
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
    }else if($date1){
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $dates .="  AND DATE(y.`transac_dt`) = '$date1' ";
    }else if($date2){
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .="  AND DATE(y.`transac_dt`) = '$date2' ";
    }else{
        $dates = "";
    }
    if ($payee_name != '') {
        $search .= " AND  y.`payee_name` LIKE '%$payee_name%'";
    }
    if ($account_num != '') {
        $search .= " AND y.`account_num` LIKE '%$account_num%'";
    }
    if ($pmt_no != '') {
        $search .= " AND x.`pmt_no` LIKE '%$pmt_no%'";
    }
    if ($transac_type != '') {
        $search .= " AND y.`transac_type` LIKE '%$transac_type%'";
    }
    if ($payment_type != '') {
        $search .= " AND  x.`payment_mode` LIKE '%$payment_type%'";
    }
    if ($transaction_for != '') {
        $search .= " AND  x.`trnscto` LIKE '%$transaction_for%'";
    }

    // CONDITION
    $result = mysqli_query($con, "SELECT x.confirmation_status, x.pmt_no, x.bnkimprt_id, x.id AS payentid, x.preqnum,x.orgnsn_name, x.payment_mode, y.pr_num, y.id AS bnkimpid, y.transac_dt, y.account_num, y.transac_type, y.transac_amt, y.payee_name, x.trnscto, b.accamount ,b.accnm,q.organisation FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id JOIN fin_bankaccount b ON x.bankacc_id = b.id JOIN prj_organisation q ON x.orgnsn_name = q.id WHERE x.pay_approval_stat = '2' AND x.status = '1' AND x.bankacc_id = '$id' $search $dates ORDER BY y.`transac_dt` DESC");  
    $total_results = mysqli_num_rows($result);

    if ($total_results == 0) // Set For Record Not Found
    {
        $Error_message = "NO RECORDS FOUND.";
    }

    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {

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
            $amt = $fetch->transac_amt;
            $amt2 = "0.00";
        } else {
            $amt = "0.00";
            $amt2 = $fetch->transac_amt;
        }
        if ($fetch->transac_type == "Credit") {
            $open_bal = $fetch->accamount;
            $curr_amt = $open_bal + $fetch->transac_amt;
            $open_bal = number_format($curr_amt, 2);
        } else {
            $open_bal = $fetch->accamount;
            $curr_amt = $open_bal - $fetch->transac_amt;
            $open_bal = number_format($curr_amt, 2);
        }
        $payment_mode = $fetch->payment_mode ? $fetch->payment_mode : "Not Given";
        // if ($payment_mode == "Online" || $payment_mode == "online") {
        //     $approval = 'Babita Singh';
        // } else if ($payment_mode == "offline" || $payment_mode == "Offline") {
        //     $approval = 'Babaji Gouda';
        // } else {
        //     $approval = 'Not Available';
        // }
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
        $reflectLedger = strip_tags(getBobPendingPayments($fetch->trnscto, $con, $payentid)); //-- Reflect in Ledger

        $data = array($i,$import_id,$payment_mode,$tdt,$tranfor,$pynm,$pmt_no,$prnum,$preqnum,$accnum,$trtype,$amt,$amt2,$open_bal,$reflectLedger,$approval);
        fputcsv($file, $data);
        $i++;
    }

    fclose($file);
    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");

    readfile($filename);

    // deleting file
    unlink($filename);
    exit();

//}
