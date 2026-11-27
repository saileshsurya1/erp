<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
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

// function getBankData($con, $fetch)
// {
//     $accNo    = safe($fetch->acc_no);

//     $txnDate  = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->txn_date)));
//     $pstdDate = date(getdateformat($con) . ' H:i:s', strtotime(safe($fetch->pstdDate)));
//     $txnDesc  = safe($fetch->txn_desc);

//     $txnId    = safe($fetch->txn_id);
//     $chequeNo = safe($fetch->cheque_no);
//     $txnType  = safe($fetch->txn_type_nm);

//     $creditAmt  = safe($fetch->credit_amt);
//     $debitAmt   = safe($fetch->debit_amt);
//     $txnBalance = safe($fetch->txn_bal);

//     return [
//         'acc_no'    => $accNo,
//         'txnDate'    => $txnDate,
//         'pstdDate'   => $pstdDate,
//         'txnDesc'    => $txnDesc,
//         'txnId'      => $txnId,
//         'chequeNo'   => $chequeNo,
//         'txnType'    => $txnType,
//         'creditAmt'  => $creditAmt,
//         'debitAmt'   => $debitAmt,
//         'txnBalance' => $txnBalance
//     ];
// }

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
