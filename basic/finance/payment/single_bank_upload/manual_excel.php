<?php 
ob_start();

$filename = "Bank_upload_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');


// Check database connection
if (!$con) {
    die("Database connection failed");
}
ob_clean();
$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    //===========rani start 22-09-2026 delay function 
    $histrytable            = "single_manual_statement_history";
    $history_action_by      = "act_prsn";
    $history_refclmn_name   = "manual_id";
    $history_stage          = "stage_no";
    $history_approve_status = "appr_status";

    //==============rani end  22-09-2026

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    $lineData = ["SL.NO","Unique Id","Id","Matched Id","PR Number","Payment Mode", "Reference Number", "Amount Type", "Amount","Organisation", "Project", "Sub Project", "Bank Account Name", "Transaction Date", "From Account Number", "To Account Number","Created by", "Created on", "Status", "Stage"];
    //======== rani 23-09-2026  start
    $all_menu      = ['all', 'all_approve', 'manual_all_pending', 'manual_all_recheck', 'manual_all_hold', 'all_reject'];
    if (in_array($pg_type, $all_menu)) {
        $maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
        $approvalHeading=getApprovalCsvHeaders($maxApprover);
        $lineData = array_merge($lineData,$approvalHeading);
    }
    // =========rani 23-09-2026  end
    fputcsv($output, $lineData);

    //=====================================================================
    $i = 1;
    $url = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $bank_id            = $fetch->bank_id?: 'NA';
        $match_id           = $fetch->match_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $utr_number         = $fetch->utr_number  ?: 'NA';
        $account_number     = $fetch->account_number  ?: 'NA';
        $to_account_number  = $fetch->to_account_number  ?: 'NA';
        $amount_type        = $fetch->amount_type  ?: 'NA';
        $amount             = $fetch->amount  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
        $transaction_date   = !empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00' && $fetch->transaction_date != '0000-00-00 00:00:00'? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)): 'NA';
        $description        = $fetch->description  ?: 'NA';
        $import_id          =  $fetch->import_id  ?: 'Not Found';
        $details_id         =  $fetch->details_id  ?:'-';
        $pr_num             =  $fetch->pr_num  ?: 'Not Found';
        $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
        $new_utr            =  $fetch->new_utr  ?: 'Not Found';  
        $createdby          = strip_tags(getAllemployeedetails($con, $fetch->manual_created_by) ?: 'NA');
        $created_on         = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '0000-00-00';
        $manual_unique_id  =  $fetch->manual_unique_id  ?: 'na'; 

        $maintable       = 'single_manual_statement';
        $maintbl_status  = 'manual_appr_status';
        $maintbl_stage   = 'manual_stage_no';


        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manual_appr_status;
        $stage_no        = $fetch->manual_stage_no;
        $dt              = $fetch->manual_created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "single_manual_statement_history";
        $fieldname       = "manual_id";
        $refid           = $fetch->match_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->manual_created_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;       
        $group_q          = mysqli_query($con, "SELECT group_id FROM single_manual_statement_history WHERE id = '$refid'");

        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'single_manual_statement_history', 'manual_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
        }

        if ($pg_type == 'all_pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
            $lineData = [$slno, $manual_unique_id, $details_id, $import_id, $pr_num, $payment_mode, $utr_number, $amount_type, $amount, $organisation, $pname, $spname,$bank_account_name, $transaction_date, $account_number,$to_account_number, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $manual_unique_id, $details_id, $import_id, $pr_num, $payment_mode, $utr_number, $amount_type, $amount, $organisation, $pname, $spname,$bank_account_name, $transaction_date, $account_number,$to_account_number,  $createdby, $created_on, $status, $data];
            // =======rani 23-09-2026  start
            if (in_array($pg_type, $all_menu)) {
                $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
                $approvalData = getApprovalCsvData($approver_array, $maxApprover);
                $lineData = array_merge($lineData, $approvalData);
            }
            // ===========rani 23-09-2026  end
            
            fputcsv($output, $lineData);
        }
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>