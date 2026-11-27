<?php
ob_start();

$filename = "Bank_all_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

//=================== Check database connection
if (!$con) {
    die("Database connection failed");
}

// Badge helper for the three possible statuses coming from fin_bank_statement_matching_report
function statusBadge($status)
{
    if ($status === 'OK') {
        return 'OK';
    } elseif ($status === 'WRONG') {
        return 'WRONG';
    }
    return 'NA';
}
$output   = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    //==================================================================
    $lineData = ["SL.NO", "BU Id", "BU Transaction Date", "BU Account No", "BU Amount Type", "BU Amount", "BU Reference", "BU Description", "Validation Id", "Validation Transaction Date", "Validation Account No", "Validation Amount Type", "Validation Amount", "Validation Reference", "Validation Description", "Transaction Date Match", "Account No Match", "Amount Type Match", "Amount Match", "Reference Match"];

    fputcsv($output, $lineData);
    //===================================================================
    $i = 1;

    while ($fetch = mysqli_fetch_object($result)) {

        //================= BU FINANCE UPLOAD =================
        $bu_id      = !empty($fetch->bu_id) ? $fetch->bu_id : 'NA';
        $bu_date      = !empty($fetch->bu_date) ? date('d-m-Y', strtotime($fetch->bu_date)) : 'NA';
        $bu_account   = "'".$fetch->bu_account."'" ?: 'NA';
        $bu_type      = $fetch->bu_type ?: 'NA';
        $bu_amount    = ($fetch->bu_amount !== null && $fetch->bu_amount !== '') ? number_format($fetch->bu_amount, 2) : 'NA';
        $bu_reference = $fetch->bu_reference ?: 'NA';
        $bu_dscrptn = $fetch->bu_dscrptn ?: 'NA';

        //================= VALIDATION UPLOAD =================
        $validation_id   = $fetch->validation_id ?: 'NA';
        $validation_date      = !empty($fetch->validation_date) ? date('d-m-Y', strtotime($fetch->validation_date)) : 'NA';
        $validation_account   = "'".$fetch->validation_account."'" ?: 'NA';
        $validation_type      = $fetch->validation_type ?: 'NA';
        $validation_amount    = ($fetch->validation_amount !== null && $fetch->validation_amount !== '') ? number_format($fetch->validation_amount, 2) : 'NA';
        $validation_reference = $fetch->validation_reference ?: 'NA';
        $validation_description = $fetch->validation_description ?: 'NA';

        //================ MATCH RESULT =================
        $date_status_display      = statusBadge($fetch->date_status);
        $account_status_display   = statusBadge($fetch->account_status);
        $type_status_display      = statusBadge($fetch->type_status);
        $amount_status_display    = statusBadge($fetch->amount_status);
        $reference_status_display = statusBadge($fetch->reference_status);

        $validation_reference_formatted = $validation_reference;
        $bu_reference_formatted         = $bu_reference;
        $validation_description_formatted = $validation_description;
        $bu_dscrptn_formatted         = $bu_dscrptn;

        $slno = $i++;
        $lineData = [$slno, $bu_id, $bu_date, $bu_account, $bu_type, $bu_amount, $bu_reference_formatted, $bu_dscrptn_formatted, $validation_id, $validation_date, $validation_account, $validation_type, $validation_amount, $validation_reference_formatted, $validation_description_formatted, $date_status_display, $account_status_display, $type_status_display, $amount_status_display, $reference_status_display];
        fputcsv($output, $lineData);

        // fputcsv($output, []);
        // fputcsv($output, []);
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
