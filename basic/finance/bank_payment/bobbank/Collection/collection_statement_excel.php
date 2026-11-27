<?php
// Santosh 01/08/2025
require_once('../../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in mapping_error.log.
require_once __DIR__ . '/Erro_Log/error_config.php';
setErrorLog('mapping_error.log');

include('../../../../approvalmatrixfunction.php');
include('functions.php');

if (session_id() == "") {
    session_start();
}

try {

    $session_id    = $_SESSION['ERP_SESS_ID'];
    $filename      = 'Collection_Statement.csv';

    $file = fopen($filename, 'w');
    if (!$file) {
        throw new Exception("Unable to create CSV file.");
    }

    $query         = $_POST['query'] ?? '';
    $tab           = $_POST['tab'] ?? '';
    $pending_count = $_POST['pending_count'] ?? '';
    $pageName      = $_POST['pageName'] ?? '';
    $excel_type    = $_POST['type'] ?? '';

    $statement = mysqli_query($con, $query);

    if (!$statement) {
        throw new Exception("Query Error: " . mysqli_error($con));
    }

    $total_data = mysqli_num_rows($statement);

    if (empty($excel_type)) {
        $column_headers = ["Sl No.", "Request No.", "SubType", "Beneficiary Name", "Account Number", "Organisation", "Project", "Sub-project", "Transaction Date", "Payment Date", "Narrative", "Customer Reference No.", "Cheque No.", "Transaction Type", "Debit", "Credit", "Running Balance", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
    } else {
        $column_headers = ["Sl No.", "Request No.", "SubType", "Beneficiary Name", "Account Number", "Organisation", "Project", "Sub-project", "Transaction Date", "Payment Date", "Narrative", "Customer Reference No.", "Cheque No.", "Transaction Type", "Debit", "Credit", "Running Balance", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];
    }

    fputcsv($file, $column_headers);

    $rows = [];

    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {

            if ($pageName == "Pending_Collection_Statement") {
                $row = getRowDataPending($con, $fetch, $session_id, $tab, '', true);
            } else {
                $row = getRowDataAllMy($con, $fetch, true);
            }

            if ($row) {
                $rows[] = $row;
            }
        }
    }

    if (!empty($rows)) {

        $j = 1;

        foreach ($rows as $fetch_data) {

            $row_data = [
                $j,
                $fetch_data['req_no'],
                $fetch_data['sub_type'],
                $fetch_data['beneficiary_nm'],
                $fetch_data['account_num'],
                $fetch_data['org_nm'],
                $fetch_data['prj_nm'],
                $fetch_data['subprj_nm'],
                $fetch_data['txn_date'],
                $fetch_data['pstd_date'],
                $fetch_data['txn_desc'],
                $fetch_data['txn_id'],
                $fetch_data['cheque_no'],
                $fetch_data['txn_type'],
                $fetch_data['debit_amt'],
                $fetch_data['credit_amt'],
                $fetch_data['txn_balance'],
                strip_tags($fetch_data['created_by']),
                $fetch_data['created_on'],
                $fetch_data['status'],
                $fetch_data['data'],
                $fetch_data['remark']
            ];

            fputcsv($file, $row_data);
            $j++;
        }
    } else {
        fputcsv($file, ["No Records Found"]);
    }

    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");

    readfile($filename);

    unlink($filename);
    exit();
} catch (Exception $e) {

    if (isset($file) && is_resource($file)) {
        fclose($file);
    }

    if (file_exists($filename)) {
        unlink($filename);
    }

    error_log("Collection Statement Export Error: " . $e->getMessage());

    http_response_code(500);
    echo "Error: " . $e->getMessage();
    exit();
}
