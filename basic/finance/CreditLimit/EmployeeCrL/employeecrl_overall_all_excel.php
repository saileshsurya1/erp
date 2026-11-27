<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_excel.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Sub Sl.No", "Request No", "From Service Period", "To Service Period", "Credit Limit", "Created By", "Created On", "Status", "Status Details", "Stage Remark", "Message"];
fputcsv($file, $column_headers);

$query = $_POST['query'];

$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);

$i = 1;
if ($total_results > 0) {
    while ($fetch = mysqli_fetch_object($result)) {
        $row_data = array();
        $created_by_name = $fetch->created_by_name;
        $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
        $req_no          = !empty($fetch->req_no) ? $fetch->req_no : 'Not Available';
        $from_sp = $fetch->s_period;
        $to_sp = $fetch->s_age;

        $mymsg = $fetch->mymsg;

        $table = 'prj_credit_lmt_empl_approve';
        $fieldname = 'prjm_id';
        $refid = $fetch->id;
        $getfield = "remark";
        $statuscol = 'status';
        /* function to get status */
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $url = "finance/CreditLimit/EmployeeCrL/employeecrlist_overall.php";
        $menuid = getMenuById($con, $url);
        $stage_no = $fetch->stage_no;
        $stat = $fetch->apv_status;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $request_amount = $fetch->crdt_amt_spcl;
        $getfield_id = 'approve_by';
        $tblid = 'id';
        $stage_nm = "stage_no";

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
        $j = 1;
        $row_data[] = $i;
        $row_data[] = $j;
        $row_data[] = $req_no;
        $row_data[] = $from_sp;
        $row_data[] = $to_sp;
        $row_data[] = $request_amount;
        $row_data[] = $created_by_name;
        $row_data[] = $created_on;
        $row_data[] = $status;
        $row_data[] = $data;
        $row_data[] = $stageremark;
        $row_data[] = $mymsg;
        fputcsv($file, $row_data);
        $get_details_query = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_empl_details` WHERE `parent_id` = '$refid'");
        if (mysqli_num_rows($get_details_query) > 0) {
            while ($detail = mysqli_fetch_object($get_details_query)) {
                $row_data = array();
                $row_data[] = '';
                $row_data[] = ++$j;
                $row_data[] = $req_no;
                $row_data[] = $detail->service_period;
                $row_data[] = $detail->salary_percentage;
                $row_data[] = $detail->amt;
                $row_data[] = $created_by_name;
                $row_data[] = $created_on;
                $row_data[] = $status;
                $row_data[] = $data;
                $row_data[] = $stageremark;
                $row_data[] = $mymsg;
                fputcsv($file, $row_data);
            }
        }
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
