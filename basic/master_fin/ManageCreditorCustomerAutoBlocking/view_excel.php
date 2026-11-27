<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$filename          = 'Ledger_Linking_Report.csv';
$query             = $_POST['query'];
$history_query     = $_POST['history_query'];
$statement         = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history_query);
$history_link      = mysqli_query($con, $_POST['history_link']);
$archive_history   = mysqli_query($con, $_POST['archive_history']);
$row               = mysqli_fetch_object($statement);
$file              = fopen($filename, 'w');
fputcsv($file, ["Request Details :"]);
$column_headers1   = ["Request No", "Head", "Time Set (Days)", "Created On", "Request By", "Status"];
fputcsv($file, $column_headers1);
if ($row > 0) {
    $row_data = array();
    $table       = 'fin_creditor_customer_auto_blocking_history';
    $fieldname   = 'parent_id';
    $refid       = $row->id;
    $getfield    = "sts_remark";
    $statuscol   = 'status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $head_name = [
        1 => 'Supplier',
        2 => 'Vendor',
        3 => 'Transport',
        4 => 'Creditor',
        5 => 'Customer'
    ];
    $row_data[] = $row->req_no;
    $row_data[] = $head_name[$row->head];
    $row_data[] = htmlspecialchars($row->no_of_days);
    $row_data[] = getAllemployeedetails($con, $row->created_by, 1);
    $row_data[] = date('d-m-Y H:i:s', strtotime($row->created_on));
    $row_data[] = $status;
    fputcsv($file, $row_data);
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
fputcsv($file, [""]);
fputcsv($file, ["Approval Trail:"]);
fputcsv($file, ["Sl.NO", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"]);
if (mysqli_num_rows($history_statement) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($history_statement)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->sts_remark;
        $row_data[] = getAllemployeedetails($con, $row->approve_by, 1);
        $row_data[] = $row->msg;
        $row_data[] = date('d-m-Y H:i:s', strtotime($row->approve_date));
        $row_data[] = $row->appv_ip;;
        fputcsv($file, $row_data);
        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}
fputcsv($file, [""]);
if (mysqli_num_rows($archive_history) > 0) {
    fputcsv($file, ["Archived Trail:"]);
    fputcsv($file, ["Sl.NO", "Request No.", "Head", "Time Set (Days)", "Action By", "Action Date", "Status"]);
    $i = 1;
    while ($row = mysqli_fetch_object($archive_history)) {
        $row_data = array();
        $row_data[] = $i;
        $row_data[] = $row->req_no;
        $row_data[] = $head_name[$row->head];
        $row_data[] = $row->no_of_days;
        $row_data[] = getAllemployeedetails($con, $row->created_by, 1);
        $row_data[] = date(getdateformat($con) . ' H:i:s', strtotime($row->created_on));
        $row_data[] = "Archived";
        fputcsv($file, $row_data);
        // 🔹 Fetch history
        $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM fin_creditor_customer_auto_blocking_history  WHERE parent_id = '$row->id' ORDER BY id DESC";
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
