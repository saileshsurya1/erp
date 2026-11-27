<?php
//require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
include_once("../mpdf/mpdf.php");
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
session_start();

$db = new Dbfunctions($con);
setlocale(LC_NUMERIC, 'en_IN');
$j_o_no = $_POST['j_o_no'] ?? '';
$p_no = $_POST['p_no'] ?? '';
$vnd_id = $_POST['vnd_id'] ?? '';

// error_reporting(E_ALL);

// // Force errors to display on the screen
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');


// Helper Funcation for Somth User Interface
function checkValue($value)
{
    return (isset($value) && trim($value) !== '') ? $value : 'Not Available';
}

function breakLineWithSpace($text)
{
    $textWithSpaces = str_replace('#', ' ', $text);
    return nl2br($textWithSpaces);
}

function breakLineWithSpaceByCount($text, $count)
{
    $textWithSpaces = chunk_split($text, $count, ' ');
    return nl2br(trim($textWithSpaces));
}

function formatIndianCurrencySP($amount, $style)
{
    $amount = number_format($amount, 2, '.', '');
    $parts = explode('.', $amount);
    $wholeNumber = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    $lastThreeDigits = substr($wholeNumber, -3);
    $remainingDigits = substr($wholeNumber, 0, -3);
    if ($remainingDigits != '') {
        $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
        $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
    } else {
        $formattedAmount = $lastThreeDigits;
    }

    return ($style == '1') ? '₹ ' . $formattedAmount . $decimalPart : $formattedAmount . $decimalPart;
}


function getJobOrderDetails($con, $db, $j_no, $p_id, $Sp_id, $v_id)
{
    // Prevent SQL injection
    $j_no  = mysqli_real_escape_string($con, $j_no);
    $p_id  = mysqli_real_escape_string($con, $p_id);
    $Sp_id = mysqli_real_escape_string($con, $Sp_id);
    $v_id  = mysqli_real_escape_string($con, $v_id);

    // Query 1: Get Job Order Value & Info
    $query1 = "SELECT a.uniqval, a.joborder_type, SUM(b.total) AS Joval  FROM `prj_joborder_req` a  INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode)  WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id' AND a.jon='$j_no'  GROUP BY a.jon";

    $jobalanceQ = mysqli_query($con, $query1);
    $result = mysqli_fetch_object($jobalanceQ);

    $jobOrderValue = $result ? ($result->Joval ?: '0.00') : '0.00';
    $uniCode       = $result ? $result->uniqval : 0;
    $joborder_type = $result ? $result->joborder_type : 0;

    // Query 2: Get Financial Distribution
    $query2 = "SELECT x.lc_amnt, x.trade_amnt, x.chque_amnt, x.crdt_amnt,   x.advnc_amt, x.intrm_amt, x.final_amt, x.total_amnt  FROM `prj_joborder_lc` x  INNER JOIN prj_joborder_req y ON x.uniqcode = y.uniqval  WHERE y.jon='$j_no'";

    $joVlueDif = mysqli_query($con, $query2);
    $result2 = mysqli_fetch_object($joVlueDif);

    // Set amounts with fallbacks to 0.00
    $lc_amnt    = $result2 ? ($result2->lc_amnt ?: '0.00') : '0.00';
    $trade_amnt = $result2 ? ($result2->trade_amnt ?: '0.00') : '0.00';
    $chque_amnt = $result2 ? ($result2->chque_amnt ?: '0.00') : '0.00';
    $crdt_amnt  = $result2 ? ($result2->crdt_amnt ?: '0.00') : '0.00';
    $advnc_amt  = $result2 ? ($result2->advnc_amt ?: '0.00') : '0.00';
    $intrm_amt  = $result2 ? ($result2->intrm_amt ?: '0.00') : '0.00';
    $final_amt  = $result2 ? ($result2->final_amt ?: '0.00') : '0.00';
    $total_amnt = $result2 ? ($result2->total_amnt ?: '0.00') : '0.00';

    $jobOrderCashValue = $crdt_amnt + $advnc_amt + $intrm_amt + $final_amt;


    $organisation_id = $db->shownamefromidAlt("orgn", "prj_joborder_req", "jon='$j_no'");
    $orgNm = $db->shownamefromidAlt("organisation", "prj_organisation", "id='$organisation_id'");


    return array(
        'uniCode'           => $uniCode,
        'joborder_type'     => $joborder_type,
        'jobOrderValue'     => $jobOrderValue,
        'orgId'             => $organisation_id,
        'orgNm'             => $orgNm,
        'lc_amnt'           => $lc_amnt,
        'trade_amnt'        => $trade_amnt,
        'chque_amnt'        => $chque_amnt,
        'crdt_amnt'         => $crdt_amnt,
        'advnc_amt'         => $advnc_amt,
        'intrm_amt'         => $intrm_amt,
        'final_amt'         => $final_amt,
        'total_amnt'        => $total_amnt,
        'jobOrderCashValue' => $jobOrderCashValue
    );
}

function getVendorCreditLimitAndProjects($con, $vndrid)
{
    $vndrid = mysqli_real_escape_string($con, $vndrid);
    $currentDate = date('Y-m-d');

    $limitQuery = "SELECT id, vendor_amount  FROM `prj_credit_lmt_vndr`  WHERE `vndr_id` = '$vndrid'  AND `status` = '1'  AND `credit_type` = 'Overalllimt'  AND '$currentDate' >= `fromdt`  AND '$currentDate' <= `todt_Expdt`  ORDER BY `created_on` DESC  LIMIT 1";

    $vndrqr = mysqli_query($con, $limitQuery);

    if ($vndrqr && mysqli_num_rows($vndrqr) > 0) {
        $selectedRecord = mysqli_fetch_object($vndrqr);
        $crlim   = number_format($selectedRecord->vendor_amount, 2, ".", "");
        $crlimid = $selectedRecord->id;
    } else {
        $crlim   = "0.00";
        $crlimid = 0;
    }

    $prjQuery = "SELECT y.id AS pid, y.pname  FROM `prj_joborder_req` x  INNER JOIN `prj_project` y ON x.`proj_id` = y.`id`  WHERE x.`vendor` = '$vndrid'  GROUP BY y.`id`  ORDER BY y.`pname` ASC";

    $prjqr = mysqli_query($con, $prjQuery);

    if ($prjqr && mysqli_num_rows($prjqr) > 0) {
        $prjlist = "<option value=''>--- Pick A Project ---</option>";
        while ($fthprj = mysqli_fetch_object($prjqr)) {
            $prjlist .= "<option value='" . $fthprj->pid . "'>" . $fthprj->pname . "</option>";
        }
    } else {
        $prjlist = "<option value=''>No Project Found</option>";
    }

    // Return the packaged data
    return array(
        'crdtlmt'   => $crlim,
        'crdtlmtid' => $crlimid,
        'prjnames'  => $prjlist
    );
}

function getVendorFinancialTotals($con, $db, $vnd_id, $editpageId = '')
{
    $vnd_id = mysqli_real_escape_string($con, $vnd_id);
    $editpageId = mysqli_real_escape_string($con, $editpageId);

    $extraCondition = ($editpageId != '') ? " AND x.pay_request_id !='$editpageId' " : '';

    // Initialize Default Array
    $variablesVndFiltr = [
        'ReqApvAmountOth' => 0,
        'ReqPendingAmountOth' => 0,
        'ReqApvAmountV' => 0,
        'ReqPendingAmountV' => 0,
        'AssignAllAmountVendor' => 0,
        'AssignPendingAmountVendor' => 0,
        'AssignAllAmountOth' => 0,
        'AssignPendingAmountOth' => 0,
        'ReqApvAmountAdj' => 0,
        'ReqPendingAmountAdj' => 0,
        'ReqApvAmountJrnlExp' => 0,
        'ReqPendingAmountJrnlExp' => 0,
        'TotPendingPayReq' => 0,
        'TotApprovePayReq' => 0,
        'TotAllPayAssign' => 0,
        'TotPendingPayAssign' => 0,
        'DirectDebitPendingPay' => 0,
        'TotPending4BankImport' => 0,
        'TotInprocss4Vendor' => 0,
        'debitCrdit' => 0,
        'VendBalance' => 0
    ];


    $totalApprovedAmount = 0.0;
    $totalPendingAmount = 0.0;

    $requestTypes = [
        ['type' => 'vendor', 'column' => 'vendornm', 'additional' => " $extraCondition "],
        ['type' => 'others', 'column' => 'prtclr', 'additional' => " AND y.`othrhead` = '2'"]
    ];

    foreach ($requestTypes as $request) {
        $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt   FROM `fin_all_pay_request` x   INNER JOIN `fin_payment_request_{$request['type']}` y ON y.payreq_id = x.pay_request_id   WHERE x.request_for LIKE '{$request['type']}'   AND y.{$request['column']} = '$vnd_id'  AND x.payreq_status !='6' {$request['additional']} ";

        $result = mysqli_query($con, $query);
        if ($result) {
            while ($res = mysqli_fetch_object($result)) {
                if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                    $totalApprovedAmount += $res->payreq_amt;
                }
                if ($res->payreq_status != '1') {
                    $totalPendingAmount += $res->payreq_amt;
                }
            }
        }
    }
    $variablesVndFiltr['TotApprovePayReq'] = $totalApprovedAmount ?: '0.0';
    $variablesVndFiltr['TotPendingPayReq'] = $totalPendingAmount ?: '0.0';


    // ---------------------------------------------------------
    // PART 2: Calculate Assigned Amounts (Vendor & Others)
    // ---------------------------------------------------------
    $assignmentConfigs = [
        'Vendor' => ['table' => 'fin_payment_entry_vendor', 'col' => 'vndrnm', 'req_for' => 'Vendor', 'paid_col' => 'paid_amnt', 'add_cond' => ''],
        'Oth'    => ['table' => 'fin_payment_entry_others', 'col' => 'particlr', 'req_for' => 'Others', 'paid_col' => 'paid_othr_amt', 'add_cond' => "AND x.othrhd='2'"]
    ];

    foreach ($assignmentConfigs as $key => $cfg) {
        $sql = "SELECT x.id AS EntId, x.{$cfg['paid_col']} AS PaidAmnt, y.preqnum AS PayRequestNum,  x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate   FROM {$cfg['table']} x   INNER JOIN fin_payment_entry y ON y.id = x.payent_id   INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id    WHERE x.{$cfg['col']} = '$vnd_id'   AND y.trnscto = '{$cfg['req_for']}'  AND y.trnsc_type = 'Debit' {$cfg['add_cond']}   AND y.pay_approval_stat NOT IN ('3', '6')";

        $sqAssignEnt = mysqli_query($con, $sql);
        $assignAll = 0.0;
        $assignPending = 0.0;

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                if ($res->pay_approval_stat == '0' || $res->pay_approval_stat == '1') {
                    $assignPending += $res->PaidAmnt;
                }
                if ($res->BankTranscDate > '2024-01-01') {
                    if ((!empty($res->PayRequestNum)) || (!empty($res->PayRequestId) && $res->PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '{$res->PayRequestId}' OR pr_num = '{$res->PayRequestNum}'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                if ($resCheck->payreq_dt > '2024-01-01') {
                                    $assignAll += $res->PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        $variablesVndFiltr["AssignAllAmount{$key}"] = $assignAll;
        $variablesVndFiltr["AssignPendingAmount{$key}"] = $assignPending;
    }


    // ---------------------------------------------------------
    // PART 3: Quick Pending Calculations
    // ---------------------------------------------------------
    // Adjustment Entry Pending
    $sqAdjustmentReq = mysqli_query($con, "SELECT SUM(a.dbt) AS sum_for_pending FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '2' AND a.dc_typ = '1' AND a.nm = '$vnd_id' AND b.status NOT IN ('1', '6') GROUP BY a.nm");
    $variablesVndFiltr['ReqPendingAmountAdj'] = ($res = mysqli_fetch_object($sqAdjustmentReq)) ? ($res->sum_for_pending ?? '0.0') : '0.0';

    // Journal Expense Pending
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id WHERE a.expense_reasons = '2' AND a.expense_reasons_subgroup = '$vnd_id' AND b.finl_aprvl IN ('0', '3','9') GROUP BY a.expense_reasons_subgroup");
    $variablesVndFiltr['ReqPendingAmountJrnlExp'] = ($res = mysqli_fetch_object($sqJrnalExpReq)) ? ($res->sum_for_pending ?? '0.0') : '0.0';

    // Direct Debit Payments Pending
    $DirectDebitJOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('4','5') AND status NOT IN ('1','6')");
    $variablesVndFiltr['DirectDebitPendingPay'] = (float)(mysqli_fetch_object($DirectDebitJOInvproc)->reqAmount ?? 0);

    // Aggregate Calculations
    $variablesVndFiltr['TotPendingPayAssign'] = $variablesVndFiltr['AssignPendingAmountOth'] + $variablesVndFiltr['AssignPendingAmountVendor'];
    $variablesVndFiltr['TotAllPayAssign'] = $variablesVndFiltr['AssignAllAmountOth'] + $variablesVndFiltr['AssignAllAmountVendor'];

    $pendingBankImport = $variablesVndFiltr['TotApprovePayReq'] - $variablesVndFiltr['TotAllPayAssign'];
    $variablesVndFiltr['TotPending4BankImport'] = ($pendingBankImport < 0) ? 0 : $pendingBankImport;

    $variablesVndFiltr['TotInprocss4Vendor'] = $variablesVndFiltr['TotPendingPayReq'] + $variablesVndFiltr['TotPendingPayAssign'] + $variablesVndFiltr['ReqPendingAmountAdj'] + $variablesVndFiltr['ReqPendingAmountJrnlExp'] + $variablesVndFiltr['TotPending4BankImport'] + $variablesVndFiltr['DirectDebitPendingPay'];


    // ---------------------------------------------------------
    // PART 4: Mega UNION Ledger Query & Balance Calculation
    // ---------------------------------------------------------
    $idstmt = "AND a.vendornm='$vnd_id'";
    $idstmt2 = "AND b.user_id='$vnd_id'";
    $idstmt3 = "AND a.expense_reasons_subgroup='$vnd_id'";
    $idstmt4 = "AND c.nm='$vnd_id'";
    $idstmt5 = "AND b.vndrnm='$vnd_id'";
    $idstmt6 = "AND b.particlr='$vnd_id'";
    $idstmt7 = "AND a.seltypname='$vnd_id'";
    $idstmt88 = " AND c.invoice_name = '$vnd_id' ";
    $idstmt99 = " AND x.paymentLedgerTo_no = '$vnd_id' ";

    $ledgerSql = "SELECT * FROM ( 
        (SELECT 2 AS usertype, 1 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no AS gstin, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' AND c.vendor_status = '1' $idstmt GROUP BY a.id) UNION ALL 
        (SELECT 2 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.vendor_name AS username, d.tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id LEFT JOIN prj_vendor d ON d.id = b.user_id WHERE b.user_type = 2 AND d.vendor_status = '1' $idstmt2 AND b.status = 1 GROUP BY c.debitnote_id) UNION ALL 
        (SELECT 2 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.vendor_name AS username, c.tin_no, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id = b.id LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' AND c.vendor_status = '1' $idstmt3) UNION ALL 
        (SELECT 2 AS usertype, 4 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN fin_grouping_subtype d ON d.id = a.trs LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' AND c.vendor_status = '1' $idstmt AND a.is_tds = 1 GROUP BY a.id) UNION ALL 
        (SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 AND c.dc_typ = 1 AND c.inv_typ = 2 $idstmt4) UNION ALL 
        (SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 AND c.dc_typ = 2 AND c.inv_typ = 2 $idstmt4) UNION ALL 
        (SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $idstmt5 AND a.trnsc_type = 'Credit' AND d.vendor_status = '1') UNION ALL 
        (SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $idstmt5 AND a.trnsc_type = 'Debit' AND d.vendor_status = '1') UNION ALL 
        (SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND d.vendor_status = '1') UNION ALL 
        (SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND d.vendor_status = '1') UNION ALL 
        (SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $idstmt88 ) UNION ALL 
        (SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $idstmt99 ) UNION ALL 
        (SELECT 2 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.vendor_name AS username, d.tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_vendor d ON d.id = a.seltypname WHERE a.status = '1' $idstmt7 AND a.opnbalfor = 2 AND d.vendor_status = '1')
    ) results ORDER BY createddate ASC";

    $ledgrres = mysqli_query($con, $ledgerSql);

    $finreport = [];
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        $username = ucwords(strtolower(trim($ledgrrec['username'])));
        if ($username != "") {
            $finreport[$username][$usertype][] = $ledgrrec;
        }
    }

    $net_balance = 0;
    foreach ($finreport as $usrnm => $usrnmdtl) {
        foreach ($usrnmdtl as $usrtyp => $usrdtl) {
            $usrid = $usrdtl[0]['userid'];
            $tot_cr = 0;
            $tot_db = 0;

            foreach ($usrdtl as $usrrec) {
                $adjid = $usrrec['id'];

                // Fetch dynamic DB values if Adjustment Entry (Type 5)
                if ($usrrec['type'] == 5) {
                    if ($usrrec['dr'] != NULL) {
                        $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                        if ($dbcnt > 1) {
                            $usrrec['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrtyp AND nm=$usrid");
                        }
                    } else if ($usrrec['cr'] != NULL) {
                        $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                        if ($cdcnt > 1) {
                            $usrrec['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrtyp AND nm=$usrid");
                        }
                    }
                }
                $tot_db += $usrrec['dr'];
                $tot_cr += $usrrec['cr'];
            }
            $net_balance = $tot_cr - $tot_db;
        }
    }

    $variablesVndFiltr['VendBalance'] = $net_balance - $variablesVndFiltr['TotInprocss4Vendor'];
    $variablesVndFiltr['debitCrdit'] = number_format($net_balance, 2, '.', '');

    return $variablesVndFiltr;
}


function getInvoiceAndJoAmountsCashWise($con, $vnd_id, $j_o_no, $p_no, $pageType = '', $RevmapeditId = '', $DirectPOEdit = '')
{
    // 1. Sanitize Inputs
    $vnd_id = mysqli_real_escape_string($con, $vnd_id);
    $j_o_no = mysqli_real_escape_string($con, $j_o_no);
    $p_no = mysqli_real_escape_string($con, $p_no);

    $extraConditionRevmap = ($RevmapeditId != '') ? " AND x.id !='" . mysqli_real_escape_string($con, $RevmapeditId) . "' " : '';
    $extraCondition = ($pageType != '') ? " AND x.pay_request_id !='" . mysqli_real_escape_string($con, $pageType) . "' " : '';
    $fetchExceptThisDpay = ($DirectPOEdit !== '') ? "AND reqNo != '" . mysqli_real_escape_string($con, $DirectPOEdit) . "'" : '';

    // ---------------------------------------------------------
    // PART 1, 2, 3: Voucher Sum, Credit Limit, Work Value
    // ---------------------------------------------------------
    $sumtotQ = mysqli_query($con, "SELECT SUM(b.totl) as total_sum  FROM fin_voucher a  JOIN fin_voucher_details b ON a.id = b.voucher_id  JOIN prj_joborder_req c ON c.id = a.joborder  WHERE a.status = 1 AND a.projnm = '$p_no'  AND a.vendornm = '$vnd_id' AND c.jon = '$j_o_no'");

    $row = mysqli_fetch_object($sumtotQ);
    $row->total_sum;
    $sumtot = $row->total_sum ?? 0;
    $sumtot = number_format($sumtot, 2, '.', '');

    $joAlert = '0';
    $jocrlim = "0";
    $jocrlimid = 0;
    $jobalanceQ = mysqli_query($con, "SELECT id FROM `prj_joborder_req` WHERE jon='$j_o_no' AND (raise_reqs ='1' OR jo_status!='0')");
    if (mysqli_num_rows($jobalanceQ) > 0) {
        $joAlert = '1';
    } else {
        $currentDate = date('Y-m-d');
        $limitQ = mysqli_query($con, "SELECT x.id, x.gst_amount  FROM prj_credit_lmt_vndr x  WHERE x.credit_type = 'Joborder' AND x.status = '1'  AND x.vndr_id = '$vnd_id' AND x.jo_no = '$j_o_no'  AND '$currentDate' >= x.fromdt AND '$currentDate' <= x.todt_Expdt  ORDER BY x.created_on DESC LIMIT 1");
        if ($limitQ && mysqli_num_rows($limitQ) > 0) {
            $selectedRecord = mysqli_fetch_object($limitQ);
            $jocrlim = number_format($selectedRecord->gst_amount, 2, '.', '');
            $jocrlimid = $selectedRecord->id;
        }
    }

    $subproj = '';
    $squery2 = mysqli_query($con, "SELECT y.sub_proj_id FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.uniqval = y.uniqcode AND x.jon = '$j_o_no' LIMIT 1");
    if ($row = mysqli_fetch_object($squery2)) $subproj = $row->sub_proj_id;

    $joborder_type = 0;
    $srquery = mysqli_query($con, "SELECT joborder_type FROM prj_joborder_req WHERE jon = '$j_o_no'");
    if ($row = mysqli_fetch_object($srquery)) $joborder_type = $row->joborder_type;

    $ptype = '';
    $srptype = mysqli_query($con, "SELECT ptype FROM prj_project WHERE id = '$p_no'");
    if ($row = mysqli_fetch_object($srptype)) $ptype = $row->ptype;

    $avwrkval = 0;
    if (in_array($joborder_type, [3, 6]) || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate") || (in_array($joborder_type, [4, 7]) && $ptype == "Corporate")) {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = '$subproj' AND x.jo_no = '$j_o_no' AND x.status = '1' AND activity LIKE '%Completed%' AND y.status = '1'");
        $avwrkval = mysqli_fetch_assoc($wrkvalqry)['work_value'] ?? 0;
        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = '$subproj' AND x.jo_no = '$j_o_no' AND x.status = '1' AND y.status = '1'");
            $avwrkval = mysqli_fetch_assoc($wrkvalqry2)['work_value'] ?? 0;
        }
    } else {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = '$subproj' AND a.jo_no = '$j_o_no' AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1'");
        $avwrkval = mysqli_fetch_assoc($wrkvalqry)['work_value'] ?? 0;
        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = '$subproj' AND a.jo_no = '$j_o_no' AND a.status = '1' AND b.approve = '1'");
            $avwrkval = mysqli_fetch_assoc($wrkvalqry2)['work_value'] ?? 0;
        }
    }
    $avwrkval = number_format((float)$avwrkval, 2, '.', '');

    // =========================================================
    // THE NEW OPTIMIZED LEDGER SYSTEM (WITH DEBUG LOGGING!)
    // =========================================================
    $JObReqPendingAmountV = 0.0;       // [B]
    $AssignPendingAmountVenJob = 0.0;  // [D]
    $AssignApvAmountVenJob = 0.0;      // [G]

    // INITIALIZE THE MASTER DEBUG LEDGER
    $debug_ledger = [
        'B_PendingRequests_Details' => ['Vendor' => [], 'Others' => []],
        'C_PendingBankingImport_Details' => ['Vendor' => [], 'Others' => []],
        'D_PendingAssignment_Details' => ['Vendor' => [], 'Others' => []]
    ];

    $CHoldingPen = []; // Internal array to cross-reference [C]

    // ---------------------------------------------------------
    // PART 4: Payment Requests (Vendor)
    // ---------------------------------------------------------
    $reqQuery = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, x.payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Vendor' AND y.vendornm = '$vnd_id' AND y.jobodrnum = '$j_o_no' AND x.payreq_status !='6' $extraCondition";
    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];

            if ($res->payreq_status != '1') {
                $JObReqPendingAmountV += $amt;
                $debug_ledger['B_PendingRequests_Details']['Vendor'][] = $log_data; // ADDED TO LEDGER [B]
            } else if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $CHoldingPen[] = ['sector' => 'Vendor', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 5: Reverse Mapping Requests (Others)
    // ---------------------------------------------------------
    $revMapQ = "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, z.payreq_status, x.payreq_amt FROM `fin_reversMappingsp` x INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.status != '6' AND x.othrhead='2' AND z.payreq_status ='1' AND x.prtclrId='$vnd_id' AND x.mapto_no='$j_o_no' $extraConditionRevmap";
    $resultRevMap = mysqli_query($con, $revMapQ);
    if ($resultRevMap) {
        while ($res = mysqli_fetch_object($resultRevMap)) {
            $amt = (float)$res->payreq_amt;
            if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                $log_data = ['pay_request_id' => $res->pay_request_id, 'pr_num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
                $CHoldingPen[] = ['sector' => 'Others', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 6: Process Assignments & Cross-Reference Holding Pen
    // ---------------------------------------------------------

    // 6A. Vendor Assignments
    $qAssignV = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_amt, r.transac_dt, y.pay_rqst_id FROM fin_payment_entry_vendor y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id WHERE y.vndrnm = '$vnd_id' AND y.jobodr_num = '$j_o_no' AND x.trnscto = 'Vendor' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6')";
    $resAssignV = mysqli_query($con, $qAssignV);
    if ($resAssignV) {
        while ($res = mysqli_fetch_object($resAssignV)) {
            $amt = (float)$res->transac_amt;
            $stat = $res->pay_approval_stat;

            if ($stat == '0' || $stat == '1') {
                $AssignPendingAmountVenJob += $amt; // [D]
                $debug_ledger['D_PendingAssignment_Details']['Vendor'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $amt, 'date' => $res->transac_dt, 'status' => 'Pending Assignment']; // ADDED TO LEDGER [D]
            } else if ($stat == '2') {
                $AssignApvAmountVenJob += $amt; // [G]
            }

            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break;
                }
            }
        }
    }

    // 6B. Others (RevMap) Assignments
    $qAssignO = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_amt, r.transac_dt, y.pay_rqst_id FROM fin_payment_entry_others y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id WHERE y.particlr = '$vnd_id' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' AND y.othrhd = '2' AND x.pay_approval_stat NOT IN ('3', '6')";
    $resAssignO = mysqli_query($con, $qAssignO);
    if ($resAssignO) {
        while ($res = mysqli_fetch_object($resAssignO)) {
            $sqlCheckRevmap = mysqli_query($con, "SELECT a.id FROM fin_reversMappingsp a INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE a.status != '6' AND a.othrhead = '2' AND a.prtclrId = '$vnd_id' AND a.mapto_no = '$j_o_no' AND (a.pr_num = '{$res->preqnum}' OR z.pay_request_id = '{$res->pay_rqst_id}') $extraConditionRevmap");

            if (mysqli_num_rows($sqlCheckRevmap) > 0) {
                $amt = (float)$res->transac_amt;
                $stat = $res->pay_approval_stat;

                if ($stat == '0' || $stat == '1') {
                    $AssignPendingAmountVenJob += $amt; // [D]
                    $debug_ledger['D_PendingAssignment_Details']['Others'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $amt, 'date' => $res->transac_dt, 'status' => 'Pending Assignment']; // ADDED TO LEDGER [D]
                } else if ($stat == '2') {
                    $AssignApvAmountVenJob += $amt; // [G]
                }

                foreach ($CHoldingPen as $key => $pending) {
                    if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                        unset($CHoldingPen[$key]);
                        break;
                    }
                }
            }
        }
    }

    // FINAL STEP FOR C: Whatever is left in the Holding Pen goes to the Ledger!
    $TotPendingBnkImprt = 0.0;
    foreach ($CHoldingPen as $pending) {
        $TotPendingBnkImprt += $pending['amt'];
        $debug_ledger['C_PendingBankingImport_Details'][$pending['sector']][] = $pending['log_data']; // ADDED TO LEDGER [C]
    }

    // ---------------------------------------------------------
    // PART 7: Direct Debit
    // ---------------------------------------------------------
    $directDebitInv = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='$j_o_no' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status NOT IN ('1','6') $fetchExceptThisDpay");
    $DirectDebitPInprocessJO = (float)(mysqli_fetch_object($directDebitInv)->reqAmount ?? 0);

    $directDebitApv = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmountApv FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='$j_o_no' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status ='1' $fetchExceptThisDpay");
    $DirectDebitPpaidJO = (float)(mysqli_fetch_object($directDebitApv)->reqAmountApv ?? 0);

    $AssignApvAmountVenJob += $DirectDebitPpaidJO;

    // ---------------------------------------------------------
    // PART 8: Final Calculations
    // ---------------------------------------------------------
    $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV + $DirectDebitPInprocessJO;
    $balanceamntJoBasis = ($jocrlim + $sumtot) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);

    // Return Package (NOW INCLUDES THE DEBUG LEDGER!)
    return [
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
        'JObReqPendingAmountV' => $JObReqPendingAmountV,
        'JoCreditLimitAlert' => $joAlert,
        'debug_ledger' => $debug_ledger // <-- The Missing Piece!
    ];
}

function getInvoiceAndJoAmountsTradeWise($con, $vnd_id, $j_o_no, $p_no, $pageType = '', $RevmapeditId = '', $DirectPOEdit = '')
{


    $vnd_id = mysqli_real_escape_string($con, $vnd_id);
    $j_o_no = mysqli_real_escape_string($con, $j_o_no);
    $p_no   = mysqli_real_escape_string($con, $p_no);

    $extraCondition = '';

    if ($pageType != '') {
        $extraCondition =  " AND x.id !='" .  mysqli_real_escape_string($con, $pageType) .  "' ";
    }

    // =====================================
    // TOTAL VOUCHER AMOUNT
    // =====================================
    $sumtot = 0;

    $sumtotQ = mysqli_query($con, "SELECT SUM(b.totl) as total_sum FROM fin_voucher a JOIN fin_voucher_details b     ON a.id = b.voucher_id JOIN prj_joborder_req c     ON c.id = a.joborder WHERE a.status = 1 AND a.projnm = '$p_no' AND a.vendornm = '$vnd_id' AND c.jon = '$j_o_no'");

    if ($sumtotQ) {
        $sumtotObj = mysqli_fetch_object($sumtotQ);
        $sumtot = $sumtotObj->total_sum ?? 0;
    }

    $sumtot = number_format((float)$sumtot, 2, '.', '');

    $joAlert = '0';
    $jocrlim = 0;
    $jocrlimid = 0;

    $jobalanceQ = mysqli_query($con, "SELECT id FROM prj_joborder_req WHERE jon='$j_o_no' AND (raise_reqs ='1' OR jo_status!='0')");

    if (mysqli_num_rows($jobalanceQ) > 0) {

        $joAlert = '1';
    } else {

        $currentDate = date('Y-m-d');

        $limitQ = mysqli_query($con, "SELECT x.id, x.gst_amount FROM prj_credit_lmt_vndr x WHERE x.credit_type = 'Joborder' AND x.status = '1' AND x.vndr_id = '$vnd_id' AND x.jo_no = '$j_o_no' AND '$currentDate' >= x.fromdt AND '$currentDate' <= x.todt_Expdt ORDER BY x.created_on DESC LIMIT 1");

        if ($limitQ && mysqli_num_rows($limitQ) > 0) {
            $selectedRecord = mysqli_fetch_object($limitQ);
            $jocrlim = $selectedRecord->gst_amount ?? 0;
            $jocrlimid = $selectedRecord->id ?? 0;
        }
    }

    $JObReqPendingAmountV = 0;
    $AssignPendingAmountVenJob = 0;
    $AssignApvAmountVenJob = 0;

    $CHoldingPen = [];

    // =====================================
    // RXIL DISCOUNTING (Requests)
    // =====================================
    $reqQuery = "SELECT x.id, x.discount_req_no, x.created_on, x.status, y.inp_type_no_ReqAmount  FROM fin_rxil_discounting x  INNER JOIN fin_discounting_inp_dtls y ON (x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1')  WHERE x.invoice_type = '2' AND x.invoice_name = '$vnd_id' AND y.inp_type_no = '$j_o_no' AND x.status != '6' $extraCondition";

    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->inp_type_no_ReqAmount;

            if ($res->status != '1') {
                $JObReqPendingAmountV += $amt;
            } else if ($res->status == '1' && $res->created_on > '2024-01-01') {
                $CHoldingPen[] = [
                    'id'  => $res->id,
                    'num' => $res->discount_req_no,
                    'amt' => $amt
                ];
            }
        }
    }

    // =====================================
    // PAYMENT ENTRY (Assignments)
    // =====================================
    $sql = "SELECT x.id AS entry_id, x.preqnum, y.pay_rqst_id, x.pay_approval_stat, z.transac_amt, e.inp_type_no_ReqAmount as JoReqAmnt 
            FROM fin_payment_entry x 
            INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id  
            INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id 
            INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) 
            INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) 
            WHERE x.trnsc_type = 'Debit' 
            AND x.trnscto = 'Bill_Discounting' 
            AND x.pay_approval_stat NOT IN ('3','6','4') 
            AND d.invoice_name='$vnd_id' 
            AND e.inp_type_no='$j_o_no' 
            AND e.disc_type='2' 
            AND d.invoice_type='2'";

    $query = mysqli_query($con, $sql);

    if ($query) {
        while ($row = mysqli_fetch_object($query)) {
            $status = $row->pay_approval_stat;
            $JOamount = (float)$row->JoReqAmnt;

            if ($status == '0' || $status == '1') {
                $AssignPendingAmountVenJob += $JOamount;
            } else if ($status == '2') {
                $AssignApvAmountVenJob += $JOamount;
            }

            // ---> THE MISSING FIX: CROSS-REFERENCE AND REMOVE FROM HOLDING PEN <---
            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($row->preqnum) && $pending['num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['id'] == $row->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break; // Stop looping once we find the match!
                }
            }
        }
    }

    // =====================================
    // FINAL CALCULATION (Banking Import Pending)
    // =====================================
    $TotPendingBnkImprt = 0;

    foreach ($CHoldingPen as $pending) {
        $TotPendingBnkImprt += $pending['amt'];
    }

    $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV;
    $balanceamntJoBasis = ($jocrlim + $sumtot) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);


    return [
        'value1' => (float)$sumtot,
        'value3' => (float)$jocrlim,
        'value4' => (int)$jocrlimid,
        'value5' => '',
        'value6' => (float)$TotJoWiseImpsAmnt,
        'value7' => (float)$AssignApvAmountVenJob,
        'value8' => (float)$balanceamntJoBasis,
        'value90' => (float)$TotPendingBnkImprt,
        'AssignPendingAmountVenJob' => (float)$AssignPendingAmountVenJob,
        'JObReqPendingAmountV' => (float)$JObReqPendingAmountV,
        'JoCreditLimitAlert' => $joAlert
    ];
}

function getInvoiceAndJOAmountsOverall($con, $vnd_id, $j_o_no, $p_no, $pageType = '', $RevmapeditId = '', $DirectPOEdit = '', $discountEdit = '')
{
    // 1. Sanitize Inputs
    $vnd_id = mysqli_real_escape_string($con, $vnd_id);
    $j_o_no = mysqli_real_escape_string($con, $j_o_no);
    $p_no   = mysqli_real_escape_string($con, $p_no);

    $extraConditionRevmap = ($RevmapeditId != '') ? " AND x.id !='" . mysqli_real_escape_string($con, $RevmapeditId) . "' " : '';
    $extraCondition       = ($pageType != '') ? " AND x.pay_request_id !='" . mysqli_real_escape_string($con, $pageType) . "' " : '';
    $fetchExceptThisDpay  = ($DirectPOEdit !== '') ? "AND reqNo != '" . mysqli_real_escape_string($con, $DirectPOEdit) . "'" : '';

    // FIXED: Now correctly uses $discountEdit
    $extraConditionDisc   = ($discountEdit != '') ? " AND x.id !='" . mysqli_real_escape_string($con, $discountEdit) . "' " : '';

    // Global Business Rules
    $systemCutoffDate = '2024-01-01';

    // ---------------------------------------------------------
    // PART 1, 2, 3: Voucher Sum, Credit Limit, Work Value
    // ---------------------------------------------------------
    $sumtot = 0.00;
    $sumtotQ = mysqli_query($con, "SELECT SUM(b.totl) as total_sum FROM fin_voucher a JOIN fin_voucher_details b ON a.id = b.voucher_id JOIN prj_joborder_req c ON c.id = a.joborder WHERE a.status = 1 AND a.projnm = '$p_no' AND a.vendornm = '$vnd_id' AND c.jon = '$j_o_no'");
    if ($sumtotQ && $row = mysqli_fetch_object($sumtotQ)) {
        $sumtot = $row->total_sum ?? 0;
    }
    $sumtot = number_format((float)$sumtot, 2, '.', '');

    $joAlert = '0';
    $jocrlim = 0.00;
    $jocrlimid = 0;

    $jobalanceQ = mysqli_query($con, "SELECT id FROM `prj_joborder_req` WHERE jon='$j_o_no' AND (raise_reqs ='1' OR jo_status!='0')");
    if ($jobalanceQ && mysqli_num_rows($jobalanceQ) > 0) {
        $joAlert = '1';
    } else {
        $currentDate = date('Y-m-d');
        $limitQ = mysqli_query($con, "SELECT x.id, x.gst_amount FROM prj_credit_lmt_vndr x WHERE x.credit_type = 'Joborder' AND x.status = '1' AND x.vndr_id = '$vnd_id' AND x.jo_no = '$j_o_no' AND '$currentDate' >= x.fromdt AND '$currentDate' <= x.todt_Expdt ORDER BY x.created_on DESC LIMIT 1");
        if ($limitQ && mysqli_num_rows($limitQ) > 0) {
            $selectedRecord = mysqli_fetch_object($limitQ);
            $jocrlim = (float)$selectedRecord->gst_amount;
            $jocrlimid = $selectedRecord->id;
        }
    }
    $jocrlim = number_format($jocrlim, 2, '.', '');

    $subproj = '';
    $squery2 = mysqli_query($con, "SELECT y.sub_proj_id FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.uniqval = y.uniqcode AND x.jon = '$j_o_no' LIMIT 1");
    if ($squery2 && $row = mysqli_fetch_object($squery2)) {
        $subproj = $row->sub_proj_id;
    }

    $joborder_type = 0;
    $srquery = mysqli_query($con, "SELECT joborder_type FROM prj_joborder_req WHERE jon = '$j_o_no'");
    if ($srquery && $row = mysqli_fetch_object($srquery)) {
        $joborder_type = $row->joborder_type;
    }

    $ptype = '';
    $srptype = mysqli_query($con, "SELECT ptype FROM prj_project WHERE id = '$p_no'");
    if ($srptype && $row = mysqli_fetch_object($srptype)) {
        $ptype = $row->ptype;
    }

    $avwrkval = 0;
    if (in_array($joborder_type, [3, 6]) || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate") || (in_array($joborder_type, [4, 7]) && $ptype == "Corporate")) {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = '$subproj' AND x.jo_no = '$j_o_no' AND x.status = '1' AND activity LIKE '%Completed%' AND y.status = '1'");
        if ($wrkvalqry && $row = mysqli_fetch_assoc($wrkvalqry)) $avwrkval = $row['work_value'] ?? 0;

        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE x.sub_prj_id = '$subproj' AND x.jo_no = '$j_o_no' AND x.status = '1' AND y.status = '1'");
            if ($wrkvalqry2 && $row = mysqli_fetch_assoc($wrkvalqry2)) $avwrkval = $row['work_value'] ?? 0;
        }
    } else {
        $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = '$subproj' AND a.jo_no = '$j_o_no' AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1'");
        if ($wrkvalqry && $row = mysqli_fetch_assoc($wrkvalqry)) $avwrkval = $row['work_value'] ?? 0;

        if (!$avwrkval) {
            $wrkvalqry2 = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN (SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = '$subproj' AND a.jo_no = '$j_o_no' AND a.status = '1' AND b.approve = '1'");
            if ($wrkvalqry2 && $row = mysqli_fetch_assoc($wrkvalqry2)) $avwrkval = $row['work_value'] ?? 0;
        }
    }
    $avwrkval = number_format((float)$avwrkval, 2, '.', '');


    // =========================================================
    // MASTER LEDGER & HOLDING PEN
    // =========================================================
    $JObReqPendingAmountV = 0.0;       // [B]
    $AssignPendingAmountVenJob = 0.0;  // [D]
    $AssignApvAmountVenJob = 0.0;      // [G]
    $DisCounintgReqPending = 0.0;

    $debug_ledger = [
        'B_PendingRequests_Details' => ['Vendor' => [], 'Others' => [], 'Discounting' => []],
        'C_PendingBankingImport_Details' => ['Vendor' => [], 'Others' => [], 'Discounting' => []],
        'D_PendingAssignment_Details' => ['Vendor' => [], 'Others' => [], 'Discounting' => []]
    ];

    $CHoldingPen = [];

    // ---------------------------------------------------------
    // PART 4: Payment Requests (Vendor)
    // ---------------------------------------------------------
    $reqQuery = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, x.payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Vendor' AND y.vendornm = '$vnd_id' AND y.jobodrnum = '$j_o_no' AND x.payreq_status !='6' $extraCondition";
    $result = mysqli_query($con, $reqQuery);
    if ($result) {
        while ($res = mysqli_fetch_object($result)) {
            $amt = (float)$res->payreq_amt;
            $log_data = ['id' => $res->pay_request_id, 'num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];

            if ($res->payreq_status != '1') {
                $JObReqPendingAmountV += $amt;
                $debug_ledger['B_PendingRequests_Details']['Vendor'][] = $log_data;
            } else if ($res->payreq_status == '1' && $res->payreq_dt > $systemCutoffDate) {
                $CHoldingPen[] = ['sector' => 'Vendor', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 5: Reverse Mapping Requests (Others)
    // ---------------------------------------------------------
    $revMapQ = "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, z.payreq_status, x.payreq_amt FROM `fin_reversMappingsp` x INNER JOIN fin_payment_request_others y ON (x.otherPayid = y.id) INNER JOIN fin_all_pay_request z ON (z.pay_request_id = y.payreq_id) WHERE x.status != '6' AND x.othrhead='2' AND z.payreq_status ='1' AND x.prtclrId='$vnd_id' AND x.mapto_no='$j_o_no' $extraConditionRevmap";
    $resultRevMap = mysqli_query($con, $revMapQ);
    if ($resultRevMap) {
        while ($res = mysqli_fetch_object($resultRevMap)) {
            $amt = (float)$res->payreq_amt;
            if ($res->payreq_status == '1' && $res->payreq_dt > $systemCutoffDate) {
                $log_data = ['id' => $res->pay_request_id, 'num' => $res->pr_num, 'amount' => $amt, 'date' => $res->payreq_dt, 'status_code' => $res->payreq_status];
                $CHoldingPen[] = ['sector' => 'Others', 'id' => $res->pay_request_id, 'num' => $res->pr_num, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 5.5: RXIL Discounting (Requests)
    // ---------------------------------------------------------
    $rxilReqQ = "SELECT x.id, x.discount_req_no, x.created_on, x.status, y.inp_type_no_ReqAmount FROM fin_rxil_discounting x INNER JOIN fin_discounting_inp_dtls y ON (x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1') WHERE x.invoice_type = '2' AND x.invoice_name = '$vnd_id' AND y.inp_type_no = '$j_o_no' AND x.status != '6' $extraConditionDisc";
    $rxilResult = mysqli_query($con, $rxilReqQ);
    if ($rxilResult) {
        while ($res = mysqli_fetch_object($rxilResult)) {
            $amt = (float)$res->inp_type_no_ReqAmount;
            $log_data = ['id' => $res->id, 'num' => $res->discount_req_no, 'amount' => $amt, 'date' => $res->created_on, 'status_code' => $res->status];

            if ($res->status != '1') {
                // FIXED: Removed $JObReqPendingAmountV from here so it doesn't double count.
                $DisCounintgReqPending += $amt;
                $debug_ledger['B_PendingRequests_Details']['Discounting'][] = $log_data;
            } else if ($res->status == '1' && $res->created_on > $systemCutoffDate) {
                $CHoldingPen[] = ['sector' => 'Discounting', 'id' => $res->id, 'num' => $res->discount_req_no, 'amt' => $amt, 'log_data' => $log_data];
            }
        }
    }

    // ---------------------------------------------------------
    // PART 6A: Vendor Assignments
    // ---------------------------------------------------------
    $qAssignV = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_amt, r.transac_dt, y.pay_rqst_id FROM fin_payment_entry_vendor y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id WHERE y.vndrnm = '$vnd_id' AND y.jobodr_num = '$j_o_no' AND x.trnscto = 'Vendor' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6')";
    $resAssignV = mysqli_query($con, $qAssignV);
    if ($resAssignV) {
        while ($res = mysqli_fetch_object($resAssignV)) {
            $amt = (float)$res->transac_amt;
            $stat = $res->pay_approval_stat;

            if ($stat == '0' || $stat == '1') {
                $AssignPendingAmountVenJob += $amt;
                $debug_ledger['D_PendingAssignment_Details']['Vendor'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $amt, 'status' => 'Pending Assignment'];
            } else if ($stat == '2') {
                $AssignApvAmountVenJob += $amt;
            }

            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break;
                }
            }
        }
    }

    // ---------------------------------------------------------
    // PART 6B: Others (RevMap) Assignments [N+1 OPTIMIZED]
    // ---------------------------------------------------------
    // STEP 1: Pre-fetch valid RevMappings into a PHP Array
    $validRevMaps = ['pr_num' => [], 'req_id' => []];
    $qValidMap = mysqli_query($con, "SELECT a.pr_num, z.pay_request_id FROM fin_reversMappingsp a INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE a.status != '6' AND a.othrhead = '2' AND a.prtclrId = '$vnd_id' AND a.mapto_no = '$j_o_no' $extraConditionRevmap");

    if ($qValidMap) {
        while ($rm = mysqli_fetch_object($qValidMap)) {
            if (!empty($rm->pr_num)) $validRevMaps['pr_num'][$rm->pr_num] = true;
            if (!empty($rm->pay_request_id)) $validRevMaps['req_id'][$rm->pay_request_id] = true;
        }
    }

    // STEP 2: Query Assignments and check against the array
    $qAssignO = "SELECT x.id AS EntId, x.preqnum, x.pay_approval_stat, r.transac_amt, r.transac_dt, y.pay_rqst_id FROM fin_payment_entry_others y INNER JOIN fin_payment_entry x ON x.id = y.payent_id INNER JOIN fin_banking_imports r ON r.id = x.bnkimprt_id WHERE y.particlr = '$vnd_id' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' AND y.othrhd = '2' AND x.pay_approval_stat NOT IN ('3', '6')";
    $resAssignO = mysqli_query($con, $qAssignO);
    if ($resAssignO) {
        while ($res = mysqli_fetch_object($resAssignO)) {

            // The PHP Array Check (Replaces the nested database query!)
            $isValidRevMap = false;
            if (!empty($res->preqnum) && isset($validRevMaps['pr_num'][$res->preqnum])) {
                $isValidRevMap = true;
            } elseif (!empty($res->pay_rqst_id) && isset($validRevMaps['req_id'][$res->pay_rqst_id])) {
                $isValidRevMap = true;
            }

            if ($isValidRevMap) {
                $amt = (float)$res->transac_amt;
                $stat = $res->pay_approval_stat;

                if ($stat == '0' || $stat == '1') {
                    $AssignPendingAmountVenJob += $amt;
                    $debug_ledger['D_PendingAssignment_Details']['Others'][] = ['entry_id' => $res->EntId, 'preqnum' => $res->preqnum, 'amount' => $amt, 'status' => 'Pending Assignment'];
                } else if ($stat == '2') {
                    $AssignApvAmountVenJob += $amt;
                }

                foreach ($CHoldingPen as $key => $pending) {
                    if ((!empty($res->preqnum) && $pending['num'] == $res->preqnum) || (!empty($res->pay_rqst_id) && $pending['id'] == $res->pay_rqst_id)) {
                        unset($CHoldingPen[$key]);
                        break;
                    }
                }
            }
        }
    }

    // ---------------------------------------------------------
    // PART 6C: RXIL Discounting Assignments
    // ---------------------------------------------------------
    $qAssignRxil = "SELECT x.id AS entry_id, x.preqnum, y.pay_rqst_id, x.pay_approval_stat, z.transac_amt, e.inp_type_no_ReqAmount as JoReqAmnt FROM fin_payment_entry x INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) WHERE x.trnsc_type = 'Debit' AND x.trnscto = 'Bill_Discounting' AND x.pay_approval_stat NOT IN ('3','6','4') AND d.invoice_name='$vnd_id' AND e.inp_type_no='$j_o_no' AND e.disc_type='2' AND d.invoice_type='2'";
    $resAssignRxil = mysqli_query($con, $qAssignRxil);
    if ($resAssignRxil) {
        while ($row = mysqli_fetch_object($resAssignRxil)) {
            $status = $row->pay_approval_stat;
            $JOamount = (float)$row->JoReqAmnt;

            if ($status == '0' || $status == '1') {
                $AssignPendingAmountVenJob += $JOamount;
                $debug_ledger['D_PendingAssignment_Details']['Discounting'][] = ['entry_id' => $row->entry_id, 'preqnum' => $row->preqnum, 'amount' => $JOamount, 'status' => 'Pending Assignment'];
            } else if ($status == '2') {
                $AssignApvAmountVenJob += $JOamount;
            }

            foreach ($CHoldingPen as $key => $pending) {
                if ((!empty($row->preqnum) && $pending['num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['id'] == $row->pay_rqst_id)) {
                    unset($CHoldingPen[$key]);
                    break;
                }
            }
        }
    }


    // FINAL STEP FOR C: Whatever is left in the Holding Pen goes to Banking Import Pending!
    $TotPendingBnkImprt = 0.0;
    foreach ($CHoldingPen as $pending) {
        $TotPendingBnkImprt += $pending['amt'];
        $debug_ledger['C_PendingBankingImport_Details'][$pending['sector']][] = $pending['log_data'];
    }

    // ---------------------------------------------------------
    // PART 7: Direct Debit
    // ---------------------------------------------------------
    $DirectDebitPInprocessJO = 0.0;
    $directDebitInv = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='$j_o_no' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status NOT IN ('1','6') $fetchExceptThisDpay");
    if ($directDebitInv && $row = mysqli_fetch_object($directDebitInv)) {
        $DirectDebitPInprocessJO = (float)($row->reqAmount ?? 0);
    }

    $DirectDebitPpaidJO = 0.0;
    $directDebitApv = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmountApv FROM `fin_direct_payments` WHERE paymentTpyTo='prj_joborder_req' AND paymentTypTo_no ='$j_o_no' AND paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('3','4') AND status ='1' $fetchExceptThisDpay");
    if ($directDebitApv && $row = mysqli_fetch_object($directDebitApv)) {
        $DirectDebitPpaidJO = (float)($row->reqAmountApv ?? 0);
    }

    $AssignApvAmountVenJob += $DirectDebitPpaidJO;

    // ---------------------------------------------------------
    // PART 8: Final Calculations
    // ---------------------------------------------------------

    // FIXED: $DisCounintgReqPending is now explicitly added here so total math remains correct!
    $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV + $DisCounintgReqPending + $DirectDebitPInprocessJO;

    $balanceamntJoBasis = ($jocrlim + $sumtot) - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);

    // Return Package
    return [
        'value1' => $sumtot,
        'value3' => $jocrlim,
        'value4' => $jocrlimid,
        'value5' => $avwrkval,
        'value6' => $TotJoWiseImpsAmnt,
        'value7' => $AssignApvAmountVenJob,
        'value90' => $TotPendingBnkImprt,
        'value8' => $balanceamntJoBasis,
        'directDbitJo' => $DirectDebitPInprocessJO,
        'JObReqPendingAmountV' => $JObReqPendingAmountV,
        'DisCounintgReqPending' => $DisCounintgReqPending,
        'AssignPendingAmountVenJob' => $AssignPendingAmountVenJob,
        'JoCreditLimitAlert' => $joAlert,
        'debug_ledger' => $debug_ledger
    ];
}

function renderVendorInvoicesList($con, $vnd_id, $j_o_no, $p_no, $pageType = '')
{
    // Sanitize inputs
    $vnd_id = mysqli_real_escape_string($con, $vnd_id);
    $j_o_no = mysqli_real_escape_string($con, $j_o_no);
    $p_no   = mysqli_real_escape_string($con, $p_no);

    // Fetch Vendor and Project Header Details
    $headerSql = "SELECT a.id, a.invno, a.userdt, a.vendornm, a.projnm, a.joborder,  c.vendor_name, c.vendor_address, d.pname, e.jon  FROM fin_voucher a  LEFT JOIN prj_vendor c ON c.id = a.vendornm  LEFT JOIN prj_project d ON d.id = a.projnm  LEFT JOIN prj_joborder_req e ON e.id = a.joborder  WHERE a.status = 1 AND a.projnm = '$p_no'  AND a.vendornm = '$vnd_id' AND e.jon = '$j_o_no' LIMIT 1";

    $sql3 = mysqli_query($con, $headerSql);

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
                        <table class="table">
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
                        // OPTIMIZATION: Removed the while-loop subquery (N+1 query issue). 
                        // Now fetches invoices AND their totals in one fast query using JOIN and GROUP BY.
                        $listSql = "SELECT a.id as invid, a.userdt, a.invno, SUM(b.totl) AS totl 
                                    FROM fin_voucher a 
                                    LEFT JOIN prj_joborder_req c ON c.id = a.joborder 
                                    LEFT JOIN fin_voucher_details b ON a.id = b.voucher_id 
                                    WHERE a.status = 1 AND a.projnm = '$p_no' AND a.vendornm = '$vnd_id' AND c.jon = '$j_o_no'
                                    GROUP BY a.id";

                        $sql = mysqli_query($con, $listSql);
                        $sl = 1;
                        $gtotal = 0;

                        if (mysqli_num_rows($sql) > 0) {
                            while ($res = mysqli_fetch_object($sql)) {
                                $userdt = $res->userdt;
                                $invno = $res->invno;
                                $invid = $res->invid;
                                $totl = $res->totl ?? 0;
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
                        }
                        ?>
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
}

function renderVendorInvoiceDetails($con, $db, $dispatchid)
{
    $dispatchid = mysqli_real_escape_string($con, $dispatchid);
    $user_type_name = "Vendor";

    $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
    $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");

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
            $status = $disrec['status']; // 3:Final Approved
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
            $orgaddress = implode(',', array_filter($orgadd));

            $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
            while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                $vendor_name = $compdtlrec2['vendor_name'];
                $vendor_address = $compdtlrec2['vendor_address'];
                $tin_no = $compdtlrec2['tin_no'];
            }

            $is_tds = $disrec['is_tds'];
            $subtypenm = "";
            if ($is_tds == 1) {
                $trs = $disrec['trs'];
                $tprs = $disrec['tprs'];
                $trspamnt = number_format((float)$disrec['trspamnt'], 2, '.', '');
                $subtypenm = ucwords(strtolower($db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$trs")));
            }

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
    }
    ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">
            <div class="col-md-11 col-xs-10" align="right">
                <form method="POST" action="../pdfdownload2.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="2">
                    <input type="hidden" name="dispatchid" value="<?= htmlspecialchars($dispatchid) ?>">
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
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="3"><strong>Invoice Details</strong></td>
                </tr>
                <tr>
                    <td class="addrs">
                        <strong>Invoice No : </strong><?= htmlspecialchars($invoice_no ?? '') ?><br>
                        <strong>Invoice Date : </strong><?= $format_invoice_date ?? '' ?><br>
                        <strong>Entered By : </strong><?= htmlspecialchars($fullname ?? '') ?><br>
                        <strong>Entry Date : </strong><?= $format_entry_date ?? '' ?><br>
                    </td>
                    <td class="addrs">
                        <strong>Organisation</strong><br>
                        <?= htmlspecialchars($organisation ?? '') ?><br><?= htmlspecialchars($orgaddress ?? '') ?><br>
                        <strong>GST No : </strong><?= htmlspecialchars($org_gst ?? '') ?>
                    </td>
                    <td class="addrs">
                        <strong><?= $user_type_name ?></strong><br>
                        <?= htmlspecialchars($vendor_name ?? '') ?><br><?= htmlspecialchars($vendor_address ?? '') ?><br>
                        <strong>GST No : </strong><?= htmlspecialchars($tin_no ?? '') ?>
                    </td>
                </tr>
            </table>

            <div class="table-responsive">
                <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                    <thead>
                        <tr class="success">
                            <th width="5%" align="center">S/N</th>
                            <th colspan='2' align="center">Particulars</th>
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
                            $tot_taxable = $tot_igst = $tot_cgst = $tot_sgst = $tot_gst = 0;

                            while ($disitemrec = $disitmqry->fetch_assoc()) {
                                $spname = ucwords(strtolower($disitemrec['mat_name']));
                                $dispqnty = $disitemrec['qty'];
                                $rate_per_qty = $disitemrec['rt'];

                                $igst = $disitemrec['igst'];
                                $cgst = $disitemrec['cgst'];
                                $sgst = $disitemrec['sgst'];

                                $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];
                                $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                                $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                                $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];

                                $total = number_format((float)$disitemrec['tot_amt'], 2, '.', '');
                                $tot_inv_val += $total;
                                $sl++; ?>
                                <tr>
                                    <td style="text-align: center;"><?php echo $sl; ?></td>
                                    <td colspan='2' style="text-align: center;"><?php echo htmlspecialchars($spname); ?></td>
                                    <td class="text-right"><?php echo htmlspecialchars($dispqnty); ?></td>
                                    <td class="text-right">&#8377;<?php echo htmlspecialchars($rate_per_qty); ?></td>
                                    <td class="text-right">&#8377;<?php echo htmlspecialchars($disp_qty_amt); ?></td>
                                    <td class="text-right">&#8377;<?php echo ($igst > 0) ? $igst_amnt . "<br>@" . $igst . "%" : $igst; ?></td>
                                    <td class="text-right">&#8377;<?php echo ($cgst > 0) ? $cgst_amnt . "<br>@" . $cgst . "%" : $cgst; ?></td>
                                    <td class="text-right">&#8377;<?php echo ($sgst > 0) ? $sgst_amnt . "<br>@" . $sgst . "%" : $sgst; ?></td>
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
                            <?php if (isset($billed_tcs) && $billed_tcs > 0) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong>TCS</strong></td>
                                    <td class="text-right"><strong>&#8377;<?php echo htmlspecialchars($billed_tcs); ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="9" class="text-right"><strong>Total Amount</strong></td>
                                <td class="text-right"><strong>&#8377;<?php echo $tot_qnt_frmt; ?></strong></td>
                            </tr>
                            <?php if (isset($is_tds) && $is_tds == 1) { ?>
                                <tr>
                                    <td colspan="9" class="text-right"><strong><?php echo htmlspecialchars($subtypenm); ?> @ <?php echo htmlspecialchars($tprs); ?> %</strong></td>
                                    <td class="text-right"><strong>&#8377;<?php echo htmlspecialchars($trspamnt); ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr style="text-align: right;">
                                <td colspan="10">
                                    <div class="alert alert-<?php echo htmlspecialchars($ststyle); ?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                        <strong><?php echo htmlspecialchars($stname); ?></strong>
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
                                                    <?php
                                                    $getbmsqr = mysqli_query($con, "SELECT b.remark, b.descp, b.created_by, b.created, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by WHERE b.voucher_id=$dispatchid");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    ?>
                                                        <tr style="text-align: center;">
                                                            <td><?php echo htmlspecialchars($fthbms->remark); ?></td>
                                                            <td><?php echo htmlspecialchars($fthbms->fullname); ?></td>
                                                            <td><?php echo htmlspecialchars($fthbms->descp); ?></td>
                                                            <td><?php echo date("d-m-Y", strtotime($fthbms->created)); ?></td>
                                                            <td><?php echo date("H:i a", strtotime($fthbms->created)); ?></td>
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
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .text-right{text-align: right;} .text-center{text-align: center;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
}

function renderCreditLimitDetails($con, $db, $dispatchid)
{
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
                    <strong><?= htmlspecialchars($vendor_name) ?></strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td <?= ($credit_type == 'Joborder') ? 'colspan="5"' : '' ?>>
                            <strong>Vendor Name: </strong><?= htmlspecialchars($vendor_name) ?><br>
                            <strong>GST No.: </strong><?= htmlspecialchars($tin_no) ?><br>
                            <strong>Vendor Address: </strong><?= htmlspecialchars($vendor_address) ?>
                        </td>
                        <?php if ($credit_type != 'Joborder') {
                            $limit_q = mysqli_query($con, "SELECT vendor_amount FROM `prj_credit_lmt_vndr` WHERE unique_id='$unique_id' AND credit_type='Overalllimt' AND status='1' ORDER BY id DESC LIMIT 1");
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
                        $jobs_q = mysqli_query($con, "SELECT jo_no, job_value, vendor_credit_prcnt, gst_amount FROM `prj_credit_lmt_vndr` WHERE unique_id='$unique_id' AND credit_type='Joborder' AND status='1' ORDER BY id DESC");
                        $i = 1;
                        while ($job = mysqli_fetch_object($jobs_q)) { ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center text-danger"><?= htmlspecialchars($job->jo_no) ?></td>
                                <td class="text-right"><?= $db->formatIndianCurrencySP($job->job_value, '1') ?></td>
                                <td class="text-center"><?= htmlspecialchars($job->vendor_credit_prcnt) ?> %</td>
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
                    $statusLabels = [
                        '<b class="text-info">Raised</b>',
                        '<b class="text-primary">Passed</b>',
                        '<b class="text-success">Approved</b>',
                        '<b class="text-warning">Recheck</b>',
                        '<b class="text-danger">Rejected</b>'
                    ];

                    while ($app = mysqli_fetch_object($resultapp)) {
                        $approver_q = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='{$app->approve_by}'");
                        $approver = mysqli_fetch_object($approver_q);
                    ?>
                        <tr class="text-center">
                            <td><?= $a++ ?></td>
                            <td><?= $statusLabels[$app->status] ?? '' ?></td>
                            <td><?= htmlspecialchars($approver->fullname ?? '') ?></td>
                            <td><?= date('d-m-Y', strtotime($app->approve_date)) ?></td>
                            <td><?= htmlspecialchars($app->dtlmsg) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}

function renderVendorWiseDetails($con, $db, $data)
{
    $vendroid = mysqli_real_escape_string($con, $data['vnd_id'] ?? '');

    // Format all variables
    $resButNotApprv        = $db->formatIndianCurrencySP($data['resButNotApprv'] ?? 0, '1');
    $penToAssign           = $db->formatIndianCurrencySP($data['penToAssign'] ?? 0, '1');
    $totPenJrnlExpEnty     = $db->formatIndianCurrencySP($data['variable2'] ?? 0, '1');
    $totPenAdjEntry        = $db->formatIndianCurrencySP($data['variable1'] ?? 0, '1');
    $penToBankingImport    = $db->formatIndianCurrencySP($data['penToBankingImport'] ?? 0, '1');
    $totInprocessAmount    = $db->formatIndianCurrencySP($data['totInprocessAmount'] ?? 0, '1');
    $DirectDebitPendingVnd = $db->formatIndianCurrencySP($data['variable3'] ?? 0, '1');

    $qu = mysqli_query($con, "SELECT vendor_name, vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name ?? '';
    $vendor_address = $re->vendor_address ?? ''; ?>

    <style>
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

        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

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
                                <strong>Vendor Name:- <?php echo htmlspecialchars($name); ?></strong><br>
                                <p>Address:- <?php echo htmlspecialchars($vendor_address); ?></p>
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
                        <th style="text-align: right;"><?php echo $resButNotApprv; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Journal Expense', 'JEPR03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Journal Expense Request </th>
                        <th style="text-align: right;"><?php echo $totPenJrnlExpEnty; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Adjustment Invoice', 'ADI03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Pending Adjustment Invoice (Dr) Request </th>
                        <th style="text-align: right;"><?php echo $totPenAdjEntry; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Direct Debit Pending Payment', 'DDP-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th>Total Direct Debit Pending Payment</th>
                        <th style="text-align: right;"><?php echo $DirectDebitPendingVnd; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'PA01-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 6 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo $penToAssign; ?></th>
                    </tr>
                    <tr class="tot" style="background-color: #f0f8ff !important;cursor: pointer;">
                        <th class="text-right text-danger" colspan="2">Grand Total for the Vendor</th>
                        <th class="text-danger text-right"><?php echo $totInprocessAmount; ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.tot').on('click', function() {
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000);
            });
        });
    </script>
<?php
}

function renderJoWiseDetails($con, $db, $data)
{
    // Sanitize and extract data
    $vendroid = mysqli_real_escape_string($con, $data['vnd_id'] ?? '');
    $j_o_no   = htmlspecialchars($data['j_o_no'] ?? '');

    // Format all variables
    $resButNotApprv        = $db->formatIndianCurrencySP($data['resButNotApprv'] ?? 0, '1');
    $penToAssign           = $db->formatIndianCurrencySP($data['penToAssign'] ?? 0, '1');
    $penToBankingImport    = $db->formatIndianCurrencySP($data['penToBankingImport'] ?? 0, '1');
    $totInprocessAmount    = $db->formatIndianCurrencySP($data['totInprocessAmount'] ?? 0, '1');
    $DirectDebitPpaidJO    = $db->formatIndianCurrencySP($data['variable2'] ?? 0, '1');
    $DiscountingPenJO    = $db->formatIndianCurrencySP($data['variable3'] ?? 0, '1'); // Trade wise Pending count only keep this for Combine Trade and Cash time

    // Fetch Vendor Info
    $qu = mysqli_query($con, "SELECT vendor_name, vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name ?? '';
    $vendor_address = $re->vendor_address ?? ''; ?>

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
    </style>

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
                                <input type="hidden" name="joNo" id="joNo" value="<?php echo $j_o_no; ?>" readonly>
                                <strong>Vendor Name:- <?php echo htmlspecialchars($name); ?></strong><br>
                                <strong>Job Order No:- <?php echo $j_o_no; ?></strong><br>
                                <p>Address:- <?php echo htmlspecialchars($vendor_address); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv; ?></th>
                    </tr>
                    <!--This below will be removed if we do the only Cash wise /Only keep for the both Combine Cash and Trade-->
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'BDPJO-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th> Total Pending Discounting Request </th>
                        <th style="text-align: right;"><?php echo $DiscountingPenJO; ?></th>
                    </tr>
                    <!--End of Trade and Cash Combine this will remove we will get only Cash wise modal for the inprocess-->
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PA01-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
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
                    
                     <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer;">
                        <th class="text-right text-danger">Total Pending Amount Requested for the Job Order</th>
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
}

function renderVendorLedgerStatement($con, $db, $data)
{
    // Sanitize input
    $cust_id = mysqli_real_escape_string($con, $data['cust_id'] ?? '');
    $orgns = 1000;
    $todate = date("d-m-Y");

    // Fetch Ledger Data
    $en_ledgdtls = $db->getVendorLedgerstatement('2000-01-01', $todate, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);

    // Extract Variables
    $organisation = $ledgdtls['organisation'] ?? '';
    $companynm = $ledgdtls['companynm'] ?? '';
    $ob = $ledgdtls['ob'] ?? '0.00';
    $filter_ledg_array = $ledgdtls['filter_ledg_array'] ?? []; ?>

    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-9">
                    <strong><?= htmlspecialchars(ucwords(strtolower($companynm))) ?> LEDGER</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example22" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="5">
                            <strong>Vendor Name : </strong><?= htmlspecialchars($companynm) ?><br>
                            <strong>Organisation : </strong><?= htmlspecialchars($organisation) ?>
                        </td>
                        <td colspan="5">
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= htmlspecialchars($ob) ?><?php } ?>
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

                        foreach ($filter_ledg_array as $key => $custrec) {
                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];
                            $JobOrderNo = $custrec['JoId'] ?? '';
                            $dn_type = $custrec['invtype'] ?? 0;

                            // Handle Payment Request Number
                            if (!empty($custrec['PmtReqNo'])) {
                                $PmtReqNo = $custrec['PmtReqNo'];
                            } else {
                                $PmtReqNo = '<font color="red">Not Available</font>';
                            }

                            // Handle Job Order Number Mapping
                            if ($JobOrderNo != '000') {
                                if ($JobOrderNo != '' && $JobOrderNo != '00') {
                                    if ($type == 1 || $type == 4) {
                                        $JobOrderNo = $db->shownamefromidAlt('jon', 'prj_joborder_req', "id='$JobOrderNo'");
                                    }
                                    $JobOrderNo = 'JO - ' . $JobOrderNo;
                                } else {
                                    $JobOrderNo = '<font color="red">Not Available</font>';
                                }
                            } else if ($JobOrderNo == '000') {
                                $JobOrderNo = 'Not Used';
                            }

                            // Identify Transaction Type & Details
                            $reference = '';
                            if ($type == 1) {
                                $ttypename = "Bill";
                                $particular_name = $invoice_no;
                            } else if ($type == 2) {
                                $reference = $custrec['particular_name'] ?? '';
                                $dbtpe = "";
                                if ($dn_type == 1) $dbtpe = "Quantity Return";
                                else if ($dn_type == 2) $dbtpe = "Rate difference";
                                else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                $ttypename = "Debit Note (" . $dbtpe . ")";
                                $particular_name = $invoice_no;
                            } else if ($type == 4) {
                                $ttypename = "Bill Tds";
                                $particular_name = $custrec['particulars'] ?? '';
                                $reference = $invoice_no;
                            } else if ($type == 6) {
                                $ttypename = "Payment";
                                $particular_name = $custrec['particular_name'] ?? '';
                                $reference = $invoice_no;
                            } else if ($type == 5) {
                                $ttypename = "Adj. Entry";
                                $particular_name = $custrec['particular_name'] ?? '';
                                $reference = $invoice_no;
                            } else if ($type == 3) {
                                $ttypename = "Expense";
                                $particular_name = $custrec['particular_name'] ?? '';
                                $reference = $invoice_no;
                            } else if ($type == 80) {
                                $ttypename = "Bill Discounting";
                                $particular_name = $custrec['particular_name'] ?? '';
                                $reference = $invoice_no;
                            } else if ($type == 90) {
                                $ttypename = $custrec['invtype'] ?? '';
                                $particular_name = $custrec['particular_name'] ?? '';
                                $reference = $invoice_no;
                            } else {
                                $ttypename = "Other";
                                $particular_name = $invoice_no;
                            }

                            // Financial Math
                            $dr = ($custrec['dr'] == "") ? 0.00 : (float)$custrec['dr'];
                            $cr = ($custrec['cr'] == "") ? 0.00 : (float)$custrec['cr'];
                            $bal = ($custrec['bal'] == "") ? 0.00 : (float)$custrec['bal'];

                            $all_dr += $dr;
                            $all_cr += $cr;
                            $all_bal = $bal; // Balance is a running total, so keep the last row's balance

                            $createddate = date("d-m-Y", strtotime($custrec['createddate']));
                            $sl++;
                    ?>

                            <?php if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr onclick="showVendInvDtls(<?php echo $type; ?>, <?php echo $id; ?>, 2, <?php echo $dn_type; ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } ?>
                                <td align="center"><?php echo $sl; ?></td>
                                <td align="center"><?php echo $ttypename; ?></td>
                                <td align="center"><?php echo $createddate; ?></td>
                                <td align="center"><?php echo $reference; ?></td>
                                <td align="center"><?php echo ($type == 6) ? $PmtReqNo : '----'; ?></td>
                                <td align="center"><?php echo $JobOrderNo; ?></td>
                                <td align="center"><?php echo $particular_name; ?></td>
                                <td align="right">&#8377;<?php echo number_format($dr, 2, '.', ''); ?></td>
                                <td align="right">&#8377;<?php echo number_format($cr, 2, '.', ''); ?></td>
                                <td align="right">&#8377;<?php echo number_format($bal, 2, '.', ''); ?></td>
                                </tr>
                            <?php
                        }
                            ?>
                            <tr>
                                <td colspan="7" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?php echo number_format($all_dr, 2, '.', ''); ?></strong></td>
                                <td align="right">&#8377;<strong><?php echo number_format($all_cr, 2, '.', ''); ?></strong></td>
                                <td align="right">&#8377;<strong><?php echo number_format($all_bal, 2, '.', ''); ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="7" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?php echo htmlspecialchars($ob); ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}

function getProjectCreditLimit($con, $projectId, $editpageId = '')
{
    $projectId = mysqli_real_escape_string($con, $projectId);
    $extraCondition = ($editpageId != '') ? " AND b.pay_request_id !='" . mysqli_real_escape_string($con, $editpageId) . "' " : '';

    // 1. Get Project Credit Limit
    $limitQ = mysqli_query($con, "SELECT credit_amount FROM project_cr_limit  WHERE project_id = '$projectId' AND status = 1  AND CURDATE() BETWEEN form_date AND exp_date  ORDER BY exp_date DESC LIMIT 1");
    $credit_amount = ($limitQ && mysqli_num_rows($limitQ) > 0) ? mysqli_fetch_object($limitQ)->credit_amount : 0;

    // 2. Get In-Process Amount
    $inProcessQ = mysqli_query($con, "SELECT SUM(b.payreq_amt) as totalAmount  FROM fin_payment_request_vendor a  LEFT JOIN fin_all_pay_request b ON a.payreq_id = b.pay_request_id  LEFT JOIN fin_payment_request c ON a.payreq_id = c.id  WHERE b.status NOT IN ('1','6')  AND c.`created_on` > '2024-01-01 00:00:00'  AND a.prjnm = '$projectId' $extraCondition");
    $improcessAmountProjBasis = mysqli_fetch_object($inProcessQ)->totalAmount ?? 0.00;

    return [
        'prjImporicessAmnt' => $improcessAmountProjBasis,
        'PrjCrLimit'        => $credit_amount
    ];
}

function getSubprojectsByProject($con, $p_id)
{
    $p_id = mysqli_real_escape_string($con, $p_id);

    // 1. Build Sub-project Options
    $options = "<option value=''> --- Select Sub-Project --- </option>";
    $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$p_id' ORDER BY spname ASC");

    if ($squery && mysqli_num_rows($squery) > 0) {
        while ($res = mysqli_fetch_object($squery)) {
            $options .= "<option value='" . htmlspecialchars($res->id) . "'>" . htmlspecialchars($res->spname) . "</option>";
        }
    } else {
        $options .= "<option value=''>No sub-projects available</option>";
    }

    // 2. Get Project Type
    $ptype = '';
    $ptyquery = mysqli_query($con, "SELECT ptype FROM `prj_project` WHERE id='$p_id'");
    if ($ptyquery && mysqli_num_rows($ptyquery) > 0) {
        $ptype = mysqli_fetch_object($ptyquery)->ptype;
    }

    return [
        'options' => $options,
        'ptype'   => $ptype,
    ];
}

function getJobOrderOptions($con, $p_id, $Sp_id, $v_id)
{
    // Sanitize inputs
    $p_id  = mysqli_real_escape_string($con, $p_id);
    $Sp_id = mysqli_real_escape_string($con, $Sp_id);
    $v_id  = mysqli_real_escape_string($con, $v_id);

    $options = "<option value=''> --- Select Job Order --- </option>";

    // Get valid Job Orders
    $joquery = mysqli_query($con, "SELECT a.jon  FROM prj_joborder_req a  INNER JOIN prj_joborder_req_dtls b ON (a.uniqval = b.uniqcode)  WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id'  AND a.jon !='' AND a.app_status='1' AND a.block_req_raise !='1' AND a.jo_acceptance='1'  GROUP BY a.jon");

    if ($joquery && mysqli_num_rows($joquery) > 0) {
        while ($res = mysqli_fetch_object($joquery)) {
            $options .= "<option value='" . htmlspecialchars($res->jon) . "'> JO- " . htmlspecialchars($res->jon) . " </option>";
        }
    } else {
        $options .= "<option value=''> --- No Job-Order available --- </option>";
    }

    return $options;
}


// Old Project Fetching method----
// Project Wise Standard Function to fetch Payment Requests (Vendor, Others, Transporter, Supplier, Rent)
function processProjStandardRequests($con, $p_id, $sector_name, $join_table, $project_col, $amount_col, $extraCondition, &$response)
{
    $cutoff_date = '2024-01-01';

    $response['debug_ledger']['B_PendingRequests_Details'][$sector_name] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name] = [];

    $sql = "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, $amount_col AS request_amount 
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

// Project Wise Standard Function to check assignments and cross-reference the Banking Import holding pen.
function processProjAssignments($con, $p_id, $trnscto_name, $ledger_key, $join_table, $project_col, &$response)
{
    $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key] = [];

    $sql = "SELECT x.id AS entry_id, x.preqnum, x.pay_approval_stat, z.transac_amt, z.transac_dt, y.* 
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

            $pay_rqst_id = ($trnscto_name == 'Cheque') ? ($row['chqno'] ?? '') : ($row['pay_rqst_id'] ?? '');

            // --- 1. LOG PENDING ASSIGNMENTS [D] ---
            if ($status == '0' || $status == '1') {
                if ($status == '0') $response['totals']['PendingIntialAssignment'] += $amount;
                if ($status == '1') $response['totals']['PendingFinalAssignment'] += $amount;

                $response['totals']['D_PendingAssignment'] += $amount;
                $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key][] = [
                    'entry_id' => $row['entry_id'],
                    'preqnum'  => $preqnum,
                    'amount'   => $amount,
                    'date'     => $row['transac_dt'],
                    'status'   => 'Pending Assignment'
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
                        $match_found = (!empty($preqnum) && $pending_req['pr_num'] == $preqnum) ||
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

// Project wise value Calculation Main Funcation 
function getProjectReportValueData($con, $p_id, $pageType = '', $requestType = '')
{
    $p_id = mysqli_real_escape_string($con, $p_id);
    $cutoff_date = '2024-01-01';

    // Set up Edit Mode Variables
    $extraConditionV = $extraConditionS = $extraConditionO = '';
    $extraConditionT = $extraConditionE = $extraConditionChq = $extraConditionBD = '';

    if ($pageType != '' && $requestType != '') {
        $editpageId = mysqli_real_escape_string($con, $pageType);
        if ($requestType == 'Vendor') $extraConditionV = " AND x.pay_request_id !='$editpageId' ";
        if ($requestType == 'Supplier') $extraConditionS = " AND x.pay_request_id !='$editpageId' ";
        if ($requestType == 'Others') $extraConditionO = " AND x.pay_request_id !='$editpageId' ";
        if ($requestType == 'Transporter') $extraConditionT = " AND x.pay_request_id !='$editpageId' ";
        if ($requestType == 'Expense') $extraConditionE = " AND id !='$editpageId' ";
        if ($requestType == 'Cheque') $extraConditionChq = " AND id !='$editpageId' ";
        if ($requestType == 'Bill_Discounting') $extraConditionBD = " AND id !='$editpageId' ";
    }

    $variables = [];

    // --- A. Project Valuation ---
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `approve_status` = 1 ORDER BY `project_id` DESC");
    $variables['project_value'] = ($squery && mysqli_num_rows($squery) > 0) ? mysqli_fetch_object($squery)->totProjectValue : '0.00';

    // --- B. Project Credit Limit ---
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`, `credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE() AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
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

    // Override if manually provided and project value > 0
    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') {
        $variables['credit_amount'] = '0.000';
    }

    // --- C. Collection Amount Fetching (N+1 OPTIMIZED) ---
    $variables['totalCollAmt'] = 0;
    $payIdsForSubQ = [];

    $sprjCrBalanceQ = mysqli_query($con, "SELECT x.id AS payEntryId, y.collection_approve, z.transac_amt  FROM fin_payment_entry x  INNER JOIN fin_payment_entry_collection y ON x.id = y.payent_id  INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id  WHERE x.pay_approval_stat = '2' AND y.prj_id = '$p_id'");

    if ($sprjCrBalanceQ) {
        while ($row = mysqli_fetch_assoc($sprjCrBalanceQ)) {
            if ($row['collection_approve'] != '7') {
                $variables['totalCollAmt'] += (float)($row['transac_amt'] ?? 0);
            } else {
                $payIdsForSubQ[] = $row['payEntryId']; // Collect IDs for batch processing
            }
        }
    }

    // Batch process all approved collections in ONE query instead of inside a loop
    if (!empty($payIdsForSubQ)) {
        $idList = implode("','", array_map(function ($id) use ($con) {
            return mysqli_real_escape_string($con, $id);
        }, $payIdsForSubQ));
        $subCollectionQuery = mysqli_query($con, "SELECT cash_rcv, deduction FROM coll_collection WHERE payment_id IN ('$idList') AND collection_approve = '7'");
        if ($subCollectionQuery) {
            while ($rowe34 = mysqli_fetch_assoc($subCollectionQuery)) {
                $variables['totalCollAmt'] += (float)$rowe34['cash_rcv'] + (float)$rowe34['deduction'];
            }
        }
    }

    // --- D. Initialize Master Output Array ---
    $response = [
        'totals' => [
            'A_GrandTotalPending' => 0,
            'B_PendingRequests' => 0,
            'C_PendingBankingImport' => 0,
            'D_PendingAssignment' => 0,
            'G_ApprovedAssignment' => 0,
            'H_PendingChequeEntry' => 0,
            'I_ApprovedChequeEntryNotIssued' => 0,
            'PendingIntialAssignment' => 0,
            'PendingFinalAssignment' => 0,
        ],
        'debug_ledger' => [
            'B_PendingRequests_Details' => [],
            'C_PendingBankingImport_Details' => [],
            'D_PendingAssignment_Details' => [],
            'E_PendingChequeEntry_Details' => [],
            'F_ApprovedChequeEntryNotIssued_Details' => ['Not Devloped'],
        ],
        'ProjectDtls' => [
            'project_value' => $variables['project_value'],
            'credit_amount' => $variables['credit_amount'],
            'CrLimitID' => $variables['CrLimitID'],
            'credit_type' => $variables['credit_type'],
            'totalCollAmt' => $variables['totalCollAmt'],
        ],
    ];

    // --- E. Process Standard Requests ---
    processProjStandardRequests($con, $p_id, 'Vendor', 'fin_payment_request_vendor', 'y.prjnm', 'x.payreq_amt', $extraConditionV, $response);
    processProjStandardRequests($con, $p_id, 'Others', 'fin_payment_request_others', 'y.prjid', 'x.payreq_amt', $extraConditionO, $response);
    processProjStandardRequests($con, $p_id, 'Transporter', 'fin_payment_request_transporter', 'y.prjid', 'x.payreq_amt', $extraConditionT, $response);
    processProjStandardRequests($con, $p_id, 'Supplier', 'fin_payment_request_supplier', 'y.prjctnm', 'x.payreq_amt', $extraConditionS, $response);
    processProjStandardRequests($con, $p_id, 'Rent', 'fin_payment_request_rent_details', 'y.p_id', 'y.rate', "", $response);


    // --- F. EXPENSE REQUESTS ---
    $response['debug_ledger']['B_PendingRequests_Details']['Expense'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'] = [];
    $query_exp = mysqli_query($con, "SELECT id, req_no, created_on, is_approve_show, total_amount FROM exp_payment_request WHERE project_id = '$p_id' AND is_approve_show != '6' $extraConditionE");
    if ($query_exp) {
        while ($row = mysqli_fetch_object($query_exp)) {
            $amount = (float)$row->total_amount;
            $status = $row->is_approve_show;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->req_no, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Expense'][] = $debug_log;
            } else if ($status == '1' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'][] = $debug_log;
            }
        }
    }

    // --- G. LC DISCOUNTING ---
    $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'] = [];
    $query_lc = mysqli_query($con, "SELECT id, lcd_uniqueId, created_dt, aproval_status, totl_amt_discunt FROM fin_lc_discunt WHERE prj_id = '$p_id' AND aproval_status != '6'");
    if ($query_lc) {
        while ($row = mysqli_fetch_object($query_lc)) {
            $amount = (float)$row->totl_amt_discunt;
            $status = $row->aproval_status;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->lcd_uniqueId, 'amount' => $amount, 'date' => $row->created_dt, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->lcd_uniqueId != '' && $row->created_dt > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'][] = $debug_log;
            }
        }
    }

    // --- H. CHEQUE ISSUE ENTRIES ---
    $response['debug_ledger']['B_PendingRequests_Details']['Cheque'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'] = [];
    $query_chq = mysqli_query($con, "SELECT x.id, x.chqno as chqNoId, x.reqno as reqNoId, x.chq_request_number, x.created_on, x.approvestatus, x.amount FROM chqissueentry x INNER JOIN chq_rqentry z ON x.reqno = z.id WHERE x.prj_id = '$p_id' AND x.approvestatus != '6' AND COALESCE(x.chq_cncl_rtrn_typeReq, '0') != '1'");
    if ($query_chq) {
        while ($row = mysqli_fetch_object($query_chq)) {
            $amount = (float)$row->amount;
            $status = $row->approvestatus;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->chq_request_number, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Cheque'][] = $debug_log;
            } else if ($status == '1' && $row->id != '' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'][] = $debug_log;
            }
        }
    }

    // Cheque Entry Extras
    $sqlReqChq = mysqli_query($con, "SELECT `id` AS chqReqId, `amount` AS chqReqAmount, `aprvl_status`, `chquniqnm`, created_on AS chqReqCreatedAt FROM `chq_rqentry` WHERE `prjct`='$p_id' AND `aprvl_status` NOT IN ('6','1') $extraConditionChq");
    if ($sqlReqChq && mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $amount = (float)$fetchReq->chqReqAmount;
            $response['totals']['H_PendingChequeEntry'] += $amount;
            $response['debug_ledger']['E_PendingChequeEntry_Details']['ChequeEntry'][] = [
                'pay_request_id' => $fetchReq->chqReqId,
                'pr_num' => $fetchReq->chquniqnm,
                'amount' => $amount,
                'date' => $fetchReq->chqReqCreatedAt,
                'status_code' => $fetchReq->aprvl_status
            ];
        }
    }

    $sqlReqChq1 = mysqli_query($con, "SELECT r.id, r.amount, SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN 1 ELSE 0 END) AS cntNot6, SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6, COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN c.amount ELSE 0 END), 0) AS issuedAmount FROM chq_rqentry r LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$p_id' WHERE r.prjct = '$p_id' AND r.aprvl_status = '1' GROUP BY r.id");
    $requestPending = 0;
    while ($fetch = mysqli_fetch_object($sqlReqChq1)) {
        if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
            $requestPending += $fetch->amount;
            continue;
        }
        if ($fetch->cntNot6 > 0) {
            $remaining = $fetch->amount - $fetch->issuedAmount;
            if ($remaining > 0) $requestPending += $remaining;
        }
    }
    $response['totals']['I_ApprovedChequeEntryNotIssued'] += $requestPending;


    // --- I. TRADE DISCOUNTING ---
    $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'] = [];
    $query_TD = mysqli_query($con, "SELECT id, discount_req_no, request_amount, status, created_on FROM fin_rxil_discounting WHERE prj_id = '$p_id' AND status != '6' $extraConditionBD");
    if ($query_TD) {
        while ($row = mysqli_fetch_object($query_TD)) {
            $amount = (float)$row->request_amount;
            $status = $row->status;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->discount_req_no, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->discount_req_no != '' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'][] = $debug_log;
            }
        }
    }

    // --- J. PROCESS ALL ASSIGNMENTS ---
    processProjAssignments($con, $p_id, 'Vendor', 'Vendor', 'fin_payment_entry_vendor', 'prjct_name', $response);
    processProjAssignments($con, $p_id, 'Others', 'Others', 'fin_payment_entry_others', 'prj_name', $response);
    processProjAssignments($con, $p_id, 'Transporter', 'Transporter', 'fin_payment_entry_transporter', 'prjctnm', $response);
    processProjAssignments($con, $p_id, 'Supplier', 'Supplier', 'fin_payment_entry_supplier', 'prj_name', $response);
    processProjAssignments($con, $p_id, 'Rent', 'Rent', 'fin_payment_entry_rent', 'prjct', $response);
    processProjAssignments($con, $p_id, 'Expense', 'Expense', 'fin_payment_entry_expense', 'prjct', $response);
    processProjAssignments($con, $p_id, 'LC_Processing', 'LC_Discounting', 'fin_payment_entry_lc', 'prj_id', $response);
    processProjAssignments($con, $p_id, 'Cheque', 'Cheque', 'fin_payment_entry_chq', 'prj_id', $response);
    processProjAssignments($con, $p_id, 'Bill_Discounting', 'Bill_Discounting', 'fin_payment_entry_rxil', 'prj_id', $response);


    // --- K. CALCULATE FINAL TOTALS ---
    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'] as $sector => $requests) {
        foreach ($requests as $req) {
            $response['totals']['C_PendingBankingImport'] += $req['amount'];
        }
    }

    $response['totals']['A_GrandTotalPending'] =
        $response['totals']['B_PendingRequests'] +
        $response['totals']['H_PendingChequeEntry'] +
        $response['totals']['I_ApprovedChequeEntryNotIssued'] +
        $response['totals']['C_PendingBankingImport'] +
        $response['totals']['D_PendingAssignment'];

    // Safe Casting
    $totalCollAmt = (float)($variables['totalCollAmt'] ?? 0);
    $G_ApprovedAssignment = (float)$response['totals']['G_ApprovedAssignment'];
    $A_GrandTotalPending = (float)$response['totals']['A_GrandTotalPending'];
    $credit_amount = (float)$variables['credit_amount'];
    $project_value = (float)$variables['project_value'];
    $credit_type = $variables['credit_type'];

    // Dr/Cr Balances
    $sprjWiseDRCRBalance = $totalCollAmt - $G_ApprovedAssignment;
    $response['totals']['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $response['totals']['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    // Overall Balance
    $OverAllBalance = ($sprjWiseDRCRBalance - $A_GrandTotalPending) + $credit_amount;

    if ($OverAllBalance > 0) {
        $max_limit = 0;
        if ($project_value > 0) {
            $max_limit = $project_value;
        } else if ($project_value == 0 && $credit_type == '3') {
            $max_limit = $credit_amount;
        }
        if ($max_limit > 0 && $OverAllBalance > $max_limit) {
            $OverAllBalance = $max_limit;
        }
    }

    $response['totals']['GrandTotSuprjBalance'] = $OverAllBalance;
    $response['totals']['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    return $response;
}
// End of Old project fetching method

// NEW v2: Project Wise Standard Function using SQL Views
function processProjStandardRequests_v2($con, $p_id, $sector_name, $view_name, $extraCondition, &$response)
{
    $cutoff_date = '2024-01-01';

    // Initialize arrays to prevent warnings
    if (!isset($response['debug_ledger']['B_PendingRequests_Details'][$sector_name])) {
        $response['debug_ledger']['B_PendingRequests_Details'][$sector_name] = [];
    }
    if (!isset($response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name])) {
        $response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name] = [];
    }

    // Notice how clean the SQL is now - joins and sector filtering are handled by the DB view
    $sql = "SELECT pay_request_id, pr_num, payreq_dt, payreq_status, request_amount FROM $view_name WHERE project_id = '$p_id' $extraCondition"; 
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

            // Aggregation logic remains 100% identical to your old process
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details'][$sector_name][] = $debug_log;
            } else if ($status == '1' && $req_date > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details'][$sector_name][] = $debug_log;
            }
        }
    }
}
// NEW v2: Project Wise Standard Function to check assignments using Views
function processProjAssignments_v2($con, $p_id, $trnscto_name, $ledger_key, $view_name, &$response)
{
    $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key] = [];

    $sql = "SELECT entry_id, preqnum, pay_approval_stat, transac_amt, transac_dt, linked_request_id 
            FROM $view_name 
            WHERE trnscto = '$trnscto_name' 
            AND project_id = '$p_id'";

    $query = mysqli_query($con, $sql);

    if ($query) {
        while ($row = mysqli_fetch_object($query)) {
            $status = $row->pay_approval_stat;
            $amount = (float)$row->transac_amt;
            $preqnum = $row->preqnum;
            
            $pay_rqst_id = $row->linked_request_id ?? '';

            // --- 1. LOG PENDING ASSIGNMENTS [D] ---
            if ($status == '0' || $status == '1') {
                if ($status == '0') $response['totals']['PendingIntialAssignment'] += $amount;
                if ($status == '1') $response['totals']['PendingFinalAssignment'] += $amount;

                $response['totals']['D_PendingAssignment'] += $amount;
                $response['debug_ledger']['D_PendingAssignment_Details'][$ledger_key][] = [
                    'entry_id' => $row->entry_id,
                    'preqnum'  => $preqnum,
                    'amount'   => $amount,
                    'date'     => $row->transac_dt,
                    'status'   => 'Pending Assignment'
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
                        $match_found = (!empty($preqnum) && $pending_req['pr_num'] == $preqnum) ||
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

// NEW v2: Main Function utilizing the new View-based processing
function getProjectReportValueData_v2($con, $p_id, $pageType = '', $requestType = '')
{
    $p_id = mysqli_real_escape_string($con, $p_id);
    $cutoff_date = '2024-01-01';

    // Set up Edit Mode Variables
    $extraConditionV = $extraConditionS = $extraConditionO = '';
    $extraConditionT = $extraConditionE = $extraConditionChq = $extraConditionBD = '';

    if ($pageType != '' && $requestType != '') {
        $editpageId = mysqli_real_escape_string($con, $pageType);
        if ($requestType == 'Vendor') $extraConditionV = " AND pay_request_id !='$editpageId' ";
        if ($requestType == 'Supplier') $extraConditionS = " AND pay_request_id !='$editpageId' ";
        if ($requestType == 'Others') $extraConditionO = " AND pay_request_id !='$editpageId' ";
        if ($requestType == 'Transporter') $extraConditionT = " AND pay_request_id !='$editpageId' ";
        if ($requestType == 'Expense') $extraConditionE = " AND id !='$editpageId' ";
        if ($requestType == 'Cheque') $extraConditionChq = " AND id !='$editpageId' ";
        if ($requestType == 'Bill_Discounting') $extraConditionBD = " AND id !='$editpageId' ";
    }

    $variables = [];

    // --- A. Project Valuation ---
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `approve_status` = 1 ORDER BY `project_id` DESC");
    $variables['project_value'] = ($squery && mysqli_num_rows($squery) > 0) ? mysqli_fetch_object($squery)->totProjectValue : '0.00';

    // --- B. Project Credit Limit ---
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`, `credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE() AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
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

    // Override if manually provided and project value > 0
    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') {
        $variables['credit_amount'] = '0.000';
    }

    // --- C. Collection Amount Fetching (N+1 OPTIMIZED) ---
    $variables['totalCollAmt'] = 0;
    $payIdsForSubQ = [];

    $sprjCrBalanceQ = mysqli_query($con, "SELECT x.id AS payEntryId, y.collection_approve, z.transac_amt  FROM fin_payment_entry x  INNER JOIN fin_payment_entry_collection y ON x.id = y.payent_id  INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id  WHERE x.pay_approval_stat = '2' AND y.prj_id = '$p_id'");

    if ($sprjCrBalanceQ) {
        while ($row = mysqli_fetch_assoc($sprjCrBalanceQ)) {
            if ($row['collection_approve'] != '7') {
                $variables['totalCollAmt'] += (float)($row['transac_amt'] ?? 0);
            } else {
                $payIdsForSubQ[] = $row['payEntryId'];
            }
        }
    }

    if (!empty($payIdsForSubQ)) {
        $idList = implode("','", array_map(function ($id) use ($con) {
            return mysqli_real_escape_string($con, $id);
        }, $payIdsForSubQ));
        $subCollectionQuery = mysqli_query($con, "SELECT cash_rcv, deduction FROM coll_collection WHERE payment_id IN ('$idList') AND collection_approve = '7'");
        if ($subCollectionQuery) {
            while ($rowe34 = mysqli_fetch_assoc($subCollectionQuery)) {
                $variables['totalCollAmt'] += (float)$rowe34['cash_rcv'] + (float)$rowe34['deduction'];
            }
        }
    }

    // --- D. Initialize Master Output Array ---
    $response = [
        'totals' => [
            'A_GrandTotalPending' => 0,
            'B_PendingRequests' => 0,
            'C_PendingBankingImport' => 0,
            'D_PendingAssignment' => 0,
            'G_ApprovedAssignment' => 0,
            'H_PendingChequeEntry' => 0,
            'I_ApprovedChequeEntryNotIssued' => 0,
            'PendingIntialAssignment' => 0,
            'PendingFinalAssignment' => 0,
        ],
        'debug_ledger' => [
            'B_PendingRequests_Details' => [],
            'C_PendingBankingImport_Details' => [],
            'D_PendingAssignment_Details' => [],
            'E_PendingChequeEntry_Details' => [],
            'F_ApprovedChequeEntryNotIssued_Details' => ['Not Devloped'],
        ],
        'ProjectDtls' => [
            'project_value' => $variables['project_value'],
            'credit_amount' => $variables['credit_amount'],
            'CrLimitID' => $variables['CrLimitID'],
            'credit_type' => $variables['credit_type'],
            'totalCollAmt' => $variables['totalCollAmt'],
        ],
    ];

    // --- E. Process Standard Requests ---
    processProjStandardRequests_v2($con, $p_id, 'Vendor', 'vw_payreq_vendorS', $extraConditionV, $response);
    processProjStandardRequests_v2($con, $p_id, 'Others', 'vw_payreq_othersS', $extraConditionO, $response);
    processProjStandardRequests_v2($con, $p_id, 'Transporter', 'vw_payreq_transporterS', $extraConditionT, $response);
    processProjStandardRequests_v2($con, $p_id, 'Supplier', 'vw_payreq_supplierS', $extraConditionS, $response);
    processProjStandardRequests_v2($con, $p_id, 'Rent', 'vw_payreq_rentS', "", $response);
    // processProjStandardRequests_v2($con, $p_id, 'Salary Processing', 'vw_payreq_salaryS', "", $response); // New 1
    // processProjStandardRequests_v2($con, $p_id, 'Loan Advance', 'vw_payreq_LoandvanceS', "", $response); // New 2
    // processProjStandardRequests_v2($con, $p_id, 'Asset_Finance', 'vw_payreq_assetFinanceS', "", $response); // New 3
    // processProjStandardRequests_v2($con, $p_id, 'Salary Adavance', 'vw_payreq_earlySalaryS', "", $response); // New 4
    // processProjStandardRequests_v2($con, $p_id, 'FNF', 'vw_payreq_fnfS', "", $response); // New 6
    // processProjStandardRequests_v2($con, $p_id, 'Petty Cash', 'vw_payreq_pettyCashS', "", $response); // New 5 //This will be remove after discussion with Sushant sir i have added this mistakly


    // --- F. EXPENSE REQUESTS ---
    $response['debug_ledger']['B_PendingRequests_Details']['Expense'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'] = [];
    $query_exp = mysqli_query($con, "SELECT id, req_no, created_on, is_approve_show, total_amount FROM exp_payment_request WHERE project_id = '$p_id' AND is_approve_show != '6' $extraConditionE");
    if ($query_exp) {
        while ($row = mysqli_fetch_object($query_exp)) {
            $amount = (float)$row->total_amount;
            $status = $row->is_approve_show;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->req_no, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Expense'][] = $debug_log;
            } else if ($status == '1' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Expense'][] = $debug_log;
            }
        }
    }

    // --- G. LC DISCOUNTING ---
    $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'] = [];
    $query_lc = mysqli_query($con, "SELECT id, lcd_uniqueId, created_dt, aproval_status, totl_amt_discunt FROM fin_lc_discunt WHERE prj_id = '$p_id' AND aproval_status != '6'");
    if ($query_lc) {
        while ($row = mysqli_fetch_object($query_lc)) {
            $amount = (float)$row->totl_amt_discunt;
            $status = $row->aproval_status;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->lcd_uniqueId, 'amount' => $amount, 'date' => $row->created_dt, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['LC_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->lcd_uniqueId != '' && $row->created_dt > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['LC_Discounting'][] = $debug_log;
            }
        }
    }

    // --- H. CHEQUE ISSUE ENTRIES ---
    $response['debug_ledger']['B_PendingRequests_Details']['Cheque'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'] = [];
    $query_chq = mysqli_query($con, "SELECT x.id, x.chqno as chqNoId, x.reqno as reqNoId, x.chq_request_number, x.created_on, x.approvestatus, x.amount FROM chqissueentry x INNER JOIN chq_rqentry z ON x.reqno = z.id WHERE x.prj_id = '$p_id' AND x.approvestatus != '6' AND COALESCE(x.chq_cncl_rtrn_typeReq, '0') != '1'");
    if ($query_chq) {
        while ($row = mysqli_fetch_object($query_chq)) {
            $amount = (float)$row->amount;
            $status = $row->approvestatus;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->chq_request_number, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Cheque'][] = $debug_log;
            } else if ($status == '1' && $row->id != '' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Cheque'][] = $debug_log;
            }
        }
    }

    $sqlReqChq = mysqli_query($con, "SELECT `id` AS chqReqId, `amount` AS chqReqAmount, `aprvl_status`, `chquniqnm`, created_on AS chqReqCreatedAt FROM `chq_rqentry` WHERE `prjct`='$p_id' AND `aprvl_status` NOT IN ('6','1') $extraConditionChq");
    if ($sqlReqChq && mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $amount = (float)$fetchReq->chqReqAmount;
            $response['totals']['H_PendingChequeEntry'] += $amount;
            $response['debug_ledger']['E_PendingChequeEntry_Details']['ChequeEntry'][] = [
                'pay_request_id' => $fetchReq->chqReqId,
                'pr_num' => $fetchReq->chquniqnm,
                'amount' => $amount,
                'date' => $fetchReq->chqReqCreatedAt,
                'status_code' => $fetchReq->aprvl_status
            ];
        }
    }

    $sqlReqChq1 = mysqli_query($con, "SELECT r.id, r.amount, SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN 1 ELSE 0 END) AS cntNot6, SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6, COALESCE(SUM(CASE WHEN c.approvestatus != '6' AND COALESCE(c.chq_cncl_rtrn_typeReq, '0') != '1' THEN c.amount ELSE 0 END), 0) AS issuedAmount FROM chq_rqentry r LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$p_id' WHERE r.prjct = '$p_id' AND r.aprvl_status = '1' GROUP BY r.id");
    $requestPending = 0;
    while ($fetch = mysqli_fetch_object($sqlReqChq1)) {
        if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
            $requestPending += $fetch->amount;
            continue;
        }
        if ($fetch->cntNot6 > 0) {
            $remaining = $fetch->amount - $fetch->issuedAmount;
            if ($remaining > 0) $requestPending += $remaining;
        }
    }
    $response['totals']['I_ApprovedChequeEntryNotIssued'] += $requestPending;


    // --- I. TRADE DISCOUNTING ---
    $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'] = [];
    $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'] = [];
    $query_TD = mysqli_query($con, "SELECT id, discount_req_no, request_amount, status, created_on FROM fin_rxil_discounting WHERE prj_id = '$p_id' AND status != '6' $extraConditionBD");
    if ($query_TD) {
        while ($row = mysqli_fetch_object($query_TD)) {
            $amount = (float)$row->request_amount;
            $status = $row->status;
            $debug_log = ['pay_request_id' => $row->id, 'pr_num' => $row->discount_req_no, 'amount' => $amount, 'date' => $row->created_on, 'status_code' => $status];
            if ($status != '1') {
                $response['totals']['B_PendingRequests'] += $amount;
                $response['debug_ledger']['B_PendingRequests_Details']['Bill_Discounting'][] = $debug_log;
            } else if ($status == '1' && $row->discount_req_no != '' && $row->created_on > $cutoff_date) {
                $response['debug_ledger']['C_PendingBankingImport_Details']['Bill_Discounting'][] = $debug_log;
            }
        }
    }

    // --- J. PROCESS ALL ASSIGNMENTS (UPDATED) ---
    processProjAssignments_v2($con, $p_id, 'Vendor', 'Vendor', 'vw_assign_vendorS', $response);
    processProjAssignments_v2($con, $p_id, 'Others', 'Others', 'vw_assign_othersS', $response);
    processProjAssignments_v2($con, $p_id, 'Transporter', 'Transporter', 'vw_assign_transporterS', $response);
    processProjAssignments_v2($con, $p_id, 'Supplier', 'Supplier', 'vw_assign_supplierS', $response);
    processProjAssignments_v2($con, $p_id, 'Rent', 'Rent', 'vw_assign_rentS', $response);
    processProjAssignments_v2($con, $p_id, 'Expense', 'Expense', 'vw_assign_expenseS', $response);
    processProjAssignments_v2($con, $p_id, 'LC_Processing', 'LC_Discounting', 'vw_assign_lcS', $response);
    processProjAssignments_v2($con, $p_id, 'Cheque', 'Cheque', 'vw_assign_chequeS', $response);
    processProjAssignments_v2($con, $p_id, 'Bill_Discounting', 'Bill_Discounting', 'vw_assign_rxilS', $response);
    
    // NEW: Salary assignment processing
    // Using 'Salary' for both the transaction name and the ledger key.
    // processProjAssignments_v2($con, $p_id, 'Salary Processing', 'Salary Processing', 'vw_assign_salaryS', $response);
    // processProjAssignments_v2($con, $p_id, 'Loan Advance', 'Loan Advance', 'vw_assign_LoanAdvanceS', $response);
    // processProjAssignments_v2($con, $p_id, 'Asset Finance', 'Asset Finance', 'vw_assign_AssetfinanceS', $response);
    // processProjAssignments_v2($con, $p_id, 'Salary Advance', 'Salary Advance', 'vw_assign_earlySalaryS', $response);
    // processProjAssignments_v2($con, $p_id, 'FNF', 'FNF', 'vw_assign_fnfS', $response);
    // processProjAssignments_v2($con, $p_id, 'Patty_Cash', 'Patty_Cash', 'vw_assign_fnfS', $response);
    
    


    // --- K. CALCULATE FINAL TOTALS ---
    foreach ($response['debug_ledger']['C_PendingBankingImport_Details'] as $sector => $requests) {
        foreach ($requests as $req) {
            $response['totals']['C_PendingBankingImport'] += $req['amount'];
        }
    }

    $response['totals']['A_GrandTotalPending'] =
        $response['totals']['B_PendingRequests'] +
        $response['totals']['H_PendingChequeEntry'] +
        $response['totals']['I_ApprovedChequeEntryNotIssued'] +
        $response['totals']['C_PendingBankingImport'] +
        $response['totals']['D_PendingAssignment'];

    // Safe Casting
    $totalCollAmt = (float)($variables['totalCollAmt'] ?? 0);
    $G_ApprovedAssignment = (float)$response['totals']['G_ApprovedAssignment'];
    $A_GrandTotalPending = (float)$response['totals']['A_GrandTotalPending'];
    $credit_amount = (float)$variables['credit_amount'];
    $project_value = (float)$variables['project_value'];
    $credit_type = $variables['credit_type'];

    // Dr/Cr Balances
    $sprjWiseDRCRBalance = $totalCollAmt - $G_ApprovedAssignment;
    $response['totals']['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $response['totals']['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    // Overall Balance
    $OverAllBalance = ($sprjWiseDRCRBalance - $A_GrandTotalPending) + $credit_amount;

    if ($OverAllBalance > 0) {
        $max_limit = 0;
        if ($project_value > 0) {
            $max_limit = $project_value;
        } else if ($project_value == 0 && $credit_type == '3') {
            $max_limit = $credit_amount;
        }
        if ($max_limit > 0 && $OverAllBalance > $max_limit) {
            $OverAllBalance = $max_limit;
        }
    }

    $response['totals']['GrandTotSuprjBalance'] = $OverAllBalance;
    $response['totals']['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    return $response;
}


function renderAllJoDetailsTable($con, $db, $data)
{
    // 1. Sanitize all inputs to prevent SQL Injection
    $orgId  = mysqli_real_escape_string($con, trim($data['orgId'] ?? ''));
    $prjId  = mysqli_real_escape_string($con, trim($data['prjId'] ?? ''));
    $sprjId = mysqli_real_escape_string($con, trim($data['sprjId'] ?? ''));
    $vndId  = mysqli_real_escape_string($con, trim($data['vndId'] ?? ''));
    $pageType  = mysqli_real_escape_string($con, trim($data['pageType'] ?? ''));

    // Set defaults for the Invoice function parameters if they aren't provided
    $RevmapeditId = '';
    $DirectPOEdit = ''; ?>
    <div class="table-responsive" style="overflow-y: auto;">
        <table class="table table-striped">
            <thead class="bg-dark text-white">
                <tr>
                    <th class="text-center">Sl.no</th>
                    <th class="text-center">JO Number</th>
                    <th class="text-center">JO Total Value</th>
                    <!--<th class="text-center">JO Trade & Cash Amount</th>-->
                    <th class="text-center">JO Trade Amount</th>
                    <th class="text-center">JO All Invoice Amount</th>
                    <th class="text-center">JO Credit Limit Amount</th>
                    <th class="text-center">JO Inprocess Amount</th>
                    <th class="text-center">JO Paid Amount</th>
                    <th class="text-center">JO Balance Amount</th>
                    <th class="text-center">Present Request Amount</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $queryStr = "SELECT a.jon FROM prj_joborder_req a INNER JOIN prj_joborder_req_dtls b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$vndId' AND a.proj_id='$prjId' AND b.sub_proj_id='$sprjId' AND a.orgn='$orgId' AND a.jon !='' AND a.app_status='1' AND a.jo_acceptance='1' GROUP BY a.jon";

                $joquery = mysqli_query($con, $queryStr);
                if ($joquery && mysqli_num_rows($joquery) > 0) {
                    $i = 0;
                    while ($res = mysqli_fetch_object($joquery)) {
                        $i++;
                        $joborderNo = $res->jon;
                        $getJobDetails = getJobOrderDetails($con, $db, $joborderNo, $prjId, $sprjId, $vndId);
                        $JobOrderTradeAmount = $getJobDetails['trade_amnt'] ?? 0;
                        $JobOrderTotValue    = $getJobDetails['jobOrderValue'] ?? 0;
                        $crdt_amnt    = $getJobDetails['crdt_amnt'] ?? 0;
                        $advnc_amt    = $getJobDetails['advnc_amt'] ?? 0;
                        $intrm_amt    = $getJobDetails['intrm_amt'] ?? 0;
                        $final_amt    = $getJobDetails['final_amt'] ?? 0;
                        $joCashVAlue = $crdt_amnt + $advnc_amt + $intrm_amt + $final_amt;
                        // $joTradeAndCash = $joCashVAlue + $JobOrderTradeAmount;
                        $joTradeAndCash = $JobOrderTradeAmount;

                        // This code is Commented as they need the from both side valiation cash and trade combine
                        // $JoAmountDetils = getInvoiceAndJoAmountsTradeWise($con, $vndId, $joborderNo, $prjId, $pageType);
                        // $joTotInvValue             = $JoAmountDetils['value1'] ?? 0;
                        // $jocrlim                   = $JoAmountDetils['value3'] ?? 0;
                        // $TotJoWiseImpsAmnt         = $JoAmountDetils['value6'] ?? 0;
                        // $AssignApvAmountVenJob     = $JoAmountDetils['value7'] ?? 0;
                        // $TotPendingBnkImprt         = $JoAmountDetils['value90'] ?? 0;
                        // $AssignPendingAmountVenJob  = $JoAmountDetils['AssignPendingAmountVenJob'] ?? 0;
                        // $JObReqPendingAmountV       = $JoAmountDetils['JObReqPendingAmountV'] ?? 0;
                        // $JoCalculationVaulueCr      = ($jocrlim + $joTotInvValue);
                        // if ($JoCalculationVaulueCr >= $joTradeAndCash) {
                        //     $joFinalValueTrade  =  $joTradeAndCash;
                        // } else {
                        //     $joFinalValueTrade  =  $JoCalculationVaulueCr;
                        // }
                        // $balanceamntJoBasis = $joFinalValueTrade - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);

                        $JoAmountDetils = getInvoiceAndJOAmountsOverall($con, $vndId, $joborderNo, $prjId, '', '', '', $pageType);

                        $joTotInvValue             = $JoAmountDetils['value1'] ?? 0;
                        $jocrlim                   = $JoAmountDetils['value3'] ?? 0;
                        $TotJoWiseImpsAmnt         = $JoAmountDetils['value6'] ?? 0;
                        $AssignApvAmountVenJob     = $JoAmountDetils['value7'] ?? 0;
                        $TotPendingBnkImprt         = $JoAmountDetils['value90'] ?? 0;
                        $AssignPendingAmountVenJob  = $JoAmountDetils['AssignPendingAmountVenJob'] ?? 0;
                        $JObReqPendingAmountV       = $JoAmountDetils['DisCounintgReqPending'] ?? 0;   // Discounting module request pending
                        $vendrPayreqpending       = $JoAmountDetils['JObReqPendingAmountV'] ?? 0;   // Vendor payment module request pending
                        $directDbtReqPeindg       = $JoAmountDetils['directDbitJo'] ?? 0;   // Direct debit module request pending

                        $JoCalculationVaulueCr      = ($jocrlim + $joTotInvValue);
                        if ($JoCalculationVaulueCr >= $joTradeAndCash) {
                            $joFinalValueTrade  =  $joTradeAndCash;
                        } else {
                            $joFinalValueTrade  =  $JoCalculationVaulueCr;
                        }
                        $balanceamntJoBasis = $joFinalValueTrade - ($TotJoWiseImpsAmnt + $AssignApvAmountVenJob);  ?>

                        <tr class="text-center joSummaryRow">
                            <td><?php echo $i; ?></td>
                            <td>
                                <input type="text" class="form-control jobodrNoSumry" name="jobodrNoSumry[]" id="jobodrNoSumry<?php echo $i; ?>" value="<?php echo htmlspecialchars($joborderNo); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control joValueSumry" name="joValueSumry[]" value="<?php echo htmlspecialchars($JobOrderTotValue); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control joTradeValueSumry" name="joTradeValueSumry[]" value="<?php echo htmlspecialchars($joTradeAndCash); ?>" readonly>
                                <input type="hidden" name="JobOrderTotValue[]" value="<?php echo htmlspecialchars($JobOrderTotValue); ?>">
                            </td>
                            <td>
                                <input type="text" class="form-control joAllInvoiceAmountSumry" name="joAllInvoiceAmountSumry[]" value="<?php echo htmlspecialchars($joTotInvValue); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control joCrlimAmountSumry" name="joCrlimAmountSumry[]" value="<?php echo htmlspecialchars($jocrlim); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control joInpAmountSumry" name="joInpAmountSumry[]" value="<?php echo htmlspecialchars($TotJoWiseImpsAmnt); ?>" readonly>
                                <input type="hidden" class="TotPendingBnkImprtSumry" name="TotPendingBnkImprtSumry[]" value="<?php echo htmlspecialchars($TotPendingBnkImprt); ?>">
                                <input type="hidden" class="AssignPendingAmountVenJobSumry" name="AssignPendingAmountVenJobSumry[]" value="<?php echo htmlspecialchars($AssignPendingAmountVenJob); ?>">
                                <input type="hidden" class="JObReqPendingAmountVSumry" name="JObReqPendingAmountVSumry[]" value="<?php echo htmlspecialchars($JObReqPendingAmountV); ?>"> <!-- Discounting module Req Pending -->
                                <!-- <input type="hidden" class="vendrPayreqpending" name="vendrPayreqpending[]" value="<?php //echo htmlspecialchars($vendrPayreqpending); ?>"> Vendor Payment  module Req Pending -->
                                <!-- <input type="hidden" class="directDbtReqPeindg" name="directDbtReqPeindg[]" value="<?php //echo htmlspecialchars($directDbtReqPeindg); ?>"> Direct debit Payment  module Req Pending -->

                            </td>
                            <td>
                                <input type="text" class="form-control joAssigApvAmountSumry" name="joAssigApvAmountSumry[]" value="<?php echo htmlspecialchars($AssignApvAmountVenJob); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control joBalanceAmountSumry" name="joBalanceAmountSumry[]" value="<?php echo htmlspecialchars($balanceamntJoBasis); ?>" readonly>
                            </td>
                            <td>
                                <input type="text" class="form-control present_reqAmountSumry" name="present_reqAmountSumry[]" id="present_reqAmountSumry<?php echo $i; ?>" value="" readonly>
                            </td>
                        </tr>
                <?php
                    }
                } else {
                    echo "<tr> <td colspan='10' class='text-center text-danger'> <strong>No Job Order Number Found</strong> </td> </tr>";
                } ?>

            </tbody>
        </table>
    </div>
<?php
}

function renderJoWiseDetailsTrade($con, $db, $data)
{
    // Sanitize and extract data
    $vendroid = mysqli_real_escape_string($con, $data['vnd_id'] ?? '');
    $j_o_no   = htmlspecialchars($data['j_o_no'] ?? '');

    // Format all variables
    $resButNotApprv        = $db->formatIndianCurrencySP($data['resButNotApprv'] ?? 0, '1');
    $penToAssign           = $db->formatIndianCurrencySP($data['penToAssign'] ?? 0, '1');
    $penToBankingImport    = $db->formatIndianCurrencySP($data['penToBankingImport'] ?? 0, '1');
    $totInprocessAmount    = $db->formatIndianCurrencySP($data['totInprocessAmount'] ?? 0, '1');
    $variable1             = $db->formatIndianCurrencySP($data['variable1'] ?? 0, '1');

    // Fetch Vendor Info
    $qu = mysqli_query($con, "SELECT vendor_name, vendor_address FROM prj_vendor WHERE id = '$vendroid'");
    $re = mysqli_fetch_object($qu);
    $name = $re->vendor_name ?? '';
    $vendor_address = $re->vendor_address ?? ''; ?>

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
    </style>

    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Trade Blocked Amount Vendor & Job Order Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <input type="hidden" name="joNo" id="joNo" value="<?php echo $j_o_no; ?>" readonly>
                                <strong>Vendor Name:- <?php echo htmlspecialchars($name); ?></strong><br>
                                <strong>Job Order No:- <?php echo $j_o_no; ?></strong><br>
                                <p>Address:- <?php echo htmlspecialchars($vendor_address); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="DetailsViewofDis('Pending Payment Requests', 'DIS0243-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th> Total Pending Discounting Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofDis('Pending Payment Requests', 'PA01-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th>Total Pending Amount For Assign</th>
                        <th style="text-align: right;"><?php echo $penToAssign; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofDis('Pending Banking Import', 'PBNK-JO')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th>Total Inprocess Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport; ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer;">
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
}

// 3. AJAX ROUTER (Handles incoming JS requests)
// ==========================================
if (isset($_POST['action'])) {
    $action = $_POST['action'] ?? $_REQUEST['action'] ?? '';

    if ($_POST['action'] == "jo_details") {
        // Collect POST parameters safely using Null Coalescing Operator
        $j_no  = $_POST['j_no'] ?? '';
        $p_id  = $_POST['p_id'] ?? '';
        $Sp_id = $_POST['Sp_id'] ?? '';
        $v_id  = $_POST['v_id'] ?? '';

        // Call our core function
        $data = getJobOrderDetails($con, $db, $j_no, $p_id, $Sp_id, $v_id);
        echo json_encode($data);
        exit;
    } else if ($_POST['action'] == 'getProject&value') {
        $vendornm = $_POST['vendornm'] ?? '';
        $final_data = getVendorCreditLimitAndProjects($con, $vendornm);
        echo json_encode($final_data);
        exit;
    } else if ($_POST['action'] == "totalamtreqVendorBasis") {

        $vnd_id = $_POST['vnd_id'] ?? '';
        $pageType = $_POST['pageType'] ?? '';

        // Execute the core logic function
        $final_data = getVendorFinancialTotals($con, $db, $vnd_id, $pageType);
        echo json_encode($final_data);
        exit;
    } else if ($_POST['action'] == 'inv_amnt') {

        $RevmapeditId = $_POST['RevmapeditId'] ?? '';
        $pageType     = $_POST['pageType'] ?? '';
        $DirectPOEdit = $_POST['DirectPOEdit'] ?? '';
        $DiscountingEdit = $_POST['DiscountingEdit'] ?? '';
        $vnd_id = $_POST['vnd_id'];
        $j_o_no = $_POST['j_o_no'];
        $p_no = $_POST['p_no'];

        // $final_data = getInvoiceAndJoAmountsCashWise($con, $vnd_id, $j_o_no, $p_no, $pageType, $RevmapeditId, $DirectPOEdit);
        $final_data = getInvoiceAndJOAmountsOverall($con, $vnd_id, $j_o_no, $p_no, $pageType, $RevmapeditId, $DirectPOEdit, $DiscountingEdit);
        echo json_encode($final_data);
        exit;
    } else if ($_POST['action'] == 'vendinvoices') {
        $vnd_id   = $_REQUEST['variable1'] ?? '';
        $j_o_no   = $_POST['variable2'] ?? '';
        $p_no     = $_POST['variable3'] ?? '';
        $pageType = $_POST['pageType'] ?? '';

        renderVendorInvoicesList($con, $vnd_id, $j_o_no, $p_no, $pageType);
        exit;
    } else if ($_POST['action'] == "vendInvDtls") {
        $dispatchid = $_REQUEST['invid'] ?? '';
        renderVendorInvoiceDetails($con, $db, $dispatchid);
        exit;
    } else if ($action == "crlDtlsSri") {
        $dispatchid = intval($_REQUEST['variable1'] ?? 0);

        renderCreditLimitDetails($con, $db, $dispatchid);
        exit;
    } else if ($action == 'vendorWiseDetails') {

        renderVendorWiseDetails($con, $db, $_POST);
        exit;
    } else if ($action == 'JoWiseDetailsView') {
        renderJoWiseDetails($con, $db, $_POST);
        exit;
    } else if ($action == 'showvendorledgerstmt') {
        renderVendorLedgerStatement($con, $db, $_POST);
        exit;
    } else if ($action == "projectCrLimit") {
        $projectId = $_POST['projectId'] ?? '';
        $pageType  = $_POST['pageType'] ?? '';

        $data = getProjectCreditLimit($con, $projectId, $pageType);
        echo json_encode($data);
        exit;
    } else if ($action == "Get_Subprojects") {
        $p_id = $_POST['prjnm'] ?? '';

        $data = getSubprojectsByProject($con, $p_id);
        echo json_encode($data);
        exit;
    } else if ($action == "get_Jo_list") {
        $Sp_id = $_POST['Sp_id'] ?? '';
        $p_id  = $_POST['p_id'] ?? '';
        $v_id  = $_POST['v_id'] ?? '';

        $html_options = getJobOrderOptions($con, $p_id, $Sp_id, $v_id);
        echo $html_options;
        exit;
    } else if ($action == "getProjectReportValueNew") {

        $p_id = $_POST['p_id'] ?? '';
        $pageType = $_POST['pageType'] ?? '';
        $requestType = $_POST['requestType'] ?? '';

        // $final_data = getProjectReportValueData($con, $p_id, $pageType, $requestType);
        $final_data = getProjectReportValueData_v2($con, $p_id, $pageType, $requestType);
        echo json_encode($final_data);
        exit;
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

        $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
        $re = mysqli_fetch_object($pname);
        $pname = $re->pname;
        // $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
        // $re2 = mysqli_fetch_object($spname);
        // $spname = $re2->spname;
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

        $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
        $re = mysqli_fetch_object($pname);
        $pname = $re->pname;
        $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
        $re2 = mysqli_fetch_object($spname);
        $spname = $re2->spname; ?>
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

            .step-in {
                animation: stepIn 0.5s ease-out forwards;
            }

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
        </style>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-12 m-0">
                        <table class="table m-0">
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
                                </td>
                                <td>
                                    <!-- <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" onclick="ExcelDownlod_getSubdetails('<?php // echo $subdtlstype; 
                                                                                                        ?>',<?php // echo $prjnm; 
                                                                                                            ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: red;"></i></a>
                                </div> -->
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

                            function calculateAssignedAmounts($table, $request_for, $prjandsprj, $paid_amount_column, $joinConditoin, $con)
                            {
                                 $sql = "SELECT  x.id AS EntId, x.$paid_amount_column AS PaidAmntDTL, $prjandsprj, r.transac_amt as PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.payee_nm, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name FROM $table x INNER JOIN fin_payment_entry y ON y.id = $joinConditoin INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('2')";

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

                                ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'prjandsprj' => "x.prjct_name AS PrjId, x.subprjct_nm AS SprjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'prjandsprj' => "x.prj_name AS PrjId, x.sprj_name AS SprjId", 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'prjandsprj' => "x.prjctnm AS PrjId, x.subprjnm AS SprjId", 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'prjandsprj' => "x.prj_name AS PrjId, x.subprjid AS SprjId", 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'prjandsprj' => "x.prjct AS PrjId, x.sub_prj AS SprjId", 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'prjandsprj' => "x.prjct AS PrjId, x.sub_prjct AS SprjId", 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'",'joinConditoin' => 'x.payent_id'],

                                // NEW: Salary Assignment, Loan Advance Added Here
                                // ['table' => 'fin_payment_entry_sal_pro', 'request_for' => 'Salary Processing', 'prjandsprj' => "x.prj_id AS PrjId , x.sprj_id AS SprjId", 'paid_amount_column' => 'sp_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                
                                // ['table' => 'fin_payment_entry_loan_adv', 'request_for' => 'Loan Advance', 'prjandsprj' => "x.prj_id AS PrjId , x.sprj_id AS SprjId", 'paid_amount_column' => 'l_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                
                                // ['table' => 'fin_payment_entry_asset_fin', 'request_for' => 'Asset Finance', 'prjandsprj' => "x.prj_id AS PrjId , x.sprj_id AS SprjId", 'paid_amount_column' => 'afl_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                
                                // ['table' => 'fin_payment_entry_sal_adv', 'request_for' => 'Salary Advance', 'prjandsprj' => "x.prj_id AS PrjId , x.sprj_id AS SprjId", 'paid_amount_column' => 'amount_paid', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                
                                // ['table' => 'fin_payment_entry_fnf', 'request_for' => 'FNF', 'prjandsprj' => "x.prj_id AS PrjId , x.subprj_id AS SprjId", 'paid_amount_column' => 'total_requested_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.parent_id'],

                                // ['table' => 'fin_payment_entry_patty_cash', 'request_for' => 'Patty_cash', 'prjandsprj' => "x.prj_id AS PrjId , x.subprj_id AS SprjId", 'paid_amount_column' => 'total_requested_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.parent_id'],

                            ];

                            $sl = 0;

                            foreach ($categories as $category) {

                                // ✅ FIXED CALL (6 params)
                                $assignments = calculateAssignedAmounts(
                                    $category['table'],
                                    $category['request_for'],
                                    $category['prjandsprj'],
                                    $category['paid_amount_column'],
                                    $category['joinConditoin'],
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
                <?php } else if ($subdtlstype == 'sprjOveralCollection') { ?>

                    <table class="table table-hover table-bordered">
                        <thead class="bg-dark">
                            <tr>
                                <th colspan="8" style="text-align: center;">Finance Collection Entry</th>
                            </tr>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center">PMT Number </th>
                                <th class="text-center">Transction To </th>
                                <th class="text-center">Transction Type </th>
                                <th class="text-center">Transction Date</th>
                                <th class="text-center">Organisation </th>
                                <th class="text-center">Payment to</th>
                                <th class="text-center">Transction Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandTotalCollection = 0;
                            $sl = 0;

                            $sql1 = mysqli_query($con, "SELECT  x.id AS payEntryId, x.pmt_no, x.trnsc_type, x.trnscto, o.organisation, z.transac_dt, z.transac_amt, f.companynm AS payee_name FROM fin_payment_entry x INNER JOIN fin_payment_entry_collection y  ON x.id = y.payent_id INNER JOIN fin_banking_imports z  ON x.bnkimprt_id = z.id LEFT JOIN prj_organisation o  ON o.id = x.orgnsn_name LEFT JOIN fin_customers f  ON f.id = y.clientnm  AND f.group_subtype = y.debtor_typ WHERE x.pay_approval_stat = '2'  AND y.collection_approve != '7' AND y.prj_id = '$prjnm' ");

                            if (mysqli_num_rows($sql1) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($sql1)):
                                    $sl++;
                                    $grandTotalCollection += $row['transac_amt']; ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo checkValue($row['pmt_no']); ?></td>
                                        <td class="text-center"><?php echo checkValue($row['trnscto']); ?></td>
                                        <td class="text-center"><?php echo checkValue($row['trnsc_type']); ?></td>
                                        <td class="text-center"><?php echo date('d-m-y', strtotime($row['transac_dt'])); ?></td>
                                        <td class="text-center"><?php echo checkValue($row['organisation']); ?></td>
                                        <td class="text-center"><?php echo checkValue($row['payee_name']); ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($row['transac_amt'], '1') ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No Record found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="7" class="text-right">Grand Total</th>
                                <th class="text-right"><?= $db->formatIndianCurrencySP($grandTotalCollection, '1') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                    <table class="table table-hover table-bordered">
                        <thead class="bg-dark">
                            <tr>
                                <th colspan="8" style="text-align: center;">Approved Collection Entry</th>
                            </tr>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th class="text-center">PMT Number </th>
                                <th class="text-center">Transction Date</th>
                                <th class="text-center">Organisation </th>
                                <th class="text-center">Payment to</th>
                                <th class="text-center">Transction Amount</th>
                                <th class="text-center">Cash Received</th>
                                <th class="text-center">Deduction</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandTotalCollection1 = 0;
                            $sl = 0;

                            $sql2 = mysqli_query($con, "SELECT  x.pmt_no, o.organisation, z.transac_dt, f.companynm AS payee_name, c.cash_rcv, c.deduction FROM fin_payment_entry x INNER JOIN fin_payment_entry_collection y  ON x.id = y.payent_id INNER JOIN fin_banking_imports z  ON x.bnkimprt_id = z.id INNER JOIN coll_collection c  ON x.id = c.payment_id LEFT JOIN prj_organisation o  ON o.id = x.orgnsn_name LEFT JOIN fin_customers f  ON f.id = y.clientnm  AND f.group_subtype = y.debtor_typ WHERE x.pay_approval_stat = '2' AND y.collection_approve = '7' AND c.collection_approve='7' AND y.prj_id = '$prjnm' ");
                            if (mysqli_num_rows($sql2) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($sql2)):
                                    $sl++;
                                    $total = $row['cash_rcv'] + $row['deduction'];
                                    $grandTotalCollection1 += $total;
                                    $grandTotalCollection += $total; ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $row['pmt_no'] ?></td>
                                        <td class="text-center"><?php echo date('d-m-y', strtotime($row['transac_dt'])); ?></td>
                                        <td class="text-center"><?php echo $row['organisation']; ?></td>
                                        <td class="text-center"><?php echo $row['payee_name']; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($total, '1'); ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($row['cash_rcv'], '1'); ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($row['deduction'], '1'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No Record found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">Grand Total (Cash Received + Deducation)</th>
                                <th colspan="2" class="text-center"><?php echo $db->formatIndianCurrencySP($grandTotalCollection1, '1'); ?></th>
                            </tr>
                            <tr class="bg-danger" style="font-size:medium">
                                <th colspan="8" class="text-center">Overall Total Collection Amount For the Project :<?php echo $db->formatIndianCurrencySP($grandTotalCollection, '1'); ?></th>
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

        if (isset($_POST['DispageType']) && $_POST['DispageType'] != '') { // this is only used for the Reversemapping while edit 
            $editpageId = mysqli_real_escape_string($con, $_POST['DispageType']);
            $extraConditionDiscount  = " AND x.id !='$editpageId' ";
        } else {
            $extraConditionDiscount = '';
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
                        <?php if ($subAction == 'PR0243-JO' || $subAction == 'PA01-JO' || $subAction == 'PBNK-JO' || $subAction == 'BDPJO-JO') {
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
                #example2 {
                    max-height: 400px;
                    overflow-y: auto;
                }

                #example2 thead th {
                    position: sticky;
                    top: 0;
                    background-color: #f8f9fa;
                    color: #000;
                    z-index: 1;
                    border-bottom: 2px solid #ddd;
                    padding: 8px;
                }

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
                                    $payreq_by = $row->fullname; ?>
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
                            $sl = 0;
                            $grandTotalPayReq = 0.00;
                            $dateFormat = 'd-m-Y';
                            $AllAssignments = []; // Unified data array

                            // OPTIMIZATION 1: Fetch Menu ID ONCE
                            $approvalMenuId = getMenuById($con, "finance/bankassign/confirmation_approval.php");

                            // OPTIMIZATION 2: Pre-fetch Reverse Mappings (Storing the revmap_pr_num for display)
                            $validRevMaps = ['pr_num' => [], 'req_id' => []];
                            $qValidMap = mysqli_query($con, "SELECT a.pr_num, z.pay_request_id, a.revmap_pr_num FROM fin_reversMappingsp a INNER JOIN fin_payment_request_others y ON a.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id WHERE a.status != '6' AND a.othrhead = '2' AND a.prtclrId = '$vnd_id' AND a.mapto_no = '$JoId' $extraConditionRevmap");
                            if ($qValidMap) {
                                while ($rm = mysqli_fetch_object($qValidMap)) {
                                    if (!empty($rm->pr_num)) $validRevMaps['pr_num'][$rm->pr_num] = $rm->revmap_pr_num;
                                    if (!empty($rm->pay_request_id)) $validRevMaps['req_id'][$rm->pay_request_id] = $rm->revmap_pr_num;
                                }
                            }

                            // ==========================================
                            // 1. Fetch Vendor Assignments
                            // ==========================================
                            $sqlVen = "SELECT x.id AS EntId, r.transac_amt as BankPaidAmnt, y.preqnum AS PayRequestNum, x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name FROM fin_payment_entry_vendor x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.vndrnm = '$vnd_id' AND y.trnscto = 'Vendor' AND x.jobodr_num='$JoId' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0', '1')";
                            $qVen = mysqli_query($con, $sqlVen);
                            if ($qVen) {
                                while ($row = mysqli_fetch_assoc($qVen)) {
                                    $row['request_for'] = 'Vendor';
                                    $AllAssignments[] = $row;
                                }
                            }

                            // ==========================================
                            // 2. Fetch Others Assignments (WITH CORRECTED REVMAP FILTER)
                            // ==========================================
                            $sqlOth = "SELECT x.id AS EntId, r.transac_amt as BankPaidAmnt, y.preqnum AS PayRequestNum, x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name FROM fin_payment_entry_others x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE x.particlr = '$vnd_id' AND y.trnscto = 'Others' AND x.othrhd='2' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0', '1')";
                            $qOth = mysqli_query($con, $sqlOth);
                            if ($qOth) {
                                while ($row = mysqli_fetch_assoc($qOth)) {

                                    // EXACT LOGIC FROM CALCULATION: Only keep it if it belongs to this JO
                                    $isValidRevMap = false;
                                    $revmap_pr_num_display = 'NA';

                                    if (!empty($row['PayRequestNum']) && isset($validRevMaps['pr_num'][$row['PayRequestNum']])) {
                                        $isValidRevMap = true;
                                        $revmap_pr_num_display = $validRevMaps['pr_num'][$row['PayRequestNum']];
                                    } elseif (!empty($row['PayRequestId']) && isset($validRevMaps['req_id'][$row['PayRequestId']])) {
                                        $isValidRevMap = true;
                                        $revmap_pr_num_display = $validRevMaps['req_id'][$row['PayRequestId']];
                                    }

                                    // If it passes the filter, attach the revmap number and push to array
                                    if ($isValidRevMap) {
                                        $row['request_for'] = 'Others';
                                        $row['revmap_pr_num'] = $revmap_pr_num_display;
                                        $AllAssignments[] = $row;
                                    }
                                }
                            }

                            // ==========================================
                            // 3. Fetch Bill Discounting Assignments // This is only for the Combine of Trade And Cash Concept 
                            // ==========================================
                            $sqlDisc = "SELECT x.id AS EntId, e.inp_type_no_ReqAmount AS BankPaidAmnt, x.preqnum AS PayRequestNum, y.pay_rqst_id AS PayRequestId, x.pay_approval_stat, z.transac_dt AS BankTranscDate, x.confirmation_status, x.confirmation_stage, x.frst_apprv, x.orgnsn_name FROM fin_payment_entry x INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) WHERE x.trnsc_type = 'Debit' AND x.trnscto = 'Bill_Discounting' AND x.pay_approval_stat IN ('0', '1') AND d.invoice_name = '$vnd_id' AND e.inp_type_no = '$JoId' AND e.disc_type = '2' AND d.invoice_type = '2'";
                            $qDisc = mysqli_query($con, $sqlDisc);
                            if ($qDisc) {
                                while ($row = mysqli_fetch_assoc($qDisc)) {
                                    $row['request_for'] = 'Bill Discounting';
                                    $AllAssignments[] = $row;
                                }
                            }

                            // ==========================================
                            // 4. Render the Unified Table
                            // ==========================================
                            foreach ($AllAssignments as $item) {
                                $sl++;
                                $PaidAmnt = (float)$item['BankPaidAmnt'];
                                $grandTotalPayReq += $PaidAmnt;

                                $PayRequestNum = !empty($item['PayRequestNum']) ? $item['PayRequestNum'] : 'NA';
                                $BankTranscDate = !empty($item['BankTranscDate']) ? date($dateFormat, strtotime($item['BankTranscDate'])) : 'NA';

                                // Status Naming
                                if ($item['pay_approval_stat'] == '1') {
                                    $sts_msg = 'Pending for Confirm Assign';
                                } else if ($item['pay_approval_stat'] == '0') {
                                    $sts_msg = 'Pending for Initial Assign';
                                } else {
                                    $sts_msg = 'Unknown';
                                }

                                // Status Details Setup
                                $stat = $item['confirmation_status'];
                                $emplid = $item['frst_apprv'];
                                $deptid = getdeptid($con, $emplid);

                                if ($stat == 0 || $stat == 2) {
                                    $sts_Dtls = payliststatuswith($con, $approvalMenuId, $item['confirmation_stage'], $stat, '', '', $deptid, $PaidAmnt, $emplid, "payment_assign_cnfm_htry", "parent_id", "stat_msg_by", "status", "id", $item['EntId'], "aprvstg", $item['orgnsn_name']);
                                } else {
                                    $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $item['EntId'], $stat, 'stat_msg_by');
                                } ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>

                                    <td class="text-center">
                                        <?php echo $item['request_for']; ?>
                                        <?php if ($item['request_for'] == 'Others') { ?>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            Reverse Mapping (JO)
                                        <?php } ?>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($item['request_for'] == 'Others') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($PayRequestNum); ?></label>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            <?php echo breakLineWithSpace($item['revmap_pr_num']); ?>
                                        <?php } else { ?>
                                            <?php echo breakLineWithSpace($PayRequestNum); ?>
                                        <?php } ?>
                                    </td>

                                    <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                    <td class="text-left"><?php echo $sts_msg; ?></td>
                                    <td class="text-left"><?php echo $sts_Dtls; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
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

                        "Others" => "SELECT b.payreq_id AS pmtRqId, a.request_for, a.pr_num AS ReqNumber,  b.othrhead AS pymmentTo, b.prtclr as partyName, a.payreq_dt AS EntryDate, a.payreq_amt AS ReqAmount, a.payreq_status, a.payreq_by_id, m.fullname 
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
                        WHERE x.status NOT IN ('1','6') AND x.prj_id = '$prjnm' $extraConditionBD",

                        // "Monthly Salary " => "SELECT 'Monthly Salary' AS request_for, pay_request_id AS pmtRqId, pr_num AS ReqNumber, salary_month AS pymmentTo, request_amount as ReqAmount, '0' AS payreq_by_id, payreq_dt AS EntryDate, '######' as fullname   FROM `vw_payreq_salaryS` WHERE project_id ='$prjnm' AND payreq_status='0'",
                        
                        // "Loan Advance" => "SELECT 'Loan Advance' AS request_for, pay_request_id AS pmtRqId, pr_num AS ReqNumber, '########' AS pymmentTo, request_amount as ReqAmount, '0' AS payreq_by_id, payreq_dt AS EntryDate, '######' as fullname   FROM `vw_payreq_LoandvanceS` WHERE project_id ='$prjnm' AND payreq_status NOT IN ('1','6')",
                        
                        // "Asset Finance" => "SELECT 'Asset Finance' AS request_for, pay_request_id AS pmtRqId, pr_num AS ReqNumber, '########' AS pymmentTo, request_amount as ReqAmount, '0' AS payreq_by_id, payreq_dt AS EntryDate, '######' as fullname   FROM `vw_payreq_assetFinanceS` WHERE project_id ='$prjnm' AND payreq_status NOT IN ('1','6')",
                        
                        // "Salary Advance" => "SELECT 'Salary Advance' AS request_for, pay_request_id AS pmtRqId, pr_num AS ReqNumber, '########' AS pymmentTo, request_amount as ReqAmount, '0' AS payreq_by_id, payreq_dt AS EntryDate, '######' as fullname   FROM `vw_payreq_earlySalaryS` WHERE project_id ='$prjnm' AND payreq_status NOT IN ('1','6')",

                        // "FNF" => "SELECT 'FNF' AS request_for, x.pay_request_id AS pmtRqId, x.pr_num AS ReqNumber, x.party_id AS partyName, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, payreq_dt AS EntryDate, z.fullname   FROM `vw_payreq_fnfS` x  INNER JOIN mstr_emp z ON (x.created_by = z.id) WHERE project_id ='$prjnm' AND payreq_status NOT IN ('1','6')",
                        
                        // "Petty Cash" => "SELECT 'Petty Cash' AS request_for, x.pay_request_id AS pmtRqId, x.pr_num AS ReqNumber, y.subtypenm AS pymmentTo, x.party_id AS partyName, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, payreq_dt AS EntryDate, z.fullname   FROM `vw_payreq_pettyCashS` x INNER JOIN fin_grouping_subtype y ON (x.subgroupType_id = y.id) INNER JOIN mstr_emp z ON (x.created_by = z.id) WHERE project_id ='$prjnm' AND payreq_status NOT IN ('1','6')",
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
                    $grandTotalPayReq = 0.00; ?>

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
                                if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier', 'LC_Discounting', 'Bill_Discounting','Monthly Salary'])) {
                                    $pymmentTo = $row->pymmentTo;
                                } else if ($request_type == "Others" || $request_type == "Petty Cash" ) {
                                    $prclrid = $row->partyName;
                                    if ($prclrid != 0) {
                                        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id` = '$row->pymmentTo'");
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

                            function calculateAssignedAmounts($table, $request_for, $prj_col, $paid_amount_column, $adionlCondition,$join, $con)
                            {
                                // SQL explicitly looks for IN ('0','1') to match D_PendingAssignment rules
                                $sql = "SELECT  x.id AS EntId, x.$paid_amount_column AS PaidAmntDTL, $prj_col, r.transac_amt as PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.payee_nm, y.confirmation_status, y.confirmation_stage, y.frst_apprv, y.orgnsn_name 
                                FROM $table x 
                                INNER JOIN fin_payment_entry y ON y.id = $join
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
                                ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'prj_col' => "x.prjct_name AS PrjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'prj_col' => "x.prj_name AS PrjId", 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'prj_col' => "x.prjctnm AS PrjId", 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'prj_col' => "x.prj_name AS PrjId", 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'prj_col' => "x.prjct AS PrjId", 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'prj_col' => "x.prjct AS PrjId", 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                
                                // NEW: Salary Assignment, Loan Advance Added Here
                                // ['table' => 'fin_payment_entry_sal_pro', 'request_for' => 'Salary Processing', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'sp_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                // ['table' => 'fin_payment_entry_loan_adv', 'request_for' => 'Loan Advance', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'payent_id', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                // ['table' => 'fin_payment_entry_asset_fin', 'request_for' => 'Asset Finance', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'afl_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                // ['table' => 'fin_payment_entry_sal_adv', 'request_for' => 'Salary Advance', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'amount_paid', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.payent_id'],
                                // ['table' => 'fin_payment_entry_patty_cash', 'request_for' => 'Patty_cash', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_requested_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.parent_id'],
                                // ['table' => 'fin_payment_entry_fnf', 'request_for' => 'FNF', 'prj_col' => "x.prj_id AS PrjId", 'paid_amount_column' => 'total_requested_amount', 'condition' => " AND x.prj_id ='$prjnm'", 'joinConditoin' => 'x.parent_id'],
                            ];

                            $sl = 0;

                            foreach ($categories as $category) {

                                $assignments = calculateAssignedAmounts(
                                    $category['table'],
                                    $category['request_for'],
                                    $category['prj_col'],
                                    $category['paid_amount_column'],
                                    $category['condition'],
                                    $category['joinConditoin'],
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

                    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
                        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
                        $extraCondition  = "  AND f.pay_request_id !='$editpageId'  ";
                    } else {
                        $extraCondition = '';
                    }

                    $TableHoldingPen = [];
                    // 1A. Load Vendor Requests
                    $qVenReq = mysqli_query($con, "SELECT f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname FROM fin_all_pay_request f INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.vendornm = '$vnd_id' AND x.jobodrnum='$JoId' $extraCondition");
                    if ($qVenReq) {
                        while ($row = mysqli_fetch_object($qVenReq)) {
                            $TableHoldingPen[] = [
                                'type' => 'Vendor',
                                'req_id' => $row->pay_request_id,
                                'pr_num' => $row->pr_num,
                                'amount' => (float)$row->payreq_amt,
                                'date' => $row->payreq_dt,
                                'req_by' => $row->fullname,
                                'revmap_pr_num' => '' // Not applicable for vendor
                            ];
                        }
                    }
                    // 1B. Load Others (Reverse Mapping) Requests
                    $qOthReq = mysqli_query($con, "SELECT z.pay_request_id, z.pr_num, z.payreq_dt, x.payreq_amt, z.request_for, x.revmap_pr_num, m.fullname FROM fin_reversMappingsp x INNER JOIN fin_payment_request_others y ON x.otherPayid = y.id INNER JOIN fin_all_pay_request z ON z.pay_request_id = y.payreq_id LEFT JOIN mstr_emp m ON m.id = z.payreq_by_id WHERE x.status != '6' AND x.othrhead='2' AND z.payreq_status ='1' AND z.payreq_dt > '2024-01-01' AND x.prtclrId='$vnd_id' AND x.mapto_no='$JoId' $extraConditionRevmap");
                    if ($qOthReq) {
                        while ($row = mysqli_fetch_object($qOthReq)) {
                            $TableHoldingPen[] = [
                                'type' => 'Others',
                                'req_id' => $row->pay_request_id,
                                'pr_num' => $row->pr_num,
                                'amount' => (float)$row->payreq_amt,
                                'date' => $row->payreq_dt,
                                'req_by' => $row->fullname,
                                'revmap_pr_num' => $row->revmap_pr_num
                            ];
                        }
                    }
                  
                    // ==============================================================================
                    // STEP 2: LOAD ASSIGNMENTS & REMOVE FROM HOLDING PEN (In-Memory Cross-Check)
                    // ==============================================================================
                    // 2A. Remove Vendor Assignments
                    $qVenAssign = mysqli_query($con, "SELECT x.preqnum, y.pay_rqst_id FROM fin_payment_entry_vendor y INNER JOIN fin_payment_entry x ON x.id = y.payent_id WHERE y.vndrnm = '$vnd_id' AND y.jobodr_num = '$JoId' AND x.trnscto = 'Vendor' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6')");
                    if ($qVenAssign) {
                        while ($row = mysqli_fetch_object($qVenAssign)) {
                            foreach ($TableHoldingPen as $key => $pending) {
                                if ($pending['type'] == 'Vendor' && ((!empty($row->preqnum) && $pending['pr_num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['req_id'] == $row->pay_rqst_id))) {
                                    unset($TableHoldingPen[$key]);
                                    break;
                                }
                            }
                        }
                    }
                    // 2B. Remove Others Assignments
                    $qOthAssign = mysqli_query($con, "SELECT x.preqnum, y.pay_rqst_id FROM fin_payment_entry_others y INNER JOIN fin_payment_entry x ON x.id = y.payent_id WHERE y.particlr = '$vnd_id' AND y.othrhd = '2' AND x.trnscto = 'Others' AND x.trnsc_type = 'Debit' AND x.pay_approval_stat NOT IN ('3', '6')");
                    if ($qOthAssign) {
                        while ($row = mysqli_fetch_object($qOthAssign)) {
                            foreach ($TableHoldingPen as $key => $pending) {
                                if ($pending['type'] == 'Others' && ((!empty($row->preqnum) && $pending['pr_num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['req_id'] == $row->pay_rqst_id))) {
                                    unset($TableHoldingPen[$key]);
                                    break;
                                }
                            }
                        }
                    }


                    // Below only for the Cash and Trade Mix value calculation
                    // 1C. Load RXIL Discounting Requests
                    $qRxilReq = mysqli_query($con, "SELECT x.id, x.discount_req_no, x.created_on, y.inp_type_no_ReqAmount FROM fin_rxil_discounting x INNER JOIN fin_discounting_inp_dtls y ON (x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1') WHERE x.invoice_type = '2' AND x.invoice_name = '$vnd_id' AND y.inp_type_no = '$JoId' AND x.status = '1' AND x.created_on > '2024-01-01' $extraCondition");
                    if ($qRxilReq) {
                        while ($row = mysqli_fetch_object($qRxilReq)) {
                            $TableHoldingPen[] = [
                                'type' => 'Discounting',
                                'req_id' => $row->id,
                                'pr_num' => $row->discount_req_no,
                                'amount' => (float)$row->inp_type_no_ReqAmount,
                                'date' => $row->created_on,
                                'req_by' => 'System',
                                'revmap_pr_num' => ''
                            ];
                        }
                    }

                    // 2C. Remove Discounting Assignments
                    $qRxilAssign = mysqli_query($con, "SELECT x.preqnum, y.pay_rqst_id FROM fin_payment_entry x INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) WHERE x.trnsc_type = 'Debit' AND x.trnscto = 'Bill_Discounting' AND x.pay_approval_stat NOT IN ('3', '6', '4') AND d.invoice_name = '$vnd_id' AND e.inp_type_no = '$JoId' AND e.disc_type = '2' AND d.invoice_type = '2'");
                    if ($qRxilAssign) {
                        while ($row = mysqli_fetch_object($qRxilAssign)) {
                            foreach ($TableHoldingPen as $key => $pending) {
                                if ($pending['type'] == 'Discounting' && ((!empty($row->preqnum) && $pending['pr_num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['req_id'] == $row->pay_rqst_id))) {
                                    unset($TableHoldingPen[$key]);
                                    break;
                                }
                            }
                        }
                    }
                   
                    // Re-index array after unsetting
                    $TableHoldingPen = array_values($TableHoldingPen); ?>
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
                            $sl = 0;
                            $grandTotalPayReq = 0.00;

                            foreach ($TableHoldingPen as $pending) {
                                $sl++;
                                $grandTotalPayReq += $pending['amount'];

                                $req_type_label = ($pending['type'] == 'Discounting') ? 'Bill Discounting' : (($pending['type'] == 'Others') ? 'Others' : 'Vendor');
                                $pr_num_display = !empty($pending['pr_num']) ? $pending['pr_num'] : 'NA';
                                $req_dt_display = date($dateFormat, strtotime($pending['date']));
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>

                                    <td class="text-center">
                                        <?php echo $req_type_label; ?>
                                        <?php if ($pending['type'] == 'Others') { ?>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            Reverse Mapping (JO)
                                        <?php } ?>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($pending['type'] == 'Others') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($pr_num_display); ?></label>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            <?php echo breakLineWithSpace($pending['revmap_pr_num']); ?>
                                        <?php } else { ?>
                                            <?php echo breakLineWithSpace($pr_num_display); ?>
                                        <?php } ?>
                                    </td>

                                    <td class="text-center"><?php echo breakLineWithSpace($vendor_name); ?></td>
                                    <td class="text-center"><?php echo $req_dt_display; ?></td>
                                    <td class="text-left"><?php echo $pending['req_by']; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($pending['amount'], '1'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                                <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php
                }  else if ($subAction == 'PBNK-SP') { // done only pending Excel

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
                
                    // 11. Salary (NEW ADDITION)
                    $sqlBnkimpSalary = mysqli_query($con, "SELECT 'Monthly Salary' AS request_for, y.id AS pmtRqId, y.req_id AS pr_num, emp.fullname AS pmtFor, y.net_pay AS payreq_amt, x.month AS payreq_dt, NULL AS fullname FROM hr_employee_salary_processing x INNER JOIN hr_employee_salary_report y ON (x.id = y.unique_id) LEFT JOIN mstr_emp emp ON (emp.id = y.emp_id) WHERE x.f_appr = '3' AND x.status ='1' AND y.prj_id='$prjnm' AND x.month > '2026-04' 
                    AND NOT EXISTS ( 
                        SELECT 1 FROM fin_payment_entry v 
                        INNER JOIN fin_payment_entry_sal_pro t ON (v.id = t.payent_id)   
                        WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                        AND v.trnscto='Salary' AND v.trnsc_type ='Debit' 
                        AND t.project_id ='$prjnm' 
                        AND (v.preqnum = y.req_id OR t.sp_req_id = y.req_id)
                    )");

                    // 11. Loan Advance (NEW ADDITION)
                    $sqlBnkimpLoanAdv = mysqli_query($con, "SELECT 'Loan Advance' AS request_for, x.id AS pmtRqId, x.req_id AS pr_num, emp.fullname AS pmtFor, y.approved_amount AS payreq_amt, x.created_on AS payreq_dt, NULL AS fullname FROM hr_advanceloan_request x INNER JOIN hr_advanceloan_cheque_details y ON (x.req_id = y.req_id) LEFT JOIN mstr_emp emp ON (emp.id = x.fullname_id) WHERE x.app_status = '1' AND x.prj_id='$prjnm' AND x.created_on > '2026-04-01' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry v INNER JOIN fin_payment_entry_loan_adv t ON (v.id = t.payent_id) WHERE v.pay_approval_stat NOT IN ('3','6','4') AND v.trnscto='Loan Advance' AND v.trnsc_type ='Debit' AND t.prj_id ='$prjnm' AND (v.preqnum = x.req_id OR t.req_id = x.req_id))");

                    // 11. Asset Finance (NEW ADDITION)
                    $sqlBnkimpAssetFinance = mysqli_query($con, "SELECT 'Asset Finance' AS request_for, x.id AS pmtRqId, x.af_req_id AS pr_num, emp.fullname AS pmtFor, y.appr_amount AS payreq_amt, x.created_on AS payreq_dt, NULL AS fullname FROM hr_assetfinance_request x INNER JOIN hr_assetfinance_cheque_details y ON (x.af_req_id = y.af_req_id) LEFT JOIN mstr_emp emp ON (emp.id = x.name_id) WHERE x.f_appr = '4' AND x.prj_id='$prjnm' AND x.created_on > '2026-04-01' 
                    AND NOT EXISTS ( 
                        SELECT 1 FROM fin_payment_entry v INNER JOIN fin_payment_entry_asset_fin t ON (v.id = t.payent_id) 
                        WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                        AND v.trnscto='Asset Finance' AND v.trnsc_type ='Debit' 
                        AND t.prj_id ='$prjnm' AND (v.preqnum = x.af_req_id OR t.af_req_id = x.af_req_id) )
                    ");

                    // 11. Early Salary (NEW ADDITION)
                    $sqlBnkimpEarlySalary = mysqli_query($con, "SELECT 'Advance Salary' AS request_for, x.id AS pmtRqId, x.early_sal_req_id AS pr_num, emp.fullname AS pmtFor, y.esalapproved_amount AS payreq_amt, x.created_on AS payreq_dt, NULL AS fullname FROM hr_earlysalary_request x INNER JOIN hr_earlysalary_emi_details y ON (x.early_sal_req_id = y.early_sal_req_id) LEFT JOIN mstr_emp emp ON (emp.id = x.fullname_id) WHERE x.appr_status = '1' AND x.prj_id='$prjnm' AND x.created_on > '2026-04-01' 
                    AND NOT EXISTS ( 
                        SELECT 1 FROM fin_payment_entry v INNER JOIN fin_payment_entry_sal_adv t ON (v.id = t.payent_id) 
                        WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                        AND v.trnscto='Salary Advance' AND v.trnsc_type ='Debit' 
                        AND t.prj_id ='$prjnm' AND (v.preqnum = x.early_sal_req_id OR t.early_sal_req_id = x.early_sal_req_id) )
                    ");

                    // 11. Petty Cash (NEW ADDITION)
                    $sqlBnkimpPettyCash = mysqli_query($con, "SELECT 'Petty Cash' AS request_for, x.id AS pmtRqId, x.unique_id AS pr_num, x.head as othrhead, x.payment_creditor AS prtclr, emp.fullname , x.req_amount AS payreq_amt, x.created_on AS payreq_dt FROM fin_patty_cash_request x INNER JOIN mstr_emp emp ON (emp.id = x.created_by) WHERE x.patty_pay_appr_status = '1' AND x.prj_id='$prjnm' 
                    AND NOT EXISTS ( 
                        SELECT 1 FROM fin_payment_entry v INNER JOIN fin_payment_entry_patty_cash t ON (v.id = t.parent_id) 
                        WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                        AND v.trnscto='Patty_cash' AND v.trnsc_type ='Debit' 
                        AND t.prj_id ='$prjnm' AND (v.preqnum = x.unique_id OR t.pc_req_id = x.id) )
                    ");
                    
                    // 12. FNF (NEW ADDITION)
                    $sqlBnkimpfnf = mysqli_query($con, "SELECT 'FNF' AS request_for, x.id AS pmtRqId, x.fnf_unique_id AS pr_num, x.emp_id AS prtclr, emp.fullname , x.finance_amount AS payreq_amt, x.created_on AS payreq_dt FROM hr_fnf_settlements x INNER JOIN mstr_emp emp ON (emp.id = x.created_by) WHERE x.settlement_app_status = '1' AND x.project_id='$prjnm' 
                    AND NOT EXISTS ( 
                        SELECT 1 FROM fin_payment_entry v INNER JOIN fin_payment_entry_fnf t ON (v.id = t.parent_id) 
                        WHERE v.pay_approval_stat NOT IN ('3','6','4') 
                        AND v.trnscto='FNF' AND v.trnsc_type ='Debit' 
                        AND t.prj_id ='$prjnm' AND (v.preqnum = x.fnf_unique_id OR t.fnf_settlement_id = x.id) )
                    ");
                
                    if (!$sqlBnkimpSplr_pr  || !$sqlBnkimpVendor || !$sqlBnkimpOthr || !$sqlBnkimpTrans || !$sqlBnkimpRent || !$sqlBnkimpExpense || !$sqlBnkimpLC_Discounting || !$sqlBnkimpCheque || !$sqlBnkimpBillDiscount || !$sqlBnkimpSalary || !$sqlBnkimpLoanAdv || !$sqlBnkimpAssetFinance || !$sqlBnkimpEarlySalary || !$sqlBnkimpPettyCash || !$sqlBnkimpfnf) {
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
                
                                    // ADDED 'Salary' TO THIS CONDITION so it automatically sets $pmtFor correctly
                                    if ($request_for == 'Supplier' || $request_for == 'Vendor' || $request_for == 'Transporter' ||  $request_for == 'LC_Discounting' ) {
                                        $pmtFor = $row->pmtFor;
                                    } else if ($request_for == "Expense") {
                                        $pmtFor = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pmtFor");
                                    } else if ($request_for == "Bill Discount") {
                                        $pmtFor = $db->shownamefromidAlt("companynm", "prj_creditor", "id=$row->pmtFor");
                                    } else if ($request_for == "Others" || $request_for == "Petty Cash") {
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
                
                                    if($pmtFor =='') $pmtFor = 'Not Available';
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
                            // generateRows($con, $sqlBnkimpSplr_tr, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpTrans, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpRent, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpExpense, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpLC_Discounting, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpCheque, $dateFormat, $grandTotalPayReq, $db, $sl);
                            generateRows($con, $sqlBnkimpBillDiscount, $dateFormat, $grandTotalPayReq, $db, $sl);
                            
                            // generateRows($con, $sqlBnkimpSalary, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW SALARY ROWS
                            // generateRows($con, $sqlBnkimpLoanAdv, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW LOAN ADVANCE ROWS
                            // generateRows($con, $sqlBnkimpAssetFinance, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW Asset finance
                            // generateRows($con, $sqlBnkimpEarlySalary, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW Early Salary
                            // generateRows($con, $sqlBnkimpfnf, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW FNF
                            // generateRows($con, $sqlBnkimpPettyCash, $dateFormat, $grandTotalPayReq, $db, $sl); // EXECUTE NEW Petty Cash
                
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
                } else if ($subAction == 'CR0999-SP') { ?>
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
                    $n = 0;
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
                    } ?>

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
                } else if ($subAction == 'BDPJO-JO') {
                    $sql34Vendor = mysqli_query($con, "SELECT x.id, x.discount_req_no, x.created_on, x.status, y.inp_type_no_ReqAmount,x.created_by, m.fullname FROM fin_rxil_discounting x INNER JOIN fin_discounting_inp_dtls y ON ( x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1' ) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.invoice_type = '2'  AND x.invoice_name = '$vnd_id'  AND y.inp_type_no = '$JoId'  AND x.status NOT IN ('6','1')  $extraConditionDiscount "); // This extraCondition is only for while eidt so do not remove it (vendor only)
                    if (!$sql34Vendor) {
                        die("Query failed: " . mysqli_error($con));
                    } ?>
                    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                        <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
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
                                    $payreqnum = $row->discount_req_no;
                                    $payreq_dt = date($dateFormat, strtotime($row->created_on));
                                    $payreq_amt = $row->inp_type_no_ReqAmount;
                                    $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                    $payreq_by = $row->fullname; ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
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
                                <th colspan="4" class="text-right" style="font-weight:bold;">Grand Total</th>
                                <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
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
    } else if ($action == 'JoValueClassfificatoin') { // SHOW THE JO value classification who jo is divieded

        $j_o_no = trim($_POST['joNo']);
        $joValue = trim($_POST['joValue']);

        $lc_amnt = 0.00;
        $trade_amnt = 0.00;
        $chque_amnt = 0.00;
        $crdt_amnt = 0.00;
        $advnc_amt = 0.00;
        $intrm_amt = 0.00;
        $final_amt = 0.00;
        $total_amnt = 0.00;
        $jobOrderCashValue = 0.00;

        $showMessage = '';

        if ($j_o_no == '' || $j_o_no == '0') {
            $showMessage = "<div class='alert alert-warning text-center'   style='margin:10px; border-radius:10px; font-size:15px;'> <i class='fa fa-warning'></i> Please enter a valid <b>Job Order Number</b>. </div>";
        } else {


            $joVlueDif = mysqli_query($con, " SELECT   x.lc_amnt, x.trade_amnt, x.chque_amnt, x.crdt_amnt, x.advnc_amt, x.intrm_amt, x.final_amt, x.total_amnt FROM prj_joborder_lc x INNER JOIN prj_joborder_req y ON x.uniqcode = y.uniqval WHERE y.jon = '$j_o_no' ");

            if (mysqli_num_rows($joVlueDif) > 0) {

                $result2 = mysqli_fetch_object($joVlueDif);

                $lc_amnt     = $result2->lc_amnt ?: 0.00;
                $trade_amnt  = $result2->trade_amnt ?: 0.00;
                $chque_amnt  = $result2->chque_amnt ?: 0.00;
                $crdt_amnt   = $result2->crdt_amnt ?: 0.00;
                $advnc_amt   = $result2->advnc_amt ?: 0.00;
                $intrm_amt   = $result2->intrm_amt ?: 0.00;
                $final_amt   = $result2->final_amt ?: 0.00;
                $total_amnt  = $result2->total_amnt ?: 0.00;

                $jobOrderCashValue = ($crdt_amnt + $advnc_amt + $intrm_amt + $final_amt);
            } else {
                $showMessage = "<div class='alert alert-danger text-center'  style='margin:10px; border-radius:10px; font-size:15px;'> <i class='fa fa-times-circle'></i> Job Order Number Value Classification Not Found  <b>(JO- $j_o_no)</b> </div>";
            }
        }

        echo $showMessage; ?>

        <style>
            .jo-card {
                border-radius: 14px;
                border: none;
                overflow: hidden;
                box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
                color: whitesmoke;
                margin-top: 10px;
            }

            .jo-header {
                background: #337ab7;
                padding: 14px 20px;
                font-size: 14px;
                font-weight: 600;
            }

            .jo-box {
                background: #f8f9fa;
                border-radius: 12px;
                padding: 12px;
                margin-bottom: 15px;
                transition: 0.3s;
                border: 1px solid #e5e5e5;
            }

            .jo-box:hover {
                transform: translateY(-3px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                background: #ffffff;
            }

            .jo-label {
                font-size: 14px;
                color: #666;
                margin-bottom: 6px;
                font-weight: 600;
            }

            .jo-input-group {
                display: flex;
                align-items: center;
            }

            .jo-icon {
                background: #337ab7;
                padding: 10px 14px;
                border-radius: 8px 0 0 8px;
                font-size: 14px;
            }

            .jo-value {
                width: 100%;
                border: none;
                background: #fff;
                padding: 10px;
                font-size: 14px;
                font-weight: 600;
                color: #000000;
                border-radius: 0 8px 8px 0;
                text-align: right;
                border: 1px solid #ddd;
            }

            .grand-total .jo-icon {
                background: #337ab7;
            }

            .grand-total .jo-value {
                color: #337ab7;
                font-size: 14px;
            }

            .cash-total .jo-icon {
                background: #28a745;
            }

            .cash-total .jo-value {
                color: #28a745;
                font-size: 14px;
            }
        </style>

        <div class="jo-card">

            <!-- HEADER -->
            <div class="jo-header">
                <i class="fa fa-money"></i> Job Order Value Classification
            </div>

            <div class="panel-body" style="padding:20px;">

                <div class="row">

                    <!-- Job Order Total -->
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="jo-box">
                            <div class="jo-label" style="color:darkred !important"> Job Order Total Value </div>

                            <div class="jo-input-group">
                                <div class="jo-icon"> <i class="fa fa-rupee"></i> </div>

                                <input type="text" class="jo-value" value="<?php echo number_format($joValue, 2); ?>" readonly style="color: #800000 !important;">
                            </div>
                        </div>
                    </div>
                    <!-- Cash Value -->
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="jo-box cash-total">
                            <div class="jo-label"> Job Order Cash Value </div>
                            <div class="jo-input-group">
                                <div class="jo-icon"> <i class="fa fa-rupee"></i> </div>
                                <input type="text" class="jo-value" value="<?php echo number_format($jobOrderCashValue, 2); ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-4 col-sm-6">
                        <div style=" background:#f8fff4; border-left:5px solid #28a745; padding:7px 10px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.05); ">
                            <h5 style="margin-top:0; color:#28a745; font-weight:600; font-size:10px ">
                                <i class="fa fa-info-circle"></i> Cash Value Calculation Note
                            </h5>
                            <p style=" margin-bottom:4px; color:#555; font-size:12px; line-height:24px; "> <b>Job Order Cash Value</b> is calculated by adding the following amounts: </p>
                            <div style="font-size:10px;color:#333;font-weight:600;line-height:28px; ">
                                Credit Amount <span style="color:#28a745;">+</span>
                                Advance Amount <span style="color:#28a745;">+</span>
                                Interim Amount <span style="color:#28a745;">+</span>
                                Final Amount
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <?php
                        $fields = [
                            ['LC Amount', $lc_amnt],
                            ['Trade Amount', $trade_amnt],
                            ['Cheque Amount', $chque_amnt],
                            ['Credit Amount', $crdt_amnt],
                            ['Advance Amount', $advnc_amt],
                            ['Interim Amount', $intrm_amt],
                            ['Final Amount', $final_amt]
                        ];


                        foreach ($fields as $field) { ?>

                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="jo-box">
                                    <div class="jo-label"> <?php echo $field[0]; ?> </div>
                                    <div class="jo-input-group">
                                        <div class="jo-icon"> <i class="fa fa-rupee"></i> </div>
                                        <input type="text" class="jo-value" value="<?php echo number_format($field[1], 2); ?>" readonly>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <!-- Grand Total -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="jo-box grand-total">

                                <div class="jo-label"> Grand Total Amount </div>

                                <div class="jo-input-group">
                                    <div class="jo-icon"> <i class="fa fa-rupee"></i> </div>
                                    <input type="text" class="jo-value" value="<?php echo number_format($total_amnt, 2); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    <?php
    } else if ($action == 'fethAllJoDetials') {
        renderAllJoDetailsTable($con, $db, $_POST);
        exit;
    } else if ($action == 'JoWiseDetailsViewTrade') { // THIS IS JUST MODAL OF SHOW INP AMOUNT AND PAID AMOUNT AND ASSIGN PEN AMOUNT HOW MUCH
        renderJoWiseDetailsTrade($con, $db, $_POST);
        exit;
    } else if ($action == 'DetailsViewofDis') { // Sub modal details for which amount how came Trade
        if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
            $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
            $extraCondition  = "  AND x.id !='$editpageId'  ";
        } else {
            $extraCondition = '';
        }


        $subAction = isset($_POST['subAction']) ? $_POST['subAction'] : null;
        $vnd_id = isset($_POST['vnd_id']) ? $_POST['vnd_id'] : null;
        $j_o_no = isset($_POST['JoNo']) ? $_POST['JoNo'] : null;
        $prjnm = isset($_POST['p_no']) ? $_POST['p_no'] : null;
        $subPrj = isset($_POST['sp_no']) ? $_POST['sp_no'] : null;
        $bmsid = isset($_POST['bmsid']) ? $_POST['bmsid'] : null;

        $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
        $vendor_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id='$vnd_id'"); ?>
        <div class="panel panel-info m-1">
            <div class="panel-heading p-1">
                <div class="row">
                    <div class="col-md-10 m-0">
                        <?php if ($subAction == 'DIS0243-JO' || $subAction == 'PA01-JO' || $subAction == 'PBNK-JO') {
                            echo "Job Order Wise In-Process Amount Details";
                        } ?>
                    </div>
                </div>
            </div>
            <style>
                #example2 {
                    max-height: 400px;
                    overflow-y: auto;
                }

                #example2 thead th {
                    position: sticky;
                    top: 0;
                    background-color: #f8f9fa;
                    color: #000;
                    z-index: 1;
                    border-bottom: 2px solid #ddd;
                    padding: 8px;
                }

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

            <div class="panel-body p-0" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
                <?php if ($subAction == 'DIS0243-JO') {
                    $sql34Vendor = mysqli_query($con, "SELECT x.id, x.discount_req_no, x.created_on, x.status, y.inp_type_no_ReqAmount,x.created_by, m.fullname FROM fin_rxil_discounting x INNER JOIN fin_discounting_inp_dtls y ON ( x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1' ) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.invoice_type = '2'  AND x.invoice_name = '$vnd_id'  AND y.inp_type_no = '$j_o_no'  AND x.status NOT IN ('6','1')  $extraCondition "); // This extraCondition is only for while eidt so do not remove it (vendor only)
                    if (!$sql34Vendor) {
                        die("Query failed: " . mysqli_error($con));
                    } ?>
                    <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                        <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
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
                                    $payreqnum = $row->discount_req_no;
                                    $payreq_dt = date($dateFormat, strtotime($row->created_on));
                                    $payreq_amt = $row->inp_type_no_ReqAmount;
                                    $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                    $payreq_by = $row->fullname; ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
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
                                <th colspan="4" class="text-right" style="font-weight:bold;">Grand Total</th>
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
                            $sl = 0;
                            $grandTotalPayReq = 0.00;
                            $dateFormat = 'd-m-Y';
                            $AllAssignments = []; // Unified data array

                            // OPTIMIZATION 1: Fetch Menu ID ONCE
                            $approvalMenuId = getMenuById($con, "finance/bankassign/confirmation_approval.php");


                            // ==========================================
                            // 3. Fetch Bill Discounting Assignments
                            // ==========================================
                            $sqlDisc = "SELECT x.id AS EntId, e.inp_type_no_ReqAmount AS BankPaidAmnt, x.preqnum AS PayRequestNum, y.pay_rqst_id AS PayRequestId, x.pay_approval_stat, z.transac_dt AS BankTranscDate, x.confirmation_status, x.confirmation_stage, x.frst_apprv, x.orgnsn_name FROM fin_payment_entry x INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id INNER JOIN fin_banking_imports z ON z.id = x.bnkimprt_id INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) WHERE x.trnsc_type = 'Debit' AND x.trnscto = 'Bill_Discounting' AND x.pay_approval_stat IN ('0', '1') AND d.invoice_name = '$vnd_id' AND e.inp_type_no = '$JoId' AND e.disc_type = '2' AND d.invoice_type = '2'";
                            $qDisc = mysqli_query($con, $sqlDisc);
                            if ($qDisc) {
                                while ($row = mysqli_fetch_assoc($qDisc)) {
                                    $row['request_for'] = 'Bill Discounting';
                                    $AllAssignments[] = $row;
                                }
                            }

                            // ==========================================
                            // 4. Render the Unified Table
                            // ==========================================
                            foreach ($AllAssignments as $item) {
                                $sl++;
                                $PaidAmnt = (float)$item['BankPaidAmnt'];
                                $grandTotalPayReq += $PaidAmnt;

                                $PayRequestNum = !empty($item['PayRequestNum']) ? $item['PayRequestNum'] : 'NA';
                                $BankTranscDate = !empty($item['BankTranscDate']) ? date($dateFormat, strtotime($item['BankTranscDate'])) : 'NA';

                                // Status Naming
                                if ($item['pay_approval_stat'] == '1') {
                                    $sts_msg = 'Pending for Confirm Assign';
                                } else if ($item['pay_approval_stat'] == '0') {
                                    $sts_msg = 'Pending for Initial Assign';
                                } else {
                                    $sts_msg = 'Unknown';
                                }

                                // Status Details Setup
                                $stat = $item['confirmation_status'];
                                $emplid = $item['frst_apprv'];
                                $deptid = getdeptid($con, $emplid);

                                if ($stat == 0 || $stat == 2) {
                                    $sts_Dtls = payliststatuswith($con, $approvalMenuId, $item['confirmation_stage'], $stat, '', '', $deptid, $PaidAmnt, $emplid, "payment_assign_cnfm_htry", "parent_id", "stat_msg_by", "status", "id", $item['EntId'], "aprvstg", $item['orgnsn_name']);
                                } else {
                                    $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $item['EntId'], $stat, 'stat_msg_by');
                                } ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>

                                    <td class="text-center">
                                        <?php echo $item['request_for']; ?>
                                        <?php if ($item['request_for'] == 'Others') { ?>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            Reverse Mapping (JO)
                                        <?php } ?>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($item['request_for'] == 'Others') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($PayRequestNum); ?></label>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            <?php echo breakLineWithSpace($item['revmap_pr_num']); ?>
                                        <?php } else { ?>
                                            <?php echo breakLineWithSpace($PayRequestNum); ?>
                                        <?php } ?>
                                    </td>

                                    <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                    <td class="text-left"><?php echo $sts_msg; ?></td>
                                    <td class="text-left"><?php echo $sts_Dtls; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                                <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php } else if ($subAction == 'PBNK-JO') {

                    $TableHoldingPen = [];
                    // 1C. Load RXIL Discounting Requests
                    $qRxilReq = mysqli_query($con, "SELECT x.id, x.discount_req_no, x.created_on, y.inp_type_no_ReqAmount FROM fin_rxil_discounting x INNER JOIN fin_discounting_inp_dtls y ON (x.id = y.dis_lc_id AND x.invoice_type = y.disc_type AND y.fromType='1') WHERE x.invoice_type = '2' AND x.invoice_name = '$vnd_id' AND y.inp_type_no = '$JoId' AND x.status = '1' AND x.created_on > '2024-01-01' $extraCondition");
                    if ($qRxilReq) {
                        while ($row = mysqli_fetch_object($qRxilReq)) {
                            $TableHoldingPen[] = [
                                'type' => 'Discounting',
                                'req_id' => $row->id,
                                'pr_num' => $row->discount_req_no,
                                'amount' => (float)$row->inp_type_no_ReqAmount,
                                'date' => $row->created_on,
                                'req_by' => 'System',
                                'revmap_pr_num' => ''
                            ];
                        }
                    }

                    // 2C. Remove Discounting Assignments
                    $qRxilAssign = mysqli_query($con, "SELECT x.preqnum, y.pay_rqst_id FROM fin_payment_entry x INNER JOIN fin_payment_entry_rxil y ON y.payent_id = x.id INNER JOIN fin_rxil_discounting d ON (y.pay_rqst_id = d.id) INNER JOIN fin_discounting_inp_dtls e ON (d.id = e.dis_lc_id) WHERE x.trnsc_type = 'Debit' AND x.trnscto = 'Bill_Discounting' AND x.pay_approval_stat NOT IN ('3', '6', '4') AND d.invoice_name = '$vnd_id' AND e.inp_type_no = '$JoId' AND e.disc_type = '2' AND d.invoice_type = '2'");
                    if ($qRxilAssign) {
                        while ($row = mysqli_fetch_object($qRxilAssign)) {
                            foreach ($TableHoldingPen as $key => $pending) {
                                if ($pending['type'] == 'Discounting' && ((!empty($row->preqnum) && $pending['pr_num'] == $row->preqnum) || (!empty($row->pay_rqst_id) && $pending['req_id'] == $row->pay_rqst_id))) {
                                    unset($TableHoldingPen[$key]);
                                    break;
                                }
                            }
                        }
                    }
                    // Re-index array after unsetting
                    $TableHoldingPen = array_values($TableHoldingPen); ?>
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
                            $sl = 0;
                            $grandTotalPayReq = 0.00;

                            foreach ($TableHoldingPen as $pending) {
                                $sl++;
                                $grandTotalPayReq += $pending['amount'];

                                $req_type_label = ($pending['type'] == 'Discounting') ? 'Bill Discounting' : (($pending['type'] == 'Others') ? 'Others' : 'Vendor');
                                $pr_num_display = !empty($pending['pr_num']) ? $pending['pr_num'] : 'NA';
                                $req_dt_display = date($dateFormat, strtotime($pending['date']));
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>

                                    <td class="text-center">
                                        <?php echo $req_type_label; ?>
                                        <?php if ($pending['type'] == 'Others') { ?>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            Reverse Mapping (JO)
                                        <?php } ?>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($pending['type'] == 'Others') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($pr_num_display); ?></label>
                                            <hr class="border border-danger border-2 opacity-50" style="margin:0px !important">
                                            <?php echo breakLineWithSpace($pending['revmap_pr_num']); ?>
                                        <?php } else { ?>
                                            <?php echo breakLineWithSpace($pr_num_display); ?>
                                        <?php } ?>
                                    </td>

                                    <td class="text-center"><?php echo breakLineWithSpace($vendor_name); ?></td>
                                    <td class="text-center"><?php echo $req_dt_display; ?></td>
                                    <td class="text-left"><?php echo $pending['req_by']; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($pending['amount'], '1'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                            <tr>
                                <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                                <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php } ?>
            </div>
        </div>
<?php
    }
}