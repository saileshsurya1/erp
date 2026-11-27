<?php 
ob_start();

$filename = "Bank_statement_Duplicate_Statement_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Check database connection
if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}
ob_clean();
$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';


    //==========rani start 22-09-2026 delay function 
    $histrytable            = "fin_singdup_stat_details_approval";
    $history_action_by      = "act_prsn";
    $history_refclmn_name   = "sindup_stat_id";
    $history_stage          = "stage_no";
    $history_approve_status = "appr_status";

    //================rani end  22-09-2026

    $result = mysqli_query($con, $query);
    if (!$result) {
        error_log("Query failed: " . mysqli_error($con));
        die("Query failed: " . mysqli_error($con));
    }
    
    $lineData = ["SL.NO", "Request No", "Organisation","Bank Account Name","Account Number", "Upload Date", "Uploaded By"," Approval Status", "Pending With"];
    // rani 22-09-2026 
    $all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];
    if (in_array($pg_type, $all_menu)) {
        $maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
        $approvalHeading=getApprovalCsvHeaders($maxApprover);
        $lineData = array_merge($lineData,$approvalHeading);
    }

    // rani 22-09-2026 end
    fputcsv($output, $lineData);
    //===========================================

    $i = 1;
    $url = "finance/payment/single_bank_duplicate_statement/all_sinbank_duplicate_sts_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $organisation = $fetch->organisation ?: 'NA';
        $bankAccount  = $fetch->bank_account_name ?: 'NA';
        $created_on   = !empty($fetch->created_on)? date(getdateformat($con), strtotime($fetch->created_on)): 'NA';

        $status               = $fetch->dup_statement_appr_status ?? 0;
        $from_account_number  = $fetch->from_account_number ?: 'NA';
        $dup_req_no           = $fetch->dup_req_no ?: 'NA';
        $created_by            = !empty(getAllemployeedetails($con, $fetch->created_by))? strip_tags(getAllemployeedetails($con, $fetch->created_by)): "Not Available";

        //=======================================================================

        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->dup_statement_appr_status;
        $stage_no        = $fetch->dup_statement_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_singdup_stat_details_approval";
        $fieldname       = "sindup_stat_id";
        $refid           = $fetch->sindup_stat_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $stage_nm        = "stage_no";
        $statuscol       = "appr_status";
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;
        $approver_array  = array();
        $main_tableid  = 'id';

        $maintable       = 'fin_singdup_main_details';
        $maintbl_status  = 'dup_statement_appr_status';
        $maintbl_stage   = 'dup_statement_stage_no';

        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
        $approver_array[] = $employeeid;

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
       

        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->dup_statement_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
        $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $main_tableid , $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_singdup_stat_details_approval', 'sindup_stat_id', $fetch->sindup_stat_id, $stat, 'act_prsn','appr_status');
        }
                    

        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $dup_req_no, $organisation, $bankAccount, $from_account_number, $created_on, $created_by, $status, $data];
                fputcsv($output, $lineData);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $dup_req_no, $organisation, $bankAccount, $from_account_number, $created_on, $created_by, $status, $data];
            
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