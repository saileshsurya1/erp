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
    $histrytable            = "single_statement_details_history";
    $history_action_by      = "act_prsn";
    $history_refclmn_name   = "single_statement_id";
    $history_stage          = "stage_no";
    $history_approve_status = "appr_status";

    //==============rani end  22-09-2026


    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }

    if ($pg_type == 'pending' || $pg_type == 'recheck' || $pg_type == 'hold') {
        $lineData = ["SL.NO", "Organisation", "Project", "Sub Project", "Import Status", "Bank Account Name", "Uploaded File", "Created by","Created on","Status", "Stage"];

    }elseif (in_array($pg_type, ['auto_matching'])) {
        $lineData = ["SL.NO","Id","Matched Id","PR Number","Payment Mode", "Type","Unique ID", "Reference Number", "Amount Type", "Amount", "Organisation", "Project", "Sub Project", "Bank Account Name", "Transaction Date", "From Account Number", "To Account Number", "Created by", "Created on", "Status", "Stage"];
    }
    elseif (in_array($pg_type, ['manual_matching'])) {
        $lineData = ["SL.NO","Id","Matched Id","PR Number","Payment Mode","Unique ID", "Reference Number", "Amount Type", "Amount", "Organisation", "Project", "Sub Project", "Bank Account Name", "Transaction Date", "From Account Number", "To Account Number",  "Created by", "Created on", "Status", "Stage"];
    } else {
        $lineData = ["SL.NO","Unique ID", "Reference Number", "Amount Type","Amount", "Import Status", "Organisation", "Project", "Sub Project", "Bank Account Name", "Transaction Date", "From Account Number", "To Account Number", "Created by","Created on","Status", "Stage"];
    }

    // rani start 22-09-2026 delay function
    $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
    if (in_array($pg_type, $all_menu)) {
        $maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
        $approvalHeading=getApprovalCsvHeaders($maxApprover);
        $lineData = array_merge($lineData,$approvalHeading);
    }
    // rani end 22-09-2026 delay function

    fputcsv($output, $lineData);
    //=====================================================================

    $i = 1;
    $url = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $bank_id            = $fetch->bank_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $utr_number         = $fetch->utr_number  ?: 'NA';
        $account_number     = $fetch->account_number  ?: 'NA';
        $to_account_number  = $fetch->to_account_number  ?: 'NA';
        $amount_type        = $fetch->amount_type  ?: 'NA';
        $amount             = $fetch->amount  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $description        = $fetch->description  ?: 'NA';
        $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
        $upload_file        = $fetch->upload_file ?: 'NA';    
        $fbi_id             = $fetch->fbi_id  ?: 'na';
        $details_id         = $fetch->details_id  ?:'na';
        $pr_num             = $fetch->pr_num  ?: 'na';
        $payment_mode       = $fetch->payment_mode  ?: 'na'; 
        $single_bank_unique_id = $fetch->single_bank_unique_id  ?: 'Not Found';
        $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';
  
        $createdby = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');
        $created_on = !empty($fetch->created_on) && strtotime($fetch->created_on)?  date('d-m-Y H:i:s', strtotime($fetch->created_on)): '00-00-0000 00:00:00';
        $transaction_date = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date) ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->bank_statement_app_status;
        $stage_no        = $fetch->bank_statemen_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "single_statement_details_history";
        $fieldname       = "single_statement_id";
        $refid           = $fetch->bank_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;
        $maintable       = 'single_statement_main_details';
        $maintbl_status  = 'bank_statement_app_status';
        $maintbl_stage   = 'bank_statemen_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_statemen_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
            ?payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'single_statement_details_history', 'single_statement_id', $fetch->bank_id, $stat, 'act_prsn','appr_status');
        }

        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $organisation, $pname,$spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);
            }
        }else if($pg_type == 'recheck' || $pg_type == 'hold'){
            $slno = $i++;
            $lineData = [$slno, $organisation, $pname,$spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
            fputcsv($output, $lineData);
        }else if (in_array($pg_type, ['auto_matching'])) {
            $slno = $i++;
            $lineData = [$slno, $details_id, $fbi_id, $pr_num, $payment_mode,$type, $single_bank_unique_id, $utr_number, $amount_type, $amount, $organisation, $pname, $spname,$bank_account_name, $transaction_date, $account_number,$to_account_number,$createdby, $created_on, $status, $data];
            fputcsv($output, $lineData);
        }
        else if (in_array($pg_type, ['manual_matching'])) {
            $slno = $i++;
            $lineData = [$slno, $details_id, $fbi_id, $pr_num, $payment_mode,$single_bank_unique_id, $utr_number, $amount_type, $amount, $organisation, $pname, $spname,$bank_account_name, $transaction_date, $account_number,$to_account_number,$createdby, $created_on, $status, $data];
            fputcsv($output, $lineData);
        }else {
            $slno = $i++;
            $lineData = [$slno, $single_bank_unique_id,  $utr_number, $amount_type, $amount, $bulk_import, $organisation, $pname,$spname, $bank_account_name, $transaction_date, $account_number, $to_account_number, $createdby, $created_on, $status, $data];
            
            // rani 23-09-2026 start 
            if (in_array($pg_type, $all_menu)) {
                $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
                $approvalData = getApprovalCsvData($approver_array, $maxApprover);
                $lineData = array_merge($lineData, $approvalData);
            }
            // rani 23-09-2026 end
            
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