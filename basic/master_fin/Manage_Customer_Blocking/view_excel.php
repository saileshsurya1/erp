<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('fetch_customers.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Customer_Blocking.csv';
$query             = $_POST['query'];
$history_query     = $_POST['history_query'];
$history_link_qry  = $_POST['history_link'];
$statement         = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);
$history_link      = mysqli_query($con, $history_link_qry);
$row               = mysqli_fetch_object($statement);
$pan_tnatype       = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
$pan_tan           = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');
$company_name      = !empty($row->company_name)
    ? $row->company_name . ($fetch->gstin || $pan_tan ? " (" : "")
    . (!empty($row->gstin) ? "GSTIN/UIN : {$row->gstin} , " : "")
    . (!empty($pan_tan) ? "{$pan_tnatype} : {$pan_tan}" : "") . ($fetch->gstin || $pan_tan ? ")" : "")
    : 'Not Available';
$file              = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Request No", "Type", "Company Name", "Contact Person", "Email", "Work Phone", "GST Treatment", "GSTIN / UIN", $pan_tnatype, "Request By", "Created On", "Status"];
fputcsv($file, $column_headers1);
if ($row > 0) {
    $row_data = array();
    $table        = 'fin_customer_blocking_history';
    $fieldname    = 'parent_id';
    $refid        = $row->id;
    $getfield     = "sts_remark";
    $statuscol    = 'status';
    /* function to get status */
    $status       = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $row_data[]   = $row->req_no;
    $row_data[]   = htmlspecialchars($row->subtype_name);
    $row_data[]   = htmlspecialchars($company_name);
    $row_data[]   = !empty($row->contact_person) ? htmlspecialchars($row->contact_person) : 'Not Available';
    $row_data[]   = !empty($row->email) ? htmlspecialchars($row->email) : 'Not Available';
    $row_data[]   = !empty($row->contact_number) ? htmlspecialchars($row->contact_number) : 'Not Available';
    $row_data[]   = !empty($row->gst_treatment) ? htmlspecialchars($row->gst_treatment) : 'Not Available';
    $row_data[]   = !empty($row->gstin_number) ? htmlspecialchars($row->gstin_number) : 'Not Available';
    $row_data[]   = htmlspecialchars($pan_tan);
    $row_data[]   = strip_tags(getAllemployeedetails($con, $row->created_by));
    $row_data[]   = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
    $row_data[]   = $status;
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
    $row_data1   = array();
    $row_data1[] = htmlspecialchars($row->attention ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->country ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->address ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->city ?? 'Not Available');
    $row_data1[] = htmlspecialchars($row->state ?? 'Not Available');
    $row_data1[] = !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available';
    $row_data1[] = !empty($row->billing_phone) ? htmlspecialchars($row->billing_phone) : 'Not Available';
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
    $row_data   = array();
    $row_data[] = htmlspecialchars($row->account_type ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->account_no ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->bank_name ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->branch_name ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->ifsc ?? 'Not Available');
    $row_data[] = htmlspecialchars($row->swift ?? 'Not Available');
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
    while ($row     = mysqli_fetch_object($history_statement)) {
        $row_data   = array();
        $row_data[] = $i;
        $row_data[] = $row->sts_remark;
        $row_data[] = strip_tags(getAllemployeedetails($con, $row->approve_by));
        $row_data[] = $row->msg;
        $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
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
    fputcsv($file, ["Blocking / Unblocking Trail:"]);
    fputcsv($file, ["Sl.NO", "Request No.", "Type", "Action By", "Action Date", "Status"]);
    $i = 1;
    while ($row = mysqli_fetch_object($history_link)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->req_no;
        $row_data[] = getBlockingType($row->blk_unblk_type);
        $row_data[] = strip_tags(getAllemployeedetails($con, $row->created_by));
        $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($row->created_on));
        $row_data[] = valueToStatus($row->apv_status);
        fputcsv($file, $row_data);
        // 🔹 Fetch history
        $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip 
                  FROM fin_customer_blocking_history 
                  WHERE parent_id = '$row->id' 
                  ORDER BY id DESC";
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
                $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($row1->approve_date));
                $row_data[] = strip_tags(getAllemployeedetails($con, $row1->approve_by));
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
