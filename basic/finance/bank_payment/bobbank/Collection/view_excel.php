<?php

require_once('../../../../config.php');
require_once __DIR__ . '/Erro_Log/error_config.php';
setErrorLog('mapping_error.log');

if (session_id() == "") {
    session_start();
}

include('../../../../approvalmatrixfunction.php');
include('functions.php');

$sessionid = $_SESSION['ERP_SESS_ID'] ?? '';
$filename = 'Collection_Statement.csv';

try {

    $query = $_POST['query'] ?? '';
    $history_query = $_POST['history_query'] ?? '';

    if (empty($query)) {
        throw new Exception("Main query is missing.");
    }

    if (empty($history_query)) {
        throw new Exception("History query is missing.");
    }

    $dateFormat = getdateformat($con);

    // ================= MAIN DATA =================
    $statement = mysqli_query($con, $query);

    if (!$statement) {
        throw new Exception("Main query failed: " . mysqli_error($con));
    }

    // ================= HISTORY DATA =================
    $history = mysqli_query($con, $history_query);

    if (!$history) {
        throw new Exception("History query failed: " . mysqli_error($con));
    }

    // ================= CREATE CSV =================
    $file = fopen($filename, 'w');

    if ($file === false) {
        throw new Exception("Unable to create CSV file.");
    }

    // ================= REQUEST DETAILS =================
    fputcsv($file, ["Request Details :"]);

    $column_headers1 = ["Request No", "SubType", "Beneficiary Name", "Account Number", "Transaction Date", "Payment Date", "Narrative", "Customer Reference No.", "Cheque No.", "Transaction Type", "Debit Amount", "Credit Amount", "Running Balance", "Message", "Created By", "Created On", "Status"];

    fputcsv($file, $column_headers1);

    if (mysqli_num_rows($statement) > 0) {

        $row = mysqli_fetch_object($statement);

        if (!$row) {
            throw new Exception("Unable to fetch request details.");
        }

        // ================= STATUS =================
        $table = 'fin_coll_stmt_map_hstry';
        $fieldname = 'parent_id';
        $refid = $row->id;
        $getfield = 'sts_remark';
        $statuscol = 'hstry_status';

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $subTypeMap = getSubTypeMap();
        $sub_type   = safe($subTypeMap[$row->sub_type]['type'] ?? '');

        // ================= REQUEST DATA =================
        $row_data = [
            safe($row->req_no),
            safe($sub_type),
            safe($row->beneficiary_name),
            safe($row->account_num),
            formatDateTime($row->txn_date, $dateFormat . ' H:i:s'),
            formatDateTime($row->pstd_date, $dateFormat . ' H:i:s'),
            safe($row->txn_desc),
            safe($row->txn_id),
            safe($row->cheque_no),
            safe($row->txn_type),
            safe($row->debit_amt),
            safe($row->credit_amt),
            safe($row->txn_balance),
            safe($row->msg),
            !empty($row->created_by) ? strip_tags(getAllemployeedetails($con, $row->created_by, 1)) : 'Not Available',
            formatDateTime($row->created_on, $dateFormat . ' H:i:s'),
            safe($status)
        ];

        fputcsv($file, $row_data);
    } else {

        fputcsv($file, ["NO RECORDS FOUND."]);
    }

    // ================= APPROVAL TRAIL =================
    fputcsv($file, [""]);
    fputcsv($file, ["Approval Trail:"]);
    fputcsv($file, ["Sl.No", "Status", "Action By", "Message", "Trail Date and Time", "IP Address"]);

    if (mysqli_num_rows($history) > 0) {

        $i = 1;

        while ($history_row = mysqli_fetch_object($history)) {

            $row_data = [
                $i,
                safe($history_row->sts_remark),
                !empty($history_row->approve_by) ? strip_tags(getAllemployeedetails($con, $history_row->approve_by, 1)) : 'Not Available',
                safe($history_row->msg),
                formatDateTime($history_row->approve_date, $dateFormat . ' H:i:s'),
                safe($history_row->appv_ip)
            ];

            fputcsv($file, $row_data);

            $i++;
        }
    } else {

        fputcsv($file, ["NO RECORDS FOUND."]);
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
} catch (Throwable $e) {

    if (isset($file) && is_resource($file)) {
        fclose($file);
    }

    if (file_exists($filename)) {
        unlink($filename);
    }

    $error = [
        "message" => $e->getMessage(),
        "file" => $e->getFile(),
        "line" => $e->getLine(),
        "code" => $e->getCode()
    ];

    error_log("Error while exporting Collection Statement CSV: " . json_encode($error));

    echo json_encode([
        "status" => "error",
        "message" => "Failed to export Collection Statement."
    ]);

    exit();
}
