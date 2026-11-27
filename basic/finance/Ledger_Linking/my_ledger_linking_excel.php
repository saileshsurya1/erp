<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'ledger_linking_excel.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Request No", "Company Name", "PAN / TAN", "PAN / TAN No", "GST Treatment", "GST No", "Place of Business", "Contact Person", "Contact Number", "Designation", "Owner", "Contact Number", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
fputcsv($file, $column_headers);

$query = $_POST['query'];

$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);

$i = 1;
if ($total_results > 0) {
    while ($fetch = mysqli_fetch_object($result)) {
        $row_data = array();
        $req_no          = $fetch->req_no;
        $comp_name       = $fetch->comp_name;
        $pan_tan         = ($fetch->pan_tan == 0) ? "PAN" : "TAN";
        $pan_tan_no      = $fetch->pan_tan_no;
        $gst_treat       = $fetch->gst_treat;
        $gst_no          = !empty($fetch->gst_no) ? $fetch->gst_no : 'N/A';
        $biz_place       = $fetch->biz_place;
        $cont_person     = $fetch->cont_person;
        $conn_no         = $fetch->conn_no;
        $desig           = $fetch->desig;
        $owner_type      = $fetch->owner_type;
        $cont_no         = $fetch->cont_no;
        $created_by_name = getAllemployeedetails($con, $fetch->created_by);
        $created_on      = date("d-m-Y H:i:s", strtotime($fetch->created_on));

        $table     = 'fin_ledger_linking_history';
        $fieldname = 'parent_id';
        $refid     = $fetch->id;
        $getfield  = "sts_remark";
        $statuscol = 'status';
        /* function to get status */
        $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $menuurl        = "finance/Ledger_Linking/ledger_linking_approval.php";
        $menuid         = getMenuById($con, $menuurl);
        $stage_no       = $fetch->stage;
        $stat           = $fetch->status;
        $empid          = $fetch->created_by;
        $deptid         = getdeptid($con, $empid);
        $request_amount = '';
        $getfield_id    = 'approve_by';
        $tblid          = 'id';
        $stage_nm       = "stage";

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        $row_data[] = $i;
        $row_data[] = $req_no;
        $row_data[] = $comp_name;
        $row_data[] = $pan_tan;
        $row_data[] = $pan_tan_no;
        $row_data[] = $gst_treat;
        $row_data[] = $gst_no;
        $row_data[] = $biz_place;
        $row_data[] = $cont_person;
        $row_data[] = $conn_no;
        $row_data[] = $desig;
        $row_data[] = $owner_type;
        $row_data[] = $cont_no;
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
