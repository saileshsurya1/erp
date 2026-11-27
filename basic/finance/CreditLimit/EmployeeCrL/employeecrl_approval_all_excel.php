<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_excel.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Employee Name", "From Date", "To Date", "Credit Limit", "Created By", "Created On", "Status", "Status Details", "Stage Remark", "Message"];
fputcsv($file, $column_headers);

$query = $_POST['query'];
$tab = $_POST['tab'];
$pending_count = $_POST['pending_count'];

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

if ($tab == 'pending' || $tab == '') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $row_data = array();
            $emp_name = $fetch->emp_name_spcl_name;
            $from_date = date(getdateformat($con), strtotime($fetch->from_date));
            $to_date = date(getdateformat($con), strtotime($fetch->to_date));
            $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
            $created_by_name = $fetch->created_by_name;
            $req_no = $fetch->req_no;

            $table = 'prj_credit_lmt_empl_approve';
            $fieldname = 'prjm_id';
            $refid = $fetch->id;
            $getfield = "remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
            $menuid = getMenuById($con, $url);
            $stage_no = $fetch->stage_no;
            $stat = $fetch->apv_status;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = $fetch->crdt_amt_spcl;
            $getfield_id = 'approve_by';
            $tblid = 'id';
            $stage_nm = "stage_no";

            $approverarray = [];
            $approver = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, '');
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            if (in_array($sessionid, $approverarray)) {
                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
                } else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                }
                $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                $row_data[] = $i;
                $row_data[] = $req_no;
                $row_data[] = $emp_name;
                $row_data[] = $from_date;
                $row_data[] = $to_date;
                $row_data[] = $request_amount;
                $row_data[] = $created_by_name;
                $row_data[] = $created_on;
                $row_data[] = $status;
                $row_data[] = $data;
                $row_data[] = $stageremark;
                $row_data[] = $fetch->mymsg;
                fputcsv($file, $row_data);
                $i++;
            }
        }
        if ($pending_count == 0) {
            $Error_message = ["NO RECORDS FOUND."];
            fputcsv($file, $Error_message);
        }
    }
} else {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $row_data = array();
            $emp_name = $fetch->emp_name_spcl_name;
            $from_date = date(getdateformat($con), strtotime($fetch->from_date));
            $to_date = date(getdateformat($con), strtotime($fetch->to_date));
            $created_by_name = $fetch->created_by_name;
            $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
            $req_no = $fetch->req_no;

            $table = 'prj_credit_lmt_empl_approve';
            $fieldname = 'prjm_id';
            $refid = $fetch->id;
            $getfield = "remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $url = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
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

            $row_data[] = $i;
            $row_data[] = $req_no;
            $row_data[] = $emp_name;
            $row_data[] = $from_date;
            $row_data[] = $to_date;
            $row_data[] = $request_amount;
            $row_data[] = $created_by_name;
            $row_data[] = $created_on;
            $row_data[] = $status;
            $row_data[] = $data;
            $row_data[] = $stageremark;
            $row_data[] = $fetch->mymsg;
            fputcsv($file, $row_data);
            $i++;
        }
    } else {
        $Error_message = ["NO RECORDS FOUND."];
        fputcsv($file, $Error_message);
    }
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
