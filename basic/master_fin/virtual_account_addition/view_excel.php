<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Virtual_Account_Addition.csv';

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
$column_headers1 = [
    "Request No",
    "SubType",
    "Beneficiary Name",
    "Account Type",
    "Account Name",
    "Account Number",
    "Bank Name",
    "Branch Name",
    "IFSC Code",
    "CIF Number",
    "Virtual Account Number",
    "Bulk Import",
    "Created By",
    "Created On",
    "Status"
];
fputcsv($file, $column_headers1);

// ====================================================
// For request details Main Header Of View Page
// ====================================================
if ($row > 0) {
    $row_data = array();
    // ====================================================
    // Status
    // ====================================================
    $table     = 'fin_beneficiary_virtual_accunt_apvl';
    $fieldname = 'benficary_acunt_id';
    $refid     = $row->id;
    $getfield  = "remarks";
    $statuscol = 'act_status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    if ($row->acc_typ == '1') {

        $sql_bank = mysqli_query($con, "SELECT cifno, bnkname, branch, ifsc FROM fin_bank WHERE id = '$row->bnkname'");
    } elseif ($row->acc_typ == '2') {

        $sql_bank = mysqli_query($con, "SELECT NULL AS cifno, bnkname, bnkbranchnm AS branch, ifsc FROM fin_work_capital WHERE id = '$row->bnkname'");
    }

    $bank_row = mysqli_fetch_object($sql_bank);

    if ($row->acc_typ == '1') {
        $account_type = "Bank Account";
    } elseif ($row->acc_typ == '2') {
        $account_type = "Working Capital";
    } else {
        $account_type = "Not Available";
    }

    // ====================================================
    // Assign Data
    // ====================================================
    $row_data[] = !empty($row->req_no) ? $row->req_no : 'Not Available';
    $row_data[] = !empty($row->subtype_name) ? $row->subtype_name : 'Not Available';
    $row_data[] = !empty($row->beneficiary_nm) ? $row->beneficiary_nm : 'Not Available';
    $row_data[] = $account_type;
    $row_data[] = !empty($row->account_name) ? $row->account_name : 'Not Available';
    $row_data[] = !empty($row->acc_num) ? $row->acc_num : 'Not Available';
    $row_data[] = !empty($bank_row->bnkname) ? $bank_row->bnkname : 'Not Available';
    $row_data[] = !empty($bank_row->branch) ? $bank_row->branch : 'Not Available';
    $row_data[] = !empty($bank_row->ifsc) ? $bank_row->ifsc : 'Not Available';
    $row_data[] = !empty($bank_row->cifno) ? $bank_row->cifno : 'Not Available';
    $row_data[] = !empty($row->account_no) ? $row->account_no : 'Not Available';
    $row_data[] = ($row->import_type == '1') ? "Yes" : "No";
    $row_data[] = !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by, 1) : 'Not Available';
    $row_data[] = !empty($row->creation_on) ? date(getdateformat($con) . ' H:i:s', strtotime($row->creation_on)) : 'Not Available';
    $row_data[] = !empty($status) ? $status : 'Not Available';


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
        $row_data[] = $row->remarks;
        $row_data[] = getAllemployeedetails($con, $row->aprvl_id, 1);
        $row_data[] = $row->msg;
        $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($row->updated_on));
        $row_data[] = $row->ip_address;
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
