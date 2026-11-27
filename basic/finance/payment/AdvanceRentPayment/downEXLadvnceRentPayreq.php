<?php
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

//======================================================================================
# Module Name: Finance Module
# Page Name: Advance Rent Payment Excel Download
# About Page: This page exports Advance Rent Payment data to CSV (Excel)
//======================================================================================

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Advance_Rent_Payments_" . date('Ymd') . ".csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");


$query = isset($_REQUEST['query']) ? urldecode($_REQUEST['query']) : '';
$caltype = isset($_REQUEST['caltype']) ? $_REQUEST['caltype'] : '';
$pageName = isset($_REQUEST['pageNam']) ? $_REQUEST['pageNam'] : '';

if (empty($query)) {
    die("Invalid input: Query missing.");
}

function shownamefromidAlt($con, $fieldname, $table, $where, $order = '', $limit = '')
{
    $qry = "SELECT $fieldname FROM $table WHERE $where $order $limit";
    $result = $con->query($qry);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row[$fieldname];
    }
    return '';
}

$url = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
$menuid = getMenuById($con, $url);

$stme12 = mysqli_query($con, $query);
if (!$stme12) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($stme12);

if ($caltype == '99') {
    fputcsv($output, array(
        'Sl No',
        'Req. Type',
        'Req. No.',
        'Organization',
        'Creditor',
        'Rent Type',
        'Rent Purpose',
        'Req. Amount',
        'Created By',
        'Created Date',
        'Status',
        'Status Details'
    ));

    if ($total_data > 0) {
        $i = 1;
        while ($fetchp = mysqli_fetch_object($stme12)) {

            $pay_request_id  = $fetchp->pay_request_id;
            $organisation_id = $fetchp->organisation_id;
            $payreq_by_id    = $fetchp->payreq_by_id;
            $payreq_amt      = $fetchp->payreq_amt;
            $status          = $fetchp->payreq_status;
            $stageNo         = $fetchp->current_aprvl_stage;

            $group_idFrmHis = shownamefromidAlt($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$pay_request_id'", 'ORDER BY id DESC', 'LIMIT 1');
            $CreatorDptId   = getdeptid($con, $payreq_by_id);

            $showRow = true;
            if ($pageName === 'approvalPending') {
                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stat_msg_by', 'payreq_status', $payreq_by_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis);

                $approverIds = explode(',', $action_button_show);
                $showRow = in_array($sessionid, $approverIds);
            }

            if ($showRow) {
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->CreatedDtTime));

                if ($status == '0') {
                    $statusNM = 'Request Raised';
                } else {
                    $statusNM = getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stage_remark', 'payreq_status');
                }

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, $payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $pay_request_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
                } else {
                    $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, $status, 'stat_msg_by', 'payreq_status');
                }

                $parallel_remark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $pay_request_id, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);
                $statusDetails = $data . ($parallel_remark ? " / " . $parallel_remark : "");


                fputcsv($output, array($i, $fetchp->request_for, $fetchp->pr_num, $fetchp->organisation, $fetchp->companynm, $fetchp->rentType, $fetchp->rentPurpose, number_format($payreq_amt, 2, '.', ''),  $fetchp->fullname, $created_on, $statusNM, strip_tags($statusDetails)));
                $i++;
            }
        }
    }
} else if ($caltype == '999') {
    // 1. Define Headers (Covers both Main and Detail columns)
    fputcsv($output, array(
        'Sl No',
        'Req. Type',
        'Req. No.',
        'Organization',
        'Creditor',
        'Rent Type',
        'Rent Purpose',
        'Total Req. Amt',
        'Created By',
        'Created Date',
        'Status',
        'Status Details',
        'Rent Year', // End of Main Columns
        'Rent Code',
        'Rent EMI Code',
        'Rent Month',
        'Project',
        'Sub Project',
        'EMI Amount',
        'Paid Amount',
        'In-process Amount',
        'Balance',
        'Method',
        'Detail Amt'
    ));

    if ($total_data > 0) {
        $i = 1;
        mysqli_data_seek($stme12, 0);

        while ($fetchp = mysqli_fetch_object($stme12)) {
            $pay_request_id  = $fetchp->pay_request_id;
            $organisation_id = $fetchp->organisation_id;
            $payreq_by_id    = $fetchp->payreq_by_id;
            $payreq_amt      = $fetchp->payreq_amt;
            $status          = $fetchp->payreq_status;
            $stageNo         = $fetchp->current_aprvl_stage;

            // Matrix Logic check... (same as previous)
            $group_idFrmHis = shownamefromidAlt($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$pay_request_id'", 'ORDER BY id DESC', 'LIMIT 1');
            $CreatorDptId   = getdeptid($con, $payreq_by_id);
            $showRow = true;
            if ($pageName === 'approvalPending') {
                $action_button_show = checkbutton($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stat_msg_by', 'payreq_status', $payreq_by_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis);
                $approverIds = explode(',', $action_button_show);
                $showRow = in_array($sessionid, $approverIds);
            }

            if ($showRow) {
                // Prepare Main Row Data
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->CreatedDtTime));

                if ($status == '0') {
                    $statusNM = 'Request Raised';
                } else {
                    $statusNM = getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stage_remark', 'payreq_status');
                }

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, $payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $pay_request_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
                } else {
                    $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, $status, 'stat_msg_by', 'payreq_status');
                }

                $parallel_remark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $pay_request_id, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);
                $statusDetails = $data . ($parallel_remark ? " / " . $parallel_remark : "");

                // Fetch Details
                $subQuery = "SELECT y.*, a.pname, b.spname, r.month  FROM fin_payment_request_Advance_rent x  INNER JOIN fin_payment_request_Advance_rentdtls y ON (x.id = y.AdvnceRentPay)  INNER JOIN prj_project a ON (a.id = y.prjId)  INNER JOIN prj_subproject b ON (b.id = y.sprjId)  INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId)  WHERE x.payreqid = '$pay_request_id'";

                $subDtlsResult = mysqli_query($con, $subQuery);

                $isFirstLine = true; // Flag to check if we should print main data or blanks

                if (mysqli_num_rows($subDtlsResult) > 0) {
                    while ($sub = mysqli_fetch_assoc($subDtlsResult)) {
                        $monthName = DateTime::createFromFormat('!m', $sub['month'])->format('F');
                        $balance = $sub['TotalEmiAmount'] - ($sub['paidAmount'] + $sub['inpAmount']);
                        $paytypeNm = ($sub['paymentType'] == 1) ? 'Full' : 'Partial';

                        if ($isFirstLine) {
                            // 1st Row: Print everything
                            fputcsv($output, array(
                                $i,
                                $fetchp->request_for,
                                $fetchp->pr_num,
                                $fetchp->organisation,
                                $fetchp->companynm,
                                $fetchp->rentType,
                                $fetchp->rentPurpose,
                                $payreq_amt,
                                $fetchp->fullname,
                                $created_on,
                                $statusNM,
                                $statusDetails,
                                $fetchp->paymentYear, // Main Data
                                $sub['rentCode'],
                                $sub['rentEmiCode'],
                                $monthName,
                                $sub['pname'],
                                $sub['spname'],
                                $sub['TotalEmiAmount'],
                                $sub['paidAmount'],
                                $sub['inpAmount'],
                                $balance,
                                $paytypeNm,
                                $sub['reqAmount'] // Detail Data
                            ));
                            $isFirstLine = false;
                        } else {
                            // Subsequent Rows: Skip Main Columns (fill with empty strings)
                            fputcsv($output, array(
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '', // 13 Empty columns
                                $sub['rentCode'],
                                $sub['rentEmiCode'],
                                $monthName,
                                $sub['pname'],
                                $sub['spname'],
                                $sub['TotalEmiAmount'],
                                $sub['paidAmount'],
                                $sub['inpAmount'],
                                $balance,
                                $paytypeNm,
                                $sub['reqAmount']
                            ));
                        }
                    }
                } else {
                    // No details? Just the main row.
                    fputcsv($output, array($i, $fetchp->request_for, $fetchp->pr_num, $fetchp->organisation, $fetchp->companynm, $fetchp->rentType, $fetchp->rentPurpose, $payreq_amt, $fetchp->fullname, $created_on, $statusNM, $statusDetails, $fetchp->paymentYear, 'N/A', 'N/A', 'N/A', 'N/A', 'N/A', 0, 0, 0, 0, 'N/A', 0));
                }
                $i++;
            }
        }
    }
}

fclose($output);
exit();
