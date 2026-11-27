<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Final_Unassigned_Payments  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Final_Unassigned_Payments request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-09-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-09-2025
# Database Tables: fin_statement_preview, fin_bankaccount, fin_bank, fin_work_capital, prj_organisation, mstr_emp
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Final_Unassigned_Payments.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];
$pageName = $_POST['pageNam'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_num_rows($stme12);


$url = "finance/bankassign/confirmation_approval.php";
$menuid = getMenuById($con, $url);
$start = 0;
if ($caltype == '99') {
    fputcsv($output, array('Sl. No', 'Organisation Name', 'Bank Name', 'Branch Name', 'Account Name', 'Account Number', 'Uploaded By', 'Transaction Date', 'Payment Req. No.', 'Payee Name', 'Payment Mode', 'Transaction Type', 'Transaction Amount', 'Status', 'Status Details'));

    $statement   = mysqli_query($con, $query);
    if (!$statement) {
        fputcsv($output, array("Error in query: " . mysqli_error($con)));
        fclose($output);
        exit;
    }

    $total_data  = mysqli_num_rows($statement);
    $start       = 0;

    if ($pageName === 'Alldata' && $total_data > 0) {
        $i = $start + 1;
        mysqli_data_seek($statement, 0);

        while ($fetchp = mysqli_fetch_object($statement)) {

            // Map exactly like your PDF code
            $payentid          = $fetchp->payentid;
            $orgId             = $fetchp->orgId ?? '';
            $organisation      = $fetchp->organisation ?? '';
            $bnkname           = $fetchp->bnkname ?? '';
            $branch            = $fetchp->branch ?? '';
            $accntname         = $fetchp->accntname ?? '';
            $accntnumber       = $fetchp->accntnumber ?? '';
            $UploadedByfullname = $fetchp->fullname ?? '';
            $transac_dt        = $fetchp->transac_dt ?? '';
            $pr_num            = $fetchp->pr_num ?? '';
            $payee_name        = $fetchp->payee_name ?? '';
            $payment_mode      = $fetchp->payment_mode ?? '';
            $transac_type      = $fetchp->transac_type ?? '';
            $TransAmnt         = isset($fetchp->TransAmnt) ? $fetchp->TransAmnt : '';

            // Status / Stage (confirmation)
            $stat              = $fetchp->confirmation_status ?? '';
            $stage_no          = $fetchp->confirmation_stage ?? '';
            $CrbyId            = $fetchp->frst_apprv ?? '';
            $CreatorDptId      = !empty($CrbyId) ? getdeptid($con, $CrbyId) : '';

            // Build Status text exactly like PDF logic
            $statusNM = ($stat === '0' || $stat === 0) ? 'Request Raised' : getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, 'stage_remark', 'status');

            if ($stat === '0' || $stat === 0 || $stat === '2' || $stat === 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $CreatorDptId, $TransAmnt, $CrbyId, 'payment_assign_cnfm_htry', 'parent_id', 'stat_msg_by', 'status', 'id', $payentid, 'aprvstg', $orgId);
            } else {
                $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by', 'status');
            }

            // Plain-text fallback for CSV (no HTML styling)
            $na = '(Not Available)';
            $row = array(
                $i,
                (!empty($organisation)      ? $organisation      : $na),
                (!empty($bnkname)           ? $bnkname           : $na),
                (!empty($branch)            ? $branch            : $na),
                (!empty($accntname)         ? $accntname         : $na),
                (!empty($accntnumber)       ? $accntnumber       : $na),
                (!empty($UploadedByfullname) ? $UploadedByfullname : $na),
                (!empty($transac_dt)        ? $transac_dt        : $na),
                (!empty($pr_num)            ? $pr_num            : $na),
                (!empty($payee_name)        ? $payee_name        : $na),
                (!empty($payment_mode)      ? $payment_mode      : $na),
                (!empty($transac_type)      ? $transac_type      : $na),
                (strlen((string)$TransAmnt) ? number_format((float)$TransAmnt, 2, '.', '') : $na),
                (!empty($statusNM)          ? $statusNM          : $na),
                (!empty($data)              ? $data              : $na),
            );

            fputcsv($output, $row);
            $i++;
        }
    } else {
        // No data — match the PDF message semantics with a single CSV line
        fputcsv($output, array('No data was found. Please try your request again or check the listing.'));
    }
}
fclose($output);
