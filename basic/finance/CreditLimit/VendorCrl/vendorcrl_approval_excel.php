<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include_once('function.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_excel.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Vendor Name", "From Date", "To Date (Expiry Date)", "Amount", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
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
            $vendor_name = renderVendorOptions($con, $fetch->vndr_id, '', 'text');
            $from_date = date("d-m-Y", strtotime($fetch->fromdt));
            $to_date = date("d-m-Y", strtotime($fetch->todt_Expdt));
            $created_on = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
            $created_by_name = $fetch->created_by_name;
            $req_no = $fetch->req_no;

            $table = 'prj_credit_lmt_vndr_approve';
            $fieldname = 'prjm_id';
            $refid = $fetch->id;
            $getfield = "sts_remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
            $menuid = getMenuById($con, $menuurl);
            $stage_no = $fetch->stage;
            $stat = $fetch->status;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = $fetch->vendor_amount;
            $getfield_id = 'approve_by';
            $tblid = 'id';
            $stage_nm = "stage";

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
                $row_data[] = $vendor_name;
                $row_data[] = $from_date;
                $row_data[] = $to_date;
                $row_data[] = $request_amount;
                $row_data[] = $created_by_name;
                $row_data[] = $created_on;
                $row_data[] = $status;
                $row_data[] = $data;
                $row_data[] = $stageremark;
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
            $req_no = $fetch->req_no;
            $vendor_name = $fetch->vendor_name;
            $from_date = date("d-m-Y", strtotime($fetch->fromdt));
            $to_date = date("d-m-Y", strtotime($fetch->todt_Expdt));
            $created_on = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
            $created_by_name = $fetch->created_by_name;

            $table = 'prj_credit_lmt_vndr_approve';
            $fieldname = 'prjm_id';
            $refid = $fetch->id;
            $getfield = "sts_remark";
            $statuscol = 'status';
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
            $menuid = getMenuById($con, $menuurl);
            $stage_no = $fetch->stage;
            $stat = $fetch->status;
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = $fetch->vendor_amount;
            $getfield_id = 'approve_by';
            $tblid = 'id';
            $stage_nm = "stage";

            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            $row_data[] = $i;
            $row_data[] = $req_no;
            $row_data[] = $vendor_name;
            $row_data[] = $from_date;
            $row_data[] = $to_date;
            $row_data[] = $request_amount;
            $row_data[] = $created_by_name;
            $row_data[] = $created_on;
            $row_data[] = $status;
            $row_data[] = $data;
            $row_data[] = $stageremark;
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
