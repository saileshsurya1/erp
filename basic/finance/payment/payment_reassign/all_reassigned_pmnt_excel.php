<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'all_reassigned_pmnt_excel.csv';
$file = fopen($filename, 'w');

//==========rani start 22-09-2026 delay function 
$histrytable            = "fin_payment_reassgn_hstry_dtls";
$history_action_by      = "approve_by";
$history_refclmn_name   = "payment_id";
$history_stage          = "stage_no";
$history_approve_status = "check_status";

//================rani end  23-09-2026


$column_headers = array("Sl.No.", 'Request Number', "Employee Code", "Payment Request For", "Party Name", "Project Name", "Sub Project Name", "Organization Name", "Order No", "Request By", "Request Date", "Status", "Status Details");

//==========rani start 23-09-2026 delay function 
$maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
$approvalHeading=getApprovalCsvHeaders($maxApprover);
$lineData = array_merge($lineData,$approvalHeading);

//================rani end  23-09-2026

fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pmnt_type = $_POST['pmnt_type'];
$pageName = $_POST['pageName'];
$_SESSION['pmnt_type'] = $pmnt_type;
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "all_pmnt") {
    $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;

        $tender = '';
        $status = '';

        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->approve_status;
            $stage_no = $fetch->stage_no;

            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);
            
            if ($dt == '') {
                $dtc = "Not available";
            } else {
                $dts = date($datefomat, strtotime($dt));
            }

            $histry_dtls = "fin_payment_reassgn_hstry_dtls";
            $refcol_nm = "payment_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->request_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $tblid = "id";
            $approver_array = [];
            $dtlsapprovercol = "approve_by";
            $hstg_nm = "stage_no";

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'fin_payment_reassgn_hstry_dtls', 'payment_id', $refid, $stat, 'approve_by', 'check_status');
                $color1 = 'color:Green';
            }

            $data = array($i, $fetch->request_no, $fetch->emp_code, $fetch->request_for, $fetch->party_name, $fetch->pname, $fetch->spname, $fetch->organisation, $fetch->order_num, $fetch->fullname, $dts . " " . $dtntm[1], $status, $data);
            
            //==========rani start 23-09-2026 delay function 

            $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            $data = array_merge($lineData, $data);
            //==========rani start 23-09-2026 delay function 
            fputcsv($file, $data);
            $i++;
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
