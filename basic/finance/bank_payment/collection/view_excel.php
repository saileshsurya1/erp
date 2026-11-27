<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include('functions.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Collection_Statement.csv';

// ====================================================
// Fetching Data From Query
// ====================================================
$query             = $_POST['query'];
$history_query     = $_POST['history_query'];
$statement         = mysqli_query($con, $query);
$history           = mysqli_query($con, $history_query);
$row               = mysqli_fetch_object($statement);

// ====================================================
// Fetching Data From Query
// ====================================================
$file              = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Request No", "SubType ", "Erp Beneficiary Name", "Beneficiary Account Number", "Amount", "Deposit / Withdrawal", "Created By", "Created On", "Status", "Statement Beneficiary Name", "Statement Account Number"];
fputcsv($file, $column_headers1);

// ====================================================
// For request details Main Header Of View Page
// ====================================================
if ($row > 0) {
    $row_data = array();

    // ====================================================
    // Status
    // ====================================================
    $table     = 'fin_coll_stmt_map_hstry';
    $fieldname = 'parent_id';
    $refid     = $row->id;
    $getfield  = "sts_remark";
    $statuscol = 'hstry_status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    // ====================================================
    // Assign Data To Array 
    // ====================================================
    $row_data[] = safe($row->req_no);
    $row_data[] = safe($row->sub_type);
    $row_data[] = safe($row->beneficiary_nm);
    $row_data[] = safe($row->account_no);
    $row_data[] = safe($row->amount);
    $row_data[] = safe($row->trans_type);
    $row_data[] = !empty($row->created_by) ? htmlspecialchars(getAllemployeedetails($con, $row->created_by, 1)) : 'Not Available';
    $row_data[] = safe(date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)));
    $row_data[] = safe($status);
    $row_data[] = safe($row->stmt_benenm);
    $row_data[] = safe($row->stmt_accunt_num);

    // ====================================================
    // Put All Data to the CSV File
    // ====================================================
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}

// ====================================================
// For request details Main Header Of View Page
// ====================================================
fputcsv($file, [""]);
fputcsv($file, ["Approval Trail:"]);
fputcsv($file, ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"]);
if (mysqli_num_rows($history) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = safe($row->sts_remark);
        $row_data[] = getAllemployeedetails($con, $row->approve_by,1);
        $row_data[] = safe($row->msg);
        $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime(safe($row->approve_date)));
        $row_data[] = safe($row->appv_ip);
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
