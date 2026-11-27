<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'employee_credit_limit_view.csv';

$query = $_POST['query'];
$history_query = $_POST['history_query'];

$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);

$row = mysqli_fetch_object($statement);

$file = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1 = ["Type", "Request No", "Vendor Name","From Date","To Date (Expiry Date)","Request By","Created On","Status","Requested Amount","Requested Amount (as per Indian currency )"];
fputcsv($file, $column_headers1);

if ($row > 0) {
    $row_data = array();
    $table = 'prj_credit_lmt_vndr_approve';
    $fieldname = 'prjm_id';
    $refid = $row->id;
    $getfield = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $words = convertToIndianCurrency(abs($row->vendor_amount));
    $words = ucwords($words);

    $row_data[] = $row->credit_type;
    $row_data[] = $row->req_no;
    $row_data[] = renderVendorOptions($con, $row->vndr_id, '', 'text');
    $row_data[] = date('d-m-Y', strtotime($row->fromdt));
    $row_data[] = date('d-m-Y', strtotime($row->todt_Expdt));
    $row_data[] = getAllemployeedetails($con, $row->created_by);
    $row_data[] = date('d-m-Y H:i:s', strtotime($row->created_on));
    $row_data[] = $status;
    $row_data[] = $row->vendor_amount;
    $row_data[] = $words . " Only.";
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}

fputcsv($file, ["Approval Trail :"]);
$column_headers = ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"];
fputcsv($file, $column_headers);

if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->sts_remark;
        $row_data[] = getAllemployeedetails($con, $row->approve_by);
        $row_data[] = $row->dtlmsg;
        $row_data[] = date('d-m-Y H:i:s', strtotime($row->approve_date));
        $row_data[] = $row->appv_ip;;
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
