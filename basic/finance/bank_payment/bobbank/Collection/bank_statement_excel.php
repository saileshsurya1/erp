<?php
require_once('../../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in api_stmt_error.log.
require_once __DIR__ . '/Erro_Log/error_config.php';
setErrorLog('api_stmt_error.log');

include('../../../../approvalmatrixfunction.php');
include('functions.php');
if (session_id() == "") {
    session_start();
}
$session_id    = $_SESSION['ERP_SESS_ID'];
$filename      = 'API Imported Bank Statement.csv';
$file          = fopen($filename, 'w');

$query         = $_POST['query'];
$tab           = $_POST['tab'] ?? '';

$pageName      = $_POST['pageName'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);


$column_headers = ["Sl.No.", "Account Number", "Transaction Date", "Payment Date", "Narrative", "Customer Reference No.", "Cheque No.", "Transaction Type", "Debit", "Credit", "Running Balance"];
fputcsv($file, $column_headers);

$rows = [];
$tab = $_POST['tab'];
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getBankData($con, $fetch);
        if ($row) $rows[] = $row;
    }
}
if (count($rows) > 0) {
    $j = 1;
    foreach ($rows as $fetch_data) {
        $row_data = [
            $j,
            $fetch_data['acc_no'],
            $fetch_data['txnDate'],
            $fetch_data['pstdDate'],
            $fetch_data['txnDesc'],
            $fetch_data['txnId'],
            $fetch_data['chequeNo'],
            $fetch_data['txnType'],
            $fetch_data['debitAmt'],
            $fetch_data['creditAmt'],
            $fetch_data['txnBalance']
        ];
        fputcsv($file, $row_data);
        $j++;
    }
} else {
    fputcsv($file, ["No Records Found"]);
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
