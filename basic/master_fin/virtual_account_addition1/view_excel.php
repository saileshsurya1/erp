<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
include('functions.php');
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
$column_headers1 = ["Request No", "SubType", "Beneficiary Name", "Phone Number", "PAN / TAN", "GSTIN", "Email", "Bank Name", "Account Number", "Finance Account Number", "Branch Name", "IFSC Code", "Prefix", "Virtual Account Number", "Bulk Import", "Created By", "Created On", "Status"];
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

    // ==============================================================
    // ============= PHONE , GSTIN , EMAIL , PAN  ===================
    // ==============================================================
    $details = getBeneficiaryPanEmailPhoneGst($con, $row->lnkwith, $row->beneficiary_id);

    // ====================================================
    // Assign Data To Array 
    // ====================================================
    $row_data[] = $row->req_no;
    $row_data[] = !empty($row->subtype_name) ? htmlspecialchars($row->subtype_name) : 'Not Available';
    $row_data[] = !empty($row->beneficiary_nm) ? htmlspecialchars($row->beneficiary_nm) : 'Not Available';
    $row_data[] = !empty($details['phone_no']) ? htmlspecialchars($details['phone_no']) : 'Not Available';
    $row_data[] = !empty($details['pan_tan']) ? htmlspecialchars($details['pan_tan']) : 'Not Available';
    $row_data[] = !empty($details['gstin']) ? htmlspecialchars($details['gstin']) : 'Not Available';
    $row_data[] = !empty($details['email']) ? htmlspecialchars($details['email']) : 'Not Available';
    $row_data[] = !empty($row->bank_name) ? htmlspecialchars($row->bank_name) : 'Not Available';
    $row_data[] = !empty($row->finbnk_accunt) ? htmlspecialchars($row->finbnk_accunt) : 'Not Available';
    $row_data[] = !empty($row->finbnkacunt_num) ? htmlspecialchars($row->finbnkacunt_num) : 'Not Available';
    $row_data[] = !empty($row->finbnk_brnch) ? htmlspecialchars($row->finbnk_brnch) : 'Not Available';
    $row_data[] = !empty($row->finbnk_ifsc) ? htmlspecialchars($row->finbnk_ifsc) : 'Not Available';
    $row_data[] = !empty($row->prefix) ? htmlspecialchars($row->prefix) : 'Not Available';
    $row_data[] = !empty($row->account_no) ? htmlspecialchars($row->account_no) : 'Not Available';
    $row_data[] = ($fetch->import_type == 1) ? "Yes" : "No";
    $row_data[] = !empty($row->created_by) ? htmlspecialchars(getAllemployeedetails($con, $row->created_by, 1)) : 'Not Available';
    $row_data[] = !empty($row->creation_on) ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($row->creation_on))) : 'Not Available';
    $row_data[] = $status;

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
