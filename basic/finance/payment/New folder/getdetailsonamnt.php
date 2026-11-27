<?php
//require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
include_once("../mpdf/mpdf.php");
session_start();
//======================================================================================
# Module Name: Finance Add payment Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for add payment request Work vandor update related works
# Creation By: Sreedhar Panigrahi
# Creation Date: 08-11-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 08-11-2023 
# Database Tables: 
//======================================================================================
$db = new Dbfunctions($con);

$empid = $_SESSION['ERP_SESS_ID'];
$action = isset($_POST['action']) ? $_POST['action'] : '';
$j_o_no = isset($_POST['j_o_no']) ? $_POST['j_o_no'] : '';
$p_no = isset($_POST['p_no']) ? $_POST['p_no'] : '';
$vnd_id = isset($_POST['vnd_id']) ? $_POST['vnd_id'] : '';
if (isset($_POST['joborder_type'])) {
    $joborder_type = $_POST['joborder_type'];
} else {
    $joborder_type = '';
}
setlocale(LC_NUMERIC, 'en_IN');

error_reporting(E_ALL);
ini_set('display_errors', 1);


function breakLineWithSpace($text)
{
    $textWithSpaces = str_replace('#', ' ', $text);
    return nl2br($textWithSpaces); // Using nl2br to preserve new lines in HTML
}
function breakLineWithSpaceByCount($text, $count)
{
    $textWithSpaces = chunk_split($text, $count, ' ');
    return nl2br(trim($textWithSpaces)); // Trim to avoid trailing spaces/newlines
}

function formatIndianCurrencySP($amount, $style)
{
    $amount = number_format($amount, 2, '.', '');

    // Split into the whole number and decimal parts
    $parts = explode('.', $amount);
    $wholeNumber = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    // Format the digits according to Indian grouping system
    $lastThreeDigits = substr($wholeNumber, -3);
    $remainingDigits = substr($wholeNumber, 0, -3);
    if ($remainingDigits != '') {
        $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
        $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
    } else {
        $formattedAmount = $lastThreeDigits;
    }
    if ($style == '1') {
        return '₹ ' . $formattedAmount . $decimalPart;
    } else {
        return 'sree';
    }
}

if ($action == 'getProject&value') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $vndrid = mysqli_real_escape_string($con, $_POST['vendornm']);
    $vndrqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `vndr_id`='$vndrid' AND status ='1' AND `credit_type`= 'Overalllimt' ");
    if (mysqli_num_rows($vndrqr) > 0) {
        $currentDate = date('Y-m-d');
        $selectedRecord = null;

        while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
            $fromDate = $fthcrlim->fromdt;
            $expiryDate = $fthcrlim->todt_Expdt;
            $created_on = $fthcrlim->created_on; // Date-time with seconds
            // Check if the record is active as of today
            if ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
                // Select the record with the latest created_on date
                if ($selectedRecord === null || strtotime($created_on) > strtotime($selectedRecord->created_on)) {
                    $selectedRecord = $fthcrlim;
                }
            }
        }

        // Assign selected record values
        if ($selectedRecord !== null) {
            $crlim = number_format($selectedRecord->vendor_amount, 2, ".", "");
            $crlimid = $selectedRecord->id;
        } else {
            $crlim = "0.00";
            $crlimid = 0;
        }
    } else {
        $crlim = "0.00";
        $crlimid = 0;
    } // Sreedhar modified above new code as per the new requirements for work update ends hear 

    $prjqr = mysqli_query($con, "SELECT y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndrid' GROUP BY y.id");
    if (mysqli_num_rows($prjqr) > 0) {
        $prjlist = "<option value=''>--- Pick A Project ---</option>";
        while ($fthprj = mysqli_fetch_object($prjqr)) {
            $prjlist .= "<option value='" . $fthprj->pid . "'>" . $fthprj->pname . "</option>";
        }
    } else {
        $prjlist = "<option value=''>No Project Found</option>";
    }

    $final_data = ['crdtlmt' => $crlim, 'crdtlmtid' => $crlimid, 'prjnames' => $prjlist];
    echo json_encode($final_data);
} else if ($action  == "totalamtreqVendorBasis") { // hear is on rev mapping
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }

    $vnd_id = $_POST['vnd_id'];

    $variablesVndFiltr = [
        'ReqApvAmountOth' => 0,
        'ReqPendingAmountOth' => 0,
        'ReqApvAmountV' => 0,
        'ReqPendingAmountV' => 0,

        'AssignAllAmountVendor' => 0,
        'AssignPendingAmountOth' => 0,
        'AssignAllAmountOth' => 0,
        'AssignPendingAmountVendor' => 0,

        'ReqApvAmountAdj' => 0,  // Adjustment Approve
        'ReqPendingAmountAdj' => 0, // Adjustment Pending

        'ReqApvAmountJrnlExp' => 0,  // Journal Expense Approve
        'ReqPendingAmountJrnlExp' => 0, // JOurnal Expense Pending

        'TotPendingPayReq' => 0, //# Total Pending  Request ( !=6, !=1)
        'TotApprovePayReq' => 0,    //# Total Approve Payment Request  (=1)

        'TotAllPayAssign' => 0,
        'TotPendingPayAssign' => 0,

        'DirectDebitPendingPay' => 0,

        'TotPending4BankImport' => 0,  //Banking import Not Done(Pending)
        'TotInprocss4Vendor' => 0,  //Total Inprocess Amount Vendor Wise


        'debitCrdit' => 0,
        'debitCreditFrmted' => 0,
    ];

    function calculateTotalAmounts($con, $vnd_id, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;
        // Array to loop over both "Vendor" and "Others" types
        $requestTypes = [
            ['type' => 'vendor', 'column' => 'vendornm', 'additional' => " $extraCondition "],
            ['type' => 'others', 'column' => 'prtclr', 'additional' => " AND y.`othrhead` = '2'"]
        ];
        foreach ($requestTypes as $request) {
            $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_{$request['type']}` y ON y.payreq_id = x.pay_request_id  WHERE x.request_for LIKE '{$request['type']}'  AND y.{$request['column']} = '$vnd_id' AND x.payreq_status !='6' {$request['additional']} ";    // This is the Dyanamic SQL query Generation for What you provide it will generate
            //echo $query;
            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                        $totalApprovedAmount += $res->payreq_amt;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->payreq_amt;
                    }
                }
            }
        }
        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }

    $totalAmounts = calculateTotalAmounts($con, $vnd_id, $extraCondition);    // Call the function to get total approved and pending amounts
    // Store the combined results in your variables
    $variablesVndFiltr['TotApprovePayReq'] = $totalAmounts['totalApprovedAmount'];
    $variablesVndFiltr['TotPendingPayReq'] = $totalAmounts['totalPendingAmount'];

    // Payment Assignment Part  = Other && Vendor
    function calculateAssignedAmounts($table, $col_name, $vnd_id, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
        // echo $sql;
        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignAllAmount' => 0.0,
            'AssignPendingAmount' => 0.0
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus == '0' || $AssignStatus == '1') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($BankTranscDate > '2024-01-01') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmount'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }
    // Calculate for 'Vendor'
    $vendorAmounts = calculateAssignedAmounts('fin_payment_entry_vendor', 'vndrnm', $vnd_id, 'Vendor', 'paid_amnt', '', $con);
    $variablesVndFiltr['AssignAllAmountVendor'] = $vendorAmounts['AssignAllAmount'];
    $variablesVndFiltr['AssignPendingAmountVendor'] = $vendorAmounts['AssignPendingAmount'];

    // Calculate for 'Others' (Work Vendor)
    $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $vnd_id, 'Others', 'paid_othr_amt', "AND x.othrhd='2'", $con);
    $variablesVndFiltr['AssignAllAmountOth'] = $otherAmounts['AssignAllAmount'];
    $variablesVndFiltr['AssignPendingAmountOth'] = $otherAmounts['AssignPendingAmount'];


    // Adjustment Entry Part = Work Vendor (Debits)
    $sqAdjustmentReq = mysqli_query($con, "SELECT SUM(a.dbt) AS sum_for_pending FROM adjustment_entry_details a  INNER JOIN adjustment_entry b ON b.id = a.adj_id  WHERE a.inv_typ = '2' AND a.dc_typ = '1' AND a.nm = '$vnd_id'  AND b.status NOT IN ('1', '6')  GROUP BY a.nm");

    if ($sqAdjustmentReq) {
        $res = mysqli_fetch_object($sqAdjustmentReq);
        $variablesVndFiltr['ReqPendingAmountAdj'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesVndFiltr['ReqPendingAmountAdj'] = '0.0'; // Default in case of error
    }

    // Journal Expense Request Part = Work Vendor
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending  FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE a.expense_reasons = '2'  AND a.expense_reasons_subgroup = '$vnd_id'  AND b.finl_aprvl IN ('0', '3','9')  GROUP BY a.expense_reasons_subgroup");

    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $variablesVndFiltr['ReqPendingAmountJrnlExp'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesVndFiltr['ReqPendingAmountJrnlExp'] = '0.0'; // Default in case of error
    }

    //Direct debti payments
    $DirectDebitJOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE  paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('4','5') AND status NOT IN ('1','6') ");  // direct debit Payments ONly JO with Leadger 
    $directDebitJO = mysqli_fetch_object($DirectDebitJOInvproc);
    $DirectDebitPInprocess = (float)($directDebitJO->reqAmount ? $directDebitJO->reqAmount : 0); // Sreedhar Direct debit JO 02-07-2025
    $variablesVndFiltr['DirectDebitPendingPay'] = $DirectDebitPInprocess;


    $variablesVndFiltr['TotPendingPayAssign'] = ($variablesVndFiltr['AssignPendingAmountOth'] + $variablesVndFiltr['AssignPendingAmountVendor']); //# Total Pending Payment Assign (=0,=1) 
    $variablesVndFiltr['TotAllPayAssign'] = ($variablesVndFiltr['AssignAllAmountOth'] + $variablesVndFiltr['AssignAllAmountVendor']); //# Total Approve Payment Assign (=2) 

    $variablesVndFiltr['TotPending4BankImport'] = ($variablesVndFiltr['TotApprovePayReq'] - ($variablesVndFiltr['TotAllPayAssign'])); //# Total Pending Banking Import Not done 
    if ($variablesVndFiltr['TotPending4BankImport'] < 0) $variablesVndFiltr['TotPending4BankImport'] = 0;    // As per Sushant if Banking Import is negetive then it will be Reassign Zero. 

    $variablesVndFiltr['TotInprocss4Vendor'] = ($variablesVndFiltr['TotPendingPayReq'] + $variablesVndFiltr['TotPendingPayAssign'] + $variablesVndFiltr['ReqPendingAmountAdj'] + $variablesVndFiltr['ReqPendingAmountJrnlExp'] + $variablesVndFiltr['TotPending4BankImport'] + $variablesVndFiltr['DirectDebitPendingPay']); //# Total Pending Banking Import Not done 



    $vendorid = mysqli_real_escape_string($con, $_POST['vnd_id']);
    $idstmt = "AND a.vendornm=$vendorid";
    $idstmt2 = "AND b.user_id=$vendorid";
    $idstmt3 = "AND a.expense_reasons_subgroup=$vendorid";
    $idstmt4 = "AND c.nm=$vendorid";
    $idstmt5 = "AND b.vndrnm=$vendorid";
    $idstmt6 = "AND b.particlr=$vendorid";
    $idstmt7 = "AND a.seltypname=$vendorid";
    $idstmt88 = " AND c.invoice_name = '$vendorid' ";
    $idstmt99 = " AND x.paymentLedgerTo_no = '$vendorid' ";


    $ledgrres = mysqli_query($con, "SELECT *
            FROM (
                (
                    SELECT 2 AS usertype,
                        1 AS type,
                        a.id,
                        a.vendornm AS userid,
                        c.vendor_name AS username,
                        c.tin_no AS gstin,
                        a.invno AS invoice_no,
                        SUM(b.totl) AS cr,
                        NULL AS dr,
                        a.userdt AS createddate
                    FROM fin_voucher a
                        RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
                        LEFT JOIN prj_vendor c ON c.id = a.vendornm
                    WHERE a.status = '1'
                        AND c.vendor_status = '1'  $idstmt
                    GROUP BY a.id
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        2 AS type,
                        b.id,
                        b.user_id AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        b.debit_note_no AS invoice_no,
                        NULL AS cr,
                        b.total_amt AS dr,
                        b.return_date AS createddate
                    FROM debit_notes b
                        RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
                        LEFT JOIN prj_vendor d ON d.id = b.user_id
                    WHERE b.user_type = 2
                        AND d.vendor_status = '1'  $idstmt2
                        AND b.status = 1
                    GROUP BY c.debitnote_id
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        3 AS type,
                        b.id,
                        a.expense_reasons_subgroup AS userid,
                        c.vendor_name AS username,
                        c.tin_no,
                        b.ref_no AS invoice_no,
                        NULL AS cr,
                        a.amount AS dr,
                        a.exp_dt AS createddate
                    FROM exp_journal_expenditure a
                        LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                        LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup
                    WHERE b.finl_aprvl = '1'
                        AND a.expense_reasons = '2'
                        AND c.vendor_status = '1'  $idstmt3
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        4 AS type,
                        a.id,
                        a.vendornm AS userid,
                        c.vendor_name AS username,
                        c.tin_no,
                        a.invno AS invoice_no,
                        NULL AS cr,
                        a.trspamnt AS dr,
                        a.userdt AS createddate
                    FROM fin_voucher a
                        RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id
                        LEFT JOIN fin_grouping_subtype d ON d.id = a.trs
                        LEFT JOIN prj_vendor c ON c.id = a.vendornm
                    WHERE a.status = '1'
                        AND c.vendor_status = '1'  $idstmt
                        AND a.is_tds = 1
                    GROUP BY a.id
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        5 AS type,
                        a.id,
                        c.nm,
                        d.vendor_name,
                        d.tin_no,
                        a.adj_no AS invoice_no,
                        NULL AS cr,
                        c.dbt AS dr,
                        a.entry_date AS createddate
                    FROM adjustment_entry a
                        LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                        LEFT JOIN prj_vendor d ON c.nm = d.id
                    WHERE a.status = 1 
                        AND c.dc_typ = 1
                        AND c.inv_typ = 2 $idstmt4
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        5 AS type,
                        a.id,
                        c.nm,
                        d.vendor_name,
                        d.tin_no,
                        a.adj_no AS invoice_no,
                        c.crdt AS cr,
                        NULL AS dr,
                        a.entry_date AS createddate
                    FROM adjustment_entry a
                        LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                        LEFT JOIN prj_vendor d ON c.nm = d.id
                    WHERE a.status = 1 
                        AND c.dc_typ = 2
                        AND c.inv_typ = 2 $idstmt4
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        6 AS type,
                        a.id,
                        b.vndrnm AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        a.pmt_no AS invoice_no,
                        c.transac_amt AS cr,
                        NULL AS dr,
                        c.transac_dt AS createddate
                    FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_vendor d ON d.id = b.vndrnm
                    WHERE a.pay_approval_stat = '2'  $idstmt5
                        AND a.trnsc_type = 'Credit'
                        AND d.vendor_status = '1'
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        6 AS type,
                        a.id,
                        b.vndrnm AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        a.pmt_no AS invoice_no,
                        NULL AS cr,
                        c.transac_amt AS dr,
                        c.transac_dt AS createddate
                    FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_vendor d ON d.id = b.vndrnm
                    WHERE a.pay_approval_stat = '2'  $idstmt5
                        AND a.trnsc_type = 'Debit'
                        AND d.vendor_status = '1'
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        6 AS type,
                        a.id,
                        b.particlr AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        a.pmt_no AS invoice_no,
                        c.transac_amt AS cr,
                        NULL AS dr,
                        c.transac_dt AS createddate
                    FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_vendor d ON d.id = b.particlr
                    WHERE a.pay_approval_stat = '2'  $idstmt6
                        AND a.trnscto = 'Others'
                        AND a.trnsc_type = 'Credit'
                        AND b.othrhd = 2
                        AND d.vendor_status = '1'
                )
                UNION ALL
                (
                    SELECT 2 AS usertype,
                        6 AS type,
                        a.id,
                        b.particlr AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        a.pmt_no AS invoice_no,
                        NULL AS cr,
                        c.transac_amt AS dr,
                        c.transac_dt AS createddate
                    FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_vendor d ON d.id = b.particlr
                    WHERE a.pay_approval_stat = '2'  $idstmt6
                        AND a.trnscto = 'Others'
                        AND a.trnsc_type = 'Debit'
                        AND b.othrhd = 2
                        AND d.vendor_status = '1'
                )

                UNION ALL (SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2'  $idstmt88 )

                UNION ALL (SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $idstmt99 )

                UNION ALL
                (
                    SELECT 2 AS usertype,
                        7 AS type,
                        a.id,
                        a.seltypname AS userid,
                        d.vendor_name AS username,
                        d.tin_no,
                        'Opening Balance' AS invoice_no,
                        CASE
                        WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt)
                        ELSE NULL
                        END AS cr,
                        CASE
                        WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt)
                        ELSE NULL
                        END AS dr,
                        opnbal_date AS createddate
                    FROM fin_opening_balance a
                        LEFT JOIN prj_vendor d ON d.id = a.seltypname
                    WHERE a.status = '1'  $idstmt7
                        AND a.opnbalfor = 2
                        AND d.vendor_status = '1'
                )
            ) results
            ORDER BY createddate ASC");



    $credcnt = mysqli_num_rows($ledgrres);
    $finreport = array();
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        $username = ucwords(strtolower(trim($ledgrrec['username'])));
        if ($username != "") $finreport[$username][$usertype][] = $ledgrrec;
    }

    $net_balance = 0;
    foreach ($finreport as $usrnm => $usrnmdtl) {

        foreach ($usrnmdtl as $usrtyp => $usrdtl) {

            $usrid = $usrdtl[0]['userid'];

            $tot_cr = 0;
            $tot_db = 0;


            foreach ($usrdtl as $usrrec) {
                //==========conditions============
                $ledg = $usrrec;
                $adjid = $ledg['id'];
                $gstin = $ledg['gstin'];

                //========for Adjustment entry========
                if ($ledg['type'] == 5) {
                    if ($ledg['dr'] != NULL) {
                        $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrtyp AND nm=$usrid");
                        }
                    } else if ($ledg['cr'] != NULL) {
                        $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrtyp AND nm=$usrid");
                        }
                    }
                }

                $dr = $ledg['dr'];
                $cr = $ledg['cr'];


                $tot_db += $dr;
                $tot_cr += $cr;

                unset($ledg);
            }

            $net_balance = $tot_cr - $tot_db;
        }
    }

    // $query = "SELECT  SUM(cr) AS total_cr,  SUM(dr) AS total_dr FROM ( 
    //         SELECT SUM(b.totl) AS cr, NULL AS dr FROM fin_voucher a  RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id WHERE a.status = 1 AND a.vendornm = '$vendorid'
    //         UNION ALL
    //         SELECT NULL AS cr, a.trspamnt AS dr FROM fin_voucher a  RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id  WHERE a.status = 1 AND a.vendornm = '$vendorid' AND a.is_tds = 1
    //         UNION ALL
    //         SELECT NULL AS cr, b.total_amt AS dr FROM debit_notes b  RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id WHERE b.user_type = 2 AND b.user_id = '$vendorid' AND b.status = 1
    //         UNION ALL
    //         SELECT NULL AS cr, a.amount AS dr FROM exp_journal_expenditure a  LEFT JOIN exp_journal_entry b ON a.journal_id = b.id WHERE b.finl_aprvl = '1' AND a.expense_reasons = 2 AND a.expense_reasons_subgroup = '$vendorid'
    //         UNION ALL
    //         SELECT NULL AS cr, b.crdt AS dr FROM adjustment_entry a  RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = 1 AND b.dc_typ = 2 AND a.id IN ( SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 2 AND dc_typ = 1 AND nm = '$vendorid' )
    //         UNION ALL
    //         SELECT b.dbt AS cr, NULL AS dr FROM adjustment_entry a  RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id WHERE a.status = 1 AND b.dc_typ = 1 AND a.id IN (SELECT adj_id FROM adjustment_entry_details  WHERE inv_typ = 2 AND dc_typ = 2 AND nm = '$vendorid' )
    //         UNION ALL
    //         SELECT  CASE WHEN a.trnsc_type = 'Credit' THEN c.transac_amt ELSE NULL END AS cr, CASE WHEN a.trnsc_type = 'Debit' THEN c.transac_amt ELSE NULL END AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND b.vndrnm = '$vendorid'
    //         UNION ALL
    //         SELECT  CASE WHEN a.trnsc_type = 'Credit' THEN c.transac_amt ELSE NULL END AS cr, CASE WHEN a.trnsc_type = 'Debit' THEN c.transac_amt ELSE NULL END AS dr FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id WHERE a.pay_approval_stat = '2' AND b.othrhd = 2 AND b.particlr = '$vendorid'
    //         UNION ALL
    //         SELECT NULL AS cr, c.amount AS dr FROM fin_rxil_bankerupdate a  INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id WHERE a.status = '1' AND c.invoice_type = '2' AND c.invoice_name = '$vendorid'
    //         UNION ALL
    //         SELECT NULL AS cr, x.reqAmount AS dr FROM fin_direct_payments x WHERE x.status = '1' AND x.paymentType_code IN ('4','5') AND x.paymentLedgerTo_no = '$vendorid'
    //         UNION ALL
    //         SELECT  CASE WHEN amt_type = 'Credit' THEN ABS(opnbalamt) ELSE NULL END AS cr, CASE WHEN amt_type = 'Debit' THEN ABS(opnbalamt) ELSE NULL END AS dr FROM fin_opening_balance WHERE status = '1' AND opnbalfor = 2 AND seltypname = '$vendorid'
    //         ) AS totals ";

    // $result = mysqli_query($con, $query);

    // if ($result && mysqli_num_rows($result) > 0) {
    //     $data = mysqli_fetch_assoc($result);
    //     $total_dr = floatval($data['total_dr']);
    //     $total_cr = floatval($data['total_cr']);
    //     $net_balance = $total_cr - $total_dr;
    // } 





    $VendBalance = ($net_balance -  $variablesVndFiltr['TotInprocss4Vendor']);
    $variablesVndFiltr['VendBalance'] = $VendBalance;

    $variablesVndFiltr['debitCrdit'] =  number_format($net_balance, 2, '.', '');

    echo json_encode($variablesVndFiltr);
} else if ($action == 'inv_amnt') {

    $extraConditionRevmap = isset($_POST['RevmapeditId']) && $_POST['RevmapeditId'] != '' ? " AND x.id !='" . mysqli_real_escape_string($con, $_POST['RevmapeditId']) . "' " : '';

    $extraCondition = isset($_POST['pageType']) && $_POST['pageType'] != '' ? " AND x.pay_request_id !='" . mysqli_real_escape_string($con, $_POST['pageType']) . "' " : '';

    $DirectPOEdit = $_POST['DirectPOEdit'] ?? '';
    $fetchExceptThisDpay = ($DirectPOEdit !== '') ? "AND id != '$DirectPOEdit'" : '';

    $sumtot = 0;
    $VndInvoiceSQl = mysqli_query($con, "SELECT a.id FROM fin_voucher a LEFT JOIN prj_joborder_req c ON c.id = a.joborder WHERE a.status = 1 AND a.projnm = '$p_no' AND a.vendornm = '$vnd_id' AND c.jon = '$j_o_no'");
    while ($rslt = mysqli_fetch_object($VndInvoiceSQl)) {
        $id = $rslt->id;
        $VendInvDtls = mysqli_query($con, "SELECT SUM(totl) as totl FROM fin_voucher_details WHERE voucher_id = $id");
        $rslt2 = mysqli_fetch_object($VendInvDtls);
        $total = $rslt2->totl;
        $sumtot += $total;
    }
    $sumtot = number_format($sumtot ?: 0, 2, '.', '');


    $jobalanceQ = mysqli_query($con, "SELECT id FROM `prj_joborder_req`   WHERE  jon='$j_o_no' AND raise_reqs !='1' OR jo_status!='0' ");

    if (mysqli_num_rows($jobalanceQ) > 0) {
        $jocrlim = "0.00";
        $jocrlimid = 0;
    } else {
        // Fetch JO credit limit if available and valid for current date
        $vndrqr = mysqli_query($con, "SELECT x.*, y.vendor_name FROM prj_credit_lmt_vndr x, prj_vendor y WHERE x.vndr_id = y.id AND x.credit_type = 'Joborder' AND x.status = '1' AND x.vndr_id = $vnd_id AND x.jo_no = $j_o_no");
        $jocrlim = "0.00";
        $jocrlimid = 0;
        if (mysqli_num_rows($vndrqr) > 0) {
            $currentDate = date('Y-m-d');
            while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
                if ($currentDate >= $fthcrlim->fromdt && $currentDate <= $fthcrlim->todt_Expdt) {
                    if (!isset($selectedRecord) || strtotime($fthcrlim->created_on) > strtotime($selectedRecord->created_on)) {
                        $selectedRecord = $fthcrlim;
                    }
                }
            }
            if (isset($selectedRecord)) {
                $jocrlim = number_format($selectedRecord->gst_amount, 2, '.', '');
                $jocrlimid = $selectedRecord->id;
            }
        }
    }

    // Get sub project ID and job order type
    $subproj = '';
    $squery2 = mysqli_query($con, "SELECT x.jon, y.sub_proj_id FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.uniqval = y.uniqcode AND x.jon = '$j_o_no' LIMIT 1");
    if ($row = mysqli_fetch_object($squery2)) $subproj = $row->sub_proj_id;

    $srquery = mysqli_query($con, "SELECT joborder_type FROM prj_joborder_req WHERE jon = '$j_o_no'");
    if ($row = mysqli_fetch_object($srquery)) $joborder_type = $row->joborder_type;

    $ptype = '';
    $srptype = mysqli_query($con, "SELECT ptype FROM prj_project WHERE id = $p_no");
    if ($row = mysqli_fetch_object($srptype)) $ptype = $row->ptype;

    // Work Value Calculation
    $avwrkval = 0;
    if (in_array($joborder_type, [3, 6]) || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate") || (in_array($joborder_type, [4, 7]) && $ptype == "Corporate")) {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = $subproj AND x.jo_no = $j_o_no AND x.status = '1' AND activity LIKE '%Completed%' AND y.status = '1'");
        $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
        $avwrkval = $wrkvalress['work_value'] ?? 0;
        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = $subproj AND x.jo_no = $j_o_no AND x.status = '1' AND y.status = '1'");
            $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
            $avwrkval = $wrkvalress2['work_value'] ?? 0;
        }
    } else {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = $subproj AND a.jo_no = $j_o_no AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1'");
        $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
        $avwrkval = $wrkvalress['work_value'] ?? 0;
        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = $subproj AND a.jo_no = $j_o_no AND a.status = '1' AND b.approve = '1'");
            $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
            $avwrkval = $wrkvalress2['work_value'] ?? 0;
        }
    }
    $avwrkval = number_format((float)$avwrkval, 2, '.', '');

    function calculateTotalAmounts($con, $vnd_id, $j_o_no, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;
        $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id  WHERE x.request_for LIKE 'Vendor'  AND y.vendornm = '$vnd_id' AND y.jobodrnum = '$j_o_no' AND  x.payreq_status !='6' $extraCondition ";   // This extraCondition is only for while eidt so do not remove it (vendor only)

        $result = mysqli_query($con, $query);
        if ($result) {
            while ($res = mysqli_fetch_object($result)) {
                // Add to approved amount (with date condition)
                if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                    $totalApprovedAmount += $res->payreq_amt;
                }
                // Add to pending amount (without date condition)
                if ($res->payreq_status != '1') {
                    $totalPendingAmount += $res->payreq_amt;
                }
            }
        }
        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }
    $totalAmounts = calculateTotalAmounts($con, $vnd_id, $j_o_no, $extraCondition);    // Call the function to get total approved and pending amounts
    // Store the combined results in your variables
    $JObReqApvAmountV = $totalAmounts['totalApprovedAmount'];
    $JObReqPendingAmountV = $totalAmounts['totalPendingAmount'];

    function calculateAssignedAmountsReq($table, $col_name, $vnd_id, $j_o_no, $request_for, $paid_amount_column, $con)
    {
        $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id' AND x.jobodr_num='$j_o_no'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat NOT IN ('3', '6')";

        $sqAssignEnt = mysqli_query($con, $sql);
        $amounts = [
            'AssignAllAmount' => 0.0,
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus == '0' || $AssignStatus == '1') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                } else if ($AssignStatus == '2') {
                    $amounts['AssignApprovedAmount'] += $PaidAmnt;
                }
                if ($BankTranscDate > '2024-01-01') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmount'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }
    // Calculate for 'Vendor'
    $vendorAmounts = calculateAssignedAmountsReq('fin_payment_entry_vendor', 'vndrnm', $vnd_id, $j_o_no, 'Vendor', 'paid_amnt', $con);
    $AssignAllAmountVenJob = $vendorAmounts['AssignAllAmount'];
    $AssignPendingAmountVenJob = $vendorAmounts['AssignPendingAmount'];
    $AssignApvAmountVenJob = $vendorAmounts['AssignApprovedAmount'];

    // Other payment request Reveres mapping with JOb order (After approval of Other payment request it will reversemapping with JO so only apporved Req will count for Banking import & Assign Pending)
    function calculateTotalAmountsRevMap($con, $vnd_id, $j_o_no, $extraConditionRevmap)
    { // hear extracondition is used for when the rev mapping is doing Edit 
        $totalApprovedAmountOthRevMap = 0.0;
        $totalPendingAmountofRevMapping = 0.0;
        $query = "SELECT x.id as revmapTblID,x.revmap_pr_num,x.pr_num,x.otherPayid,x.prtclrId,x.payreq_amt,x.mapto_no,x.status as RevMapStatus, y.oreqnum, z.payreq_dt, z.pr_num,z.payreq_status FROM `fin_reversMappingsp` x INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.status != '6' AND x.othrhead='2' AND z.payreq_status ='1' AND x.prtclrId='$vnd_id' AND x.mapto_no='$j_o_no'  $extraConditionRevmap";

        $result = mysqli_query($con, $query);
        if ($result) {
            while ($res = mysqli_fetch_object($result)) {
                // Add to approved amount (with date condition)
                if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                    $totalApprovedAmountOthRevMap += $res->payreq_amt;
                }

                if ($res->RevMapStatus != '1') {  // This will not Add in Pending count of revers mapping becuase as once rev map done with other payrequest it will automaticlly calculated as per other payment status
                    $totalPendingAmountofRevMapping += $res->payreq_amt;
                }
            }
        }
        return [
            'totalApprovedAmountOthRevMap' => $totalApprovedAmountOthRevMap ?: '0.0'
        ];
    }
    $totalAmountsRevMap = calculateTotalAmountsRevMap($con, $vnd_id, $j_o_no, $extraConditionRevmap);
    $JObReqApvAmountV += $totalAmountsRevMap['totalApprovedAmountOthRevMap']; // It will use for the Banking import pending count 

    function calculateAssignedAmountsJo($table, $col_name, $vnd_id, $request_for, $paid_amount_column, $adionlCondition, $j_o_no, $con, $extraConditionRevmap)
    {
        $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
        // echo $sql;
        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignAllAmount' => 0.0,
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                $sqlCheckRevmap = mysqli_query($con, "SELECT x.otherPayid,x.revmap_pr_num,x.prtclrId,x.payreq_amt,x.mapto_no,x.status,z.payreq_status,y.oreqnum,z.payreq_dt,z.pay_request_id FROM fin_reversMappingsp x INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE x.status != '6' AND x.othrhead = '2' AND x.prtclrId = '$vnd_id' AND x.mapto_no = '$j_o_no' AND (x.pr_num = '$PayRequestNum' OR z.pay_request_id = '$PayRequestId')  $extraConditionRevmap");

                if ($row = mysqli_fetch_assoc($sqlCheckRevmap)) {

                    if ($AssignStatus == '0' || $AssignStatus == '1') {
                        $amounts['AssignPendingAmount'] += $PaidAmnt;
                    } else if ($AssignStatus == '2') {
                        $amounts['AssignApprovedAmount'] += $PaidAmnt;
                    }
                    // 2. Check for date condition
                    $payreq_dt = $row['payreq_dt'];
                    if ($BankTranscDate > '2024-01-01' && $payreq_dt > '2024-01-01') {
                        $amounts['AssignAllAmount'] += $PaidAmnt;
                    }
                }
            }
        }
        return $amounts;
    }
    $otherAmountsRevMapJO = calculateAssignedAmountsJo('fin_payment_entry_others', 'particlr', $vnd_id, 'Others', 'paid_othr_amt', "AND x.othrhd='2'", $j_o_no, $con, $extraConditionRevmap);
    $AssignAllAmountVenJob += $otherAmountsRevMapJO['AssignAllAmount'];
    $AssignPendingAmountVenJob += $otherAmountsRevMapJO['AssignPendingAmount'];
    $AssignApvAmountVenJob += $otherAmountsRevMapJO['AssignApprovedAmount'];


    $DirectDebitJOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='" . $j_o_no . "' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status NOT IN ('1','6') $fetchExceptThisDpay");  // direct debit Payments
    $directDebitJO = mysqli_fetch_object($DirectDebitJOInvproc);

    $DirectDebitJOpaid = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmountApv FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='" . $j_o_no . "' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status ='1' $fetchExceptThisDpay");  // direct debit Payments
    $directDebitJOapv = mysqli_fetch_object($DirectDebitJOpaid);

    // Direct Debit JO Payment Calculation
    $DirectDebitPInprocessJO = (float)($directDebitJO->reqAmount ? $directDebitJO->reqAmount : 0); // Sreedhar Direct debit JO 02-07-2025
    $DirectDebitPpaidJO = (float)($directDebitJOapv->reqAmountApv ? $directDebitJOapv->reqAmountApv : 0); // Sreedhar Direct debit JO 02-07-2025

    $AssignApvAmountVenJob += $DirectDebitPpaidJO;  // Adding direct debit JO after approval as treated as assigned amount to JO

    $TotPendingBnkImprt = $JObReqApvAmountV - ($AssignAllAmountVenJob);
    if ($TotPendingBnkImprt < 0) $TotPendingBnkImprt = 0;

    $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV + $DirectDebitPInprocessJO;
    $balanceamntJoBasis = ($jocrlim + $sumtot) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);

    // [Remaining unchanged logic for: calculateTotalAmounts(), calculateAssignedAmountsReq(), calculateTotalAmountsRevMap(), calculateAssignedAmountsJo() and direct debit fetch logic...]

    echo json_encode(array(
        'value1' => $sumtot,
        'value3' => $jocrlim,
        'value4' => $jocrlimid,
        'value5' => $avwrkval,
        'value6' => $TotJoWiseImpsAmnt,
        'value7' => $AssignApvAmountVenJob,
        'value8' => $balanceamntJoBasis,
        'value90' => $TotPendingBnkImprt,
        'directDbitJo' => $DirectDebitPInprocessJO,
        'AssignPendingAmountVenJob' => $AssignPendingAmountVenJob,
        'JObReqPendingAmountV' => $JObReqPendingAmountV
    ));
} else if ($action == 'vendinvoices') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition = " ";
    } else {
        $extraCondition = '';
    }

    $vnd_id = $_REQUEST['variable1'];
    $j_o_no = $_POST['variable2'];
    $p_no = $_POST['variable3'];

    // Fetch vendor and project details
    $sql3 = mysqli_query($con, "SELECT  a.id, a.invno, a.userdt, a.vendornm, a.projnm, a.joborder, c.vendor_name, c.vendor_address,  d.pname,  e.jon  FROM fin_voucher a  LEFT JOIN prj_vendor c ON c.id = a.vendornm  LEFT JOIN prj_project d ON d.id = a.projnm  LEFT JOIN prj_joborder_req e ON e.id = a.joborder  WHERE a.status = 1  AND a.projnm = '$p_no'  AND a.vendornm = '$vnd_id'  AND e.jon = '$j_o_no' LIMIT 1 ");

    if ($res = mysqli_fetch_object($sql3)) {
        $vendor_name = $res->vendor_name;
        $vendor_address = $res->vendor_address;
        $jon = $res->jon;
        $pname = $res->pname; ?>
        <!-- Display Info -->
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table ">
                            <tr>
                                <td width="50%">
                                    <strong>Vendor Name:- <?php echo htmlspecialchars($vendor_name); ?></strong><br>
                                    <p>Address:- <?php echo htmlspecialchars($vendor_address); ?></p>
                                </td>
                                <td>
                                    <strong>JobOrder Number:- <span style="color:red; white-space: nowrap;"><?php echo htmlspecialchars($jon); ?></span></strong><br>
                                    <strong>Project Name:- <?php echo htmlspecialchars($pname); ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Invoice Table -->
            <div class="panel-body" id="showledgerstmtdiv">
                <table class="table table-hover table-bordered" id="example26" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr class="info">
                            <th class="text-center">S/N</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Invoice Number</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = mysqli_query($con, " SELECT a.*  FROM fin_voucher a  LEFT JOIN prj_joborder_req c ON c.id = a.joborder  WHERE a.status = 1  AND a.projnm = '$p_no'  AND a.vendornm = '$vnd_id'  AND c.jon = '$j_o_no' ");

                        $sl = 1;
                        $gtotal = 0;
                        if (mysqli_num_rows($sql) > 0) {
                            while ($res = mysqli_fetch_object($sql)) {
                                $userdt = $res->userdt;
                                $invno = $res->invno;
                                $invid = $res->id;

                                $sri2 = mysqli_query($con, "SELECT SUM(totl) AS totl FROM fin_voucher_details WHERE voucher_id = $invid");
                                $rslt2 = mysqli_fetch_object($sri2);
                                $totl = $rslt2->totl ?? 0;
                                $gtotal += $totl;
                        ?>
                                <tr class="text-center">
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                    <td><?php echo htmlspecialchars($invno); ?></td>
                                    <td class="text-right"><?php echo number_format($totl, 2, '.', ''); ?></td>
                                    <td>
                                        <input type="hidden" class="inv_id" value="<?php echo $invid; ?>">
                                        <input type="button" class="btn btn-warning" onclick="extractDetails2(this)" data-toggle="modal" data-target="#myModal69" value="View">
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="5" class="text-center text-danger">No invoice records found.</td></tr>';
                        } ?>
                        <tr style="text-align: right;">
                            <td colspan="3"><b>Grand Total</b></td>
                            <td><b><?php echo number_format($gtotal, 2, '.', ''); ?></b></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php
    } else {
        echo '<div class="alert alert-warning text-center">No vendor invoice information found for the selected criteria.</div>';
    }
} else if ($action == "vendInvDtls") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $dispatchid = $_REQUEST['invid'];
    $user_type_name = "Vendor";

    // if ($usrtype == 2) { //Vendor
    $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    // }

    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $user_id = $disrec['user_id'];
            $billstate = $disrec['billstate'];
            $org_id = $disrec['org'];
            $invoice_no = $disrec['invno'];
            $invoice_date = $disrec['inv_date'];
            $cdt = $disrec['entry_date'];
            $format_entry_date = date("d-m-Y", strtotime($cdt));
            $format_invoice_date = date("d-m-Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];

            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else {
                $stname = "! Pending";
                $ststyle = "danger";
            }
            $org_gst = '';
            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            // if ($usrtype == 2) {
            $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
            while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                $vendor_name = $compdtlrec2['vendor_name'];
                $vendor_address = $compdtlrec2['vendor_address'];
                $tin_no = $compdtlrec2['tin_no'];
            }

            $is_tds = $disrec['is_tds'];
            if ($is_tds == 1) {
                $trs = $disrec['trs'];
                $tprs = $disrec['tprs'];
                $trspamnt = $disrec['trspamnt'];
                $trspamnt = number_format((float)$trspamnt, 2, '.', '');
                $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$trs");
                $subtypenm = ucwords(strtolower($subtypenm));
            }
            // }
            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">

            <div class="col-md-11 col-xs-10" align="right">
                <form method="POST" action="../pdfdownload2.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="2">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>

            <div class="col-md-1 col-xs-2" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <style type="text/css">
            .addrs {
                width: 33%;
                word-wrap: break-word;
                vertical-align: top;
            }
        </style>
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="3"><strong>Invoice Details</strong></td>
                </tr>
                <tr>
                    <td class="addrs">
                        <strong>Invoice No : </strong><?= $invoice_no ?><br>
                        <!-- <strong>PO No : </strong><?= $po_no ?><br> -->
                        <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                        <strong>Entered By : </strong><?= $fullname ?><br>
                        <strong>Entry Date : </strong><?= $format_entry_date ?><br>

                    </td>
                    <td class="addrs">
                        <strong>Organisation</strong><br>
                        <?= $organisation ?><br><?= $orgaddress ?><br>
                        <strong>GST No : </strong><?= $org_gst ?>
                    </td>
                    <td class="addrs">
                        <strong><?= $user_type_name ?></strong><br>
                        <?= $vendor_name ?><br><?= $vendor_address ?><br>
                        <strong>GST No : </strong><?= $tin_no ?>
                    </td>

                </tr>
            </table>
            <div class="table-responsive">
                <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                    <thead>
                        <tr class="success">
                            <th width="5%" align="center">S/N</th>
                            <th colspan='2' align="center">Particulars</th>
                            <!--<th align="center" width="8%">HSN</th>-->
                            <th class="text-right" width="8%">Qty</th>
                            <th width="10%" class="text-right">Rate per Quantity</th>
                            <th width="11%" class="text-right">Taxable Value</th>
                            <th width="11%" class="text-right">IGST</th>
                            <th width="9%" class="text-right">CGST</th>
                            <th width="9%" class="text-right">SGST</th>
                            <th width="11%" class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        $tot_inv_val = 0;

                        if ($disitemcnt > 0) {
                            $tot_taxable = 0;
                            $tot_igst = 0;
                            $tot_cgst = 0;
                            $tot_sgst = 0;
                            $tot_gst = 0;
                            while ($disitemrec = $disitmqry->fetch_assoc()) {
                                //echo"<pre>";print_r($disitemrec);echo"</pre>";
                                // $hsn = $disitemrec['hsn'];
                                $spname = $disitemrec['mat_name'];
                                $spname = ucwords(strtolower($spname));
                                $dispqnty = $disitemrec['qty'];
                                $rate_per_qty = $disitemrec['rt'];
                                $igst = $disitemrec['igst'];
                                $cgst = $disitemrec['cgst'];
                                $sgst = $disitemrec['sgst'];
                                $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];

                                $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                                $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                                $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                                $total = $disitemrec['tot_amt'];
                                $total = number_format((float)$total, 2, '.', '');
                                $tot_inv_val += $total;
                                $sl++; ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $sl; ?></td>
                                    <td colspan='2' style="text-align: center;"><?php echo $spname; ?></td>
                                    <!--<td><?php echo $hsn; ?></td>-->
                                    <td class="text-right"><?php echo $dispqnty; ?></td>
                                    <td class="text-right">&#8377;<?php echo $rate_per_qty; ?></td>
                                    <td class="text-right">&#8377;<?php echo $disp_qty_amt; ?></td>
                                    <td class="text-right">
                                        &#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . $igst . "%";
                                                else echo $igst; ?>
                                    </td>
                                    <td class="text-right">
                                        &#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . $cgst . "%";
                                                else echo $cgst; ?>
                                    </td>
                                    <td class="text-right">
                                        &#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . $sgst . "%";
                                                else echo $sgst; ?>
                                    </td>
                                    <td class="text-right">&#8377;<?php echo $total; ?></td>
                                </tr>
                            <?php
                            }
                            $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                            $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                            $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                            $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                            $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                            $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" class="text-right"><strong>Total</strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_taxable; ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_igst; ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_cgst; ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_sgst; ?></strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_qnt_frmt; ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total Taxable</strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_taxable; ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total GST</strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_gst; ?></strong></td>
                            </tr>
                            <?php if ($is_tds > 0) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong>TCS</strong></td>
                                    <td class="text-right"><strong>&#8377;<?php echo $billed_tcs; ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total Amount</strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_qnt_frmt2; ?></strong></td>
                            </tr>
                            <?php if ($is_tds == 1) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong><?php echo $subtypenm; ?> @ <?php echo $tprs; ?> %</strong></td>
                                    <td class="text-right"><strong>&#8377;<?php echo $trspamnt; ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr style="text-align: right;">
                                <td colspan="10">
                                    <div class="alert alert-<?php echo $ststyle; ?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                        <strong><?php echo $stname; ?></strong>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="10" class="p-0">
                                    <div class="panel panel-default p-0">
                                        <div class="panel-heading"><strong>Approval Trail</strong></div>
                                        <div class="panel-body p-0 m-1" style="padding: 5px;">
                                            <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">By</th>
                                                        <th class="text-center">Message/ Instruction</th>
                                                        <th class="text-center">Date</th>
                                                        <th class="text-center">Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $getbmsqr = mysqli_query($con, "Select b.remark, b.descp, b.created_by, b.created, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by where b.voucher_id=$dispatchid");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                        $remark = $fthbms->remark;
                                                        $fullname = $fthbms->fullname;
                                                        $descp = $fthbms->descp;
                                                        $cret_date = date("d-m-Y", strtotime($fthbms->created));
                                                        $cret_time = date("H:i a", strtotime($fthbms->created));
                                                    ?>
                                                        <tr style="text-align: center;">
                                                            <td><?php echo $remark; ?></td>
                                                            <td><?php echo $fullname; ?></td>
                                                            <td><?php echo $descp; ?></td>
                                                            <td><?php echo $cret_date; ?></td>
                                                            <td><?php echo $cret_time; ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </td>
                            </tr>

                        <?php } else { ?>
                            <tr>
                                <td colspan="10" align="center">
                                    <strong style="color:red;">! No Record Found</strong>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
} else if ($action == "crlDtlsSri") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition = ""; // currently unused, can be used for future filtering
    }

    $dispatchid = isset($_REQUEST['variable1']) ? intval($_REQUEST['variable1']) : 0;
    if ($dispatchid <= 0) return;

    $sql_fetch = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE id = $dispatchid AND status='1'");
    if (!$sql_fetch || mysqli_num_rows($sql_fetch) == 0) {
        echo '<table class="w-100 mt-3"><tr><td class="text-center text-danger"><strong>! No Record Found</strong></td></tr></table>';
        return;
    }

    $fetch = mysqli_fetch_object($sql_fetch);
    $credit_type = $fetch->credit_type;
    $unique_id = mysqli_real_escape_string($con, $fetch->unique_id);

    // Fetch vendor info once
    $vendor_info_q = mysqli_query($con, "SELECT y.vendor_name, y.vendor_address, y.tin_no FROM `prj_credit_lmt_vndr` x JOIN `prj_vendor` y ON x.vndr_id = y.id WHERE x.unique_id='$unique_id' AND x.status='1' ORDER BY x.id DESC LIMIT 1");
    $vendor_info = mysqli_fetch_object($vendor_info_q);
    $vendor_name = ucwords(strtolower($vendor_info->vendor_name ?? ''));
    $vendor_address = $vendor_info->vendor_address ?? '';
    $tin_no = $vendor_info->tin_no ?? ''; ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-9">
                    <strong><?= $vendor_name ?></strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td <?= ($credit_type == 'Joborder') ? 'colspan="5"' : '' ?>>
                            <strong>Vendor Name: </strong><?= $vendor_name ?><br>
                            <strong>GST No.: </strong><?= $tin_no ?><br>
                            <strong>Vendor Address: </strong><?= $vendor_address ?>
                        </td>
                        <?php if ($credit_type != 'Joborder') {
                            $limit_q = mysqli_query($con, "SELECT vendor_amount FROM `prj_credit_lmt_vndr` 
                                                           WHERE unique_id='$unique_id' AND credit_type='Overalllimt' AND status='1' 
                                                           ORDER BY id DESC LIMIT 1");
                            $limit = mysqli_fetch_object($limit_q);
                        ?>
                            <td>
                                <strong>Credit Limit Amount: <b><i class='text-danger'><?= $limit->vendor_amount ?? '0' ?></i></b></strong>
                            </td>
                        <?php } ?>
                    </tr>
                    <?php if ($credit_type == 'Joborder') { ?>
                        <tr class="info">
                            <th class="text-center">Sl. No</th>
                            <th class="text-center">Job Order Number</th>
                            <th class="text-center">Job Order Value</th>
                            <th class="text-center">Credit (%)</th>
                            <th class="text-center">Credit Amount</th>
                        </tr>
                    <?php } ?>
                </thead>
                <?php if ($credit_type == 'Joborder') { ?>
                    <tbody>
                        <?php
                        $jobs_q = mysqli_query($con, "SELECT jo_no, job_value, vendor_credit_prcnt, gst_amount 
                                                      FROM `prj_credit_lmt_vndr` 
                                                      WHERE unique_id='$unique_id' AND credit_type='Joborder' AND status='1' 
                                                      ORDER BY id DESC");
                        $i = 1;
                        while ($job = mysqli_fetch_object($jobs_q)) { ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center text-danger"><?= $job->jo_no ?></td>
                                <td class="text-right"><?= $db->formatIndianCurrencySP($job->job_value, '1') ?></td>
                                <td class="text-center"><?= $job->vendor_credit_prcnt ?> %</td>
                                <td class="text-right text-success"><b><?= $db->formatIndianCurrencySP($job->gst_amount, '1') ?></b></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php } ?>
            </table>

            <!-- Approval Trail -->
            <table class="table table-bordered mb-0" style="width:100%">
                <thead>
                    <tr style="background: powderblue;">
                        <th class="text-center">Sl. No</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Approved By</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Message/ Instruction</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $resultapp = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr_approve` WHERE prjm_id='$dispatchid'");
                    $a = 1;
                    while ($app = mysqli_fetch_object($resultapp)) {
                        $statusLabels = ['<b class="text-info">Raised</b>', '<b class="text-primary">Passed</b>', '<b class="text-success">Approved</b>', '<b class="text-warning">Recheck</b>', '<b class="text-danger">Rejected</b>'];
                        $approver_q = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='{$app->approve_by}'");
                        $approver = mysqli_fetch_object($approver_q);
                    ?>
                        <tr class="text-center">
                            <td><?= $a++ ?></td>
                            <td><?= $statusLabels[$app->status] ?? '' ?></td>
                            <td><?= $approver->fullname ?? '' ?></td>
                            <td><?= date('d-m-Y', strtotime($app->approve_date)) ?></td>
                            <td><?= $app->dtlmsg ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
} else if ($action == 'vendorWiseDetails') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $vendroid = $_POST['vnd_id'];
    $j_o_no = $_POST['j_o_no'];
    $resButNotApprv = $_POST['resButNotApprv'];
    $penToAssign = $_POST['penToAssign'];
    $totPenJrnlExpEnty = $_POST['variable2'];
    $totPenAdjEntry = $_POST['variable1'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totInprocessAmount'];
    $DirectDebitPendingVnd = $_POST['variable3'];

    $resButNotApprv = $db->formatIndianCurrencySP($resButNotApprv, '1');
    $penToAssign = $db->formatIndianCurrencySP($penToAssign, '1');
    $totPenJrnlExpEnty = $db->formatIndianCurrencySP($totPenJrnlExpEnty, '1');
    $totPenAdjEntry = $db->formatIndianCurrencySP($totPenAdjEntry, '1');
    $penToBankingImport = $db->formatIndianCurrencySP($penToBankingImport, '1');
    $totInprocessAmount = $db->formatIndianCurrencySP($totInprocessAmount, '1');
    $DirectDebitPendingVnd = $db->formatIndianCurrencySP($DirectDebitPendingVnd, '1');

    $qu = mysqli_query($con, "SELECT vendor_name,vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name;
    $vendor_address = $re->vendor_address; ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount Vendor Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Vendor Name:- <?php echo $name; ?></strong><br>
                                <p>Address:- <?php echo $vendor_address; ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Journal Expense', 'JEPR03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Journal Expense Request </th>
                        <th style="text-align: right;"><?php echo $totPenJrnlExpEnty ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Adjustment Invoice', 'ADI03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Pending Adjustment Invoice (Dr) Request </th>
                        <th style="text-align: right;"><?php echo $totPenAdjEntry ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Direct Debit Pending Payment', 'DDP-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th>Total Direct Debit Pending Payment</th>
                        <th style="text-align: right;"><?php echo $DirectDebitPendingVnd ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'PA01-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 6 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo $penToAssign ?></th>
                    </tr>


                    <tr class="tot" style="background-color: #f0f8ff !important;cursor: pointer;">
                        <th class="text-right text-danger" colspan="2">Grand Total for the Vendor</th>
                        <th class="text-danger text-right"><?php echo $totInprocessAmount ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == 'JoWiseDetailsView') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $vendroid = $_POST['vnd_id'];
    $j_o_no = $_POST['j_o_no'];
    $resButNotApprv = $_POST['resButNotApprv'];
    $penToAssign = $_POST['penToAssign'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totInprocessAmount'];
    $DirectDebitPpaidJO = $_POST['variable2'];

    $resButNotApprv = $db->formatIndianCurrencySP($resButNotApprv, '1');
    $penToAssign = $db->formatIndianCurrencySP($penToAssign, '1');
    $penToBankingImport = $db->formatIndianCurrencySP($penToBankingImport, '1');
    $totInprocessAmount = $db->formatIndianCurrencySP($totInprocessAmount, '1');
    $DirectDebitPpaidJO = $db->formatIndianCurrencySP($DirectDebitPpaidJO, '1');

    $qu = mysqli_query($con, "SELECT vendor_name,vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name;
    $vendor_address = $re->vendor_address; ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount Vendor & Job Order Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Vendor Name:- <?php echo $name; ?></strong><br>
                                <strong>Job Order No:- <?php echo $j_o_no; ?></strong><br>
                                <p>Address:- <?php echo $vendor_address; ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <style>
                /* Define the step-in animation */
                @keyframes stepIn {
                    from {
                        transform: translateY(-30px);
                        opacity: 0;
                    }

                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                /* Animation class */
                .step-in {
                    animation: stepIn 0.5s ease-out forwards;
                }

                /* Delay each row */
                .step-in:nth-of-type(1) {
                    animation-delay: 0.1s;
                }

                .step-in:nth-of-type(2) {
                    animation-delay: 0.2s;
                }

                .step-in:nth-of-type(3) {
                    animation-delay: 0.3s;
                }

                .step-in:nth-of-type(4) {
                    animation-delay: 0.4s;
                }

                .step-in:nth-of-type(5) {
                    animation-delay: 0.5s;
                }

                /* Add more nth-of-type if you have more rows */
            </style>
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-JO')" data-toggle="modal" data-target="#myModal69">
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PA01-JO')" data-toggle="modal" data-target="#myModal69">
                        <th>Total Pending Amount For Assign</th>
                        <th style="text-align: right;"><?php echo $penToAssign; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th>Total Inprocess Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Direct Debit Payment', 'DDPJO-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th>Total Direct Debit Pending Request to JO </th>
                        <th style="text-align: right;"><?php echo $DirectDebitPpaidJO; ?></th>
                    </tr>
                    <tr class="tot" style="background-color: #f0f8ff !important">
                        <th class="text-right text-danger">Total Amount Requested for the Job Order</th>
                        <th class="text-danger text-right"><?php echo $totInprocessAmount; ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == "showvendorledgerstmt") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $orgns = 1000;
    $cust_id = $_POST['cust_id'];
    $todate =  date("d-m-Y");
    //==============use function=========
    $en_ledgdtls = $db->getVendorLedgerstatement('2000-01-01', $todate, $orgns, $cust_id); // getVendorLedgerstatement2 this funcation for without date range category 
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo"<pre>";print_r($ledgdtls);echo"</pre>";

    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    } ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example22" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="5">
                            <strong>Vendor Name : </strong><?= $companynm ?><br>
                            <strong>Organisation : </strong><?= $organisation ?>
                        </td>
                        <td colspan="5">
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Type</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: center;" title="Only for Payments">Pay. Request No. </th>
                        <th style="text-align: center;" title="Job order Number">JO Number</th>
                        <th style="text-align: center;">Particulars</th>
                        <th style="text-align: right;">Dr.</th>
                        <th style="text-align: right;">Cr.</th>
                        <th style="text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    if (count($filter_ledg_array) > 0) {
                        $sl = 0;
                        $all_dr = 0;
                        $all_cr = 0;
                        $all_bal = 0;
                        //echo'<pre>';print_r($filter_ledg_array);

                        foreach ($filter_ledg_array as $key => $custrec) {
                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];
                            $JobOrderNo = $custrec['JoId'];
                            // $JoId = $custrec['JoId'];

                            if ($custrec['PmtReqNo'] != '') {
                                $PmtReqNo = $custrec['PmtReqNo'];
                            } else {
                                $PmtReqNo = '<font color="red">Not Available</font>';
                            }


                            if ($JobOrderNo != '000') {
                                if ($JobOrderNo != '' && $JobOrderNo != 00) {
                                    if ($type == 1 || $type == 4) {
                                        $JobOrderNo = $db->shownamefromidAlt('jon', 'prj_joborder_req', "id='$JobOrderNo'");
                                    } else {
                                        $JobOrderNo = $JobOrderNo;
                                    }
                                    $JobOrderNo = 'JO - ' . $JobOrderNo;
                                } else {
                                    $JobOrderNo = '<font color="red">Not Available</font>';
                                }
                            } else if ($JobOrderNo == '000') {
                                $JobOrderNo = 'Not Used'; // This for when Jo number is not used in that section.
                            }

                            if ($type == 1) {
                                $ttypename = "Bill";
                                $particular_name = $invoice_no;
                                $reference = '';
                            } else if ($type == 2) {
                                $reference = $custrec['particular_name'];
                                $dn_type = $custrec['invtype'];
                                if ($dn_type == 1) $dbtpe = "Quantity Return";
                                else if ($dn_type == 2) $dbtpe = "Rate difference";
                                else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                $ttypename = "Debit Note (" . $dbtpe . ")";
                                $particular_name = $invoice_no;
                            } else if ($type == 4) {
                                $ttypename = "Bill Tds";
                                $particular_name = $custrec['particulars'];
                                $reference = $invoice_no;
                            } else if ($type == 6) {
                                $ttypename = "Payment";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 5) {
                                $ttypename = "Adj. Entry";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 3) {
                                $ttypename = "Expense";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 80) {
                                $ttypename = "Bill Discounting";
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 90) {
                                $ttypename = $custrec['invtype'];
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else {
                                $particular_name = $invoice_no;
                                $reference = '';
                            }

                            $all_dr += $dr = $custrec['dr'];
                            if ($dr == "") $dr = '0.00';
                            $all_cr += $cr = $custrec['cr'];
                            if ($cr == "") $cr = '0.00';
                            $all_bal += $bal = $custrec['bal'];
                            $dr = number_format((float)$dr, 2, '.', '');
                            $cr = number_format((float)$cr, 2, '.', '');
                            $bal = number_format((float)$bal, 2, '.', '');
                            $createddate = $custrec['createddate'];
                            $createddate = date("d-m-Y", strtotime($createddate));
                            $sl++;
                            if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr onclick="showVendInvDtls(<?php echo  $type; ?>,<?php echo  $id; ?>,2,<?php echo  $dn_type; ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } ?>
                                <td align="center"><?php echo  $sl; ?></td>
                                <td align="center"><?php echo  $ttypename; ?></td>
                                <td align="center"><?php echo  $createddate; ?></td>
                                <td align="center"><?php echo  $reference; ?></td>
                                <td align="center"><?php if ($type == 6) {
                                                        echo $PmtReqNo;
                                                    } else {
                                                        echo '----';
                                                    } ?> </td>
                                <td align="center"><?php echo  $JobOrderNo; ?></td>
                                <td align="center"><?php echo  $particular_name; ?></td>
                                <td align="right">&#8377;<?php echo  $dr; ?></td>
                                <td align="right">&#8377;<?php echo  $cr; ?></td>
                                <td align="right">&#8377;<?php echo  $bal; ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="7" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?php echo $all_dr; ?></strong></td>
                                <td align="right">&#8377;<strong><?php echo $all_cr; ?></strong></td>
                                <td align="right">&#8377;<strong><?php echo $bal; ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="7" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?php echo $ob; ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
} else if ($action == "projectCrLimit") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND b.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }

    $projectId = $_POST['projectId'];

    $sql = mysqli_query($con, "SELECT credit_amount FROM project_cr_limit WHERE project_id = $projectId AND status = 1 AND CURDATE() BETWEEN form_date AND exp_date ORDER BY exp_date DESC LIMIT 1");
    $stmt = mysqli_fetch_object($sql);
    $credit_amount = $stmt->credit_amount;
    if ($credit_amount) {
        $credit_amount = $credit_amount;
    } else {
        $credit_amount = 0;
    }

    $sql2 = mysqli_query($con, "SELECT SUM(b.payreq_amt) as totalAmount FROM fin_payment_request_vendor a LEFT JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id LEFT JOIN fin_payment_request c ON a.payreq_id = c.id WHERE b.status NOT IN ('1','6') AND c.`created_on` > '2024-01-01 00:00:00' AND a.prjnm ='$projectId' $extraCondition");
    $stmt2 = mysqli_fetch_object($sql2);
    $improcessAmountProjBasis = $stmt2->totalAmount;
    if ($improcessAmountProjBasis == '') $improcessAmountProjBasis = 0.00;

    echo json_encode(array('prjImporicessAmnt' => $improcessAmountProjBasis,  'PrjCrLimit' => $credit_amount));
} else if ($action == "Get_Subprojects") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $ptype_orgId = '';

    $p_id = mysqli_real_escape_string($con, $_POST['prjnm']);

    $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$p_id' ORDER BY spname ASC");
    $row = mysqli_num_rows($squery);

    $options = "<option value=''> --- Select Sub-Project --- </option>"; // Default option
    if ($row > 0) {
        while ($res = mysqli_fetch_object($squery)) {
            $id = $res->id;
            $spname = $res->spname;
            $options .= "<option value='$id'>$spname</option>";
        }
    } else {
        $options .= "<option value=''>No sub-projects available</option>";
    }

    $ptyquery = mysqli_query($con, "SELECT ptype FROM `prj_project` WHERE id='$p_id'");
    $row2 = mysqli_num_rows($ptyquery);
    if ($row2 > 0) {
        while ($res2 = mysqli_fetch_object($ptyquery)) {
            $ptype = $res2->ptype;
        }
    }
    $output = array(
        'options' => $options,
        'ptype' => $ptype,
        'OrgId' => $ptype_orgId
    );

    echo json_encode($output); // Echo JSON encoded output
} else if ($action == "get_Jo_list") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $Sp_id = mysqli_real_escape_string($con, $_POST['Sp_id']);
    $p_id = mysqli_real_escape_string($con, $_POST['p_id']);
    $v_id = mysqli_real_escape_string($con, $_POST['v_id']);

    $joquery = mysqli_query($con, "SELECT a.jon FROM prj_joborder_req a INNER JOIN prj_joborder_req_dtls b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id'  AND a.jon !='' AND a.app_status='1' AND a.block_req_raise !='1'  AND jo_acceptance='1' GROUP BY a.jon ");

    $row = mysqli_num_rows($joquery);
    $options = "<option value=''> --- Select Job Order --- </option>"; // Default option
    if ($row > 0) {
        while ($res = mysqli_fetch_object($joquery)) {
            $jon = $res->jon;
            $options .= "<option value='$jon'> JO- $jon </option>";
        }
    } else {
        $options .= "<option value=''> --- No Job-Order available --- </option>";
    }

    echo $options; // Echo all options at once
} else if ($action == "getSprj-Val_Crl_old") {
    // This Concept is Changed Previously this is based on the project and Subproject but Now as per ther requrment only Project wise is present
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = " AND x.pay_request_id !='$editpageId' ";
    } else {
        $extraCondition = '';
    }

    // Get POST parameters
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'] ?? '';

    // Initialize variables
    $variables = [
        'project_value' => 0,  // Project Value Sub-project wise
        'CrLimitID' => 0,      // Approved Project Crdit limit ID Sub-project Wise  
        'credit_amount' => 0,  //  Approved Proejct Credit Limit Amount Sub-project Wise

        'sprjReqApprovAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq) with date >2024-01-01
        'sprjReqPendingAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq)

        'sprjReqApvButNotAsignAmount' => 0, // Total Pending to assign Amount subprojec-filter basis ( Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc )
        'sprjReqBankingImpPending' => 0, // Request approved but banking import not done
        'TotImpsBalanceSubPrjBasis' => 0, // Subproject Wise In-process balance 

        'GrandTotSuprjBalance' => 0,   // Subproject wise balance after all calculation 

        'sprjWiseDRCRBalance' => 0, //  Subproject wise Debit /Credit Balance
        'sprjTotPaidBalance' => 0, // Sub-project wise total paid amount till now (Assign Approved =2)
        'totalCollAmt' => 0,    //  Subproject wise Collection Amount
    ];
    $AssignAllAmountSubprj = 0;
    $AssignPendingAmountSubprj = 0;
    $AssignApprovedAmountSubprj = 0;

    // Query for project valuation
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id'  AND `approve_status` = 1 ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->totProjectValue;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query to get the Sub-project Wise credit Limit amount (Approved and Active)
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`,`credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE()  AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
        $variables['credit_type'] = $res->credit_type;
    } else {
        $variables['credit_amount'] = '0.00';
        $variables['credit_type'] = '';
    }

    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') { // This is implemented newly 02-03-2026 as If manully credit limit provided then after project value declare it will treated as Experied
        $variables['credit_amount'] = '0.000';
    }

    function calculateTotalAmounts($con, $Sp_id,  $p_id, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;

        // Define the sectors with table and conditions
        $sectors = [
            'Vendor' => [
                'table' => 'fin_payment_request_vendor',
                'join' => 'INNER JOIN `fin_payment_request_vendor_subprj` z ON z.vndr_req_id = y.id AND z.payreqid = x.pay_request_id',
                'conditions' => " y.prjnm = '$p_id' $extraCondition ", //x.sub_prj = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'others' => [
                'table' => 'fin_payment_request_others',
                'conditions' => " y.prjid = '$p_id'",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Transporter' => [
                'table' => 'fin_payment_request_transporter',
                'conditions' => " y.prjid = '$p_id'",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Supplier' => [
                'table' => 'fin_payment_request_supplier',
                'conditions' => "y.prjctnm = '$p_id' ", //AND y.sprjctnm = '$Sp_id'
                'amount_column' => 'y.ttl_reqamt'  // Corrected column for supplier sector
            ],
            'rent' => [
                'table' => 'fin_payment_request_rent',
                'join' => 'INNER JOIN fin_payment_request_rent_details z ON y.id = z.last_rnt_req_id AND y.payreq_id = z.payreq_id',
                'conditions' => "z.p_id = '$p_id' ", //AND z.sp_id = '$Sp_id'
                'amount_column' => 'z.rate'  // Corrected column for rent sector
            ]
        ];


        foreach ($sectors as $sector => $data) {


            $query = "SELECT {$data['amount_column']} AS amount, x.payreq_status, x.payreq_dt FROM `fin_all_pay_request` x INNER JOIN `{$data['table']}` y ON y.payreq_id = x.pay_request_id " . (isset($data['join']) ? $data['join'] : '') . " WHERE x.request_for LIKE '$sector' AND x.payreq_status !='6' AND " . $data['conditions']; // This extraCondition is only for while eidt so do not remove it (vendor only)
            //echo $query;echo "<hr>";
            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    $dateObj = new DateTime($res->payreq_dt);
                    $comparisonDateObj = new DateTime('2024-01-01');
                    if ($res->payreq_status == '1' && ($dateObj > $comparisonDateObj) && $sector != 'Supplier') { // Supplier we did not consider becuase below is there seperatly
                        $totalApprovedAmount += $res->amount;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->amount;
                    }
                }
            }
        }

        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }
    // Call the function //###- Note:- This is returned Payment request of (vendor,others,Transporter,supplier,rent)
    $variablesSubprjFiltr = calculateTotalAmounts($con, $Sp_id, $p_id, $extraCondition);

    // Store the combined results in your variables
    $variables['sprjReqApprovAmount'] = $variablesSubprjFiltr['totalApprovedAmount'];
    $variables['sprjReqPendingAmount'] = $variablesSubprjFiltr['totalPendingAmount'];


    $sqExpBymeReq = mysqli_query($con, "SELECT a.total_amount,a.is_approve_show,a.req_no,a.created_on  FROM exp_payment_request a WHERE a.project_id='$p_id'  AND a.is_approve_show !='6'"); //AND a.sub_project_id='$Sp_id'
    $ExptotPendingReq = 0;
    $ExptotApproved = 0;
    if ($sqExpBymeReq) {
        while ($res = mysqli_fetch_object($sqExpBymeReq)) {
            $total_amount = $res->total_amount ?: '0.0';
            $is_approve_show = $res->is_approve_show;
            $created_on = $res->created_on;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');
            if ($is_approve_show != '1') {   //  hear not equal to 3 Menas Pending Status without date range 
                $ExptotPendingReq += $total_amount;
            }
            if ($is_approve_show == '1' && ($dateObj > $comparisonDateObj)) { //  hear  equal to 3 Menas Approved Status With date range 
                $ExptotApproved += $total_amount;
            }
        }
    }

    $variables['sprjReqApprovAmount'] +=  ($ExptotApproved);  // This is total Approved Payment request (2024-01-01)  --- Subproject Filter 
    $variables['sprjReqPendingAmount'] += ($ExptotPendingReq); // This is total pending payment reqeust (2024-01-01)--- Subproject Filter


    // Below section for the Payment Assignment
    function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate,y.trnscto  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";

        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0,
            'AssignAllAmountWithDateRange' => 0.0,
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus == '0' || $AssignStatus == '1') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($AssignStatus == '2') {
                    $amounts['AssignApprovedAmount'] += $PaidAmnt;
                }
                // need changes hear becuase hear Expense payment not present in fin_all_pay_request 
                if ($BankTranscDate > '2024-01-01' && $request_for != 'Expense') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                } else if ($BankTranscDate > '2024-01-01' && $request_for == 'Expense') {
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck1 = "SELECT a.created_on AS payreq_dt FROM exp_payment_request a  WHERE a.id = '$PayRequestId' OR a.req_no = '$PayRequestNum'";
                        $sqlCheckResult1 = mysqli_query($con, $sqlCheck1);
                        if ($sqlCheckResult1) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult1)) {
                                $payreq_dt1 = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt1 > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }

    $vendorAssignment = calculateAssignedAmounts('fin_payment_entry_vendor', 'Vendor', 'r.transac_amt', " AND x.prjct_name ='$p_id'  ", $con); //AND x.subprjct_nm ='$Sp_id'
    $AssignAllAmountSubprj += $vendorAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $vendorAssignment['AssignPendingAmount'];
    $AssSpjV = $vendorAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $vendorAssignment['AssignApprovedAmount'];

    $OtherAssignment = calculateAssignedAmounts('fin_payment_entry_others', 'Others', 'r.transac_amt', " AND x.prj_name ='$p_id'  ", $con); //AND x.sprj_name ='$Sp_id'
    $AssignAllAmountSubprj += $OtherAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $OtherAssignment['AssignPendingAmount'];
    $AssSpjOth = $OtherAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $OtherAssignment['AssignApprovedAmount'];

    $TransAssignment = calculateAssignedAmounts('fin_payment_entry_transporter', 'Transporter', 'r.transac_amt', " AND x.prjctnm ='$p_id'  ", $con); //AND x.subprjnm ='$Sp_id'
    $AssignAllAmountSubprj += $TransAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $TransAssignment['AssignPendingAmount'];
    $AssSpjT = $TransAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $TransAssignment['AssignApprovedAmount'];

    // Supplier part Removed From hear as the Supplier payment request have some different approach (One payment request having sub-payment child payments) #sree 14-02-2025

    $RentAssignment = calculateAssignedAmounts('fin_payment_entry_rent', 'Rent', 'r.transac_amt', " AND x.prjct ='$p_id' ", $con); //AND x.sub_prj ='$Sp_id'
    $AssignAllAmountSubprj += $RentAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $RentAssignment['AssignPendingAmount'];
    $AssSpjR = $RentAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $RentAssignment['AssignApprovedAmount'];

    $ExpBymeAssignment = calculateAssignedAmounts('fin_payment_entry_expense', 'Expense', 'r.transac_amt', " AND x.prjct ='$p_id'  ", $con); //AND x.sub_prjct ='$Sp_id'
    $AssignAllAmountSubprj += $ExpBymeAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $ExpBymeAssignment['AssignPendingAmount'];
    $AssSpjE = $ExpBymeAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $ExpBymeAssignment['AssignApprovedAmount'];

    // New Type of Supplier payment Reuqst Assign and banking import Checking #Sree 14-02-2025-----x-x-x-x-x-x-x-x--x-x-x-x--x-x-x-x--x
    $fin_payment_request_supplier_pr = []; // pending to banking import payment request ID's (payreq_id)
    $fin_payment_request_supplier_transport = []; // pending to banking import payment request ID's (payreq_id)
    $BankingImpPendingAmtSubprj = 0;

    $sqlReqSplr = mysqli_query($con, "SELECT x.pr_num AS mainPayreqNum, y.payreq_id, y.splrnm AS suplrNmid, y.prjctnm, y.sprjctnm, x.payreq_amt AS mainPayReqamnt, x.payreq_status, x.payreq_dt  FROM fin_all_pay_request x  INNER JOIN fin_payment_request_supplier y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Supplier'  AND x.payreq_status = '1'  AND y.prjctnm = '$p_id'  AND x.payreq_dt > '2024-01-01'  GROUP BY y.payreq_id "); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqSplr) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqSplr)) {
            $mainPayreqNum = $fetchReq->mainPayreqNum;
            $payreq_id = $fetchReq->payreq_id;
            $mainPayReqamnt = $fetchReq->mainPayReqamnt;

            if ($payreq_id) {
                // Fetch supplier requests
                $sql_pr = mysqli_query($con, "SELECT payreq_id, sreqnum, po_num, subprjid, reqamt  FROM fin_payment_request_supplier_pr  WHERE payreq_id = '$payreq_id'  AND reqamt != '0' ");

                while ($fetch_pr = mysqli_fetch_array($sql_pr)) {
                    $sreqnum = $fetch_pr['sreqnum'];
                    $reqamt = $fetch_pr['reqamt'];

                    if (!empty($sreqnum) && $reqamt > 0) {
                        // Check if request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x  INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id  INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id  WHERE x.preqnum = '$sreqnum'  AND x.pay_approval_stat NOT IN ('3','6')  AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $reqamt;
                            $fin_payment_request_supplier_pr[] = [
                                'reqNum' => $sreqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
                $sql_tr = mysqli_query($con, "SELECT payreq_id, streqnum, trans_req  FROM fin_payment_request_supplier_transport  WHERE trans_req != 0  AND payreq_id = '$payreq_id' ");
                while ($fetch_tr = mysqli_fetch_array($sql_tr)) {
                    $streqnum = $fetch_tr['streqnum'];
                    $trans_req = $fetch_tr['trans_req'];

                    if (!empty($streqnum) && $trans_req > 0) {
                        // Check if transport request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE x.preqnum = '$streqnum' AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $trans_req;
                            $fin_payment_request_supplier_transport[] = [
                                'reqNum' => $streqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
            }
        }
    }

    $AssSpjSu = '';
    $sqlAssignPenSplr = mysqli_query($con, "SELECT b.transac_amt, x.pay_approval_stat FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE y.prj_name = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit'"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenSplr) > 0) {
        while ($fetchAssign = mysqli_fetch_object($sqlAssignPenSplr)) {
            $transac_amt = $fetchAssign->transac_amt;
            $pay_approval_stat = $fetchAssign->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
                $AssSpjSu = $transac_amt;
            } else if ($pay_approval_stat == '2') {
                $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // End of new Supplier payment Request Assign and banking impoprt chekcing----------------x-x-x-x-x--x-x-x-x--x-x--x

    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='LC_Processing' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt,x.prj_id,x.subprj_id,x.totl_amt_discunt,x.aproval_status FROM `fin_lc_discunt` x WHERE x.aproval_status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $lcd_uniqueId = $fetchReq->lcd_uniqueId;
            $lc_no_id = $fetchReq->lc_no_id;
            $totl_amt_discunt = $fetchReq->totl_amt_discunt;
            $aproval_status = $fetchReq->aproval_status;
            $created_dt = $fetchReq->created_dt;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $lcd_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$lcd_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }

    $sqlReqChq = mysqli_query($con, "SELECT x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount as chqIssueAmount, x.created_on AS chqReqEntCretDt , y.no_ofchq, z.chquniqnm, x.approvestatus FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) WHERE x.approvestatus !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $chqIssueEntryId = $fetchReq->chqIssueEntryId;
            $chqIssueAmount = $fetchReq->chqIssueAmount;
            $no_ofchq = $fetchReq->no_ofchq;
            $chquniqnm = $fetchReq->chquniqnm;
            $aproval_status = $fetchReq->approvestatus;
            $created_dt = $fetchReq->chqReqEntCretDt;

            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $chqIssueAmount;
            } else if ($aproval_status == '1' && $chqIssueEntryId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND y.chqno ='$chqIssueEntryId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $chqIssueAmount;
                }
            }
        }
    };

    $sqlAssignPenCheAssignEnt = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenCheAssignEnt) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenCheAssignEnt)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;
            $chqissueEntid = $fetchAssignLc->chqno;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }


    $variables['sprjTotPaidBalance'] = $AssignApprovedAmountSubprj;

    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $AssignPendingAmountSubprj;   // Pending to Assign

    $variables['sprjReqBankingImpPending'] = $variables['sprjReqApprovAmount'] - $AssignAllAmountSubprj;  // Banking Import Pending
    if ($variables['sprjReqBankingImpPending'] < 0) $variables['sprjReqBankingImpPending'] = 0;
    $variables['sprjReqBankingImpPending'] += $BankingImpPendingAmtSubprj; // Supplier payment Request banking import adding 

    $variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'];


    $sprjCrBalanceQ = mysqli_query($con, "SELECT SUM(a.tot_EI_amnt) as collection_amount FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$p_id' "); //AND a.sp_id = '$Sp_id'

    if ($sprjCrBalanceQ) {
        $result = mysqli_fetch_object($sprjCrBalanceQ);  // Fetch the result directly as an object
        if ($result) {
            $variables['totalCollAmt'] = $result->collection_amount;  // Assign the collection amount to the variable
        } else {
            $variables['totalCollAmt'] = 0;  // In case no rows are returned, set to 0
        }
    } else {
        $variables['totalCollAmt'] = 0;
    }

    $sprjWiseDRCRBalance = ($variables['totalCollAmt'] - ($variables['sprjTotPaidBalance']));
    $variables['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $variables['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    $OverAllBalance = ($sprjWiseDRCRBalance - $variables['TotImpsBalanceSubPrjBasis']) + $variables['credit_amount'];
    if ($OverAllBalance > $variables['project_value']) {
        if ($variables['credit_type'] == '3') {
            $OverAllBalance =  $variables['credit_amount'];
        } else {
            $OverAllBalance =  $variables['project_value'];
        }
    }
    $variables['GrandTotSuprjBalance'] = $OverAllBalance;
    $variables['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    $variables['fin_payment_request_supplier_pr'] = $fin_payment_request_supplier_pr; // Penidng banking import Array sending only for Suplr testing purpose
    $variables['fin_payment_request_supplier_transport'] = $fin_payment_request_supplier_transport; // Penidng banking import Array sending only for Suplr testing purpose

    // Return response
    $variables['AssSpjV']   = $AssSpjV;
    $variables['AssSpjOth'] = $AssSpjOth;
    $variables['AssSpjT']   = $AssSpjT;
    $variables['AssSpjR']   = $AssSpjR;
    $variables['AssSpjE']   = $AssSpjE;
    $variables['AssSpjSu']  = $AssSpjSu;
    echo json_encode($variables);
} else if ($action == "getProjectReportValueNew") {
    $p_id = $_POST['p_id'];
    $cutoff_date = '2024-01-01';

    // (Optional: If you still need the 'edit mode' extra condition from your original code, you can add it here)
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        if (isset($_POST['requestType']) && $_POST['requestType'] != '') {
            if ($_POST['requestType'] == 'Vendor') {
                $extraConditionV  = " AND x.pay_request_id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Supplier') {
                $extraConditionS  = " AND x.pay_request_id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Others') {
                $extraConditionO  = " AND x.pay_request_id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Transporter') {
                $extraConditionT  = " AND x.pay_request_id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Expense') {
                $extraConditionE  = " AND id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Cheque') {
                $extraConditionChq  = " AND id !='$editpageId' ";
            } else if ($_POST['requestType'] == 'Bill_Discounting') {
                $extraConditionBD  = " AND x.id !='$editpageId' ";
            }
        }
    } else {
        $extraConditionV = '';
        $extraConditionS = '';
        $extraConditionO = '';
        $extraConditionT = '';
        $extraConditionE = '';
        $extraConditionChq = '';
        $extraConditionBD = '';
    }


    // Project Valuation
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id'  AND `approve_status` = 1 ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->totProjectValue;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query to get the Sub-project Wise credit Limit amount (Approved and Active)
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`,`credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE()  AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
        $variables['credit_type'] = $res->credit_type;
    } else {
        $variables['credit_amount'] = '0.00';
        $variables['credit_type'] = '';
        $variables['CrLimitID'] = 0;
    }

    // This is implemented newly 02-03-2026 as If manully credit limit provided then after project value declare it will treated as Experied
    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') {
        $variables['credit_amount'] = '0.000';
    }


    // Collection Amount Fetching New type
    // $sprjCrBalanceQ = mysqli_query($con, "SELECT SUM(a.tot_EI_amnt) as collection_amount FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$p_id' "); // Old one Commented as per the Gayatri mam 

    $variables['totalCollAmt'] = 0;
    $sprjCrBalanceQ = mysqli_query($con, "SELECT  x.id AS payEntryId, x.pmt_no, x.preqnum, x.trnsc_type, x.orgnsn_name, x.trnscto, x.pay_approval_stat, y.id AS CollEntryId, y.debtor_typ, y.clientnm, y.prj_id, y.subprj_id, y.collection_approve, z.transac_dt, z.transac_amt FROM fin_payment_entry x INNER JOIN fin_payment_entry_collection y  ON x.id = y.payent_id INNER JOIN fin_banking_imports z  ON x.bnkimprt_id = z.id WHERE x.pay_approval_stat = '2' AND y.prj_id = '$p_id' ");

    if ($sprjCrBalanceQ) {
        while ($row = mysqli_fetch_assoc($sprjCrBalanceQ)) {

            $collection_approve = $row['collection_approve'];
            $transac_amt = $row['transac_amt'];
            $payEntryId = $row['payEntryId'];

            if ($collection_approve != '7') {
                $variables['totalCollAmt'] += $transac_amt ?? 0;
            } else {

                $subCollectionQuery = mysqli_query($con, " SELECT  x.cash_rcv, x.deduction FROM coll_collection x INNER JOIN fin_payment_entry y  ON x.payment_id = y.id WHERE y.id = '$payEntryId'  AND y.pay_approval_stat = '2'  AND x.collection_approve = '7' ");

                if ($subCollectionQuery) {
                    while ($rowe34 = mysqli_fetch_assoc($subCollectionQuery)) {
                        $cash_rcv = $rowe34['cash_rcv'];
                        $deduction = $rowe34['deduction'];
                        $variables['totalCollAmt'] += ($cash_rcv + $deduction);
                    }
                }
            }
        }
    }


    // 1. Initialize the Master Output Array (The Debug Ledger)
    $response = [
        'totals' => [
            'A_GrandTotalPending' => 0,
            'B_PendingRequests' => 0,
            'C_PendingBankingImport' => 0,
            'D_PendingAssignment' => 0,
            'G_ApprovedAssignment' => 0,
            'H_PendingChequeEntry' => 0,
            'I_ApprovedChequeEntryNotIssued' => 0,
        ],

        'debug_ledger' => [
            'B_PendingRequests_Details' => [],
            'C_PendingBankingImport_Details' => [],
            'D_PendingAssignment_Details' => [],
            'E_PendingChequeEntry_Details' => [],
            'F_ApprovedChequeEntryNotIssued_Details' => ['Not Devloped'], // Not used Yet 
        ],
        'ProjectDtls' => [
            'project_value' => $variables['project_value'],
            'credit_amount' => $variables['credit_amount'],
            'CrLimitID' => $variables['CrLimitID'],
            'credit_type' => $variables['credit_type'],
            'totalCollAmt' => $variables['totalCollAmt'],
        ],
    ];

    /**
     * Standard Function to fetch standard Payment Requests (Vendor, Others, Transporter, Supplier, Rent)
     */
    function processStandardRequests($con, $p_id, $sector_name, $join_table, $project_col, $amount_col, $extraCondition, &$response)
    {
        global $cutoff_date;

        $response['debug_ledger']['B_PendingRequests_Details'][$sector_name] = [];
        $response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name] = [];

        $sql = "SELECT 
                x.pay_request_id, 
                x.pr_num, 
                x.payreq_dt, 
                x.payreq_status, 
                $amount_col AS request_amount 
            FROM fin_all_pay_request x 
            INNER JOIN $join_table y ON y.payreq_id = x.pay_request_id 
            WHERE x.request_for = '$sector_name' 
            AND x.payreq_status != '6' $extraCondition
            AND $project_col = '$p_id'";

        $query = mysqli_query($con, $sql);

        if ($query) {
            while ($row = mysqli_fetch_object($query)) {
                $status = $row->payreq_status;
                $amount = (float)$row->request_amount;
                $req_date = $row->payreq_dt;

                $debug_log = [
                    'pay_request_id' => $row->pay_request_id,
                    'pr_num' => $row->pr_num,
                    'amount' => $amount,
                    'date' => $req_date,
                    'status_code' => $status
                ];

                if ($status != '1') {
                    $response['totals']['B_PendingRequests'] += $amount;
                    $response['debug_ledger']['B_PendingRequests_Details'][$sector_name][] = $debug_log;
                } else if ($status == '1' && $req_date > $cutoff_date) {
                    $response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name][] = $debug_log;
                }
            }
        }
    }

    // 2. Execute the standardized fetches!
    processStandardRequests($con, $p_id, 'Vendor', 'fin_payment_request_vendor', 'y.prjnm', 'x.payreq_amt', $extraConditionV, $response);
    processStandardRequests($con, $p_id, 'Others', 'fin_payment_request_others', 'y.prjid', 'x.payreq_amt', $extraConditionO, $response);
    processStandardRequests($con, $p_id, 'Transporter', 'fin_payment_request_transporter', 'y.prjid', 'x.payreq_amt', $extraConditionT, $response);
    processStandardRequests($con, $p_id, 'Supplier', 'fin_payment_request_supplier', 'y.prjctnm', 'x.payreq_amt', $extraConditionS, $response);
    processStandardRequests($con, $p_id, 'Rent', 'fin_payment_request_rent_details', 'y.p_id', 'y.rate', "", $response);


    // --- 1. EXPENSE REQUESTS ---
    $response['debug_ledger']['B_PendingRequests_Details']['Expense'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'] = [];

    $sql_exp = "SELECT id, req_no, created_on, is_approve_show, total_amount 
            FROM exp_payment_request 
            WHERE project_id = '$p_id' AND is_approve_show != '6' $extraConditionE";
    $query_exp = mysqli_query($con, $sql_exp);

    if ($query_exp) {
        while ($row = mysqli_fetch_object($query_exp)) {
            $amount = (float)$row->total_amount;
            $status = $row->is_approve_show;
            $req_date = $row->created_on;

            $debug_log = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->req_no,
                'amount' => $amount,
                'date' => $req_date,
                'status_code' => $status
            ];

            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Expense'][] = $debug_log;
            } else if ($status == '1' && $req_date > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'][] = $debug_log;
            }
        }
    }


    // --- 2. LC DISCOUNTING ---
    $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'] = [];

    $sql_lc = "SELECT id, lcd_uniqueId, created_dt, aproval_status, totl_amt_discunt 
           FROM fin_lc_discunt 
           WHERE prj_id = '$p_id' AND aproval_status != '6'";
    $query_lc = mysqli_query($con, $sql_lc);

    if ($query_lc) {
        while ($row = mysqli_fetch_object($query_lc)) {
            $amount = (float)$row->totl_amt_discunt;
            $status = $row->aproval_status;
            $req_date = $row->created_dt;

            $debug_log = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->lcd_uniqueId,
                'amount' => $amount,
                'date' => $req_date,
                'status_code' => $status
            ];

            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->lcd_uniqueId != '' && $req_date > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'][] = $debug_log;
            }
        }
    }


    // --- 3. CHEQUE ISSUE ENTRIES ---
    $response['debug_ledger']['B_PendingRequests_Details']['Cheque'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'] = [];

    $sql_chq = "SELECT x.id, x.chqno as chqNoId, x.reqno as reqNoId, x.created_on, x.approvestatus, x.amount 
            FROM chqissueentry x
            INNER JOIN chq_rqentry z ON x.reqno = z.id 
            WHERE x.prj_id = '$p_id' AND x.approvestatus != '6' AND COALESCE(x.chq_cncl_rtrn_typeReq, '0') != '1'";
    $query_chq = mysqli_query($con, $sql_chq);

    if ($query_chq) {
        while ($row = mysqli_fetch_object($query_chq)) {
            $amount = (float)$row->amount;
            $status = $row->approvestatus;
            $req_date = $row->created_on;

            $debug_log = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->chq_request_number,
                'amount' => $amount,
                'date' => $req_date,
                'status_code' => $status
            ];

            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Cheque'][] = $debug_log;
            } else if ($status == '1' && $row->id != '' && $req_date > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'][] = $debug_log;
            }
        }
    }

    // Cheque Entry Puja mam code pasted hear
    $sqlReqChq = mysqli_query($con, "SELECT `id` AS chqReqId,`amount` AS chqReqAmount, `prjct`, `subprjct`, `aprvl_status`,`chquniqnm`,created_on AS chqReqCreatedAt FROM `chq_rqentry` WHERE `prjct`='$p_id' AND `aprvl_status` NOT IN ('6','1') $extraConditionChq ");
    if (mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {

            $amount = (float)$fetchReq->chqReqAmount;
            $status = $fetchReq->aprvl_status;
            $req_date = $fetchReq->chqReqCreatedAt;

            $debug_log = [
                'pay_request_id' => $fetchReq->chqReqId,
                'pr_num' => $fetchReq->chquniqnm,
                'amount' => $amount,
                'date' => $req_date,
                'status_code' => $status
            ];

            if ($status != '1') {
                $response['totals']['H_PendingChequeEntry'] += $amount;
                $response['debug_ledger']['E_PendingChequeEntry_Details']['ChequeEntry'][] = $debug_log;
            }
        }
    }
    // Cheque entry puja mam code pasted hear
    $sqlReqChq1 = mysqli_query($con, "SELECT r.id, r.amount, c.id AS isuChqId, c.reqno, SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN 1 ELSE 0 END) AS cntNot6,  SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6, COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN c.amount ELSE 0 END), 0) AS issuedAmount FROM chq_rqentry r LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$p_id' WHERE r.prjct = '$p_id' AND r.aprvl_status = '1' GROUP BY r.id ");

    $requestPending = 0;
    while ($fetch = mysqli_fetch_object($sqlReqChq1)) {

        if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
            $requestPending += $fetch->amount;
            continue;
        }

        if ($fetch->cntNot6 > 0 && $fetch->cnt6 == 0) {
            $remaining = $fetch->amount - $fetch->issuedAmount;
            if ($remaining <= 0) continue;
            $requestPending += $remaining;
            continue;
        }

        if ($fetch->cntNot6 > 0 && $fetch->cnt6 > 0) {
            $remaining = $fetch->amount - $fetch->issuedAmount;
            if ($remaining <= 0) continue;
            $requestPending += $remaining;
            continue;
        }

        $requestPending += $fetch->amount;
    }

    $response['totals']['I_ApprovedChequeEntryNotIssued'] += $requestPending;


    // --- 4. Trade Discouting ---
    $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'] = [];

    $sql_TD = "SELECT x.id,x.discount_req_no,x.finacer_id,x.prj_id,x.subprj_id,x.request_amount,x.status,x.created_on
           FROM fin_rxil_discounting x
           WHERE x.prj_id = '$p_id' AND x.status != '6' $extraConditionBD";
    $query_TD = mysqli_query($con, $sql_TD);

    if ($query_TD) {
        while ($row = mysqli_fetch_object($query_TD)) {
            $amount = (float)$row->request_amount;
            $status = $row->status;
            $req_date = $row->created_on;

            $debug_log = [
                'pay_request_id' => $row->id,
                'pr_num' => $row->discount_req_no,
                'amount' => $amount,
                'date' => $req_date,
                'status_code' => $status
            ];

            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->discount_req_no != '' && $req_date > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'][] = $debug_log;
            }
        }
    }



    // ==========================================
    // STEP 3: ASSIGNMENTS & CROSS-REFERENCING
    // ==========================================

    /**
     * Standard Function to check assignments and cross-reference the Banking Import holding pen.
     */
    function processAssignments($con, $p_id, $trnscto_name, $ledger_key, $join_table, $project_col, &$response)
    {
        $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key] = [];

        $sql = "SELECT 
                x.id AS entry_id, 
                x.preqnum, 
                x.pay_approval_stat, 
                z.transac_amt, 
                z.transac_dt,
                y.*
            FROM fin_payment_entry x 
            INNER JOIN $join_table y ON y.payent_id = x.id 
            INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id 
            WHERE x.trnsc_type = 'Debit' 
            AND x.trnscto = '$trnscto_name' 
            AND x.pay_approval_stat NOT IN ('3', '6', '4') 
            AND y.$project_col = '$p_id'";

        $query = mysqli_query($con, $sql);

        if ($query) {
            while ($row = mysqli_fetch_array($query)) {
                $status = $row['pay_approval_stat'];
                $amount = (float)$row['transac_amt'];
                $preqnum = $row['preqnum'];

                if ($trnscto_name == 'Cheque') {
                    $pay_rqst_id = isset($row['chqno']) ? $row['chqno'] : '';
                } else {
                    $pay_rqst_id = isset($row['pay_rqst_id']) ? $row['pay_rqst_id'] : '';
                }

                // --- 1. LOG PENDING ASSIGNMENTS [D] ---
                if ($status == '0' || $status == '1') {
                    $response['totals']['D_PendingAssignment'] += $amount;
                    $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key][] = [
                        'entry_id' => $row['entry_id'],
                        'preqnum' => $preqnum,
                        'amount' => $amount,
                        'date' => $row['transac_dt'],
                        'status' => 'Pending Assignment'
                    ];
                }

                // Track Approved Assignments
                if ($status == '2') {
                    $response['totals']['G_ApprovedAssignment'] += $amount;
                }

                // --- 2. CROSS-REFERENCE BANKING IMPORTS [C] ---
                if (isset($response['debug_ledger']['C_PendingBankingImport_Details'][$ledger_key])) {
                    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'][$ledger_key] as $key => $pending_req) {
                        $match_found = false;

                        if ($trnscto_name == 'Cheque') {
                            $match_found = !empty($pay_rqst_id) && $pending_req['pay_request_id'] == $pay_rqst_id;
                        } else {
                            $match_found =
                                (!empty($preqnum) && $pending_req['pr_num'] == $preqnum) ||
                                (!empty($pay_rqst_id) && $pending_req['pay_request_id'] == $pay_rqst_id);
                        }

                        if ($match_found) {
                            unset($response['debug_ledger']['C_PendingBankingImport_Details'][$ledger_key][$key]);
                        }
                    }
                    $response['debug_ledger']['C_PendingBankingImport_Details'][$ledger_key] = array_values($response['debug_ledger']['C_PendingBankingImport_Details'][$ledger_key]);
                }
            }
        }
    }

    // Execute the Assignments! 
    processAssignments($con, $p_id, 'Vendor', 'Vendor', 'fin_payment_entry_vendor', 'prjct_name', $response);
    processAssignments($con, $p_id, 'Others', 'Others', 'fin_payment_entry_others', 'prj_name', $response);
    processAssignments($con, $p_id, 'Transporter', 'Transporter', 'fin_payment_entry_transporter', 'prjctnm', $response);
    processAssignments($con, $p_id, 'Supplier', 'Supplier', 'fin_payment_entry_supplier', 'prj_name', $response);
    processAssignments($con, $p_id, 'Rent', 'Rent', 'fin_payment_entry_rent', 'prjct', $response);
    processAssignments($con, $p_id, 'Expense', 'Expense', 'fin_payment_entry_expense', 'prjct', $response);
    processAssignments($con, $p_id, 'LC_Processing', 'LC_Discounting', 'fin_payment_entry_lc', 'prj_id', $response);
    processAssignments($con, $p_id, 'Cheque', 'Cheque', 'fin_payment_entry_chq', 'prj_id', $response);
    processAssignments($con, $p_id, 'Bill_Discounting', 'Bill_Discounting', 'fin_payment_entry_rxil', 'prj_id', $response);


    // ==========================================
    // STEP 4: CALCULATE FINAL TOTALS
    // ==========================================

    // Sum up the amounts left in the C ledger.
    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'] as $sector => $requests) {
        foreach ($requests as $req) {
            $response['totals']['C_PendingBankingImport'] += $req['amount'];
        }
    }

    // Calculate the Grand Total [A]
    $response['totals']['A_GrandTotalPending'] =
        $response['totals']['B_PendingRequests'] +
        $response['totals']['H_PendingChequeEntry'] +
        $response['totals']['I_ApprovedChequeEntryNotIssued'] +
        $response['totals']['C_PendingBankingImport'] +
        $response['totals']['D_PendingAssignment'];

    // Safely cast variables to float to prevent PHP comparison bugs
    $totalCollAmt = (float)($variables['totalCollAmt'] ?? 0);
    $G_ApprovedAssignment = (float)$response['totals']['G_ApprovedAssignment'];
    $A_GrandTotalPending = (float)$response['totals']['A_GrandTotalPending'];
    $credit_amount = (float)$variables['credit_amount'];
    $project_value = (float)$variables['project_value'];
    $credit_type = $variables['credit_type'];

    // Calculate Dr/Cr Balances
    $sprjWiseDRCRBalance = $totalCollAmt - $G_ApprovedAssignment;
    $response['totals']['sprjWiseDRCRBalance']  = $sprjWiseDRCRBalance;
    $response['totals']['sprjWiseDRCRBalance_sw']  = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    // Base Calculation for Overall Balance
    $OverAllBalance = ($sprjWiseDRCRBalance - $A_GrandTotalPending) + $credit_amount;

    if ($OverAllBalance > 0) {
        $max_limit = 0;

        if ($project_value > 0) {
            $max_limit = $project_value; // Cap at project value
        } else if ($project_value == 0 && $credit_type == '3') {
            $max_limit = $credit_amount; // Cap at credit limit if manually provided
        }
        if ($max_limit > 0 && $OverAllBalance > $max_limit) {
            $OverAllBalance = $max_limit;
        }
    }
    // If the OverAllBalance is negative, it simply bypasses the `if` block and remains negative!

    $response['totals']['GrandTotSuprjBalance']  = $OverAllBalance;
    $response['totals']['GrandTotSuprjBalance_SW']  = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    // Add ProjectDtls section for DD payment form
    $response['ProjectDtls']['project_value'] = $variables['project_value'];
    $response['ProjectDtls']['credit_amount'] = $variables['credit_amount'];
    $response['ProjectDtls']['CrLimitID'] = $variables['CrLimitID'];

    // Output the final JSON Payload
    echo json_encode($response);
} else if ($action == "SubPrjCrlView") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $cr_limit_id = $_POST['variable1'];
    $prjnmId = $_POST['variable2'];
    $subPrjId = $_POST['variable3'] ?? '';

    // Fetch project credit limit details
    $qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
    $data = mysqli_fetch_object($qry);
    $rows = mysqli_num_rows($qry);
    if ($rows <= 0) {
        echo "<h3 class='text-center'>No data found</h3>";
    } else {
        $stageNo = $data->stageNo;
        $statusLi = $data->status;
        $created_by23 = $data->created_by;

        // Fetch project name
        // $subprjname = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$data->sprjid");
        $project_name = $db->shownamefromidAlt('pname', 'prj_project', "id=$data->project_id");

        // Fetch history
        $qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'"); ?>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body" style="padding:16px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" name="project_name" class="form-control" value="<?php echo $project_name; ?>" readonly>
                        </div>
                    </div>
                    <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Sub-Project Name</label>
                            <input type="text" id="Suproject_name" name="Suproject_name" class="form-control" value="<?php echo $subprjname; ?>" readonly>
                        </div>
                    </div> -->

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prj_val">Project Value</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="prj_val" name="prj_val" class="form-control" value="<?php echo $data->Orginal_value; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_prcnt">Credit Percentage</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                <input type="text" id="credit_prcnt" name="credit_prcnt" class="form-control" value="<?php echo $data->credit_prcnt; ?>%" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_amount">Credit Limit Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="credit_amount" name="credit_amount" class="form-control" value="<?php echo $data->credit_amount; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stdate">From Date</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="stdate" name="stdate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->form_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="endate">To Date (Expiry Date)</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="endate" name="endate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->exp_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head  clearfix  bg-dark">
                <h5 class=" fw-bolder ml-1">Action History</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Remark</th>
                                <th class="text-center">Approved By</th>
                                <th class="text-center">Approved Date</th>
                                <th class="text-center">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($history = mysqli_fetch_object($qry_history)) {

                                $approve_by = $history->approve_by;
                                $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                $status = $history->status;
                                if ($status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($status == 0) {
                                    $messg =  "Pending";
                                    $color = "#ffb019";
                                } else if ($status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td class="text-center"><?php echo $history->msg; ?></td>
                                    <td class="text-center"><?php echo $history->remark; ?></td>
                                    <td class="text-center"><?php echo $fullanme; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($history->approve_date)); ?></td>
                                    <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php
    }
} else if ($action == "jo_details") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $j_no = $_POST['j_no'];
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'];
    $v_id = $_POST['v_id'];

    $jobalanceQ = mysqli_query($con, "SELECT a.id, a.proj_id, a.vendor, a.uniqval, a.jon,a.joborder_type, a.second_stage_approve, b.id, b.sub_proj_id, b.work_descp, SUM(b.total) AS Joval FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id' AND a.jon='$j_no'  GROUP BY a.jon");

    $result = mysqli_fetch_object($jobalanceQ);
    if ($result) {
        $jobOrderValue = $result->Joval ?: '0.00';
        $uniCode = $result->uniqval;
        $joborder_type = $result->joborder_type;
    } else {
        $jobOrderValue = '0.00';
        $uniCode = 0;
        $joborder_type = 0;
    }
    $organisation_id = $db->shownamefromidAlt("orgn", "prj_joborder_req", "jon='$j_no'");
    $orgNm = $db->shownamefromidAlt("organisation", "prj_organisation", "id='$organisation_id'");
    echo json_encode(array('uniCode' => $uniCode, 'joborder_type' => $joborder_type, 'jobOrderValue' => $jobOrderValue, 'orgId' => $organisation_id, 'orgNm' => $orgNm));
} else if ($action == 'sprjDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];

    $H_PendingChequeEntry = $db->formatIndianCurrencySP($_POST['variable2'], '1');
    $I_ApprovedChequeEntryNotIssued = $db->formatIndianCurrencySP($_POST['variable7'], '1');
    $totInprcesAmntSubprjwise = $db->formatIndianCurrencySP($_POST['variable3'], '1');
    $totPenPayreqSubprjWise = $db->formatIndianCurrencySP($_POST['variable4'], '1');
    $totPenPayAsignSubprjWise = $db->formatIndianCurrencySP($_POST['variable5'], '1');
    $totPenBankImpSubprjWise = $db->formatIndianCurrencySP($_POST['variable6'], '1');

    $pname = '';
    $pname_query = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    if ($pname_query && mysqli_num_rows($pname_query) > 0) {
        $re = mysqli_fetch_object($pname_query);
        $pname = $re->pname;
    }
    $spname = '';
    ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount Project Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $totPenPayreqSubprjWise ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Cheque Requests', 'CR0999-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Total Pending Cheque Request </th>
                        <th style="text-align: right;"><?php echo $H_PendingChequeEntry ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Cheque Requests Approved but Cheques Not Yet Issued', 'CR01-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Cheque Requests Approved but Cheques Not Yet Issued </th>
                        <th style="text-align: right;"><?php echo $I_ApprovedChequeEntryNotIssued ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-SP')" class="tot" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th>Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $totPenBankImpSubprjWise ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Assignment', 'PA01-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th>Total Pending Amount For Payment Assign</th>
                        <th style="text-align: right;"><?php echo $totPenPayAsignSubprjWise ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <th class="text-right text-danger" colspan="2">Grand Total In-process Amount </th>
                        <th class="text-danger text-right"><?php echo $totInprcesAmntSubprjwise ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == 'sprjDRCRDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $sprjOveralCollection = $_POST['variable3'];
    $sprjDRCRbalance = $_POST['variable4'];
    $sprjOveralPaidAmount = $_POST['variable5'];

    $pname = '';
    $pname_query = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    if ($pname_query && mysqli_num_rows($pname_query) > 0) {
        $re = mysqli_fetch_object($pname_query);
        $pname = $re->pname;
    }
    $spname = ''; ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example022" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="extractDetails('sprjOveralPaidAmount', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">1</td>
                        <td>Total Payment Paid Amount (Dr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralPaidAmount, '1'); ?>
                        </td>

                    </tr>
                    <tr onclick="extractDetails('sprjOveralCollection', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">2</td>
                        <td>Total Income Balance from Collection (Cr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralCollection, '1'); ?>
                        </td>

                    </tr>
                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <td colspan="2" class="tot text-right" style="cursor: pointer;">Overall Balance <?Php echo $sprjDRCRbalance >= 0 ? '(Cr)' : '(Dr)'; ?></td>
                        <td style="text-align: right; font-weight: bold; color: <?php echo $sprjDRCRbalance >= 0 ? 'green' : 'red'; ?>">
                            <?php echo $db->formatIndianCurrencySP($sprjDRCRbalance, '1'); ?>
                        </td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == 'getSubdetails') { // Complet Done
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $subdtlstype = $_POST['variable3'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;

    function checkValue($value)
    {
        return (isset($value) && trim($value) !== '') ? $value : 'Not Available';
    }

    // $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    // $re2 = mysqli_fetch_object($spname);
    // $spname = $re2->spname;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname;  
                                                                ?></strong> -->
                            </td>
                            <td>
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" onclick="ExcelDownlod_getSubdetails('<?php echo $subdtlstype; ?>',<?php echo $prjnm; ?>,<?php //echo $subPrj; 
                                                                                                                                                            ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: red;"></i></a>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <style>
            #example962 tr td,
            #example962 tr th {
                vertical-align: middle;
            }

            #example962::-webkit-scrollbar {
                width: 8px;
            }

            #example962::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example962::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example962 tr th {
                background-color: #dad9d1;
            }
        </style>
        <div class="panel-body p-0 table-responsive" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subdtlstype == 'sprjOveralPaidAmount') {  ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Request For</th>
                            <th class="text-center" style="width:200px">Request Number</th>
                            <th class="text-center">Assign to (Payee Name)</th>
                            <th class="text-center">Assign Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Status Details</th>
                            <th class="text-center">Assign Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php

                        function calculateAssignedAmounts($table, $request_for, $prjandsprj, $paid_amount_column, $con)
                        {
                            $sql = "SELECT  x.id AS EntId, x.$paid_amount_column AS PaidAmntDTL, $prjandsprj, r.transac_amt as PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.payee_nm, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name FROM $table x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('2')";

                            $sqAssignEnt = mysqli_query($con, $sql);
                            $assignments = [];

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {

                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $payee_nm = $res->payee_nm;

                                    $PrjId = $res->PrjId;
                                    $SprjId = $res->SprjId;

                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;

                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;

                                    $prjid = $PrjId;
                                    $sprjid = $SprjId;

                                    // ✅ FIXED VARIABLE
                                    $request_amount = $PayAssignAmnt;

                                    $dtlstable = "payment_assign_cnfm_htry";
                                    $dtlsrefidcol = "parent_id";
                                    $getfield_id = "stat_msg_by";
                                    $dtlsstatuscol = "status";
                                    $tblid = "id";
                                    $refid = $res->EntId;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id = $res->orgnsn_name;

                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, 'stage_remark', 'status');
                                    } else {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, $stat, 'stat_msg_by');
                                    }

                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'payee_nm' => $payee_nm,
                                        'PayRequestNum' => $res->PayRequestNum ? $res->PayRequestNum : 'Not Available',
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'sts_msg' => $status,
                                        'sts_Dtls' => $sts_Dtls,
                                    ];
                                }
                            }

                            return $assignments;
                        }

                        $AssignAllAmountSubprj = 0;

                        $categories = [

                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'prjandsprj' => "x.prjct_name AS PrjId, x.subprjct_nm AS SprjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'"],

                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'prjandsprj' => "x.prj_name AS PrjId, x.sprj_name AS SprjId", 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'"],

                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'prjandsprj' => "x.prjctnm AS PrjId, x.subprjnm AS SprjId", 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'"],

                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'prjandsprj' => "x.prj_name AS PrjId, x.subprjid AS SprjId", 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'"],

                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'prjandsprj' => "x.prjct AS PrjId, x.sub_prj AS SprjId", 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'"],

                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'prjandsprj' => "x.prjct AS PrjId, x.sub_prjct AS SprjId", 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'"],

                            ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'prjandsprj' => "x.prj_id AS PrjId, x.sub_prjct AS SprjId", 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'"],

                            ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'prjandsprj' => "x.prj_id AS PrjId, x.sub_prjct AS SprjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'"],
                            ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'"],
                        ];

                        $sl = 0;

                        foreach ($categories as $category) {

                            // ✅ FIXED CALL (6 params)
                            $assignments = calculateAssignedAmounts(
                                $category['table'],
                                $category['request_for'],
                                $category['prjandsprj'],
                                $category['paid_amount_column'],
                                $con
                            );

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];

                                echo '<tr>
                                        <td class="text-center">' . $sl . '</td>
                                        <td class="text-center">' . $category['request_for'] . '</td>
                                        <td class="text-center">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                        <td class="text-left">' . $assignment['payee_nm'] . '</td>
                                        <td class="text-center">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                        <td class="text-center">' . $assignment['sts_msg'] . '</td>
                                        <td class="text-center">' . $assignment['sts_Dtls'] . '</td>
                                        <td class="text-right">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                    </tr>';
                            }
                        }

                        ?>
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-right">Grand Total</th>
                            <th colspan="2" class="text-right">
                                <?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            <?php } else if ($subdtlstype == 'sprjOveralCollection') { // Total Received Amount listing Subproject-Wise Filter (Collection)  
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Organisation </th>
                            <th class="text-center">EI Invoice No. </th>
                            <th class="text-center">EI Invoice Date</th>
                            <th class="text-center">Billing From</th>
                            <th class="text-center">Collection Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalCollection = 0;
                        $sl = 0;
                        $sqlcolldf = mysqli_query($con, "SELECT a.id,a.project_id,a.sp_id,a.client_id,a.org_id,a.billing_from,a.EI_inv_no,a.EI_invoice_date,a.tot_EI_amnt FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$prjnm'"); //AND a.sp_id = '$subPrj'
                        if (mysqli_num_rows($sqlcolldf) > 0) {
                            while ($result24 = mysqli_fetch_assoc($sqlcolldf)) {
                                $sl++;
                                $org_id = $result24['org_id'];
                                $orgname = $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$org_id");
                                $EI_inv_no = $result24['EI_inv_no'];
                                $EI_invoice_date = $result24['EI_invoice_date'];
                                $billing_from = $result24['billing_from'];
                                $billing_from = $db->shownamefromidAlt('sname', 'prj_state', "id=$billing_from");
                                $coll_amount = $result24['tot_EI_amnt'];
                                $grandTotalCollection += $coll_amount; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $orgname; ?></td>
                                    <td class="text-center"><?php echo $EI_inv_no; ?></td>
                                    <td class="text-center"><?php echo $EI_invoice_date; ?></td>
                                    <td class="text-center"><?php echo $billing_from; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($coll_amount, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' align='center'>No Record found </td><tr>";
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalCollection, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } ?>
        </div>
    </div>
<?php
} else if ($action == 'DetailsViewofThis') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND z.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }

    if (isset($_POST['revmapEditId']) && $_POST['revmapEditId'] != '') { // this is only used for the Reversemapping while edit 
        $editpageId = mysqli_real_escape_string($con, $_POST['revmapEditId']);
        $extraConditionRevmap  = " AND x.id !='$editpageId' ";
    } else {
        $extraConditionRevmap = '';
    }

    $extraConditionChq = '';
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        if (isset($_POST['requestType']) && $_POST['requestType'] != '') {
            if ($_POST['requestType'] == 'Cheque') {
                $extraConditionChq  = " AND x.id !='$editpageId' ";
            }
        }
    }


    $subAction = isset($_POST['subAction']) ? $_POST['subAction'] : null;
    $vnd_id = isset($_POST['vnd_id']) ? $_POST['vnd_id'] : null;
    $JoId = isset($_POST['JoId']) ? $_POST['JoId'] : null;
    $prjnm = isset($_POST['p_no']) ? $_POST['p_no'] : null;
    $subPrj = isset($_POST['sp_no']) ? $_POST['sp_no'] : null;
    $bmsid = isset($_POST['bmsid']) ? $_POST['bmsid'] : null;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
    $vendor_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id='$vnd_id'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-10 m-0">
                    <?php if ($subAction == 'PR0243-JO' || $subAction == 'PA01-JO' || $subAction == 'PBNK-JO') {
                        echo "Job Order Wise In-Process Amount Details";
                    } else if ($subAction == 'PR0243-SP' || $subAction == 'PA01-SP' || $subAction == 'PBNK-SP') {
                        echo "Sub-Project Wise In-Process Amount Details";
                    } else if ($subAction == 'DDPJO-JO') {
                        echo "Job order wise Pending Direct Debit Payments";
                    } else {
                        echo "Vendor Wise In-Process Amount Details";
                    } ?>
                </div>
                <div class="col-md-2">
                    <div class="list_icon text-right mr-1">
                        <?PHP if ($subAction != 'DDPJO-JO' && $subAction != 'DDP-V' && $subAction != 'PBNK-SP' && ($subAction != 'PR0243-BMS' && $subAction != 'PA01-BMS' && $subAction != 'PBNK-BMS')) { ?>
                            <!-- <a class="btn btn-social-icon"
                                onclick="ExcelDownlod_getSubdetails2('<?php //echo htmlspecialchars($subAction, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>', 
                                                                    '<?php  //echo htmlspecialchars($vnd_id, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>', 
                                                                    '<?php  //echo htmlspecialchars($JoId, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>', 
                                                                    '<?php  //echo htmlspecialchars($prjnm, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>', 
                                                                    '<?php  //echo htmlspecialchars($subPrj, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>', 
                                                                    '<?php  //echo htmlspecialchars($bmsid, ENT_QUOTES, 'UTF-8'); 
                                                                        ?>')"
                                title="Download Excel"> <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: red;"></i>
                            </a> -->
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>
        <style>
            /* Ensure table has a defined height for scrolling */
            #example2 {
                max-height: 400px;
                overflow-y: auto;
            }

            /* Sticky header for #example2 */
            #example2 thead th {
                position: sticky;
                top: 0;
                background-color: #f8f9fa;
                color: #000;
                z-index: 1;
                border-bottom: 2px solid #ddd;
                padding: 8px;
            }

            /* Apply styles only to #example2 */
            #example2 tr td,
            #example2 tr th {
                vertical-align: middle;
            }

            #example2::-webkit-scrollbar {
                width: 8px;
            }

            #example2::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example2::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example2 tr th {
                background-color: #dad9d1;
            }

            hr {
                border-top: 2px dashed darkgreen !important;
            }
        </style>
        <script>
            $(document).ready(function() {
                function breakLineWithSpace(text) {
                    length = 20;
                    let result = [];
                    for (let i = 0; i < text.length; i += length) {
                        result.push(text.substring(i, i + length));
                    }
                    return result.join('<br>'); // Using <br> to create line breaks in HTML
                }
            })
        </script>
        <!--
        PR0243-V  == Payment Request Pending (Vendor)
        JEPR03-V  == Jounranal Expense Request Pending (Jounrla Expense)
        ADI03-V  ==  Adjustment  Request Pending (Adjustment)
        PA01-V  ==   Payment Assignment Pending (Vendor)
        PR0243-JO  == Payment Request Pending (JobOrder)
        PA01-JO  == Payment Assignment Pending (JObOrder)
        PR0243-SP  == Payment Request Pending (Sub-project)
        PA01-SP  == Payment Assignment Pending (Sub-Project)
        PBNK-V  == Banking Import Pending (Vendor)
        PBNK-JO  == Banking Import Pending (JobOrder)
        PBNK-SP  == Banking Import Pending (Sub-project)
        DDPJO-JO  == Direct Debit payment Pending (Job order)
        DDP-V  == Direct Debit payment Pending (Job orde with Ledger)
          -->
        <div class="panel-body p-0" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subAction == 'PR0243-V') {

                $sql34Vendor = mysqli_query($con, "SELECT x.payreq_id,z.request_for,y.vreqnum, x.prjnm,y.subprjid, z.payreq_dt, z.payreq_amt, z.payreq_status,m.fullname FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id INNER JOIN mstr_emp m ON (m.id = z.payreq_by_id) WHERE z.payreq_status NOT IN ('1','6') AND  z.request_for LIKE 'Vendor' AND x.vendornm = '$vnd_id' $extraCondition ");

                $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Others' AND y.`othrhead` = '2' AND y.prtclr='$vnd_id' ");  // mapping done from request

                if (!$sql34Vendor || !$sql34Other) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered submodal" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $vendor_name, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->vreqnum) ? $row->vreqnum : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-left"><?php echo $vendor_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sql34Vendor, $dateFormat, $grandTotalPayReq, $db, $vendor_name, $sl); // Pass reference
                        generateRows($sql34Other, $dateFormat, $grandTotalPayReq, $db, $vendor_name, $sl);  // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'JEPR03-V') {
                $sql34Adj = mysqli_query($con, "SELECT b.ref_no,b.dt,b.organisation,b.total_amount, m.fullname,  a.amount AS sum_for_pendin FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id INNER JOIN mstr_emp m ON (m.id = b.entered_by) WHERE a.expense_reasons = '2' AND a.expense_reasons_subgroup = '$vnd_id' AND b.finl_aprvl IN ('0', '3','9')");

                if (!$sql34Adj) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Expense Total Amt.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Work Vendor Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        while ($row = mysqli_fetch_object($sql34Adj)) {
                            $sl++;
                            $request_for = 'Journal Expense';
                            $payreqnum = $row->ref_no;
                            $payreq_dt = date($dateFormat, strtotime($row->dt));
                            $total_amount = $row->total_amount;
                            $workVendorReqAmt = $row->sum_for_pendin;
                            $grandTotalPayReq += $workVendorReqAmt; // This will now modify the global $grandTotalPayReq
                            $payreq_by = $row->fullname;

                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_for; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-center"><?php echo $payreq_dt; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($total_amount, '1'); ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($workVendorReqAmt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'ADI03-V') {
                $sql34Adj = mysqli_query($con, "SELECT b.adj_no,b.entry_date,b.enterby, a.dbt AS sum_for_pendin FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '2' AND a.dc_typ = '1' AND a.nm = '$vnd_id' AND b.status NOT IN ('1', '6') ");

                if (!$sql34Adj) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Work Vendor Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        while ($row = mysqli_fetch_object($sql34Adj)) {
                            $sl++;
                            $request_for = 'Adjustment Invoice';
                            $payreqnum = $row->adj_no;
                            $payreq_dt = date($dateFormat, strtotime($row->entry_date));
                            $workVendorReqAmt = $row->sum_for_pendin;
                            $grandTotalPayReq += $workVendorReqAmt; // This will now modify the global $grandTotalPayReq
                            $payreq_by = $row->enterby;

                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_for; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-center"><?php echo $payreq_dt; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($workVendorReqAmt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PA01-V') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status Details</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function calculateAssignedAmounts($table, $col_name, $vnd_id, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$grandTotalPayReq, &$dateFormat, &$db)
                        {
                            $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmntR, r.transac_amt as PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.payee_nm, y.confirmation_status,y.confirmation_stage,y.frst_apprv,y.orgnsn_name  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $sl++;
                                    $PaidAmnt = $res->PaidAmnt;
                                    $grandTotalPayReq += $PaidAmnt;
                                    $PayRequestNum = $res->PayRequestNum;
                                    $BankTranscDate = $res->BankTranscDate;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $payee_nm = $res->payee_nm;

                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;
                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;
                                    $prjid = '';
                                    $sprjid = '';
                                    $request_amount = $PaidAmnt;
                                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                                    $dtlsrefidcol = "parent_id"; // history table foreign key
                                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                                    $dtlsstatuscol = "status"; // history table approval status
                                    $tblid = "id"; // primary key of main table
                                    $refid = $res->EntId;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id =  $res->orgnsn_name;
                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, 'stage_remark', 'status');
                                        $status = $status;
                                    } elseif ($stat == '1') {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, $stat, 'stat_msg_by');
                                    }

                                    $BankTranscDate = date($dateFormat, strtotime($BankTranscDate)); ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $request_for; ?></td>
                                        <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                        <td class="text-center"><?php echo $payee_nm; ?></td>
                                        <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                        <td class="text-center text-danger"><?php echo $status; ?></td>
                                        <td class="text-center text-danger"><?php echo $sts_Dtls; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                    </tr>
                        <?php
                                }
                            }
                        }

                        $vendorAmounts = calculateAssignedAmounts('fin_payment_entry_vendor', 'vndrnm', $vnd_id, 'Vendor', 'paid_amnt', '', $con, $sl, $grandTotalPayReq, $dateFormat, $db);
                        $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $vnd_id, 'Others', 'paid_othr_amt', "AND x.othrhd='2'", $con, $sl, $grandTotalPayReq, $dateFormat, $db);

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PR0243-JO') {
                $sql34Vendor = mysqli_query($con, "SELECT x.payreq_id,z.request_for,y.vreqnum, x.prjnm,y.subprjid, z.payreq_dt, z.payreq_amt, z.payreq_status,m.fullname FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id INNER JOIN mstr_emp m ON (m.id = z.payreq_by_id) WHERE z.payreq_status NOT IN ('1','6') AND  z.request_for LIKE 'Vendor' AND x.vendornm = '$vnd_id' AND x.jobodrnum = '$JoId' $extraCondition "); // This extraCondition is only for while eidt so do not remove it (vendor only)

                if (!$sql34Vendor) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->vreqnum) ? $row->vreqnum : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sql34Vendor, $dateFormat, $grandTotalPayReq, $db); // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PA01-JO') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status Details</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function calculateAssignedAmounts($table, $col_name, $vnd_id, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$grandTotalPayReq, &$dateFormat, &$db, $JoId, $extraConditionRevmap)
                        {
                            $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,  r.transac_amt as PaidAmnt,  y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.confirmation_status,y.confirmation_stage,y.frst_apprv, y.orgnsn_name  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $sl++;
                                    $PaidAmnt = $res->PaidAmnt;
                                    $grandTotalPayReq += $PaidAmnt;
                                    $PayRequestNum = $res->PayRequestNum;
                                    $pay_request_id = $res->PayRequestId;
                                    $BankTranscDate = $res->BankTranscDate;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Confirm Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $BankTranscDate = date($dateFormat, strtotime($BankTranscDate));

                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;
                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;
                                    $prjid = '';
                                    $sprjid = '';
                                    $request_amount = $PaidAmnt;
                                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                                    $dtlsrefidcol = "parent_id"; // history table foreign key
                                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                                    $dtlsstatuscol = "status"; // history table approval status
                                    $tblid = "id"; // primary key of main table
                                    $refid = $res->EntId;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id =  $res->orgnsn_name;
                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, 'stage_remark', 'status');
                                        $status = $status;
                                    } elseif ($stat == '1') {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, $stat, 'stat_msg_by');
                                    }


                                    if ($request_for == 'Others') {

                                        $sqlCheckRevmap = mysqli_query($con, "SELECT x.otherPayid,x.revmap_pr_num,x.prtclrId,x.payreq_amt,x.mapto_no,x.status,z.payreq_status,y.oreqnum,z.payreq_dt,z.pay_request_id FROM fin_reversMappingsp x INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE x.status != '6' AND x.othrhead = '2' AND x.prtclrId = '$vnd_id' AND x.mapto_no = '$JoId' $extraConditionRevmap AND (x.pr_num = '$PayRequestNum' OR z.pay_request_id = '$pay_request_id') ");

                                        if ($row2 = mysqli_fetch_assoc($sqlCheckRevmap)) {
                                            $revmap_pr_num = $row2['revmap_pr_num']; ?>
                                            <tr>
                                                <td class="text-center"><?php echo $sl; ?></td>
                                                <td class="text-center"><?php echo 'Others'; ?>
                                                    <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                                    Reverse Mapping (JO)
                                                </td>
                                                <td class="text-center">
                                                    <label class="text-danger"><?php echo breakLineWithSpace($PayRequestNum); ?></label>
                                                    <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                                    <?php echo breakLineWithSpace($revmap_pr_num); ?>
                                                </td>
                                                <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                                <td class="text-left"><?php echo $sts_msg; ?></td>
                                                <td class="text-left"><?php echo $sts_Dtls; ?></td>
                                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo $sl; ?></td>
                                            <td class="text-center"><?php echo $request_for; ?></td>
                                            <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                            <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                            <td class="text-left"><?php echo $sts_msg; ?></td>
                                            <td class="text-left"><?php echo $sts_Dtls; ?></td>
                                            <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                        </tr>
                        <?php
                                    }
                                }
                            }
                        }

                        $vendorAmounts = calculateAssignedAmounts('fin_payment_entry_vendor', 'vndrnm', $vnd_id, 'Vendor', 'paid_amnt', "AND x.jobodr_num='$JoId'", $con, $sl, $grandTotalPayReq, $dateFormat, $db, $JoId, '');
                        $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $vnd_id, 'Others', 'paid_othr_amt', " AND x.othrhd='2'", $con, $sl, $grandTotalPayReq, $dateFormat, $db, $JoId, $extraConditionRevmap);

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } elseif ($subAction == 'PR0243-SP') {

                // Ensure $prjnm is defined
                $prjnm = isset($_POST['p_no']) ? mysqli_real_escape_string($con, $_POST['p_no']) : '';
                $dateFormat = 'd-m-Y';

                $extraConditionV = '';
                $extraConditionS = '';
                $extraConditionO = '';
                $extraConditionT = '';
                $extraConditionE = '';
                $extraConditionBD = '';

                if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
                    $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
                    if (isset($_POST['requestType']) && $_POST['requestType'] != '') {
                        // Because fin_all_pay_request is ALWAYS 'a' now
                        if ($_POST['requestType'] == 'Vendor') {
                            $extraConditionV  = " AND a.pay_request_id !='$editpageId' ";
                        } else if ($_POST['requestType'] == 'Supplier') {
                            $extraConditionS  = " AND a.pay_request_id !='$editpageId' ";
                        } else if ($_POST['requestType'] == 'Others') {
                            $extraConditionO  = " AND a.pay_request_id !='$editpageId' ";
                        } else if ($_POST['requestType'] == 'Transporter') {
                            $extraConditionT  = " AND a.pay_request_id !='$editpageId' ";
                        } else if ($_POST['requestType'] == 'Expense') {
                            $extraConditionE  = " AND a.id !='$editpageId' ";
                        } else if ($_POST['requestType'] == 'Bill_Discounting') {
                            $extraConditionBD  = " AND x.id !='$editpageId' ";
                        }
                    }
                }

                // Array to hold all results
                $combinedResults = [];

                // Define perfectly standardized queries that match Session Logic
                $queries = [
                    "Vendor" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber, a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname, p.vendor_name AS pymmentTo 
                    FROM fin_payment_request_vendor b 
                    INNER JOIN fin_all_pay_request a ON b.payreq_id = a.pay_request_id 
                    LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) 
                    LEFT JOIN prj_vendor p ON (p.id = b.vendornm) 
                    WHERE b.prjnm = '$prjnm' AND a.payreq_status NOT IN ('1','6') $extraConditionV",

                    "Others" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber, b.prtclr, b.othrhead, a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname 
                    FROM fin_all_pay_request a 
                    INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id 
                    LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) 
                    WHERE a.request_for = 'Others' AND b.prjid = '$prjnm' $extraConditionO AND a.payreq_status NOT IN ('1','6')",

                    "Transporter" => "SELECT a.pay_request_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber, a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname, p.transport_name AS pymmentTo 
                    FROM fin_all_pay_request a 
                    INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id 
                    LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) 
                    LEFT JOIN prj_transport p ON (p.id = b.trnsprtnm) 
                    WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' $extraConditionT",

                    "Supplier" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber, a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname, p.supplier_name AS pymmentTo 
                    FROM fin_all_pay_request a 
                    INNER JOIN fin_payment_request_supplier b ON b.payreq_id = a.pay_request_id 
                    LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) 
                    LEFT JOIN prj_supplier p ON (p.id = b.splrnm) 
                    WHERE a.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' $extraConditionS",

                    "Rent" => "SELECT b.payreq_id AS pmtRqId, b.client, a.request_for, a.pr_num AS ReqNumber, a.payreq_dt AS EntryDate, b.rate AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname 
                    FROM fin_payment_request_rent r 
                    INNER JOIN fin_payment_request_rent_details b ON r.id = b.last_rnt_req_id AND r.payreq_id = b.payreq_id 
                    INNER JOIN fin_all_pay_request a ON r.payreq_id = a.pay_request_id 
                    LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) 
                    WHERE a.payreq_status NOT IN ('1','6') AND b.p_id = '$prjnm'",

                    "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber, a.req_for AS pymmentTo, a.is_approve_show, a.total_amount AS ReqAmount, a.req_by AS payreq_by_id, a.created_on AS EntryDate, m.fullname 
                    FROM exp_payment_request a 
                    LEFT JOIN mstr_emp m ON (m.id = a.req_by) 
                    WHERE a.is_approve_show NOT IN ('1','6') $extraConditionE AND a.project_id = '$prjnm'",

                    "Cheque" => "SELECT 'Cheque' AS request_for, x.id as pmtRqId, y.no_ofchq AS ReqNumber, 'Cheque' AS pymmentTo, x.amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on AS EntryDate, m.fullname, x.prps_typ, x.prps_other_nm, x.party_rl_nm  
                    FROM `chqissueentry` x 
                    INNER JOIN chq_bkno_list y ON (x.chqno = y.id) 
                    INNER JOIN chq_rqentry z ON (x.reqno = z.id) 
                    LEFT JOIN mstr_emp m ON (x.created_by = m.id) 
                    WHERE x.approvestatus NOT IN ('1','6') AND x.prj_id = '$prjnm'",

                    "LC_Discounting" => "SELECT 'LC_Discounting' AS request_for, x.id as pmtRqId, x.lcd_uniqueId AS ReqNumber, y.supplier_name AS pymmentTo, x.totl_amt_discunt as ReqAmount, x.created_by AS payreq_by_id, x.created_dt AS EntryDate, m.fullname  
                    FROM `fin_lc_discunt` x 
                    INNER JOIN prj_supplier y ON (x.suplr_id = y.id) 
                    LEFT JOIN mstr_emp m ON (x.created_by = m.id) 
                    WHERE x.aproval_status NOT IN ('1','6') AND x.prj_id = '$prjnm'",

                    "Bill_Discounting" => "SELECT 'Bill_Discounting' AS request_for, x.id as pmtRqId, x.discount_req_no AS ReqNumber, y.companynm AS pymmentTo, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on AS EntryDate, m.fullname  
                    FROM `fin_rxil_discounting` x 
                    INNER JOIN prj_creditor y ON (x.finacer_id = y.id) 
                    LEFT JOIN mstr_emp m ON (x.created_by = m.id) 
                    WHERE x.status NOT IN ('1','6') AND x.prj_id = '$prjnm' $extraConditionBD"
                ];
                // Execute each query and combine results
                foreach ($queries as $sourceName => $query) {
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("<tr><td colspan='7' class='text-danger text-center'><strong>SQL Error in $sourceName:</strong> " . mysqli_error($con) . "</td></tr>");
                    }

                    while ($row = mysqli_fetch_object($result)) {
                        $row->source_name = $sourceName; // Add source name for identification
                        $combinedResults[] = $row;
                    }
                }

                // Grand total variable
                $grandTotalPayReq = 0.00;
            ?>

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        foreach ($combinedResults as $row) {
                            $sl++;
                            $pymmentTo = '----';
                            $payreq_id = $row->pmtRqId;
                            $payreqnum = $row->ReqNumber;
                            $EntryDate = date($dateFormat, strtotime($row->EntryDate));
                            $payreq_amt = (float)$row->ReqAmount;

                            $grandTotalPayReq += $payreq_amt; // Update grand total
                            $payreq_by = !empty($row->fullname) ? $row->fullname : 'System/Unknown';
                            $request_type = $row->request_for;

                            // Standardized resolution for "Request For" / "Payment To" column
                            if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier', 'LC_Discounting', 'Bill_Discounting'])) {
                                $pymmentTo = $row->pymmentTo;
                            } else if ($request_type == "Others") {
                                $prclrid = $row->prtclr;
                                if ($prclrid != 0) {
                                    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id` = '$row->othrhead'");
                                    if ($sql && mysqli_num_rows($sql) > 0) {
                                        $res = mysqli_fetch_object($sql);
                                        $lnkwith = $res->lnkwith;
                                        $col_nm = $res->col_nm;
                                        $gtprtclr = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE `id` = '$prclrid'");
                                        if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                                            $pymmentTo = $fthprtclr->$col_nm;
                                        } else {
                                            $pymmentTo = "Details Not Found";
                                        }
                                    } else {
                                        $pymmentTo = "Invalid Other Head Details";
                                    }
                                } else {
                                    $pymmentTo = "Not Available";
                                }
                            } else if ($request_type == "Expense" || $request_type == 'Journal Expense') {
                                $pymmentTo = $db->shownamefromidAlt("fullname", "mstr_emp", "id='$row->pymmentTo'");
                            } else if ($request_type == "Rent") {
                                $client = $row->client;
                                $pymmentTo = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                            } else if ($request_type == "Cheque") {
                                $prps_typ = $row->prps_typ;
                                $prps_other_nm = $row->prps_other_nm;
                                if ($prps_typ == '0') {
                                    $pymmentTo  = $prps_other_nm;
                                } else if ($prps_typ == '1') {
                                    $party_rl_nm = $row->party_rl_nm;
                                    $pymmentTo = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id='$party_rl_nm'");
                                }
                            } ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_type; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-left"><?php echo breakLineWithSpace($pymmentTo); ?></td>
                                <td class="text-center"><?php echo $EntryDate; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right text-danger" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PA01-SP') {  ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Request For</th>
                            <th class="text-center" style="width:200px">Request Number</th>
                            <th class="text-center">Assign to (Payee Name)</th>
                            <th class="text-center">Assign Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Status Details</th>
                            <th class="text-center">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        function calculateAssignedAmounts($table, $request_for, $prj_col, $paid_amount_column, $adionlCondition, $con)
                        {
                            // SQL explicitly looks for IN ('0','1') to match D_PendingAssignment rules
                            $sql = "SELECT  x.id AS EntId, x.$paid_amount_column AS PaidAmntDTL, $prj_col, r.transac_amt as PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.payee_nm, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name 
                        FROM $table x 
                        INNER JOIN fin_payment_entry y ON y.id = x.payent_id 
                        INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id 
                        WHERE y.trnscto = '$request_for' 
                        AND y.trnsc_type = 'Debit' 
                        $adionlCondition 
                        AND y.pay_approval_stat IN ('0','1')";

                            $sqAssignEnt = mysqli_query($con, $sql);
                            $assignments = [];

                            if (!$sqAssignEnt) {
                                echo "<tr><td colspan='8' class='text-danger text-center'><strong>SQL Error in $request_for:</strong> " . mysqli_error($con) . "</td></tr>";
                                return [];
                            }

                            if (mysqli_num_rows($sqAssignEnt) > 0) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {

                                    $PayAssignAmnt = (float)$res->PaidAmnt;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $payee_nm = $res->payee_nm;

                                    $PrjId = $res->PrjId;
                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;

                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;

                                    $prjid = $PrjId;
                                    $sprjid = '0'; // Subprojects removed/hardcoded to 0

                                    $request_amount = $PayAssignAmnt;

                                    $dtlstable = "payment_assign_cnfm_htry";
                                    $dtlsrefidcol = "parent_id";
                                    $getfield_id = "stat_msg_by";
                                    $dtlsstatuscol = "status";
                                    $tblid = "id";
                                    $refid = $res->EntId;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id = $res->orgnsn_name;

                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, 'stage_remark', 'status');
                                    } else {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->EntId, $stat, 'stat_msg_by');
                                    }

                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'payee_nm' => $payee_nm,
                                        'PayRequestNum' => !empty($res->PayRequestNum) ? $res->PayRequestNum : 'Not Available',
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'sts_msg' => $status,
                                        'sts_Dtls' => $sts_Dtls,
                                    ];
                                }
                            }

                            return $assignments;
                        }

                        $AssignAllAmountSubprj = 0;
                        $dateFormat = 'd-m-Y';

                        // Ensure $prjnm is defined if not already pulled from $_POST
                        $prjnm = isset($_POST['p_no']) ? mysqli_real_escape_string($con, $_POST['p_no']) : '';

                        // Standardized Category Map
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'prj_col' => "x.prjct_name AS PrjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'"],
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'prj_col' => "x.prj_name AS PrjId", 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'"],
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'prj_col' => "x.prjctnm AS PrjId", 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'"],
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'prj_col' => "x.prj_name AS PrjId", 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'"],
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'prj_col' => "x.prjct AS PrjId", 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'"],
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'prj_col' => "x.prjct AS PrjId", 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'"],
                            ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'"],
                            ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'"],
                            ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'"],
                        ];

                        $sl = 0;

                        foreach ($categories as $category) {

                            $assignments = calculateAssignedAmounts(
                                $category['table'],
                                $category['request_for'],
                                $category['prj_col'],
                                $category['paid_amount_column'],
                                $category['condition'],
                                $con
                            );

                            if (!empty($assignments)) {
                                foreach ($assignments as $assignment) {
                                    $sl++;
                                    $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];

                                    echo '<tr>
                                <td class="text-center">' . $sl . '</td>
                                <td class="text-center">' . $category['request_for'] . '</td>
                                <td class="text-center">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                <td class="text-left">' . $assignment['payee_nm'] . '</td>
                                <td class="text-center">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                <td class="text-center">' . $assignment['sts_msg'] . '</td>
                                <td class="text-center">' . $assignment['sts_Dtls'] . '</td>
                                <td class="text-right">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                            </tr>';
                                }
                            }
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="7" class="text-right">Grand Total</th>
                            <th class="text-right text-danger">
                                <?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            <?php } else if ($subAction == 'PBNK-V') {

                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.vendornm = '$vnd_id' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit' ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6')) ");

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='2' AND b.prtclr = '$vnd_id' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");

                if (!$sqlBnkimpVendor && !$sqlBnkimpOthr) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $vendor_name)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $vendor_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $vendor_name); // Pass reference
                        generateRows($sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $vendor_name);  // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-JO') {

                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.vendornm = '$vnd_id' AND x.jobodrnum='$JoId' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.trnsc_type ='Debit' AND a.pay_approval_stat NOT IN ('3','6') ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='2' AND b.prtclr = '$vnd_id' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");   // Other payment When REversempaping done then that time it will check with JO 

                if (!$sqlBnkimpVendor) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows(&$con, $queryResult, $dateFormat, &$grandTotalPayReq, &$db, $vendor_name, $vnd_id, $JoId, $extraConditionRevmap)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $pay_request_id = $row->pay_request_id;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;

                                $payreq_by = $row->fullname;
                                if ($request_for == 'Others') {
                                    $sqlCheckRevmap = mysqli_query($con, "SELECT x.otherPayid,x.revmap_pr_num,x.prtclrId,x.payreq_amt,x.mapto_no,x.status,z.payreq_status,y.oreqnum,z.payreq_dt,z.pay_request_id FROM fin_reversMappingsp x INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE x.status != '6' AND x.othrhead = '2' AND x.prtclrId = '$vnd_id' AND x.mapto_no = '$JoId' $extraConditionRevmap AND (x.pr_num = '$payreqnum' OR z.pay_request_id = '$pay_request_id') ");

                                    if ($row2 = mysqli_fetch_assoc($sqlCheckRevmap)) {
                                        $revmap_pr_num = $row2['revmap_pr_num'];
                                        $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq 
                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo $sl; ?></td>
                                            <td class="text-center"><?php echo 'Others'; ?>
                                                <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                                Reverse Mapping (JO)
                                            </td>
                                            <td class="text-center">
                                                <label class="text-danger"><?php echo breakLineWithSpace($payreqnum); ?></label>
                                                <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                                <?php echo breakLineWithSpace($revmap_pr_num); ?>
                                            </td>
                                            <td class="text-center"><?php echo breakLineWithSpace($vendor_name); ?></td>
                                            <td class="text-center"><?php echo $payreq_dt; ?></td>
                                            <td class="text-left"><?php echo $payreq_by; ?></td>
                                            <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                        </tr>
                                    <?php
                                    }
                                } else {
                                    $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq 
                                    ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $request_for; ?></td>
                                        <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                        <td class="text-center"><?php echo breakLineWithSpace($vendor_name); ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-left"><?php echo $payreq_by; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                    </tr>
                        <?php }
                            }
                        }
                        generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $vendor_name, $vnd_id, $JoId, $extraConditionRevmap); // Pass reference
                        generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $vendor_name, $vnd_id, $JoId, $extraConditionRevmap);  // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-SP') { // done only pending Excel

                $dateFormat = 'd-m-Y'; // Ensure date format is set

                // 1. Supplier PR
                $sqlBnkimpSplr_pr = mysqli_query($con, "SELECT b.request_for,b.pay_request_id,b.pr_num as pr_num,b.payreq_status, b.payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier c  INNER JOIN fin_all_pay_request b ON (c.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE  b.payreq_status = '1' AND c.prjctnm = '$prjnm' AND b.payreq_dt > '2024-01-01'  
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_supplier y ON (u.id = y.payent_id) 
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Supplier' AND u.trnsc_type ='Debit' AND y.prj_name ='$prjnm'
                    AND (b.pr_num = u.preqnum OR y.pay_rqst_id = b.pay_request_id)
                )");

                // 3. Vendor
                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num AS pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname, v.vendor_name as pmtFor FROM fin_all_pay_request f INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id LEFT JOIN prj_vendor v ON (v.id = x.vendornm) WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.prjnm = '$prjnm'  
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_vendor b ON (u.id = b.payent_id) 
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Vendor' AND u.trnsc_type ='Debit' 
                    AND b.prjct_name ='$prjnm' 
                    AND (u.preqnum = f.pr_num OR b.pay_rqst_id = f.pay_request_id)
                )");

                // 4. Others
                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a INNER JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND b.prjid = '$prjnm'  AND a.payreq_dt > '2024-01-01' 
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_others y ON (u.id = y.payent_id)    
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Others' AND u.trnsc_type ='Debit' 
                    AND y.prj_name ='$prjnm' 
                    AND (u.preqnum = a.pr_num OR y.pay_rqst_id = a.pay_request_id)
                )");

                // 5. Transporter
                $sqlBnkimpTrans =  mysqli_query($con, "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS pr_num, b.prjid, b.subprj_id,a.payreq_dt AS payreq_dt,a.payreq_amt AS payreq_amt,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pmtFor FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status='1' AND b.prjid = '$prjnm' AND a.payreq_dt > '2024-01-01' 
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_transporter y ON (u.id = y.payent_id)  
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Transporter' AND u.trnsc_type ='Debit' 
                    AND y.prjctnm ='$prjnm' 
                    AND (u.preqnum = a.pr_num OR y.pay_rqst_id = a.pay_request_id)
                )");

                // 6. Rent
                $sqlBnkimpRent = mysqli_query($con, "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS pr_num,b.p_id, b.sp_id,c.payreq_dt AS payreq_dt,b.rate AS payreq_amt,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status='1' AND b.p_id='$prjnm' AND c.payreq_dt > '2024-01-01'  
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_rent y ON (u.id = y.payent_id)   
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Rent' AND u.trnsc_type ='Debit' 
                    AND y.prjct ='$prjnm' 
                    AND (u.preqnum = c.pr_num OR y.pay_rqst_id = c.pay_request_id)
                )");

                // 7. Expense
                $sqlBnkimpExpense  = mysqli_query($con, "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num, a.req_for AS pmtFor, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS payreq_amt,a.req_by AS payreq_by_id,a.created_on AS payreq_dt, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show ='1' AND a.project_id='$prjnm' AND a.created_on > '2024-01-01'  
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry u 
                    INNER JOIN fin_payment_entry_expense y ON (u.id = y.payent_id)   
                    WHERE u.pay_approval_stat NOT IN ('3','6','4') 
                    AND u.trnscto='Expense' AND u.trnsc_type ='Debit' 
                    AND y.prjct ='$prjnm' 
                    AND (u.preqnum = a.req_no OR y.pay_rqst_id = a.id)
                )");

                // 8. LC Discounting
                $sqlBnkimpLC_Discounting  = mysqli_query($con, "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId, x.lcd_uniqueId AS pr_num, y.supplier_name AS pmtFor, x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt AS payreq_dt ,x.prj_id,x.subprj_id,x.totl_amt_discunt AS payreq_amt ,x.aproval_status, m.fullname FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) LEFT JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status ='1' AND x.prj_id='$prjnm' AND x.created_dt > '2024-01-01' 
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry v 
                    INNER JOIN fin_payment_entry_lc y ON (v.id = y.payent_id)   
                    WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                    AND v.trnscto='LC_Processing' AND v.trnsc_type ='Debit' 
                    AND y.prj_id ='$prjnm' 
                    AND (v.preqnum = x.lcd_uniqueId OR y.pay_rqst_id = x.id)
                )");

                // 9. Cheque
                $sqlBnkimpCheque  = mysqli_query($con, "SELECT 'Cheque' AS request_for, x.id AS pmtRqId, z.chquniqnm AS pr_num, 'Cheque' AS pmtFor, x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount AS payreq_amt, x.created_on AS payreq_dt , y.no_ofchq, z.chquniqnm, x.approvestatus, m.fullname, x.prps_typ,x.prps_other_nm,x.party_rl_nm FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) LEFT JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.approvestatus ='1' AND x.prj_id='$prjnm' AND x.created_on > '2024-01-01' 
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry v 
                    INNER JOIN fin_payment_entry_chq t ON (v.id = t.payent_id)   
                    WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                    AND v.trnscto='Cheque' AND v.trnsc_type ='Debit' 
                    AND t.prj_id ='$prjnm' 
                    AND (v.preqnum = z.chquniqnm OR t.chqno = x.id)
                )");

                // 10. Bill Discounting
                $sqlBnkimpBillDiscount  = mysqli_query($con, "SELECT 'Bill Discount' AS request_for, x.id AS pmtRqId, x.discount_req_no AS pr_num, x.finacer_id AS pmtFor, x.request_amount AS payreq_amt, x.created_on AS payreq_dt, m.fullname FROM `fin_rxil_discounting` x LEFT JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status ='1' AND x.prj_id='$prjnm' AND x.created_on > '2024-01-01' 
                AND NOT EXISTS ( 
                    SELECT 1 FROM fin_payment_entry v 
                    INNER JOIN fin_payment_entry_rxil t ON (v.id = t.payent_id)   
                    WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                    AND v.trnscto='Bill_Discounting' AND v.trnsc_type ='Debit' 
                    AND t.prj_id ='$prjnm' 
                    AND (v.preqnum = x.discount_req_no OR t.pay_rqst_id = x.id)
                )");

                if (!$sqlBnkimpSplr_pr  || !$sqlBnkimpVendor || !$sqlBnkimpOthr || !$sqlBnkimpTrans || !$sqlBnkimpRent || !$sqlBnkimpExpense || !$sqlBnkimpLC_Discounting || !$sqlBnkimpCheque || !$sqlBnkimpBillDiscount) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;

                        function generateRows($con, $queryResult, $dateFormat, &$grandTotalPayReq, &$db, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $pmtFor = '---';
                                $request_for = $row->request_for;

                                if ($request_for == 'Supplier' || $request_for == 'Vendor' || $request_for == 'Transporter' ||  $request_for == 'LC_Discounting') {
                                    $pmtFor = $row->pmtFor;
                                } else if ($request_for == "Expense") {
                                    $pmtFor = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pmtFor");
                                } else if ($request_for == "Bill_Discounting") {
                                    $pmtFor = $db->shownamefromidAlt("companynm", "prj_creditor", "id=$row->pmtFor");
                                } else if ($request_for == "Others") {
                                    $prclrid = $row->prtclr;
                                    if ($prclrid != 0) {
                                        $sql = mysqli_query($con, " SELECT `lnkwith`, `col_nm`  FROM `fin_grouping_subtype`  WHERE `id` = '$row->othrhead' ");
                                        if ($sql && mysqli_num_rows($sql) > 0) {
                                            $res = mysqli_fetch_object($sql);
                                            $lnkwith = $res->lnkwith;
                                            $col_nm = $res->col_nm;
                                            $gtprtclr = mysqli_query($con, " SELECT `id`, `$col_nm`  FROM `$lnkwith`  WHERE `id` = '$prclrid' ");
                                            if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                $pmtFor = $fthprtclr->$col_nm;
                                            } else {
                                                $pmtFor = "Details Not Found";
                                            }
                                        } else {
                                            $pmtFor = "Invalid Other Head Details";
                                        }
                                    } else {
                                        $pmtFor = "Not Available";
                                    }
                                } else if ($request_for == 'LC Entry') {
                                    $pmtFor = $row->purpose;
                                } else if ($request_for == 'Rent') {
                                    $client = $row->client;
                                    $pmtFor = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                                } else if ($request_for == "Cheque") {
                                    $prps_typ = $row->prps_typ;
                                    $prps_other_nm = $row->prps_other_nm;
                                    if ($prps_typ == '0') {
                                        $pmtFor  = $prps_other_nm;
                                    } else if ($prps_typ == '1') {
                                        $party_rl_nm = $row->party_rl_nm;
                                        $pmtFor = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id='$party_rl_nm'");
                                    }
                                }

                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt;

                                // Use System/Unknown if Left Join failed to find a user
                                $payreq_by = !empty($row->fullname) ? $row->fullname : 'Not Availabl'; ?>
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $sl; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $request_for; ?></td>
                                    <td class="text-center p-0 pt-1" style="vertical-align: middle;"> <?php echo breakLineWithSpace($payreqnum); ?> </td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $pmtFor; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left" style="vertical-align: middle;"><?php echo $payreq_by; ?></td>
                                    <td class="text-right" style="vertical-align: middle;"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }

                        generateRows($con, $sqlBnkimpSplr_pr, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpSplr_tr, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpTrans, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpRent, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpExpense, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpLC_Discounting, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpCheque, $dateFormat, $grandTotalPayReq, $db, $sl);
                        generateRows($con, $sqlBnkimpBillDiscount, $dateFormat, $grandTotalPayReq, $db, $sl);

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PR0243-BMS') { // Not completed till now & did not came 

                if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
                    $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
                    $extraCondition  = "  AND c.pay_request_id !='$editpageId'  ";
                } else {
                    $extraCondition = '';
                }

                $sql34VendorBMS = mysqli_query($con, "SELECT a.id as finPayreqSubprjId, a.vreqnum,a.subprjid,a.bmsid,a.work_desc,b.vendornm,b.prjnm,b.jobodrnum,c.pay_request_id,c.pr_num,c.payreq_dt,c.payreq_amt,c.payreq_status, em.fullname FROM `fin_payment_request_vendor_subprj`a LEFT JOIN fin_payment_request_vendor b ON (a.payreqid = b.payreq_id) LEFT JOIN fin_all_pay_request c ON (b.payreq_id = c.pay_request_id) LEFT JOIN mstr_emp em ON (em.id = c.payreq_by_id) WHERE `bmsid` = $bmsid AND a.subprjid = '$subPrj' AND b.jobodrnum = '$JoId' AND c.payreq_status NOT IN ('1','6') $extraCondition  ORDER BY `payreqid` ASC ");

                if (!$sql34VendorBMS) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->work_desc;
                                $payreqnum = isset($row->vreqnum) ? $row->vreqnum : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-center"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sql34VendorBMS, $dateFormat, $grandTotalPayReq, $db); // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PA01-BMS') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">BMS Work Name</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function calculateAssignedAmounts($table, $col_name, $col_value, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$grandTotalPayReq, &$dateFormat, &$db)
                        {
                            $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.payee_nm, x.wrk_dscrptn  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$col_value'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $sl++;
                                    $PaidAmnt = $res->PaidAmnt;
                                    $grandTotalPayReq += $PaidAmnt;
                                    $PayRequestNum = $res->PayRequestNum;
                                    $BankTranscDate = $res->BankTranscDate;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    $payee_nm = $res->payee_nm;
                                    $wrk_dscrptn = $res->wrk_dscrptn;
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Confirm Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $BankTranscDate = date($dateFormat, strtotime($BankTranscDate));  ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $request_for; ?></td>
                                        <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                        <td class="text-center"><?php echo $payee_nm; ?></td>
                                        <td class="text-center"><?php echo $wrk_dscrptn; ?></td>
                                        <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                        <td class="text-center text-danger"><?php echo $sts_msg; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                    </tr>
                        <?php
                                }
                            }
                        }

                        $vendorAmounts = calculateAssignedAmounts('fin_payment_entry_vendor', 'subprjct_nm', $subPrj, 'Vendor', 'paid_amnt', "AND x.bmsnm ='$bmsid' AND x.jobodr_num='$JoId' ", $con, $sl, $grandTotalPayReq, $dateFormat, $db);
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-BMS') {

                $sqlBnkimpVendor = mysqli_query($con, " SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname,fk.work_desc FROM fin_all_pay_request f LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN  `fin_payment_request_vendor_subprj` fk ON (fk.payreqid = x.payreq_id) LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND fk.subprjid='$subPrj' AND fk.bmsid='$bmsid' AND x.jobodrnum = '$JoId' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit' ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6'))  ");

                if (!$sqlBnkimpVendor) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Work Description</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $vendor_name)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $work_desc = $row->work_desc;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $vendor_name; ?></td>
                                    <td class="text-center"><?php echo $work_desc; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $vendor_name); // Pass reference
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'DDPJO-JO') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr class="bg-success" id="disp1">
                            <th class="text-center" id="sl">Sl. No</th>
                            <th class="text-center" id="RqTyp">Req. Type</th>
                            <th class="text-center" id="RqNo">Req. No.</th>
                            <th class="text-center" id="org">Organiation</th>
                            <th class="text-center" id="pnm">Project</th>
                            <th class="text-center" id="spnm">Sub-Project</th>
                            <th class="text-center" id="">Particular</th>
                            <th class="text-center" id="raAmnt">Req. Amount</th>
                            <th class="text-center" id="crBy">Created By</th>
                            <th class="text-center" id="crDt">Created Dt.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $resultjurnl = mysqli_query($con, " SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id IS NOT NULL AND x.status NOT IN ('1','6') AND paymentType_code IN ('3','4') AND paymentTypTo_no ='" . $JoId . "' AND paymentLedgerTo_no ='" . $vnd_id . "'  ORDER BY x.id DESC ");
                        $d = 0;
                        $totlmnt = 0;
                        if (mysqli_num_rows($resultjurnl) > 0) {
                            while ($fetchp = $resultjurnl->fetch_object()) {
                                $d++;
                                $paymentType = $fetchp->paymentType;
                                $CrbyId = $fetchp->createdBy;
                                $createdDt = $fetchp->createdDt;
                                $reqNo = $fetchp->reqNo;
                                $paymentTypTo_no = $fetchp->paymentTypTo_no;  // PO number or JO NUmber
                                $paymentLedgerTo = $fetchp->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
                                $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no; // table id 
                                $paymentLdrHdId = $fetchp->paymentLdrHdId;
                                $reqAmount = $fetchp->reqAmount;
                                $status = $fetchp->status;
                                $stageNo = $fetchp->stageNo;
                                $fullname = $fetchp->fullname;
                                $organisation = $fetchp->organisation;
                                $pname = $fetchp->pname;
                                $spname = $fetchp->spname;
                                $headName = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                                $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                                $partcularNm = $db->shownamefromidAlt("$col_nm", "$paymentLedgerTo", "id=$paymentLedgerTo_no");

                                $created_on = date('d-m-Y H:i:s', strtotime($createdDt)); ?>
                                <tr>
                                    <td class="text-center"><?php echo  $d; ?></td>
                                    <td class="text-center"><?php echo  $paymentType; ?></td>
                                    <td class="text-center"><?php echo  $reqNo; ?></td>
                                    <td class="text-center"><?php echo  $organisation; ?></td>
                                    <td class="text-center"><?php echo  $pname; ?></td>
                                    <td class="text-center"><?php echo  $spname; ?></td>
                                    <td class="text-center"><?php echo  $partcularNm; ?></td>
                                    <td class="text-right"><?php echo  $db->formatIndianCurrencySP($reqAmount, 1); ?></td>
                                    <td class="text-center"><?php echo  $fullname; ?></td>
                                    <td class="text-center"><?php echo  $created_on; ?></td>
                                </tr>
                            <?php
                                $totlmnt += $reqAmount;
                            }
                            ?>
                        <?php
                        } else {
                            echo '<tr><td colspan="10" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($totlmnt, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'DDP-V') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr class="bg-success" id="disp1">
                            <th class="text-center" id="sl">Sl. No</th>
                            <th class="text-center" id="RqTyp">Req. Type</th>
                            <th class="text-center" id="RqNo">Req. No.</th>
                            <th class="text-center" id="org">Organiation</th>
                            <th class="text-center" id="pnm">Project</th>
                            <th class="text-center" id="spnm">Sub-Project</th>
                            <th class="text-center" id="">Particular</th>
                            <th class="text-center" id="raAmnt">Req. Amount</th>
                            <th class="text-center" id="crBy">Created By</th>
                            <th class="text-center" id="crDt">Created Dt.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $resultjurnl = mysqli_query($con, "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id IS NOT NULL AND x.status NOT IN ('1','6') AND paymentType_code IN('4','5') AND paymentLedgerTo_no ='" . $vnd_id . "'  ORDER BY x.id DESC ");
                        $d = 0;
                        $totlmnt = 0;
                        if (mysqli_num_rows($resultjurnl) > 0) {
                            while ($fetchp = $resultjurnl->fetch_object()) {
                                $d++;
                                $paymentType = $fetchp->paymentType;
                                $CrbyId = $fetchp->createdBy;
                                $createdDt = $fetchp->createdDt;
                                $reqNo = $fetchp->reqNo;
                                $paymentTypTo_no = $fetchp->paymentTypTo_no;  // PO number or JO NUmber
                                $paymentLedgerTo = $fetchp->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
                                $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no; // table id 
                                $paymentLdrHdId = $fetchp->paymentLdrHdId;
                                $paymentType_code = $fetchp->paymentType_code;
                                $reqAmount = $fetchp->reqAmount;
                                $status = $fetchp->status;
                                $stageNo = $fetchp->stageNo;
                                $fullname = $fetchp->fullname;
                                $organisation = $fetchp->organisation;
                                $pname = $fetchp->pname;
                                $spname = $fetchp->spname;
                                $headName = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                                $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
                                $partcularNm = $db->shownamefromidAlt("$col_nm", "$paymentLedgerTo", "id=$paymentLedgerTo_no");

                                $created_on = date('d-m-Y H:i:s', strtotime($createdDt)); ?>
                                <tr>
                                    <td class="text-center"><?php echo  $d; ?></td>
                                    <td class="text-center"><?php echo  $paymentType; ?></td>
                                    <td class="text-center"><?php echo  $reqNo; ?></td>
                                    <td class="text-center"><?php echo  $organisation; ?></td>
                                    <td class="text-center"><?php echo  $pname; ?></td>
                                    <td class="text-center"><?php echo  $spname; ?></td>
                                    <td class="text-center"><?php echo  $partcularNm; ?></td>
                                    <td class="text-right"><?php echo  $db->formatIndianCurrencySP($reqAmount, 1); ?></td>
                                    <td class="text-center"><?php echo  $fullname; ?></td>
                                    <td class="text-center"><?php echo  $created_on; ?></td>
                                </tr>
                            <?php
                                $totlmnt += $reqAmount;
                            }
                            ?>
                        <?php
                        } else {
                            echo '<tr><td colspan="10" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($totlmnt, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'CR0999-SP') {
            ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr class="bg-success" id="disp1">
                            <th class="text-center" id="sl">Sl. No</th>
                            <th class="text-center" id="RqNo">Req. No.</th>
                            <th class="text-center" id="org">Organiation</th>
                            <th class="text-center" id="purps">Purpose</th>
                            <th class="text-center" id="pnm">Project</th>
                            <th class="text-center" id="spnm">Sub-Project</th>
                            <th class="text-center" id="">Party Name (Particular)</th>
                            <th class="text-center" id="raAmnt">Req. Amount</th>
                            <th class="text-center" id="crBy">Created By</th>
                            <th class="text-center" id="crDt">Created Dt.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $resultReqChq = mysqli_query($con, "SELECT x.*,x.organisation AS orgId, CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, p.`pname`,sp.`spname`, o.organisation AS orgName FROM `chq_rqentry` x
                            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
                            LEFT JOIN `mstr_emp` m ON x.created_by = m.id 
                            LEFT JOIN `prj_organisation` o ON x.organisation = o.id
                            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
                            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id` 
                            WHERE x.`status` = '1' AND x.`aprvl_status` NOT IN ('1','6') AND x.`prjct` = '$prjnm' $extraConditionChq ORDER BY x.id DESC ");
                        $n = 0;
                        $totlmnt = 0;
                        if (mysqli_num_rows($resultReqChq) > 0) {
                            while ($fetch = $resultReqChq->fetch_object()) {
                                $n++;
                                $main_id       = $fetch->id;
                                $chquniqnm     = $fetch->chquniqnm;
                                $organisation  = $fetch->organisation;
                                $propstyp      = $fetch->propstyp;
                                $prpsnm        = $fetch->prpsnm;
                                $party_name    = $fetch->party_name;
                                $orgId         = $fetch->orgId;
                                $organisationNm  = $fetch->orgName;

                                $amount        = $fetch->amount;
                                $createdNam    = $fetch->createdNam;
                                $crdt          = $fetch->created_on;
                                $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';

                                if ($propstyp == '1') {
                                    $purpose =  "SUPPLY";
                                } else {
                                    if ($prpsnm == 0) {
                                        $purpose = "OTHERS(SPECIFY DETAILS)";
                                    } else if ($prpsnm == 2) {
                                        $purpose = "Insurance";
                                    } else if ($prpsnm == 3) {
                                        $purpose = "Finance";
                                    } else if ($prpsnm == 4) {
                                        $purpose = "New account Opening";
                                    } else if ($prpsnm == 5) {
                                        $purpose = "For Unsecured Loan";
                                    } else if ($prpsnm == 6) {
                                        $purpose = "DD";
                                    } else if ($prpsnm == 7) {
                                        $purpose = "FD";
                                    } else if ($prpsnm == 8) {
                                        $purpose = "Vendor";
                                    } else if ($prpsnm == 9) {
                                        $purpose = "Transporter";
                                    } else if ($prpsnm == 10) {
                                        $purpose = "Employee";
                                    }
                                }
                                //---Project wiese New------------
                                $prjNameLI = "<ul>";
                                if ($propstyp == '1') {
                                    $prjnm = mysqli_query($con, "SELECT y.`pname` FROM `chq_rqentry_apnd` x JOIN `prj_project` y ON x.`project` = y.`id` WHERE x.`chq_rqentryid` = '$main_id'  ORDER BY x.`project` ASC");
                                    while ($row = mysqli_fetch_object($prjnm)) {
                                        $prjNameLI .= "<li>{$row->pname}</li>";
                                    }
                                } elseif ($propstyp == '0') {
                                    $prjnm = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE id = '$fetch->prjct'");
                                    $prjdetl = mysqli_fetch_object($prjnm);
                                    $prjNameLI .= "<li>{$prjdetl->pname}</li>";
                                } elseif ($propstyp != '1' && empty($main_id)) {
                                    $prjNameLI .= "<li>NA</li>";
                                }
                                $prjNameLI .= "</ul>";

                                //---Sub Project wiese New------------
                                $sub_prjNameLI = "<ul>";
                                if ($propstyp == '1') {
                                    $sprjnm = mysqli_query($con, "SELECT y.`spname` FROM `chq_rqentry_apnd` x JOIN `prj_subproject` y ON x.`subprjId` = y.`id` WHERE x.`chq_rqentryid` = '$main_id'  ORDER BY x.`subprjId` ASC");
                                    while ($rowsub = mysqli_fetch_object($sprjnm)) {
                                        $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                                    }
                                } elseif ($propstyp == '0') {
                                    $sprjnm = mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE id = '$fetch->subprjct'");
                                    $rowsub = mysqli_fetch_object($sprjnm);
                                    $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                                } elseif ($propstyp != '1' && empty($main_id)) {
                                    $sub_prjNameLI .= "<li>NA</li>";
                                }
                                $sub_prjNameLI .= "</ul>";

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $n; ?></td>
                                    <td class="text-center"><?php echo $chquniqnm; ?></td>
                                    <td class="text-center"><?php echo $organisationNm; ?></td>
                                    <td class="text-center"><?php echo $purpose; ?></td>
                                    <td class="text-center"><?php echo $prjNameLI; ?></td>
                                    <td class="text-center"><?php echo $sub_prjNameLI; ?></td>
                                    <td class="text-center"><?php echo $party_name; ?></td>
                                    <td class="text-right"> <?php echo  $db->formatIndianCurrencySP($amount, 1); ?></td>
                                    <td class="text-center"><?php echo $createdNam; ?></td>
                                    <td class="text-center"><?php echo $created_on; ?></td>
                                </tr>
                            <?php
                                $totlmnt += $amount;
                            }
                            ?>
                        <?php
                        } else {
                            echo '<tr><td colspan="10" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="7" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="3" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($totlmnt, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'CR01-SP') {

                $sqlReqChq1 = mysqli_query($con, "SELECT r.*, o.organisation, CASE WHEN r.`propstyp` != '1' THEN r.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, p.`pname`,sp.`spname`, c.id AS isuChqId, c.reqno, 
                SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN 1 ELSE 0 END) AS cntNot6, 
                SUM(CASE WHEN c.approvestatus = '6'  THEN 1 ELSE 0 END) AS cnt6, COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN c.amount ELSE 0 END), 0) AS issuedAmount
                FROM chq_rqentry r
                LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
                LEFT JOIN `prj_supplier` s ON r.`prtynm` = s.`id` AND s.`status` = '1'
                LEFT JOIN `mstr_emp` m ON r.created_by = m.id 
                LEFT JOIN `prj_organisation` o ON r.organisation = o.id
                LEFT JOIN `prj_project` p ON r.`prjct` = p.`id`
                LEFT JOIN `prj_subproject` sp ON r.`subprjct` = sp.`id`
                WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1' GROUP BY r.id ");
                $requestPending = 0;
                $rows = [];

                while ($fetch = mysqli_fetch_object($sqlReqChq1)) {
                    $n++;
                    $main_id       = $fetch->id;
                    $chquniqnm     = $fetch->chquniqnm;
                    $organisation  = $fetch->organisation;
                    $propstyp      = $fetch->propstyp;
                    $prpsnm        = $fetch->prpsnm;
                    $party_name    = $fetch->party_name;

                    //$amount        = $fetch->amount;
                    $createdNam    = $fetch->createdNam;
                    $crdt          = $fetch->created_on;
                    $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';

                    if ($propstyp == '1') {
                        $purpose =  "SUPPLY";
                    } else {
                        if ($prpsnm == 0) {
                            $purpose = "OTHERS(SPECIFY DETAILS)";
                        } else if ($prpsnm == 2) {
                            $purpose = "Insurance";
                        } else if ($prpsnm == 3) {
                            $purpose = "Finance";
                        } else if ($prpsnm == 4) {
                            $purpose = "New account Opening";
                        } else if ($prpsnm == 5) {
                            $purpose = "For Unsecured Loan";
                        } else if ($prpsnm == 6) {
                            $purpose = "DD";
                        } else if ($prpsnm == 7) {
                            $purpose = "FD";
                        } else if ($prpsnm == 8) {
                            $purpose = "Vendor";
                        } else if ($prpsnm == 9) {
                            $purpose = "Transporter";
                        } else if ($prpsnm == 10) {
                            $purpose = "Employee";
                        }
                    }
                    //---Project wiese New------------
                    $prjNameLI = "<ul>";
                    if ($propstyp == '1') {
                        $prjnm = mysqli_query($con, "SELECT y.`pname` FROM `chq_rqentry_apnd` x JOIN `prj_project` y ON x.`project` = y.`id` WHERE x.`chq_rqentryid` = '$main_id'  ORDER BY x.`project` ASC");
                        while ($row = mysqli_fetch_object($prjnm)) {
                            $prjNameLI .= "<li>{$row->pname}</li>";
                        }
                    } elseif ($propstyp == '0') {
                        $prjnm = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE id = '$fetch->prjct'");
                        $prjdetl = mysqli_fetch_object($prjnm);
                        $prjNameLI .= "<li>{$prjdetl->pname}</li>";
                    } elseif ($propstyp != '1' && empty($main_id)) {
                        $prjNameLI .= "<li>NA</li>";
                    }
                    $prjNameLI .= "</ul>";

                    //---Sub Project wiese New------------
                    $sub_prjNameLI = "<ul>";
                    if ($propstyp == '1') {
                        $sprjnm = mysqli_query($con, "SELECT y.`spname` FROM `chq_rqentry_apnd` x JOIN `prj_subproject` y ON x.`subprjId` = y.`id` WHERE x.`chq_rqentryid` = '$main_id'  ORDER BY x.`subprjId` ASC");
                        while ($rowsub = mysqli_fetch_object($sprjnm)) {
                            $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                        }
                    } elseif ($propstyp == '0') {
                        $sprjnm = mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE id = '$fetch->subprjct'");
                        $rowsub = mysqli_fetch_object($sprjnm);
                        $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                    } elseif ($propstyp != '1' && empty($main_id)) {
                        $sub_prjNameLI .= "<li>NA</li>";
                    }
                    $sub_prjNameLI .= "</ul>";

                    // Case 1: NULL/no record found - full amount add
                    if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
                        $requestPending += $fetch->amount;
                        //$rows[] = ['case' => 'CASE1', 'id' => $fetch->id, 'amount' => $fetch->amount, 'issued' => 0, 'remaining' => $fetch->amount];
                        $rows[] = ['case' => 'CASE1', 'id' => $main_id, 'amount' => $fetch->amount, 'issued' => 0, 'remaining' => $fetch->amount, 'req_no' => $chquniqnm, 'organisation' => $organisation, 'purpose' => $purpose, 'project' => $prjNameLI, 'sub_project' => $sub_prjNameLI, 'party_name' => $party_name, 'created_by' => $createdNam, 'created_dt' => $created_on];
                        continue;
                    }

                    // Case 2: Only !=6 
                    if ($fetch->cntNot6 > 0 && $fetch->cnt6 == 0) {
                        $remaining = $fetch->amount - $fetch->issuedAmount;
                        if ($remaining <= 0) continue;
                        $requestPending += $remaining;
                        $rows[] = ['case' => 'CASE2', 'id' => $main_id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $remaining, 'req_no' => $chquniqnm, 'organisation' => $organisation, 'purpose' => $purpose, 'project' => $prjNameLI, 'sub_project' => $sub_prjNameLI, 'party_name' => $party_name, 'created_by' => $createdNam, 'created_dt' => $created_on];
                        continue;
                    }

                    // Case 3: 6 exit + !=6 not exit;
                    if ($fetch->cntNot6 > 0 && $fetch->cnt6 > 0) {
                        $remaining = $fetch->amount - $fetch->issuedAmount;
                        if ($remaining <= 0) continue;
                        $requestPending += $remaining;
                        $rows[] = ['case' => 'CASE3', 'id' => $main_id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $remaining, 'req_no' => $chquniqnm, 'organisation' => $organisation, 'purpose' => $purpose, 'project' => $prjNameLI, 'sub_project' => $sub_prjNameLI, 'party_name' => $party_name, 'created_by' => $createdNam, 'created_dt' => $created_on];
                        continue;
                    }

                    // Case 4: only status=6
                    $requestPending += $fetch->amount;
                    $rows[] = ['case' => 'CASE4', 'id' => $main_id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $fetch->amount, 'req_no' => $chquniqnm, 'organisation' => $organisation, 'purpose' => $purpose, 'project' => $prjNameLI, 'sub_project' => $sub_prjNameLI, 'party_name' => $party_name, 'created_by' => $createdNam, 'created_dt' => $created_on];
                }

            ?>

                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr class="bg-success" id="disp1">
                            <th class="text-center" id="sl">Sl. No</th>
                            <th class="text-center" id="RqNo">Req. No.</th>
                            <th class="text-center" id="org">Organiation</th>
                            <th class="text-center" id="purps">Purpose</th>
                            <th class="text-center" id="pnm">Project</th>
                            <th class="text-center" id="spnm">Sub-Project</th>
                            <th class="text-center" id="">Party Name (Particular)</th>
                            <th class="text-center" id="raAmnt">Req. Amount</th>
                            <th class="text-center" id="raAmnt">Issued Amount</th>
                            <th class="text-center" id="raAmnt">Remaining Amount</th>
                            <th class="text-center" id="crBy">Created By</th>
                            <th class="text-center" id="crDt">Created Dt.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (empty($rows)) {
                            echo "<tr><td colspan='12' class='text-center'>No Record Found</td></tr>";
                        } else {
                            $i = 0;
                            foreach ($rows as $row) {
                                $i++;
                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo $row['req_no'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['organisation'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['purpose'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['project'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['sub_project'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['party_name'] ?? ''; ?></td>
                                    <td class="text-center text-primary"><?php echo  $db->formatIndianCurrencySP($row['amount'], 1); ?></td>
                                    <td class="text-right" style="color:#800000;"><?php echo $db->formatIndianCurrencySP($row['issued'], 1); ?></td>
                                    <td class="text-right text-success"><?php echo $db->formatIndianCurrencySP($row['remaining'], 1); ?></td>
                                    <td class="text-center"><?php echo $row['created_by'] ?? ''; ?></td>
                                    <td class="text-center"><?php echo $row['created_dt'] ?? ''; ?></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="9" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($requestPending, '1'); ?></th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            }
            ?>
        </div>
    </div>
<?php
} else if ($action == 'BMSvalueWithDetils') {

    $subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
    $bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
    $joucd = mysqli_real_escape_string($con, $_POST['joucd']);
    $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = " AND x.pay_request_id !='$editpageId' ";
    } else {
        $extraCondition = '';
    }

    $totalApprovedAmount = 0;
    $totalPendingAmount = 0;
    $AssignAllAmount = 0;
    $AssignPendingAmount = 0;
    $AssignApproveAmount = 0;

    $work = 0;
    $totalamt = 0;
    $balance = 0;

    $wrkvalqr = mysqli_query($con, "SELECT work_descp, total FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$subprjid' AND `bm`='$bmsid' AND `uniqcode`='$joucd'");
    if (mysqli_num_rows($wrkvalqr) > 0) {
        while ($fthwrkval = mysqli_fetch_object($wrkvalqr)) {
            $totalamt = (float) $fthwrkval->total;
            $work = $fthwrkval->work_descp;

            $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id  INNER JOIN `fin_payment_request_vendor_subprj` z ON z.payreqid = x.pay_request_id   WHERE x.request_for = 'Vendor'  AND z.subprjid = '$subprjid'  AND z.bmsid = '$bmsid'  AND y.jobodrnum = '$jobodrnum'  AND x.payreq_status != '6'  $extraCondition";

            $sqVendReq = mysqli_query($con, $query);
            if ($sqVendReq) {
                while ($res = mysqli_fetch_object($sqVendReq)) {
                    if ($res && isset($res->payreq_status)) {
                        $payreqAmt = (float) $res->payreq_amt;
                        if ($res->payreq_status == '1' && strtotime($res->payreq_dt) > strtotime('2024-01-01')) {
                            $totalApprovedAmount += $payreqAmt;
                        }
                        if ($res->payreq_status != '1') {
                            $totalPendingAmount += $payreqAmt;
                        }
                    }
                }
            }

            $sql = "SELECT x.id AS EntId, x.paid_amnt AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate   FROM fin_payment_entry_vendor x   INNER JOIN fin_payment_entry y ON y.id = x.payent_id   INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.bmsnm = '$bmsid'  AND x.subprjct_nm = '$subprjid'  AND x.jobodr_num = '$jobodrnum'  AND y.trnscto = 'Vendor'  AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat NOT IN ('3', '6')";

            $sqAssignEnt = mysqli_query($con, $sql);
            if ($sqAssignEnt) {
                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                    if ($res) {
                        $PaidAmnt = (float) $res->PaidAmnt;
                        $PayRequestNum = $res->PayRequestNum;
                        $PayRequestId = $res->PayRequestId;
                        $AssignStatus = $res->pay_approval_stat;
                        $BankTranscDate = $res->BankTranscDate;

                        if ($AssignStatus == '0' || $AssignStatus == '1') {
                            $AssignPendingAmount += $PaidAmnt;
                        }
                        if ($AssignStatus == '2') {
                            $AssignApproveAmount += $PaidAmnt;
                        }

                        if (strtotime($BankTranscDate) > strtotime('2024-01-01')) {
                            if (!empty($PayRequestNum) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                                $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                                if ($sqlCheckResult) {
                                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                        if ($resCheck && strtotime($resCheck->payreq_dt) > strtotime('2024-01-01')) {
                                            $AssignAllAmount += $PaidAmnt;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $bankingImportPending = max(0, $totalApprovedAmount - $AssignAllAmount);

            $TotalPending = $AssignPendingAmount + $totalPendingAmount + $bankingImportPending;

            $balance = $totalamt - ($TotalPending + $AssignApproveAmount);
        }
    }

    echo "$work#$totalamt#$TotalPending#$AssignApproveAmount#$balance#$totalPendingAmount#$AssignPendingAmount#$bankingImportPending";
    // Work_name # work_value # totalPending # totaPaid (Assign approve) # balance # requestPending # AssignPending # bankingimportPending
} else if ($action == 'bmsWiseDetails') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $vendroid = $_POST['vnd_id'];
    $j_o_no = $_POST['j_o_no'];

    $resButNotApprv = $_POST['resButNotApprv'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $penToAssign = $_POST['penToAssign'];
    $totInprocessAmount = $_POST['totInprocessAmount'];

    $work_desc = $_POST['variable1'];
    $subprojId = $_POST['variable2'];


    $resButNotApprv = $db->formatIndianCurrencySP($resButNotApprv, '1');
    $penToBankingImport = $db->formatIndianCurrencySP($penToBankingImport, '1');
    $penToAssign = $db->formatIndianCurrencySP($penToAssign, '1');
    $totInprocessAmount = $db->formatIndianCurrencySP($totInprocessAmount, '1'); ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount BMS Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Work Description:- <?php echo $work_desc; ?></strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-BMS')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-BMS')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'PA01-BMS')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo $penToAssign ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important;cursor: pointer;">
                        <th class="text-right text-danger" colspan="2">Grand Total for the BMS</th>
                        <th class="text-danger text-right"><?php echo $totInprocessAmount ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
}
