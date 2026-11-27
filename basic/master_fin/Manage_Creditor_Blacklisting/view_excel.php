<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Ledger_Linking_Report.csv';
$query             = $_POST['query'];
$history_query     = $_POST['history_query'];
$statement         = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);
$history_link      = mysqli_query($con, $_POST['history_link']);
$row               = mysqli_fetch_object($statement);
$pan_tnatype       = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
$pan_tan           = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');
$dateFormat        = getdateformat($con);
$file              = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Request No", "Type", "Company Name", "Contact Person", "Work Phone", "Email", "Designation", "GST Treatment", "GSTIN / UIN", $pan_tnatype, "Request By", "Created On", "Status"];
fputcsv($file, $column_headers1);
//For request details
if ($row > 0) {
    $row_data = array();
    $table     = 'fin_creditor_blacklisting_history';
    $fieldname = 'parent_id';
    $refid     = $row->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $row_data[] = $row->req_no;
    $row_data[] = htmlspecialchars($row->subtype_name ?? 'Not Available');
    $row_data[] = htmlspecialchars(!empty($row->company_name)
        ? $row->company_name . ($row->gstin_number || $pan_tan ? " (" : "")
        . (!empty($row->gstin_number) ? "GSTIN/UIN : {$row->gstin_number} , " : "")
        . (!empty($pan_tan) ? "{$pan_tnatype} : {$pan_tan}" : "") . ($row->gstin_number || $pan_tan ? ")" : "")
        : 'Not Available');
    $row_data[] = htmlspecialchars($row->contact_person ?? 'Not Available');
    $row_data[] = !empty($row->contact_number) ? htmlspecialchars($row->contact_number) : 'Not Available';
    $row_data[] = !empty($row->email) ? htmlspecialchars($row->email) : 'Not Available';
    $row_data[] = !empty($row->designation) ? htmlspecialchars($row->designation) : 'Not Available';
    $row_data[] = !empty($row->gst_treatment) ? htmlspecialchars($row->gst_treatment) : 'Not Available';
    $row_data[] = !empty($row->gstin_number) ? htmlspecialchars($row->gstin_number) : 'Not Available';
    $row_data[] = htmlspecialchars($pan_tan);
    $row_data[] = strip_tags(getAllemployeedetails($con, $row->created_by));
    $row_data[] = formatDateTime($row->created_on, $dateFormat . ' H:i:s');
    $row_data[] = $status;
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
// For address details
fputcsv($file, [""]);
fputcsv($file, ["Address Details :"]);
$column_headers2 = ["Attention", "Country", "Address", "City", "State", "Zip Code", "Phone Number"];
fputcsv($file, $column_headers2);
if ($row > 0) {
    $row_data1 = array();
    $row_data1[] = htmlspecialchars($row->attention ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->country ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->address ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->city ?? 'Not Available');
    $row_data1[] = fetchState($con, $row->state);
    $row_data1[] = !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available';
    $row_data1[] = !empty($row->phone_number) ? htmlspecialchars($row->phone_number) : 'Not Available';
    fputcsv($file, $row_data1);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
// For bank details
fputcsv($file, [""]);
fputcsv($file, ["Bank Details :"]);
$column_headers3 = ["Account Type", "Account No", "Bank Name", "Branch Name", "IFSC Code", "SWIFT Code"];
fputcsv($file, $column_headers3);
if ($row > 0) {
    $row_data = array();
    $row_data[] = htmlspecialchars($row->accunt_type ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->account_no ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->banknm ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->branchnam ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->domtic_ifsc ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->swift_code ?? 'Not Available');
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
// For approval trail
fputcsv($file, [""]);
fputcsv($file, ["Approval Trail:"]);
fputcsv($file, ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"]);
if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->sts_remark;
        $row_data[] = strip_tags(getAllemployeedetails($con, $row->approve_by));
        $row_data[] = $row->msg;
        $row_data[] = formatDateTime($row->approve_date, $dateFormat . ' H:i:s');
        $row_data[] = $row->appv_ip;
        fputcsv($file, $row_data);
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
fputcsv($file, [""]);
if (mysqli_num_rows($history_link) > 0) {
    fputcsv($file, ["Blocking / Unblocking / Blacklisting / Whitelisting Trail:"]);
    fputcsv($file, ["Sl.NO", "Request No.", "Type", "Action By", "Action Date", "Status"]);
    $i = 1;
    while ($row2 = mysqli_fetch_object($history_link)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row2->req_no;
        $row_data[] = ($row2->module == 'BLOCKING') ? getBlockingType($row2->blk_unblk_type) : getBlacklistingType($row2->blk_unblk_type);
        $row_data[] = getAllemployeedetails($con, $row2->created_by, 1);
        $row_data[] = formatDateTime($row2->created_on, $dateFormat . ' H:i:s');
        $row_data[] = valueToStatus($row2->apv_status);
        fputcsv($file, $row_data);
        // 🔹 Fetch history
        $history_tables = [
            "BLOCKING"      => "fin_creditor_blocking_history",
            "BLACKLISTING"  => "fin_creditor_blacklisting_history"
        ];
        $module = $history_tables[$row2->module];
        $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM $module WHERE parent_id = '$row2->id' ORDER BY id DESC";
        $result = mysqli_query($con, $query);
        if (mysqli_num_rows($result) > 0) {
            fputcsv($file, ["", "Sl.NO", "Remark", "Message", "Approved Date", "Approved By", "IP Address"]);
            $a = 1;
            while ($row1 = mysqli_fetch_object($result)) {
                $row_data = array();
                $row_data[] = ""; // for indentation
                $row_data[] = $a;
                $row_data[] = $row1->sts_remark;
                $row_data[] = $row1->msg;
                $row_data[] = formatDateTime($row1->approve_date, $dateFormat . ' H:i:s');
                $row_data[] = getAllemployeedetails($con, $row1->approve_by, 1);
                $row_data[] = $row1->appv_ip;
                fputcsv($file, $row_data);
                $a++;
            }
        }
        $i++;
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
