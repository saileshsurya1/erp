<?php
//require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include "../../dbFunctions.php";
// include_once("../mpdf/mpdf.php");
// include("vendorajx.php");

// ini_set('display_errors', 1);
// error_reporting(E_ALL);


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
$j_o_no = isset($_POST['j_o_no']) ? $_POST['j_o_no'] : '';
$p_no   = isset($_POST['p_no']) ? $_POST['p_no'] : '';
$vnd_id = isset($_POST['vnd_id']) ? $_POST['vnd_id'] : '';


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
    $vendor_name = ucwords(strtolower($vendor_info->vendor_name ));
    $vendor_address = $vendor_info->vendor_address ;
    $tin_no = $vendor_info->tin_no ; ?>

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
                                <strong>Credit Limit Amount: <b><i class='text-danger'><?= $limit->vendor_amount  ?></i></b></strong>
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
                            <td><?= $statusLabels[$app->status]  ?></td>
                            <td><?= htmlspecialchars($approver->fullname ) ?></td>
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

function getVendorCreditLimitAndProjects($con, $vndrid)
{
    $vndrid = mysqli_real_escape_string($con, $vndrid);
    $currentDate = date('Y-m-d');

    // echo"SELECT id, vendor_amount  FROM `prj_credit_lmt_vndr`  WHERE `vndr_id` = '$vndrid'  AND `status` = '1'  AND `credit_type` = 'Overalllimt'  AND '$currentDate' >= `fromdt`  AND '$currentDate' <= `todt_Expdt`  ORDER BY `created_on` DESC  LIMIT 1"; exit();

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
    $variablesVndFiltr['ReqPendingAmountAdj'] = ($res = mysqli_fetch_object($sqAdjustmentReq)) ? ($res->sum_for_pending ) : '0.0';

    // Journal Expense Pending
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id WHERE a.expense_reasons = '2' AND a.expense_reasons_subgroup = '$vnd_id' AND b.finl_aprvl IN ('0', '3','9') GROUP BY a.expense_reasons_subgroup");
    $variablesVndFiltr['ReqPendingAmountJrnlExp'] = ($res = mysqli_fetch_object($sqJrnalExpReq)) ? ($res->sum_for_pending ) : '0.0';

    // Direct Debit Payments Pending
    $DirectDebitJOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentLedgerTo_no='$vnd_id' AND paymentType_code IN ('4','5') AND status NOT IN ('1','6')");
    $variablesVndFiltr['DirectDebitPendingPay'] = (float)(mysqli_fetch_object($DirectDebitJOInvproc)->reqAmount );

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



function renderVendorWiseDetails($con, $db, $data)
{
    $vendroid = mysqli_real_escape_string($con, $data['vnd_id']);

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
    $name = $re->vendor_name ;
    $vendor_address = $re->vendor_address ; ?>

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
                    <tr onclick="DetailsViewofThis_ven('Pending Payment Requests', 'PR0243-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis_ven('Pending Journal Expense', 'JEPR03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Journal Expense Request </th>
                        <th style="text-align: right;"><?php echo $totPenJrnlExpEnty; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis_ven('Pending Adjustment Invoice', 'ADI03-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Pending Adjustment Invoice (Dr) Request </th>
                        <th style="text-align: right;"><?php echo $totPenAdjEntry; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis_ven('Direct Debit Pending Payment', 'DDP-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th>Total Direct Debit Pending Payment</th>
                        <th style="text-align: right;"><?php echo $DirectDebitPendingVnd; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis_ven('Pending Banking Import', 'PBNK-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis_ven('Pending Payment Assign', 'PA01-V')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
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


// 3. AJAX ROUTER (Handles incoming JS requests)
// ==========================================
if (isset($_POST['action'])) {
    $action = isset($_POST['action']) ? $_POST['action'] : $_REQUEST['action'];

    if ($action == 'vendorWiseDetails') {

        renderVendorWiseDetails($con, $db, $_POST);
        exit;  
   
    }else if ($action == "crlDtlsSri") {
        $dispatchid = intval($_REQUEST['variable1'] );

        renderCreditLimitDetails($con, $db, $dispatchid);
        exit;
    }else if ($_POST['action'] == 'getProject&value') {
        $vendornm = $_POST['vendornm'] ;
        $final_data = getVendorCreditLimitAndProjects($con, $vendornm);
        echo json_encode($final_data);
        exit;
    }else if ($_POST['action'] == "totalamtreqVendorBasis") {

        $vnd_id = $_POST['vnd_id'] ;
        $pageType = $_POST['pageType'] ;

        // Execute the core logic function
        $final_data = getVendorFinancialTotals($con, $db, $vnd_id, $pageType);
        echo json_encode($final_data);
        exit;
    } 
}
