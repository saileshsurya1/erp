<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_excel.csv';

$file = fopen($filename, 'w');
// Santosh new modification
$column_headers = ["Sl.No.", "Request No", "From Service Period", "To Service Period", "Credit Limit", "Created By", "Created On", "Status", "Status Details"];
if ($_POST['pageName'] == 'All Employee Credit Limit') {
    $maxApprover    = getmaxapprover($con, "prj_credit_lmt_empl_approve", "approve_by", "prjm_id", "status", "stage_no");
    $column_headers = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
}
$column_headers[] = "Stage Remark";
// end
fputcsv($file, $column_headers);

$query = $_POST['query'];

$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);

$i = 1;
if ($total_results > 0) {
    // santosh new modification
    if ($_POST['pageName'] == 'All Employee Credit Limit') {
        $maxStage = getmaxStage($con, "prj_credit_lmt_empl_approve", "stage_no");
    }
    // end santosh
    while ($fetch = mysqli_fetch_object($result)) {
        $row_data        = array();
        $created_by_name = $fetch->created_by_name;
        $created_on      = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
        $req_no          = $fetch->req_no;
        $from_sp         = $fetch->s_period;
        $to_sp           = $fetch->s_age;

        $table           = 'prj_credit_lmt_empl_approve';
        $fieldname       = 'prjm_id';
        $refid           = $fetch->id;
        $getfield        = "remark";
        $statuscol       = 'status';
        /* function to get status */
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $url            = "finance/CreditLimit/EmployeeCrL/employeecrlist_overall.php";
        $menuid         = getMenuById($con, $url);
        $stage_no       = $fetch->stage_no;
        $stat           = $fetch->apv_status;
        $empid          = $fetch->created_by;
        $deptid         = getdeptid($con, $empid);
        $request_amount = $fetch->crdt_amt_spcl;
        $getfield_id    = 'approve_by';
        $tblid          = 'id';
        $stage_nm       = "stage_no";

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        // santosh new modification
        if ($_POST['pageName'] == 'All Employee Credit Limit') {
            $approver_array = getApprover_delay($con, $table, $fieldname, $statuscol, $stage_nm, $getfield_id, 'approve_date', $refid);
            $approvalData   = getApprovalCsvData($approver_array, $maxApprover);
        }
        // end

        $row_data[] = $i;
        $row_data[] = $req_no;
        $row_data[] = $from_sp;
        $row_data[] = $to_sp;
        $row_data[] = $request_amount;
        $row_data[] = $created_by_name;
        $row_data[] = $created_on;
        $row_data[] = $status;
        $row_data[] = $data;
        // santosh new modification
        if ($_POST['pageName'] == 'All Employee Credit Limit') {
            $row_data = array_merge($row_data, $approvalData);
        }
        // end
        $row_data[] = $stageremark;
        fputcsv($file, $row_data);
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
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
