<?php
include("../../../../config.php");
require_once('../../../../auth.php');
include "../../../dbFunctions.php";
include('../../../../approvalmatrixfunction.php');

$db = new Dbfunctions($con);
setlocale(LC_NUMERIC, 'en_IN');

$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
$usrtype = $_REQUEST['usrtype'];
$p_no = $_POST['p_no'];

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
        return 'NA';
    }
}

if ($action == "suplrAmountdtls") {

    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
        $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }

    $suplr_id = $_POST['suplr_id'];

    $variablesSplrFiltr = [
        'ReqApvAmountOth' => 0,
        'ReqPendingAmountOth' => 0,
        'ReqApvAmountV' => 0,
        'ReqPendingAmountV' => 0,

        'AssignAllAmountSupplier' => 0,
        'AssignPendingAmountOth' => 0,
        'AssignAllAmountOth' => 0,
        'AssignPendingAmountSupplier' => 0,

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
        'TotInprocss4Supplier' => 0,  //Total Inprocess Amount Supplier Wise


        'debitCrdit' => 0,
        'debitCreditFrmted' => 0,
    ];

    function calculateTotalAmounts($con, $suplr_id, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;
        // Array to loop over both "Supplier" and "Others" types
        $requestTypes = [
            ['type' => 'supplier', 'column' => 'splrnm', 'additional' => " $extraCondition "],
            ['type' => 'others', 'column' => 'prtclr', 'additional' => " AND y.`othrhead` = '1'"]
        ];
        foreach ($requestTypes as $request) {
            $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_{$request['type']}` y ON y.payreq_id = x.pay_request_id  WHERE x.request_for LIKE '{$request['type']}'  AND y.{$request['column']} = '$suplr_id' AND x.payreq_status !='6' {$request['additional']} ";    // This is the Dyanamic SQL query Generation for What you provide it will generate
            // echo $query; echo "<hr>";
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

    $totalAmounts = calculateTotalAmounts($con, $suplr_id, $extraCondition);    // Call the function to get total approved and pending amounts
    // Store the combined results in your variables
    $variablesSplrFiltr['TotApprovePayReq'] = $totalAmounts['totalApprovedAmount'];
    $variablesSplrFiltr['TotPendingPayReq'] = $totalAmounts['totalPendingAmount'];

    // Payment Assignment Part  = Other && Supplier
    function calculateAssignedAmounts($table, $col_name, $suplr_id, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$suplr_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id";
        // echo $sql; echo "<hr>";
        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignAllAmount' => 0.0,
            'AssignPendingAmount' => 0.0
        ];
        $PaidAmnt = 0;
        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus != '2') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($BankTranscDate > '2024-01-01') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' AND payreq_status = '1'";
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
    // Calculate for 'Supplier'
    $supplierAmounts = calculateAssignedAmounts('fin_payment_entry_supplier', 'suplrnm', $suplr_id, 'Supplier', 'r.transac_amt', '', $con);
    $variablesSplrFiltr['AssignAllAmountSupplier'] = $supplierAmounts['AssignAllAmount'];
    $variablesSplrFiltr['AssignPendingAmountSupplier'] = $supplierAmounts['AssignPendingAmount'];

    // Calculate for 'Others' (Work Supplier)
    $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $suplr_id, 'Others', 'x.paid_othr_amt', "AND x.othrhd='1'", $con);
    $variablesSplrFiltr['AssignAllAmountOth'] = $otherAmounts['AssignAllAmount'];
    $variablesSplrFiltr['AssignPendingAmountOth'] = $otherAmounts['AssignPendingAmount'];


    // Adjustment Entry Part = Work Supplier (Debits)
    $sqAdjustmentReq = mysqli_query($con, "SELECT SUM(a.dbt) AS sum_for_pending FROM adjustment_entry_details a  INNER JOIN adjustment_entry b ON b.id = a.adj_id  WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$suplr_id'  AND b.status NOT IN ('1', '6')  GROUP BY a.nm");

    if ($sqAdjustmentReq) {
        $res = mysqli_fetch_object($sqAdjustmentReq);
        $variablesSplrFiltr['ReqPendingAmountAdj'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesSplrFiltr['ReqPendingAmountAdj'] = '0.0'; // Default in case of error
    }

    // Journal Expense Request Part = Work Supplier
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending  FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE a.expense_reasons = '1'  AND a.expense_reasons_subgroup = '$suplr_id'  AND b.finl_aprvl IN ('0', '3','9')  GROUP BY a.expense_reasons_subgroup");

    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $variablesSplrFiltr['ReqPendingAmountJrnlExp'] = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $variablesSplrFiltr['ReqPendingAmountJrnlExp'] = '0.0'; // Default in case of error
    }

    //Direct debti payments
    $DirectDebitPOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE  paymentLedgerTo_no='$suplr_id' AND paymentType_code IN ('2','5') AND status NOT IN ('1','6') ");  // direct debit Payments ONly PO with Leadger & direct Ledger
    $directDebitPO = mysqli_fetch_object($DirectDebitPOInvproc);
    $DirectDebitPInprocess = (float)($directDebitPO->reqAmount ? $directDebitPO->reqAmount : 0); // Sreedhar Direct debit JO 02-07-2025
    $variablesSplrFiltr['DirectDebitPendingPay'] = $DirectDebitPInprocess;


    $variablesSplrFiltr['TotPendingPayAssign'] = ($variablesSplrFiltr['AssignPendingAmountOth'] + $variablesSplrFiltr['AssignPendingAmountSupplier']); //# Total Pending Payment Assign (=0,=1) 
    $variablesSplrFiltr['TotAllPayAssign'] = ($variablesSplrFiltr['AssignAllAmountOth'] + $variablesSplrFiltr['AssignAllAmountSupplier']); //# Total Approve Payment Assign (=2) 

    //$variablesSplrFiltr['TotPending4BankImport'] = ($variablesSplrFiltr['TotApprovePayReq'] - ($variablesSplrFiltr['TotAllPayAssign']));
    $variablesSplrFiltr['TotPending4BankImport'] = number_format((float)($variablesSplrFiltr['TotApprovePayReq'] - (float)$variablesSplrFiltr['TotAllPayAssign']), 2, '.', ''); //# Total Pending Banking Import Not done 
    if ($variablesSplrFiltr['TotPending4BankImport'] < 0) $variablesSplrFiltr['TotPending4BankImport'] = 0;    // As per Sushant if Banking Import is negetive then it will be Reassign Zero. 

    //$variablesSplrFiltr['TotInprocss4Supplier'] = ($variablesSplrFiltr['TotPendingPayReq'] + $variablesSplrFiltr['TotPendingPayAssign'] + $variablesSplrFiltr['ReqPendingAmountAdj'] + $variablesSplrFiltr['ReqPendingAmountJrnlExp'] + $variablesSplrFiltr['TotPending4BankImport'] + $variablesSplrFiltr['DirectDebitPendingPay']); //# Total Pending Banking Import Not done 
    $variablesSplrFiltr['TotInprocss4Supplier'] = number_format((float)$variablesSplrFiltr['TotPendingPayReq'] + (float)$variablesSplrFiltr['TotPendingPayAssign'] + (float)$variablesSplrFiltr['ReqPendingAmountAdj'] + (float)$variablesSplrFiltr['ReqPendingAmountJrnlExp'] + (float)$variablesSplrFiltr['TotPending4BankImport'] + (float)$variablesSplrFiltr['DirectDebitPendingPay'], 2, '.', '');


    $suplr_id = mysqli_real_escape_string($con, $_POST['suplr_id']);

    $dr_cr_dtls = mysqli_query($con, "SELECT *,sum(dr) as totldr,sum(cr) as totlcr FROM (
            (SELECT 1 AS usertype, 1 AS type, a.id, a.suplr_id AS userid, d.supplier_name AS username, d.sup_tin_no AS gstin, a.challan_no AS invoice_no, 
                CASE WHEN a.is_tcs=1 THEN b.billed_tot 
                ELSE SUM(c.totl) 
                END AS cr, NULL AS dr, a.challan_dt AS createddate 
                FROM fin_inv_proc_supplier a 
                RIGHT JOIN fin_inv_proc_supplier_tcs b ON a.id=b.sup_id 
                RIGHT JOIN fin_inv_proc_meterial c ON a.id=c.inv_supplier_id
                LEFT JOIN prj_supplier d ON d.id=a.suplr_id 
                WHERE a.apv_status=1 AND a.challan_no!='' AND d.sup_status='1' AND a.suplr_id='$suplr_id' GROUP BY a.id)
            UNION ALL
            (SELECT 1 AS usertype, 2 AS type, b.id, b.user_id AS userid, d.supplier_name AS username, d.sup_tin_no, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate FROM debit_notes b RIGHT JOIN debit_note_items c ON b.id=c.debitnote_id LEFT JOIN prj_supplier d ON d.id=b.user_id WHERE b.user_type=1 AND d.sup_status='1' AND b.user_id='$suplr_id' AND b.status=1 GROUP BY c.debitnote_id)
            UNION ALL
            (SELECT 1 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup AS userid, c.supplier_name AS username, c.sup_tin_no, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN prj_supplier c ON c.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND a.expense_reasons=1 AND c.sup_status='1' AND a.expense_reasons_subgroup='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_supplier d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=1 AND c.inv_typ=1 AND c.nm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 5 AS type, a.id, c.nm, d.supplier_name, d.sup_tin_no, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a 
            LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id 
            LEFT JOIN prj_supplier d ON c.nm=d.id  
            WHERE a.status=1 AND c.dc_typ=2 AND c.inv_typ=1 AND c.nm='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.suplrnm WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnsc_type='Credit' AND b.suplrnm='$suplr_id' GROUP BY b.payent_id)
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.suplrnm AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.suplrnm WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnsc_type='Debit' AND b.suplrnm='$suplr_id' GROUP BY b.payent_id)
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND b.othrhd=1 AND b.particlr='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.supplier_name AS username, d.sup_tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_supplier d ON d.id=b.particlr WHERE a.pay_approval_stat='2' AND d.sup_status='1' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND b.othrhd=1 AND b.particlr='$suplr_id')
            UNION ALL
            (SELECT 1 AS usertype, 7 AS type, a.id, a.seltypname AS userid, c.supplier_name AS username, c.sup_tin_no, 'Opening Balance' AS invoice_no,
                CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
                CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
                a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_supplier c ON c.id=a.seltypname WHERE a.status='1' AND c.sup_status='1' AND a.opnbalfor=1 AND a.seltypname='$suplr_id')
        ) results
        ORDER BY createddate ASC");
    $totlsDrCr = mysqli_num_rows($dr_cr_dtls);
    if ($totlsDrCr > 0) {
        while ($fetchs = mysqli_fetch_object($dr_cr_dtls)) {
            $dr = $fetchs->totldr;
            $cr = $fetchs->totlcr;
        }
        $balance1 = $cr - $dr;
        $balance2 = $balance1;
    } else {
        $balance2 = "0.00";
        $balance1 = "0.00";
    }
    $balance1 = number_format($balance1, 2, '.', '');
    if ($balance1 > 0) $balance1 .= ' Cr';
    else if ($balance1 < 0) $balance1 .= ' Dr';



    //$SuplrBalance = ($balance1 -  $variablesSplrFiltr['TotInprocss4Supplier']);
    $SuplrBalance = number_format(((float)$balance1 - (float)$variablesSplrFiltr['TotInprocss4Supplier']), 2, '.', '');

    $variablesSplrFiltr['SuplrBalance'] = $SuplrBalance;

    $variablesSplrFiltr['debitCrdit'] =  number_format($balance1, 2, '.', '');

    echo json_encode($variablesSplrFiltr);
}
//--Inprocess Amount Details of Supplier Payement request----
else if ($action == "detailsView") {

    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }
    // totl_inpamntS
    // pendingtoAsign
    // pendingtoApprove
    // penToBankingImport
    // chqReqapvednotcncl
    $suplir_id = $_POST['suplirid'];
    $resButNotApprv = $_POST['pendingtoApprove'];
    $penToAssign = $_POST['pendingtoAsign'];
    $totPenJrnlExpEnty = $_POST['variable2'];
    $totPenAdjEntry = $_POST['variable1'];
    $penToBankingImport = $_POST['penToBankingImport'];
    $totInprocessAmount = $_POST['totl_inpamntS'];
    $DirectDebitPendingSuplr = $_POST['variable3'];

    $resButNotApprv = $db->formatIndianCurrencySP($resButNotApprv, '1');
    $penToAssign = $db->formatIndianCurrencySP($penToAssign, '1');
    $totPenJrnlExpEnty = $db->formatIndianCurrencySP($totPenJrnlExpEnty, '1');
    $totPenAdjEntry = $db->formatIndianCurrencySP($totPenAdjEntry, '1');
    $penToBankingImport = $db->formatIndianCurrencySP($penToBankingImport, '1');
    $totInprocessAmount = $db->formatIndianCurrencySP($totInprocessAmount, '1');
    $DirectDebitPendingSuplr = $db->formatIndianCurrencySP($DirectDebitPendingSuplr, '1');

    $getsplr = mysqli_query($con, "SELECT supplier_name,supplier_address FROM prj_supplier WHERE id = '$suplir_id'");
    $ftch_getsplr = mysqli_fetch_object($getsplr);
    $name = $ftch_getsplr->supplier_name;
    $supplier_address = $ftch_getsplr->supplier_address; ?>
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
                                <label class="text-danger"> Total Blocked Amount Supplier Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Supplier Name:- <?php echo $name; ?></strong><br>
                                <p>Address:- <?php echo $supplier_address; ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example92" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $resButNotApprv ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Journal Expense', 'JEPR03-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Pending Journal Expense Request </th>
                        <th style="text-align: right;"><?php echo $totPenJrnlExpEnty ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Adjustment Invoice', 'ADI03-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th> Pending Adjustment Invoice (Dr) Request </th>
                        <th style="text-align: right;"><?php echo $totPenAdjEntry ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 4 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo $penToBankingImport ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'PA01-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 5 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo $penToAssign ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Direct Debit Pending Payment', 'DDP-S')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 6 </th>
                        <th>Total Direct Debit Pending Payment</th>
                        <th style="text-align: right;"><?php echo $DirectDebitPendingSuplr ?></th>
                    </tr>

                    <tr class="tot" style="background-color: #f0f8ff !important;cursor: pointer;">
                        <th class="text-right text-danger" colspan="2">Grand Total for the Supplier</th>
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
//--Get Supplier Overall credit limit details popup for Supplier Payement request ----
else if ($action == "suplrCreditLimit_dtls") {
    $id = $_POST['suplirid'];
    if ($id != 0) {
        $sql_fetch = mysqli_query($con, "SELECT x.`id`,x.`unique_id`,x.`suplr_id`,x.`fromdt`,x.`todt_Expdt`,x.`suplr_amount`,x.`credit_type`, s.`supplier_name`,s.`supplier_address`,s.`sup_tin_no` FROM `prj_credit_lmt_suplr` x  
            LEFT JOIN `prj_supplier` s ON x.`suplr_id` = s.`id`
            WHERE x.`status`='1' AND x.`credit_type`='Overalllimt' AND x.`approve_status` ='1' AND x.id='$id' ");

        $fetch = mysqli_fetch_object($sql_fetch);
        $credit_type = $fetch->credit_type;
        if ($sql_fetch->num_rows > 0) {
    ?>
            <div class="row" style="padding:5px 0px;">
                <div class="col-md-12" style="padding:0px;">
                    <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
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
                        <div class="table-responsive">
                            <thead>
                                <tr class="success">
                                    <th>
                                        <strong>Supplier Name: </strong>
                                        <?php
                                        echo " " . $fetch->supplier_name . "</br>";
                                        echo " Address. :- " . $fetch->supplier_address . "</br>";
                                        echo " GST No. :- " . $fetch->sup_tin_no . "</br>";

                                        ?>
                                    </th>
                                    <td class="addrs">
                                        <strong>Credit Limit Amount :</strong>
                                        <?php
                                        echo "<b><i style='color:red'>" . $fetch->suplr_amount . "</i></b>"; ?>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Approval Trail</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Status</th>
                                                            <th>Action By</th>
                                                            <th>IP Address</th>
                                                            <th>Date Time</th>
                                                            <th>Message</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `prj_credit_lmt_suplr_approve` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`prjm_id` ='$id' ORDER BY `id` DESC");
                                                        $a = 0;
                                                        while ($ftchappv = $resultapp->fetch_object()) {
                                                            $a++;
                                                            $emp_name =  $ftchappv->fullname;
                                                            $stats = $ftchappv->status;
                                                            $remark = $ftchappv->remark;
                                                            $ip_address = $ftchappv->ip_address;
                                                            $message_all = $ftchappv->dtlmsg;
                                                            if ($remark != '') {
                                                                $remark_stat = $remark;
                                                            } else {
                                                                //status ==0 Raised,status ==2 Approved,status ==3 Recheck,status ==1 Passed,status ==4 Rejected
                                                                if ($ftchappv->status == '0') {
                                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                                }
                                                                if ($ftchappv->status == '2') {
                                                                    $remark_stat = "<b style='color:green;'>Approve</b>";
                                                                }
                                                                if ($ftchappv->status == '3') {
                                                                    $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                                }
                                                                if ($ftchappv->status == '1') {
                                                                    $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                                }
                                                                if ($ftchappv->status == '4') {
                                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                                }
                                                            }
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $a; ?></td>
                                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                                <td><?php echo $emp_name; ?></td>
                                                                <td><?php echo $ip_address; ?></td>
                                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                                <td><?php echo $message_all; ?></td>
                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </div>
                    </table>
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
        } else {
        ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
        <?php
        }
    } else {
        ?>
        <table style="width: 100%;margin:3px">
            <tr>
                <td align="center">
                    <strong style="color:red;">! No Record Found</strong>
                </td>
            </tr>
        </table>
    <?php
    }
}

//-- Total Inprocess Amount pending for approve Extra details
else if ($action == "DetailsViewofThis") {
    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
        //$extraCondition  = " AND x.pay_request_id !='$editpageId' ";
        $extraCondition_chqReqId  = " AND x.id !='$editpageId' ";
        $extraCondition  = '';
    } else {
        $extraCondition          = '';
        $extraCondition_chqReqId = '';
    }

    if (isset($_POST['revmapEditId']) && $_POST['revmapEditId'] != '') { // this is only used for the Reversemapping while edit 
        $editpageId = mysqli_real_escape_string($con, $_POST['revmapEditId']);
        $extraConditionRevmap  = " AND x.id !='$editpageId' ";
    } else {
        $extraConditionRevmap = '';
    }

    $subAction = isset($_POST['subAction']) ? $_POST['subAction'] : null;
    $suplirid = isset($_POST['suplir_id']) ? $_POST['suplir_id'] : null;
    $prjnm = isset($_POST['p_no']) ? $_POST['p_no'] : null;
    $subPrj = isset($_POST['sp_no']) ? $_POST['sp_no'] : null;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
    $supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id='$suplirid'");
    $supplier_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id='$suplirid'");
    $sup_tin_no = $db->shownamefromidAlt("sup_tin_no", "prj_supplier", "id='$suplirid'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-10 m-0">
                    <?php
                    //echo "Supplier Wise In-Process Amount Details";
                    echo "Project Wise In-Process Amount Details";
                    ?>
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
        PR0243-S  == Payment Request Pending (Supplier)
        PA01-S  ==   Payment Assignment Pending (Supplier)
        PBNK-S  == Banking Import Pending (Supplier)
        JEPR03-S  == Jounranal Expense Request Pending (Jounrla Expense)
        ADI03-S  ==  Adjustment  Request Pending (Adjustment)
        DDP-S  == Direct Debit payment Pending (PO with Ledger)
        PR0243-SP  == Payment Request Pending (Sub-project)
        PA01-SP  == Payment Assignment Pending (Sub-Project)
        PBNK-SP  == Banking Import Pending (Sub-project)
        PR0999-CHQReq  == Cheque Requests Pending (project)
          -->
        <div class="panel-body p-0" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subAction == 'PR0243-S') {
                $sql34Supplier = mysqli_query($con, "SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id LEFT JOIN prj_supplier z ON x.party_name = z.id LEFT JOIN prj_organisation o ON o.id = x.organisation_id LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id INNER JOIN prj_project p ON p.id = a.prjctnm WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Supplier' AND x.party_name = '$suplirid' $extraCondition ");

                $sql34Other = mysqli_query($con, "SELECT y.payreq_id, x.request_for, y.oreqnum, y.prjid, y.subprj_id, y.prtclr, x.payreq_dt, x.payreq_amt, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status NOT IN ('1','6') AND  x.request_for LIKE 'Others' AND y.`othrhead` = '1' AND y.prtclr='$suplirid' ");  // mapping done from request

                if (!$sql34Supplier || !$sql34Other) {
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
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $supplier_name, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : (isset($row->oreqnum) ? $row->oreqnum : $row->pr_num);
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = isset($row->subprjWiseReqAmnt) ? $row->subprjWiseReqAmnt : $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-left"><?php echo $supplier_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sql34Supplier, $dateFormat, $grandTotalPayReq, $db, $Supplier_name, $sl); // Pass reference
                        generateRows($sql34Other, $dateFormat, $grandTotalPayReq, $db, $Supplier_name, $sl);  // Pass reference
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
            } else if ($subAction == 'PA01-S') { ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request For</th>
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
                        function calculateAssignedAmounts($table, $col_name, $suplirid, $request_for, $paid_amount_column, $adionlCondition, $con, &$sl, &$grandTotalPayReq, &$dateFormat, &$db)
                        {
                            $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate, y.payee_nm  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$suplirid'  AND y.trnscto = '$request_for' $adionlCondition AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat IN ('0', '1')";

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
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Confirm Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $BankTranscDate = date($dateFormat, strtotime($BankTranscDate));
                        ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sl; ?></td>
                                        <td class="text-center"><?php echo $request_for; ?></td>
                                        <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                        <td class="text-center"><?php echo $payee_nm; ?></td>
                                        <td class="text-center"><?php echo $BankTranscDate; ?></td>
                                        <td class="text-center text-danger"><?php echo $sts_msg; ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($PaidAmnt, '1'); ?></td>
                                    </tr>
                        <?php
                                }
                            }
                        }

                        $SupplierAmounts = calculateAssignedAmounts('fin_payment_entry_supplier', 'suplrnm', $suplirid, 'Supplier', 'paid_amount', '', $con, $sl, $grandTotalPayReq, $dateFormat, $db);
                        $otherAmounts = calculateAssignedAmounts('fin_payment_entry_others', 'particlr', $suplirid, 'Others', 'paid_othr_amt', "AND x.othrhd='1'", $con, $sl, $grandTotalPayReq, $dateFormat, $db);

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
            } else if ($subAction == 'PBNK-S') {
                $sqlBnkimpSupplier = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.splrnm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_supplier x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Supplier%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.splrnm = '$suplirid' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6')) ");
                //"SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.splrnm, m.fullname FROM fin_all_pay_request f LEFT JOIN fin_payment_request_supplier x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id WHERE f.request_for LIKE '%Supplier%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND x.splrnm = '$suplirid' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit' ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id AND u.trnsc_type ='Debit' AND u.pay_approval_stat NOT IN ('3','6')) ";
                //"<hr>";
                //"SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='1' AND b.prtclr = '$suplirid' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ";
                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id) WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='1' AND b.prtclr = '$suplirid' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");

                if (!$sqlBnkimpSupplier && !$sqlBnkimpOthr) {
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
                        function generateRows($queryResult, $dateFormat, &$grandTotalPayReq, &$db, $Supplier_name)
                        { // Pass by reference
                            $sl = 0;
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $request_for = $row->request_for;
                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $request_for; ?></td>
                                    <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                    <td class="text-center"><?php echo $Supplier_name; ?></td>
                                    <td class="text-center"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left"><?php echo $payreq_by; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($sqlBnkimpSupplier, $dateFormat, $grandTotalPayReq, $db, $Supplier_name); // Pass reference
                        generateRows($sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $Supplier_name);  // Pass reference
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
            } else if ($subAction == 'DDP-S') { ?>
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
                        $resultjurnl = mysqli_query($con, "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id IS NOT NULL AND x.status NOT IN ('1','6') AND paymentType_code IN('2','5') AND paymentLedgerTo_no ='" . $suplirid . "'  ORDER BY x.id DESC ");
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
            <?php } else if ($subAction == 'JEPR03-S') {
                $sql34Adj = mysqli_query($con, "SELECT b.ref_no,b.dt,b.organisation,b.total_amount, m.fullname,  a.amount AS sum_for_pendin FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id INNER JOIN mstr_emp m ON (m.id = b.entered_by) WHERE a.expense_reasons = '1' AND a.expense_reasons_subgroup = '$suplirid' AND b.finl_aprvl IN ('0', '3','9')");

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
            } else if ($subAction == 'ADI03-S') {
                $sql34Adj = mysqli_query($con, "SELECT b.adj_no,b.entry_date,b.enterby, a.dbt AS sum_for_pendin FROM adjustment_entry_details a INNER JOIN adjustment_entry b ON b.id = a.adj_id WHERE a.inv_typ = '1' AND a.dc_typ = '1' AND a.nm = '$suplirid' AND b.status NOT IN ('1', '6') ");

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
            } else if ($subAction == 'PR0243-SP') {
                // Array to hold all results
                $combinedResults = [];

                // Define an array of queries and their respective source names
                $queries = [
                    "Vendor" => "SELECT x.payreq_id AS pmtRqId,z.request_for,z.pr_num AS ReqNumber, x.prjnm,y.subprjid, z.payreq_dt AS EntryDate, z.payreq_amt AS ReqAmount, z.payreq_status,z.payreq_by_id, m.fullname,vj.vendor_name AS pymmentTo FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id LEFT JOIN mstr_emp m ON (m.id = z.payreq_by_id) LEFT JOIN prj_vendor vj ON (vj.id = x.vendornm) WHERE  x.prjnm = '$prjnm' AND z.payreq_status NOT IN ('1','6')  ", //y.subprjid='$subPrj' AND

                    "Other" => "SELECT y.payreq_id AS pmtRqId, x.request_for,x.pr_num AS ReqNumber, y.prjid, y.subprj_id, y.prtclr,y.othrhead, x.payreq_dt AS EntryDate, x.payreq_amt AS ReqAmount, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id LEFT JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.request_for LIKE 'Others'  AND y.prjid='$prjnm' AND x.payreq_status NOT IN ('1','6') ", //AND y.subprj_id = '$subPrj'

                    "Transporter" => "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS ReqNumber, b.prjid, b.subprj_id,a.payreq_dt AS EntryDate,a.payreq_amt AS ReqAmount,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pymmentTo FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' ", //AND b.subprj_id = '$subPrj'

                    "Supplier" => "SELECT b.payreq_id AS pmtRqId, c.request_for,c.pr_num AS ReqNumber,b.prjctnm, b.sprjctnm,c.payreq_dt AS EntryDate, c.payreq_amt AS ReqAmount, c.payreq_amt AS totReqAmnt, c.payreq_status,c.payreq_by_id, m.fullname,sj.supplier_name AS pymmentTo FROM  fin_all_pay_request c INNER JOIN fin_payment_request_supplier b ON b.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) LEFT JOIN prj_supplier sj ON (sj.id = b.splrnm) WHERE c.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' $extraCondition", //AND b.sprjctnm = '$subPrj'

                    "Rent" => "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS ReqNumber,b.p_id, b.sp_id,c.payreq_dt AS EntryDate,b.rate AS ReqAmount,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status NOT IN ('1','6') AND b.p_id='$prjnm' ", //AND b.sp_id= '$subPrj'

                    "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber, a.req_for AS pymmentTo, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS ReqAmount,a.req_by AS payreq_by_id,a.created_on AS EntryDate, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show NOT IN ('1','6') AND a.project_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'

                    "Cheque" => "SELECT 'Cheque Assign Entry' AS request_for, x.id as pmtRqId, y.no_ofchq AS ReqNumber,  'Cheque' AS pymmentTo, x.amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate,  m.fullname,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pymmentTo  FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus NOT IN ('1','6')  AND x.prj_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'

                    "LCAssignment" => "SELECT 'LC Discounting' AS request_for, x.id as pmtRqId,   x.lcd_uniqueId  AS ReqNumber, y.supplier_name AS pymmentTo, x.totl_amt_discunt as ReqAmount, x.created_by AS payreq_by_id, x.created_dt  AS EntryDate, m.fullname   FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'

                    "Bill_Discounting" => "SELECT 'Bill Discounting' AS request_for, x.id as pmtRqId,   x.discount_req_no  AS ReqNumber, y.companynm AS pymmentTo, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate, m.fullname   FROM `fin_rxil_discounting` x INNER JOIN prj_creditor y ON (x.finacer_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'

                ];

                // Execute each query and combine results
                foreach ($queries as $sourceName => $query) {
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($con));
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
                            $payreq_amt = $row->ReqAmount;

                            $grandTotalPayReq += $payreq_amt; // Update grand total
                            $payreq_by = $row->fullname;
                            $request_type = $row->request_for; // The column name might differ, ensure correct mapping
                            if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier', 'LC Discounting','Bill Discounting'])) {
                                $pymmentTo = $row->pymmentTo;
                            } else if ($request_type == "Others") {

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
                                $pymmentTo = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pymmentTo");
                            } else if ($request_type == "Rent") {
                                $client = $row->client;
                                $pymmentTo = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                            } else if ($request_type == "Cheque") {
                                $propstyp = $row->propstyp;
                                $prpsnm = $row->prpsnm;

                                if ($propstyp == '1' && $prpsnm == '1') {
                                    $pymmentTo = $row->pymmentTo;
                                } else {
                                    $pymmentTo = $row->prpsother;
                                }
                            }
                        ?>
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
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan='6' class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                        </tooft>
                </table>
            <?php
            } else if ($subAction == 'PA01-SP') {  ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign to (Payee Name) </th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status Details</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            $sql = "SELECT x.id AS EntId, x.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate , y.payee_nm,y.confirmation_status,y.confirmation_stage,y.frst_apprv FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat IN ('0', '1') ";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $pay_approval_stat = $res->pay_approval_stat;

                                    $stat = $res->confirmation_status;
                                    $emplid = $res->frst_apprv;
                                    $url = "finance/bankassign/confirmation_approval.php";
                                    $menuid = getMenuById($con, $url);
                                    $deptid = getdeptid($con, $emplid);
                                    $stage_no = $res->confirmation_stage;
                                    $prjid = '';
                                    $sprjid = '';
                                    $request_amount = '';
                                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                                    $dtlsrefidcol = "parent_id"; // history table foreign key
                                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                                    $dtlsstatuscol = "status"; // history table approval status
                                    $tblid = "id"; // primary key of main table
                                    $refid = $res->payentid;
                                    $stageColumnHistory = "aprvstg";
                                    $org_id = '';
                                    if ($stat == '0') {
                                        $status = 'Request Raised';
                                    } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, 'stage_remark', 'status');
                                        $status = $status;
                                    } elseif ($stat == '1') {
                                        $status = 'Approved';
                                    }

                                    if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                    } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, $stat, 'stat_msg_by');
                                    }
                                    $payee_nm = $res->payee_nm;
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Final Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'payee_nm' => $payee_nm,
                                        'PayRequestNum' => $res->PayRequestNum ? $res->PayRequestNum : 'Not Available',
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'sts_msg' => $sts_msg,
                                        'sts_Dtls' => $sts_Dtls,
                                        'status' => $status,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'"],
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];

                                echo '<tr>
                                  <td class="text-center" style="vertical-align:middle">' . $sl . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $category['request_for'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                  <td class="text-left" style="vertical-align:middle">' . $assignment['payee_nm'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_msg'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_Dtls'] . '</td>
                                  <td class="text-right" style="vertical-align:middle">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-SP') { // done only pending Excel

                $sqlBnkimpSplr_pr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.sreqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.reqamt AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_pr a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.reqamt != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm' AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.sreqnum = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpSplr_tr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.streqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.trans_req AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_transport a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.trans_req != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm'  AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.streqnum = x.preqnum  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num AS pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname, v.vendor_name as pmtFor FROM fin_all_pay_request f INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id LEFT JOIN prj_vendor v ON (v.id = x.vendornm) WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND f.project_id = '$prjnm'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND f.sub_prj = '$subPrj'

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a INNER JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND b.prjid = '$prjnm'  AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)    WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");  // AND b.subprj_id = '$subPrj'

                $sqlBnkimpTrans =  mysqli_query($con, "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS pr_num, b.prjid, b.subprj_id,a.payreq_dt AS payreq_dt,a.payreq_amt AS payreq_amt,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pmtFor FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status='1' AND b.prjid = '$prjnm' AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_transporter y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); // AND b.subprj_id = '$subPrj'

                $sqlBnkimpRent = mysqli_query($con, "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS pr_num,b.p_id, b.sp_id,c.payreq_dt AS payreq_dt,b.rate AS payreq_amt,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status='1' AND b.p_id='$prjnm' AND c.payreq_dt > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE c.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rent y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE c.pay_request_id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND b.sp_id= '$subPrj'

                $sqlBnkimpExpense  = mysqli_query($con, "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num, a.req_for AS pmtFor, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS payreq_amt,a.req_by AS payreq_by_id,a.created_on AS payreq_dt, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show ='1' AND a.project_id='$prjnm' AND a.created_on > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.req_no = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_expense y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE a.id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'


                $sqlBnkimpLC_Discounting  = mysqli_query($con, "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId, x.lcd_uniqueId AS pr_num, y.supplier_name AS pmtFor, x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt AS payreq_dt ,x.prj_id,x.subprj_id,x.totl_amt_discunt AS payreq_amt ,x.aproval_status, m.fullname FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status ='1' AND x.prj_id='$prjnm' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.lcd_uniqueId = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_lc y INNER JOIN fin_payment_entry v ON (v.id = y.payent_id)   WHERE x.id = y.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpCheque  = mysqli_query($con, "SELECT 'Cheque' AS request_for, x.id AS pmtRqId, z.chquniqnm AS pr_num,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pmtFor, x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount AS payreq_amt, x.created_on AS payreq_dt , y.no_ofchq, z.chquniqnm, x.approvestatus, m.fullname FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE z.chquniqnm = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_chq t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.chqno  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpBillDiscount  = mysqli_query($con, "SELECT 'Bill Discount' AS request_for, x.id AS pmtRqId, x.discount_req_no AS pr_num, x.finacer_id AS pmtFor, x.request_amount AS payreq_amt, x.created_on AS payreq_dt, m.fullname,  FROM `fin_rxil_discounting` x  INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.discount_req_no = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnscto='Bill_Discounting' AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rxil t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnscto='Bill_Discounting' AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'



                if (!$sqlBnkimpSplr_pr && !$sqlBnkimpSplr_tr && !$sqlBnkimpVendor && !$sqlBnkimpOthr && !$sqlBnkimpTrans && !$sqlBnkimpRent && !$sqlBnkimpExpense && !$sqlBnkimpLC_Discounting && !$sqlBnkimpCheque) {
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
                                if ($request_for == 'Supplier' || $request_for == 'Vendor' || $request_for == 'Transporter' || $request_for == 'LC_Discounting' || $request_for ==  'Bill_Discounting') {
                                    $pmtFor = $row->pmtFor;
                                } else if ($request_for == "Expense") {
                                    $pmtFor = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pmtFor");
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
                                } else if ($request_for == 'Cheque') {
                                    $propstyp = $row->propstyp;
                                    $prpsnm = $row->prpsnm;

                                    if ($propstyp == '1' && $prpsnm == '1') {
                                        $pmtFor = $row->pmtFor;
                                    } else {
                                        $pmtFor = $row->prpsother;
                                    }
                                }

                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $sl; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $request_for; ?></td>
                                    <td class="text-center p-0 pt-1" style="vertical-align: middle;">
                                        <?php
                                        if ($request_for == 'Supplier') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($row->Mainpr_num); ?></label>
                                            <hr class="border border-danger border-2 opacity-50 p-0 b-0 mt-1">
                                        <?php }  ?>
                                        <?php echo breakLineWithSpace($payreqnum); ?>
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $pmtFor; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left" style="vertical-align: middle;"><?php echo $payreq_by; ?></td>
                                    <td class="text-right" style="vertical-align: middle;"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($con, $sqlBnkimpSplr_pr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpSplr_tr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpTrans, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpRent, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpExpense, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpLC_Discounting, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpCheque, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpBillDiscount, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference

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
            } else if ($subAction == 'PR0999-CHQReq') { 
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
                        $resultReqChq = mysqli_query($con, "SELECT x.*,x.organisation AS orgId, CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, p.`pname`,sp.`spname` FROM `chq_rqentry` x
                            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
                            LEFT JOIN `mstr_emp` m ON x.created_by = m.id 
                            LEFT JOIN `prj_organisation` o ON x.organisation = o.id
                            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
                            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id` 
                            WHERE x.`status` = '1' AND x.`aprvl_status` NOT IN ('1','6') AND x.`prjct` = '$prjnm' $extraCondition_chqReqId ORDER BY x.id DESC ");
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
                                
                                $amount        = $fetch->amount;
                                $createdNam    = $fetch->createdNam;
                                $crdt          = $fetch->created_on;
                                $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                                
                                if($propstyp=='1') {
                                    $purpose =  "SUPPLY";
                                }else{
                                    if($prpsnm==0) {
                                        $purpose = "OTHERS(SPECIFY DETAILS)";
                                    }else if($prpsnm==2){  
                                        $purpose = "Insurance";
                                    }else if($prpsnm==3){  
                                        $purpose = "Finance";                       
                                    }else if($prpsnm==4){  
                                        $purpose = "New account Opening";                       
                                    }else if($prpsnm==5){  
                                        $purpose = "For Unsecured Loan";                     
                                    }else if($prpsnm==6){  
                                        $purpose = "DD";                       
                                    }else if($prpsnm==7){  
                                        $purpose = "FD";                       
                                    }else if($prpsnm==8){  
                                        $purpose = "Vendor";                       
                                    }else if($prpsnm==9){  
                                        $purpose = "Transporter";                       
                                    }else if($prpsnm==10){ 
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
                                } 
                                elseif ($propstyp == '0') {
                                    $prjnm = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE id = '$fetch->prjct'");
                                    $prjdetl = mysqli_fetch_object($prjnm);
                                    $prjNameLI .= "<li>{$prjdetl->pname}</li>";
                                } 
                                elseif ($propstyp != '1' && empty($main_id)) {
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
                                } 
                                elseif ($propstyp == '0') {
                                    $sprjnm = mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE id = '$fetch->subprjct'");
                                    $rowsub = mysqli_fetch_object($sprjnm);
                                    $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                                } 
                                elseif ($propstyp != '1' && empty($main_id)) {
                                    $sub_prjNameLI .= "<li>NA</li>";
                                }
                                $sub_prjNameLI .= "</ul>";

                                 ?>
                                <tr>
                                    <td class="text-center"><?php echo $n; ?></td>
                                    <td class="text-center"><?php echo $chquniqnm; ?></td>
                                    <td class="text-center"><?php echo $organisation; ?></td>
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
            }else if ($subAction == 'PR0998-CHQSign') { 
                
                $sqlReqChq1 = mysqli_query($con, "
    SELECT r.id, r.amount, c.id AS isuChqId, c.reqno,
           SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6,
           SUM(CASE WHEN c.approvestatus = '6'  THEN 1 ELSE 0 END) AS cnt6,
           COALESCE(SUM(CASE WHEN c.approvestatus != '6' THEN c.amount ELSE 0 END), 0) AS issuedAmount
    FROM chq_rqentry r
    LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
    WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1'
    GROUP BY r.id
");
                $requestPending = 0;
$rows = [];

while ($fetch = mysqli_fetch_object($sqlReqChq1)) {

    // ✅ Case 1: NULL/koi record nahi → full amount add
    if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
        $requestPending += $fetch->amount;
        $rows[] = ['case' => 'CASE1', 'id' => $fetch->id, 'amount' => $fetch->amount, 'issued' => 0, 'remaining' => $fetch->amount];
        continue;
    }

    // Case 2: sirf !=6 wala
    if ($fetch->cntNot6 > 0 && $fetch->cnt6 == 0) {
        $remaining = $fetch->amount - $fetch->issuedAmount;
        if ($remaining <= 0) continue; // ❌ Skip → table mein nahi
        $requestPending += $remaining;
        $rows[] = ['case' => 'CASE2', 'id' => $fetch->id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $remaining];
        continue;
    }

    // Case 3: 6 bhi + !=6 bhi
    if ($fetch->cntNot6 > 0 && $fetch->cnt6 > 0) {
        $remaining = $fetch->amount - $fetch->issuedAmount;
        if ($remaining <= 0) continue; // ❌ Skip → table mein nahi
        $requestPending += $remaining;
        $rows[] = ['case' => 'CASE3', 'id' => $fetch->id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $remaining];
        continue;
    }

    // Case 4: sirf status=6
    $requestPending += $fetch->amount;
    $rows[] = ['case' => 'CASE4', 'id' => $fetch->id, 'amount' => $fetch->amount, 'issued' => $fetch->issuedAmount, 'remaining' => $fetch->amount];
}

$variables['totchequeReqAprved_but_NotSignChq'] = $requestPending;
?>

<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; width:100%;">
    <thead style="background:#f0f0f0;">
        <tr>
            <th>Case</th>
            <th>Request ID</th>
            <th>Amount</th>
            <th>Issued Amount</th>
            <th>Remaining</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= $row['case'] ?></td>
            <td><?= $row['id'] ?></td>
            <td><?= number_format($row['amount'], 2) ?></td>
            <td><?= number_format($row['issued'], 2) ?></td>
            <td><?= number_format($row['remaining'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot style="background:#f0f0f0; font-weight:bold;">
        <tr>
            <td colspan="4" style="text-align:right;">Final Pending Total:</td>
            <td><?= number_format($requestPending, 2) ?></td>
        </tr>
    </tfoot>
</table>
             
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
                        /*$sqlReqChq1 = mysqli_query($con, "
                            SELECT r.id,r.amount, c.id AS isuChqId,c.reqno, SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6, SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6 
                            FROM chq_rqentry r LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm' WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1' GROUP BY r.id
                        ");*/
                        
                        //////////////////////////////////////////
                       /* $sqlReqChq1 = mysqli_query($con, "
    SELECT r.id, r.amount, c.id AS isuChqId, c.reqno,
           SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6,
           SUM(CASE WHEN c.approvestatus = '6'  THEN 1 ELSE 0 END) AS cnt6,
           COALESCE(SUM(CASE WHEN c.approvestatus != '6' THEN c.amount ELSE 0 END), 0) AS issuedAmount
    FROM chq_rqentry r
    LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
    WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1'
    GROUP BY r.id
");

$requestPending = 0;
while ($fetch = mysqli_fetch_object($sqlReqChq1)) {
    // ✅ Case 1: NULL/koi record nahi → full amount add
    if ($fetch->cntNot6 == 0 && $fetch->cnt6 == 0) {
        $requestPending += $fetch->amount;
        echo "CASE1 | ID: ".$fetch->id." | Amount: ".$fetch->amount." | Total: ".$requestPending."<br>";
        continue;
    }

    // Case 2: sirf !=6 wala
    if ($fetch->cntNot6 > 0 && $fetch->cnt6 == 0) {
        $remaining = $fetch->amount - $fetch->issuedAmount;
        if ($remaining <= 0) {
            echo "SKIP | ID: ".$fetch->id." | Pura issue ho gaya<br>";
            continue;
        }
        $requestPending += $remaining;
        echo "CASE2 | ID: ".$fetch->id." | Remaining: ".$remaining." | Total: ".$requestPending."<br>";
        continue;
    }

    // Case 3: 6 bhi + !=6 bhi
    if ($fetch->cntNot6 > 0 && $fetch->cnt6 > 0) {
        $remaining = $fetch->amount - $fetch->issuedAmount;
        if ($remaining <= 0) {
            echo "SKIP | ID: ".$fetch->id." | Pura issue ho gaya<br>";
            continue;
        }
        $requestPending += $remaining;
        echo "CASE3 | ID: ".$fetch->id." | Remaining: ".$remaining." | Total: ".$requestPending."<br>";
        continue;
    }

    // Case 4: sirf status=6
    $requestPending += $fetch->amount;
    echo "CASE4 | ID: ".$fetch->id." | Amount: ".$fetch->amount." | Total: ".$requestPending."<br>";
}*/
                        //////////////////////////////////////////

                        //==========================================
                        /*$sqlReqChq1 = mysqli_query($con, "
                                        SELECT r.id,r.amount, c.id AS isuChqId,c.reqno,
                                               SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6,
                                               SUM(CASE WHEN c.approvestatus = '6'  THEN 1 ELSE 0 END) AS cnt6,
                                               COALESCE(SUM(CASE WHEN c.approvestatus != '6' THEN c.amount ELSE 0 END), 0) AS issuedAmount
                                        FROM chq_rqentry r
                                        LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
                                        WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1'
                                        GROUP BY r.id
                                    ");
                                    
                                    $requestPending = 0;
                                    while ($row = mysqli_fetch_object($sqlReqChq1)) {
                                    
                                        // ❌ SKIP: approvestatus=6 bhi hai + !=6 bhi hai
                                        if ($row->cnt6 > 0 && $row->cntNot6 > 0) continue;
                                    
                                        // ❌ SKIP: sirf !=6 wala hai
                                        if ($row->cntNot6 > 0 && $row->cnt6 == 0) continue;
                                    
                                        // ✅ Yahan tak aaye matlab:
                                        // Case 1: chqissueentry mein record hi nahi (cnt6=0, cntNot6=0)
                                        // Case 2: Sirf approvestatus=6 wala hai
                                    
                                        //$remaining = $row->amount - $row->issuedAmount;
                                    
                                        // ❌ SKIP: issued amount barabar ya zyada ho gaya
                                        //if ($remaining <= 0) continue;
                                    
                                        // ✅ ADD: remaining pending amount
                                        //$requestPending += $remaining;
                                        
                                        
                                        $requestPending += $row->amount;
                                        echo "Request ID: ".$row->id." | ";
                                        echo "Amount: ".$row->amount." | ";
                                        echo "Issue ID: ".$row->isuChqId."<br>";
                                    }*/
                                    
                                    
                        //----------------------------------------
                        
                        /*$sqlReqChq1 = mysqli_query($con, "SELECT r.*, o.organisation, CASE WHEN r.`propstyp` != '1' THEN r.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, p.`pname`,sp.`spname`, c.id AS isuChqId,c.reqno, 
                        SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6, SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6 FROM chq_rqentry r 
                        LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$prjnm'
                        LEFT JOIN `prj_supplier` s ON r.`prtynm` = s.`id` AND s.`status` = '1'
                        LEFT JOIN `mstr_emp` m ON r.created_by = m.id 
                        LEFT JOIN `prj_organisation` o ON r.organisation = o.id
                        LEFT JOIN `prj_project` p ON r.`prjct` = p.`id`
                        LEFT JOIN `prj_subproject` sp ON r.`subprjct` = sp.`id`
                        WHERE r.prjct = '$prjnm' AND r.aprvl_status = '1' GROUP BY r.id");
                        
                        $n = 0;
                        $totlmnt = 0;
                        if (mysqli_num_rows($sqlReqChq1) > 0) {
                            while ($fetch = mysqli_fetch_object($sqlReqChq1)) {
                                // Skip-> both if exist (not6 > 0 AND cnt6 > 0)
                                if ($fetch->cntNot6 > 0 && $fetch->cnt6 > 0) continue;
                                // Skip-> if exist not6 
                                if ($fetch->cntNot6 > 0 && $fetch->cnt6 == 0) continue;
                                // ADD-> chqissueentry (cntNot6=0, cnt6=0) or cnt6 exit
                                
                                
                                //-----For Testing
                                // $requestPending += $row->amount;
                                // echo "Request ID: ".$row->id." | ";
                                // echo "Amount: ".$row->amount." | ";
                                // echo "Issue ID: ".$row->isuChqId."<br>";
                                
                                //---Start
                                $n++;
                                $main_id       = $fetch->id;
                                $chquniqnm     = $fetch->chquniqnm;
                                $organisation  = $fetch->organisation;
                                $propstyp      = $fetch->propstyp;
                                $prpsnm        = $fetch->prpsnm;
                                $party_name    = $fetch->party_name;
                                
                                $amount        = $fetch->amount;
                                $createdNam    = $fetch->createdNam;
                                $crdt          = $fetch->created_on;
                                $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                                
                                if($propstyp=='1') {
                                    $purpose =  "SUPPLY";
                                }else{
                                    if($prpsnm==0) {
                                        $purpose = "OTHERS(SPECIFY DETAILS)";
                                    }else if($prpsnm==2){  
                                        $purpose = "Insurance";
                                    }else if($prpsnm==3){  
                                        $purpose = "Finance";                       
                                    }else if($prpsnm==4){  
                                        $purpose = "New account Opening";                       
                                    }else if($prpsnm==5){  
                                        $purpose = "For Unsecured Loan";                     
                                    }else if($prpsnm==6){  
                                        $purpose = "DD";                       
                                    }else if($prpsnm==7){  
                                        $purpose = "FD";                       
                                    }else if($prpsnm==8){  
                                        $purpose = "Vendor";                       
                                    }else if($prpsnm==9){  
                                        $purpose = "Transporter";                       
                                    }else if($prpsnm==10){ 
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
                                } 
                                elseif ($propstyp == '0') {
                                    $prjnm = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE id = '$fetch->prjct'");
                                    $prjdetl = mysqli_fetch_object($prjnm);
                                    $prjNameLI .= "<li>{$prjdetl->pname}</li>";
                                } 
                                elseif ($propstyp != '1' && empty($main_id)) {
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
                                } 
                                elseif ($propstyp == '0') {
                                    $sprjnm = mysqli_query($con, "SELECT `spname` FROM `prj_subproject` WHERE id = '$fetch->subprjct'");
                                    $rowsub = mysqli_fetch_object($sprjnm);
                                    $sub_prjNameLI .= "<li>{$rowsub->spname}</li>";
                                } 
                                elseif ($propstyp != '1' && empty($main_id)) {
                                    $sub_prjNameLI .= "<li>NA</li>";
                                }
                                $sub_prjNameLI .= "</ul>";
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $main_id; ?></td>
                                    <td class="text-center"><?php echo $chquniqnm; ?></td>
                                    <td class="text-center"><?php echo $organisation; ?></td>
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
                        }else {
                            echo '<tr><td colspan="10" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                        }*/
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
            }
            ?>

        </div>
    </div>
    <?php
}

//-- Total Inprocess Amount pending for approve Extra details
else if ($action == "inprcesAmntAlldetails"  && $usrtype == "inprocessAmntPending") {

    $suplirid = $_POST['suplir_id'];
    $allreq_suplr_id = $_POST['allreq_suplr_id'];
    if ($suplirid != 0) {
        $amnt = $_POST['amnt'];

        $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

        $fetch = mysqli_fetch_object($sql_fetch);
        if ($sql_fetch->num_rows > 0) {
    ?>
            <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

            <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                <style type="text/css">
                    .addrs {
                        width: 33%;
                        word-wrap: break-word;
                        vertical-align: top;
                    }
                </style>
                <div class="panel-body" style="padding:5px;">
                    <div class="table-responsive">
                        <table width="100%" class="table table-bordered" style="margin-bottom:2px;">

                            <thead>
                                <tr class="success">
                                    <th>
                                        <strong>Supplier Name: </strong>
                                        <?php
                                        echo " " . $fetch->supplier_name . "</br>";
                                        echo " Address. :- " . $fetch->supplier_address . "</br>";
                                        echo " GST No. :- " . $fetch->sup_tin_no . "</br>";

                                        ?>
                                    </th>
                                    <td class="addrs">
                                        <strong>Total Inprocess Amount pending for approve :</strong>
                                        <?php
                                        echo "<b><i style='color:red'>" . $amnt . "</i></b>"; ?>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <!--for others pending start--->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Others Payment Request Pending Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Sub Project Name </th>
                                                            <th>Head </th>
                                                            <th>PFR Responsible Person</th>
                                                            <th>PFR Completetion Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultothr = mysqli_query($con, "SELECT x.oreqnum,x.reqst_amt, x.othrhead,x.pfr_comp_time,mstr.fullname,o.organisation,p.pname,s.spname,m.pr_num FROM `fin_payment_request_others` x 
                                                                LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                                LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.res_person 
                                                                INNER JOIN prj_organisation o ON o.id = m.organisation_id 
                                                                INNER JOIN prj_project p ON p.id = x.prjid 
                                                                INNER JOIN prj_subproject s ON s.id = x.subprj_id 
                                                                WHERE x.`othrhead` = 1 AND x.`prtclr` = '$suplirid' AND m.payreq_status != '6' AND m.payreq_status != '1' AND z.`payreqdt` > '2024-01-01' ORDER BY x.`id` DESC");
                                                        $a = 0;
                                                        $totlmnt = 0;
                                                        if (mysqli_num_rows($resultothr) > 0) {
                                                            while ($ftch_othr = $resultothr->fetch_object()) {
                                                                $a++;
                                                                $reqNo =  $ftch_othr->pr_num;
                                                                $reqst_amt =  $ftch_othr->reqst_amt;
                                                                $othrhead =  ($ftch_othr->othrhead == 1) ? 'MATERIAL SUPPLIER' : '';
                                                                $org_name =  $ftch_othr->organisation;
                                                                $emp_name =  $ftch_othr->fullname;
                                                                $prj_nm =  $ftch_othr->pname;
                                                                $subprj_nm = $ftch_othr->spname;
                                                                $pfr_comp_time = date('d-m-Y', strtotime($ftch_othr->pfr_comp_time));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $subprj_nm; ?></td>
                                                                    <td><?php echo $othrhead; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $pfr_comp_time; ?></td>
                                                                    <td><?php echo $reqst_amt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $totlmnt += $reqst_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="8">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');; ?></i></b> </td>

                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!--for others pending end--->
                                <!---for Supplier pending start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Supplier Payment Request Pending Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Request For </th>
                                                            <th>Request Person</th>
                                                            <th>Payment Request Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultsplr = mysqli_query($con, "SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x 
                                                                LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
                                                                LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id 
                                                                LEFT JOIN prj_supplier z ON x.party_name = z.id 
                                                                LEFT JOIN prj_organisation o ON o.id = x.organisation_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id 
                                                                INNER JOIN prj_project p ON p.id = a.prjctnm 
                                                                WHERE x.request_for = 'Supplier' AND x.payreq_status != '6' AND x.payreq_status != '1' AND x.party_name = '$suplirid' AND x.pay_request_id != '$allreq_suplr_id' AND y.payreqdt >'2024-01-01' ORDER BY x.`id` DESC");
                                                        $b = 0;
                                                        $totlmnt = 0;
                                                        if (mysqli_num_rows($resultsplr) > 0) {
                                                            while ($ftch_splr = $resultsplr->fetch_object()) {
                                                                $b++;
                                                                $reqNo =  $ftch_splr->pr_num;
                                                                $payreq_amt =  $ftch_splr->payreq_amt;
                                                                $request_for =  $ftch_splr->request_for;
                                                                $org_name =  $ftch_splr->organisation;
                                                                $emp_name =  $ftch_splr->fullname;
                                                                $prj_nm =  $ftch_splr->pname;
                                                                $payreq_dt = date('d-m-Y', strtotime($ftch_splr->payreq_dt));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $b; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $request_for; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $payreq_dt; ?></td>
                                                                    <td><?php echo $payreq_amt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $totlmnt += $payreq_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="7">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');; ?></i></b> </td>

                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Supplier pending end---->
                                <!---for Adjustment Entry pending start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Adjustment Entry Pending Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Adjustment No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Invoice Type </th>
                                                            <th> Type </th>
                                                            <th>Request Person</th>
                                                            <th>Entry Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultadj = mysqli_query($con, "SELECT a.id,a.dbt,a.inv_typ,a.dc_typ,b.adj_no,b.entry_date,o.organisation, mstr.fullname,p.pname FROM `adjustment_entry_details`a 
                                                            LEFT JOIN adjustment_entry b on (b.id=a.adj_id) 
                                                            LEFT JOIN prj_organisation o ON o.id = b.org_id
                                                            LEFT JOIN prj_project p ON p.id = a.prj
                                                            LEFT JOIN mstr_emp mstr ON mstr.id = a.created_by 
                                                            WHERE a.inv_typ ='1' AND b.status NOT IN ('1','6') AND a.dc_typ='1' AND a.nm='$suplirid' AND b.entry_date > '2024-01-01' ORDER BY a.`id` DESC");
                                                        $c = 0;
                                                        $totlmnt = 0;
                                                        if (mysqli_num_rows($resultadj) > 0) {
                                                            while ($ftch_adj = $resultadj->fetch_object()) {
                                                                $c++;
                                                                $adj_no =  $ftch_adj->adj_no;
                                                                $dbt =  $ftch_adj->dbt;
                                                                $inv_typ =  ($ftch_adj->inv_typ == 1) ? 'Material Supplier' : '';
                                                                $dc_typ =  ($ftch_adj->dc_typ == 1) ? 'Debit' : '';
                                                                $org_name =  $ftch_adj->organisation;
                                                                $emp_name =  $ftch_adj->fullname;
                                                                $prj_nm =  $ftch_adj->pname;
                                                                $entry_date = date('d-m-Y', strtotime($ftch_adj->entry_date));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $c; ?></td>
                                                                    <td><?php echo $adj_no; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $inv_typ; ?></td>
                                                                    <td><?php echo $dc_typ; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $entry_date; ?></td>
                                                                    <td><?php echo $dbt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $totlmnt += $dbt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="8">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');; ?></i></b> </td>
                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Adjustment Entry pending end---->
                                <!---for Journal expence entry pending start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Journal expence Pending Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Referance No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Sub Project Name </th>
                                                            <th> Type </th>
                                                            <th>Request Person</th>
                                                            <th>Expiry Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultjurnl = mysqli_query($con, "SELECT a.id,a.amount,a.expense_reasons,a.exp_dt,b.ref_no,b.organisation,mstr.fullname,o.organisation,p.pname,s.spname FROM `exp_journal_expenditure`a 
                                                                LEFT JOIN `exp_journal_entry`b ON (b.id =a.journal_id) 
                                                                INNER JOIN mstr_emp mstr ON mstr.id = b.entered_by 
                                                                INNER JOIN prj_organisation o ON o.id = b.organisation 
                                                                INNER JOIN prj_project p ON p.id = b.project 
                                                                INNER JOIN prj_subproject s ON s.id = b.subproject 
                                                                WHERE a.expense_reasons='1' AND a.expense_reasons_subgroup = '$suplirid' AND b.finl_aprvl NOT IN('1','2') AND a.exp_dt > '2024-01-01' ORDER BY a.`id` DESC");
                                                        $d = 0;
                                                        $totlmnt = 0;
                                                        if (mysqli_num_rows($resultjurnl) > 0) {
                                                            while ($ftch_jurnl = $resultjurnl->fetch_object()) {
                                                                $d++;
                                                                $ref_no =  $ftch_jurnl->ref_no;
                                                                $amount =  $ftch_jurnl->amount;
                                                                $expense_reasons =  ($ftch_jurnl->expense_reasons == 1) ? 'Material Supplier' : '';
                                                                $org_name =  $ftch_jurnl->organisation;
                                                                $emp_name =  $ftch_jurnl->fullname;
                                                                $prj_nm =  $ftch_jurnl->pname;
                                                                $subprj_nm =  $ftch_jurnl->spname;
                                                                $exp_dt = date('d-m-Y', strtotime($ftch_jurnl->exp_dt));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $d; ?></td>
                                                                    <td><?php echo $ref_no; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $subprj_nm; ?></td>
                                                                    <td><?php echo $expense_reasons; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $exp_dt; ?></td>
                                                                    <td><?php echo $amount; ?></td>
                                                                </tr>
                                                            <?php
                                                                $totlmnt += $amount;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="8">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($totlmnt, 2, '.', '');; ?></i></b> </td>
                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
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
        } else {
        ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
        <?php
        }
    } else {
        ?>
        <table style="width: 100%;margin:3px">
            <tr>
                <td align="center">
                    <strong style="color:red;">! No Record Found</strong>
                </td>
            </tr>
        </table>
        <?php
    }
}

//-- Total Inprocess Amount pending for Banking Import
else if ($action == "inprcesAmntAllBnkImptdetails"  && $usrtype == "inprocessAmntBnkImpt") {
    $suplirid = $_POST['suplir_id'];
    if ($suplirid != 0) {
        $amnt = $_POST['amnt'];

        $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

        $fetch = mysqli_fetch_object($sql_fetch);
        if ($sql_fetch->num_rows > 0) {
        ?>
            <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

            <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                <style type="text/css">
                    .addrs {
                        width: 33%;
                        word-wrap: break-word;
                        vertical-align: top;
                    }
                </style>
                <div class="panel-body" style="padding:5px;">
                    <div class="table-responsive">
                        <table width="100%" class="table table-bordered" style="margin-bottom:2px;">

                            <thead>
                                <tr class="success">
                                    <th>
                                        <strong>Supplier Name: </strong>
                                        <?php
                                        echo " " . $fetch->supplier_name . "</br>";
                                        echo " Address. :- " . $fetch->supplier_address . "</br>";
                                        echo " GST No. :- " . $fetch->sup_tin_no . "</br>";

                                        ?>
                                    </th>
                                    <td class="addrs">
                                        <strong>Total Inprocess Amount pending for Banking Import :</strong>
                                        <?php
                                        echo "<b><i style='color:#0772cd'>" . $amnt . "</i></b>"; ?>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <!---for Other Payment Request start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Others Payment Request Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>sOrganisation </th>
                                                            <th>Project Name </th>
                                                            <th>Sub Project Name </th>
                                                            <th>Head </th>
                                                            <th>PFR Responsible Person</th>
                                                            <th>PFR Completetion Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultothr = mysqli_query($con, "SELECT x.oreqnum,x.reqst_amt, x.othrhead,x.pfr_comp_time,mstr.fullname,o.organisation,p.pname,s.spname,m.pr_num FROM `fin_payment_request_others` x 
                                                                LEFT JOIN fin_all_pay_request m ON m.pay_request_id=x.payreq_id 
                                                                LEFT JOIN fin_payment_request z ON z.id = x.payreq_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.res_person 
                                                                INNER JOIN prj_organisation o ON o.id = m.organisation_id 
                                                                INNER JOIN prj_project p ON p.id = x.prjid 
                                                                INNER JOIN prj_subproject s ON s.id = x.subprj_id 
                                                                WHERE x.`othrhead` = '1' AND x.`prtclr` = '$suplirid' AND m.payreq_status NOT IN ('3','6') AND z.`payreqdt` > '2024-01-01' ORDER BY x.`id` DESC");

                                                        $a = 0;
                                                        $othrReqstImportAmnt = 0;
                                                        if (mysqli_num_rows($resultothr) > 0) {
                                                            while ($ftch_othr = $resultothr->fetch_object()) {
                                                                $a++;
                                                                $reqNo =  $ftch_othr->pr_num;
                                                                $reqst_amt =  $ftch_othr->reqst_amt;
                                                                $othrhead =  ($ftch_othr->othrhead == 1) ? 'MATERIAL SUPPLIER' : '';
                                                                $org_name =  $ftch_othr->organisation;
                                                                $emp_name =  $ftch_othr->fullname;
                                                                $prj_nm =  $ftch_othr->pname;
                                                                $subprj_nm = $ftch_othr->spname;
                                                                $pfr_comp_time = date('d-m-Y', strtotime($ftch_othr->pfr_comp_time));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $subprj_nm; ?></td>
                                                                    <td><?php echo $othrhead; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $pfr_comp_time; ?></td>
                                                                    <td><?php echo $reqst_amt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $othrReqstImportAmnt += $reqst_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="8">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($othrReqstImportAmnt, 2, '.', '');; ?></i></b> </td>

                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Other Payment Request end---->
                                <!---for Other Payment Entry start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Others Payment Entry Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Sub Project Name </th>
                                                            <th>Head </th>
                                                            <th>Status </th>
                                                            <th>Transanction Date</th>
                                                            <th>Paid Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultothr = mysqli_query($con, "SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,y.preqnum,y.pay_approval_stat,o.organisation,p.pname,s.spname,x.pay_rqst_id AS PayRequestId FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.trnscto = 'Other' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat NOT IN ('3','6') AND r.transac_dt > '2024-01-01' AND y.preqnum != '' AND (x.pay_rqst_id != '' OR x.pay_rqst_id != '0') ORDER BY x.`id` DESC");
                                                        $a = 0;
                                                        $othrPayEntryImportamnt = 0;
                                                        if (mysqli_num_rows($resultothr) > 0) {
                                                            while ($ftch_othr = $resultothr->fetch_object()) {
                                                                $a++;
                                                                $reqNo =  $ftch_othr->preqnum;
                                                                $paid_othr_amt =  $ftch_othr->paid_othr_amt;
                                                                $othrhd =  ($ftch_othr->othrhd == 1) ? 'MATERIAL SUPPLIER' : '';
                                                                $org_name =  $ftch_othr->organisation;
                                                                $prj_nm =  $ftch_othr->pname;
                                                                $subprj_nm = $ftch_othr->spname;
                                                                $transac_dt = date('d-m-Y', strtotime($ftch_othr->transac_dt));
                                                                $pay_apvl_stat = $ftch_Spayenty->pay_approval_stat;
                                                                if ($pay_apvl_stat == '1') {
                                                                    $stus_msg = 'Confirmation Stage';
                                                                } else if ($pay_apvl_stat == '0') {
                                                                    $stus_msg = 'Initial stage';
                                                                } else if ($pay_apvl_stat == '2') {
                                                                    $stus_msg = 'Final Approved';
                                                                } else {
                                                                    $stus_msg = 'Not Available';
                                                                }

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $subprj_nm; ?></td>
                                                                    <td><?php echo $othrhd; ?></td>
                                                                    <td><?php echo $stus_msg; ?></td>
                                                                    <td><?php echo $transac_dt; ?></td>
                                                                    <td><?php echo $paid_othr_amt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $othrPayEntryImportamnt += $paid_othr_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="8">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($othrPayEntryImportamnt, 2, '.', '');; ?></i></b> </td>

                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="9" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        $totlOthrPayReqImpt = $othrReqstImportAmnt - $othrPayEntryImportamnt;
                                                        echo '<tr>
                                                                    <td colspan="7"></td>
                                                                    <td><b>Total Other Payment Banking Import Amount</b></td>
                                                                    <td><b><i style="color:#0772cd">' . number_format($totlOthrPayReqImpt, 2, '.', '') . '</i></b> </td>
                                                                </tr>';
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Other Payment Entry end---->
                                <!---for Supplier Payment Request Banking Import start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Supplier Payment Request </strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Request For </th>
                                                            <th>Request Person</th>
                                                            <th>Payment Request Date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultsplr = mysqli_query($con, "SELECT x.id,x.pr_num,x.payreq_dt,x.payreq_amt,x.request_for,o.organisation, mstr.fullname,a.prjctnm,p.pname FROM fin_all_pay_request x 
                                                                LEFT JOIN fin_payment_request y ON y.id = x.pay_request_id 
                                                                LEFT JOIN fin_payment_request_supplier a ON a.payreq_id = x.pay_request_id 
                                                                LEFT JOIN prj_supplier z ON x.party_name = z.id 
                                                                LEFT JOIN prj_organisation o ON o.id = x.organisation_id 
                                                                LEFT JOIN mstr_emp mstr ON mstr.id = x.payreq_by_id 
                                                                INNER JOIN prj_project p ON p.id = a.prjctnm 
                                                                WHERE x.request_for = 'Supplier' AND x.payreq_status = '1' AND x.party_name = '$suplirid' AND x.payreq_dt >'2024-01-01' ORDER BY x.`id` DESC");

                                                        $a = 0;
                                                        $splrPayReqImptAmnt = 0;
                                                        if (mysqli_num_rows($resultsplr) > 0) {
                                                            while ($ftch_splr = $resultsplr->fetch_object()) {
                                                                $a++;
                                                                $reqNo =  $ftch_splr->pr_num;
                                                                $payreq_amt =  $ftch_splr->payreq_amt;
                                                                $request_for =  $ftch_splr->request_for;
                                                                $org_name =  $ftch_splr->organisation;
                                                                $emp_name =  $ftch_splr->fullname;
                                                                $prj_nm =  $ftch_splr->pname;
                                                                $payreq_dt = date('d-m-Y', strtotime($ftch_splr->payreq_dt));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $request_for; ?></td>
                                                                    <td><?php echo $emp_name; ?></td>
                                                                    <td><?php echo $payreq_dt; ?></td>
                                                                    <td><b><i style='color:green'><?php echo $payreq_amt; ?></i></b></td>
                                                                </tr>
                                                            <?php
                                                                $splrPayReqImptAmnt += $payreq_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="7">Total</td>
                                                                <td><b><i style='color:red'><?php echo number_format($splrPayReqImptAmnt, 2, '.', ''); ?></i></b> </td>
                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Supplier Payment Request Banking Import end---->
                                <!---for Supplier Payment Entry Banking Import start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Supplier Payment Entry </strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Request For </th>
                                                            <th>Status</th>
                                                            <th>Transaction date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        // First query to get payment entries
                                                        $resultSpayenty = mysqli_query($con, "SELECT x.id, x.pr_paid_amnt, x.trns_paid_amnt, y.trnscto, y.preqnum, y.pay_approval_stat, r.transac_dt, o.organisation, p.pname, x.pay_rqst_id AS PayRequestId, r.transac_amt 
                                                            FROM `fin_payment_entry_supplier` x 
                                                            LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                            LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id) 
                                                            LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                            LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                            WHERE x.suplrnm = '$suplirid' 
                                                            AND y.pay_approval_stat NOT IN ('3','6') 
                                                            AND y.trnsc_type = 'Debit' 
                                                            AND y.trnscto = 'Supplier' 
                                                            AND r.transac_dt > '2024-01-01'  
                                                            ORDER BY x.`id` DESC");

                                                        // Check if query is successful
                                                        if (!$resultSpayenty) {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found </strong></td></tr>';
                                                            exit;
                                                        }

                                                        $splrPayEntyImptAmnt = 0; // Initialize the total payment amount
                                                        $b = 0;
                                                        while ($ftch_Spayenty = mysqli_fetch_object($resultSpayenty)) {
                                                            $PayRequestNum = $ftch_Spayenty->preqnum;
                                                            $PayRequestId = $ftch_Spayenty->PayRequestId;
                                                            $BankTranscDate = $ftch_Spayenty->transac_dt;

                                                            // Check if BankTranscDate is after '2024-01-01' and process only relevant entries
                                                            if ($BankTranscDate > '2024-01-01') {
                                                                // Ensure there's a valid PayRequestNum or PayRequestId
                                                                if (!empty($PayRequestNum) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                                                                    // Check if the PayRequest is valid
                                                                    $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num LIKE '%$PayRequestNum%'";
                                                                    $sqlCheckResult = mysqli_query($con, $sqlCheck);
                                                                    if ($sqlCheckResult) {

                                                                        while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                                                            $payreq_dt = $resCheck->payreq_dt;

                                                                            // Process payments only if the payreq_dt is after '2024-01-01'
                                                                            if ($payreq_dt > '2024-01-01') {
                                                                                $b++;
                                                                                $trns_paid_amnt = $ftch_Spayenty->transac_amt; // Transaction amount
                                                                                $trnscto = $ftch_Spayenty->trnscto;
                                                                                $org_name = $ftch_Spayenty->organisation;
                                                                                $prj_nm = $ftch_Spayenty->pname;
                                                                                $transac_dt = date('d-m-Y', strtotime($ftch_Spayenty->transac_dt));
                                                                                $pay_approval_stat = $ftch_Spayenty->pay_approval_stat;

                                                                                // Determine payment status
                                                                                if ($pay_approval_stat == '1') {
                                                                                    $sts_msg = 'Confirmation Stage';
                                                                                } elseif ($pay_approval_stat == '0') {
                                                                                    $sts_msg = 'Initial stage';
                                                                                } elseif ($pay_approval_stat == '2') {
                                                                                    $sts_msg = 'Final Approved';
                                                                                } else {
                                                                                    $sts_msg = 'Not Available';
                                                                                }

                                                                                // Output the payment entry row
                                                                                echo "<tr>
                                                                                        <td>{$b}</td>
                                                                                        <td>{$PayRequestNum}</td>
                                                                                        <td>{$org_name}</td>
                                                                                        <td>{$prj_nm}</td>
                                                                                        <td>{$trnscto}</td>
                                                                                        <td>{$sts_msg}</td>
                                                                                        <td>{$transac_dt}</td>
                                                                                        <td><b><i style='color:green'>{$trns_paid_amnt}</i></b></td>
                                                                                    </tr>";

                                                                                // Accumulate the total supplier payment amount
                                                                                $splrPayEntyImptAmnt += $trns_paid_amnt;
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }

                                                        // If there are no records
                                                        if ($splrPayEntyImptAmnt == 0) {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }

                                                        // Output total payment amounts
                                                        echo "<tr>
                                                                <td colspan='7'>Total</td>
                                                                <td><b><i style='color:red'>" . number_format($splrPayEntyImptAmnt, 2, '.', '') . "</i></b></td>
                                                            </tr>";

                                                        // Calculate and display the total supplier payment request import amount
                                                        $totlsuplrPayReqImpt = $splrPayReqImptAmnt - $splrPayEntyImptAmnt;
                                                        echo "<tr>
                                                                <td colspan='6'></td>
                                                                <td><b>Total Supplier Payment Banking Import Amount</b></td>
                                                                <td><b><i style='color:#0772cd'>" . number_format($totlsuplrPayReqImpt, 2, '.', '') . "</i></b></td>
                                                            </tr>";
                                                        ?>
                                                    </tbody>

                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Supplier Payment Entry Banking Import end---->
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
        } else {
        ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
        <?php
        }
    } else {
        ?>
        <table style="width: 100%;margin:3px">
            <tr>
                <td align="center">
                    <strong style="color:red;">! No Record Found</strong>
                </td>
            </tr>
        </table>
        <?php
    }
}

//---Total Approved Amount Pending for Final Assign
else if ($action == "inprcesAmntAllFinlAsigndetails"  && $usrtype == "inprocessAmntFinlAsign") {

    $suplirid = $_POST['suplir_id'];

    if ($suplirid != 0) {
        $amnt = $_POST['amnt'];

        $sql_fetch = mysqli_query($con, "SELECT `supplier_name`,`supplier_address`,`sup_tin_no` FROM `prj_supplier` WHERE id='$suplirid' ");

        $fetch = mysqli_fetch_object($sql_fetch);
        if ($sql_fetch->num_rows > 0) {
        ?>
            <!-- <div class="row" style="padding:5px 0px;">
                    <div class="col-md-12" style="padding:0px;">
                        <div class="col-md-12 col-xs-12" align="right" style="padding-left:0px;">
                            <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
                        </div>
                    </div>
                </div> -->

            <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
                <style type="text/css">
                    .addrs {
                        width: 33%;
                        word-wrap: break-word;
                        vertical-align: top;
                    }
                </style>
                <div class="panel-body" style="padding:5px;">
                    <div class="table-responsive">
                        <table width="100%" class="table table-bordered" style="margin-bottom:2px;">

                            <thead>
                                <tr class="success">
                                    <th>
                                        <strong>Supplier Name: </strong>
                                        <?php
                                        echo " " . $fetch->supplier_name . "</br>";
                                        echo " Address. :- " . $fetch->supplier_address . "</br>";
                                        echo " GST No. :- " . $fetch->sup_tin_no . "</br>";

                                        ?>
                                    </th>
                                    <td class="addrs">
                                        <strong>Total Approved Amount Pending For Assignment :</strong>
                                        <?php
                                        echo "<b><i style='color:red'>" . $amnt . "</i></b>"; ?>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <!--for others payement assign start--->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Others Payment Assign Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Sub Project Name </th>
                                                            <th>Head </th>
                                                            <th>Transanction Date</th>
                                                            <th>Paid Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultothr = mysqli_query($con, "SELECT x.id,x.paid_othr_amt,x.othrhd,y.trnscto,r.transac_dt,y.preqnum,o.organisation,p.pname,s.spname FROM `fin_payment_entry_others` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN `fin_banking_imports` r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                LEFT JOIN prj_subproject s ON s.id = x.sprj_name 
                                                                WHERE x.`othrhd` = 1 AND x.particlr = '$suplirid' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt > '2024-01-01' ORDER BY x.`id` DESC");
                                                        $a = 0;
                                                        $totlOthrAsignamnt = 0;
                                                        if (mysqli_num_rows($resultothr) > 0) {
                                                            while ($ftch_othr = $resultothr->fetch_object()) {
                                                                $a++;
                                                                $reqNo =  $ftch_othr->preqnum;
                                                                $paid_othr_amt =  $ftch_othr->paid_othr_amt;
                                                                $othrhd =  ($ftch_othr->othrhd == 1) ? 'MATERIAL SUPPLIER' : '';
                                                                $org_name =  $ftch_othr->organisation;
                                                                $prj_nm =  $ftch_othr->pname;
                                                                $subprj_nm = $ftch_othr->spname;
                                                                $transac_dt = date('d-m-Y', strtotime($ftch_othr->transac_dt));

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $a; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $subprj_nm; ?></td>
                                                                    <td><?php echo $othrhd; ?></td>
                                                                    <td><?php echo $transac_dt; ?></td>
                                                                    <td><?php echo $paid_othr_amt; ?></td>
                                                                </tr>
                                                            <?php
                                                                $totlOthrAsignamnt += $paid_othr_amt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="7">Total</td>
                                                                <td><b><i style='color:green'><?php echo number_format($totlOthrAsignamnt, 2, '.', '');; ?></i></b> </td>

                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!--for others payement assign end--->
                                <!---for Supplier Payment Entry Assign start---->
                                <tr>
                                    <td colspan="2" class="p-0">
                                        <div class="panel panel-default p-0">
                                            <div class="panel-heading"><strong>Supplier Payment Entry Assign Amount</strong></div>
                                            <div class="panel-body p-0 m-1">
                                                <table class="table table-bordered" style="margin-bottom: 0px;width:100%">
                                                    <thead>
                                                        <tr class="bg-success" id="disp1">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Request No.</th>
                                                            <th>Organisation </th>
                                                            <th>Project Name </th>
                                                            <th>Request For </th>
                                                            <th>Status </th>
                                                            <th>Transaction date</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $resultSpayenty = mysqli_query($con, "SELECT x.id, r.transac_amt,y.trnscto,r.transac_dt,y.preqnum,y.pay_approval_stat,o.organisation,p.pname FROM `fin_payment_entry_supplier` x 
                                                                LEFT JOIN `fin_payment_entry` y ON (y.id = x.payent_id) 
                                                                LEFT JOIN fin_banking_imports r ON (y.bnkimprt_id = r.id)
                                                                LEFT JOIN prj_organisation o ON o.id = y.orgnsn_name
                                                                LEFT JOIN prj_project p ON p.id = x.prj_name 
                                                                WHERE x.suplrnm = '$suplirid' AND y.pay_approval_stat IN ('0','1') AND r.transac_dt >'2024-01-01' ORDER BY x.`id` DESC");
                                                        $b = 0;
                                                        $splrPayEntyAsignAmnt = 0;
                                                        if (mysqli_num_rows($resultSpayenty) > 0) {
                                                            while ($ftch_Spayenty = $resultSpayenty->fetch_object()) {
                                                                $b++;
                                                                $reqNo =  $ftch_Spayenty->preqnum;
                                                                $trns_paid_amnt =  $ftch_Spayenty->transac_amt;
                                                                $trnscto =  $ftch_Spayenty->trnscto;
                                                                $org_name =  $ftch_Spayenty->organisation;
                                                                $prj_nm =  $ftch_Spayenty->pname;
                                                                $payreq_dt = date('d-m-Y', strtotime($ftch_Spayenty->transac_dt));
                                                                $pay_approval_stat = $ftch_Spayenty->pay_approval_stat;
                                                                if ($pay_approval_stat == '1') {
                                                                    $sts_msg = 'Confirmation Stage';
                                                                } else if ($pay_approval_stat == '0') {
                                                                    $sts_msg = 'Initial stage';
                                                                } else if ($pay_approval_stat == '2') {
                                                                    $sts_msg = 'Final Approved';
                                                                } else {
                                                                    $sts_msg = 'Not Available';
                                                                }

                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $b; ?></td>
                                                                    <td><?php echo $reqNo; ?></td>
                                                                    <td><?php echo $org_name; ?></td>
                                                                    <td><?php echo $prj_nm; ?></td>
                                                                    <td><?php echo $trnscto; ?></td>
                                                                    <td><?php echo $sts_msg; ?></td>
                                                                    <td><?php echo $payreq_dt; ?></td>
                                                                    <td><b><i style='color:green'><?php echo $trns_paid_amnt; ?></i></b></td>
                                                                </tr>
                                                            <?php
                                                                $splrPayEntyAsignAmnt += $trns_paid_amnt;
                                                            }
                                                            ?>
                                                            <tr>
                                                                <td colspan="7">Total</td>
                                                                <td><b><i style='color:red'><?php echo number_format($splrPayEntyAsignAmnt, 2, '.', '');; ?></i></b> </td>
                                                            </tr>
                                                        <?php
                                                        } else {
                                                            echo '<tr><td colspan="8" align="center"><strong style="color:red;">! No Record Found</strong></td></tr>';
                                                        }

                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <!---for Supplier Payment Entry Assign end---->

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
        } else {
        ?>
            <table style="width: 100%;margin:3px">
                <tr>
                    <td align="center">
                        <strong style="color:red;">! No Record Found</strong>
                    </td>
                </tr>
            </table>
        <?php
        }
    } else {
        ?>
        <table style="width: 100%;margin:3px">
            <tr>
                <td align="center">
                    <strong style="color:red;">! No Record Found</strong>
                </td>
            </tr>
        </table>
    <?php
    }
}

//--- Get debit credit Balance of Supplier amount-----////
else if ($action == "showsupplierledgerstmt") {
    $orgns = 1000;
    $cust_id = $_POST['cust_id'];
    $to_date =  date("d-m-Y");
    //echo $cust_id;exit();

    //==============use function=========
    $en_ledgdtls = $db->getSupplierLedgerstatement('01-01-2000', $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo"<pre>";print_r($ledgdtls);echo"</pre>"; exit();
    // $fromdate=$ledgdtls['fromdate'];
    // $todate=$ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
                <!-- <div class="col-md-1" align="right">
                        <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1,1)">PDF</button>
                    </div>
                    <div class="col-md-1" align="right">
                        <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
                    </div>
                        
                    <div class="col-md-1" align="right">
                        <button onclick="printlist('showledgerstmtdiv','Supplier Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                    </div> -->
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="4">
                            <strong>Customer Name : </strong><?= $companynm ?><br>
                            <strong>Organisation : </strong><?= $organisation ?>
                        </td>
                        <td colspan="4">
                            <?php if (isset($ob)) { ?>
                                <strong>Opening Balance : </strong>&#8377;<?= $ob ?> <?php if ($ob < 0) echo "Dr.";
                                                                                        else if ($ob > 0) echo "Cr."; ?>
                            <?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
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

                            if ($type == 1) {
                                $reference = $invoice_no;
                                $particular_name = "Purchase";
                            } else if ($type == 2) {
                                $dn_type = $custrec['invtype'];
                                $reference = $custrec['particular_name'];
                                $particular_name = "$invoice_no";
                            } else if ($type == 6) {
                                $particular_name = "Bank Payment";
                                $reference = $invoice_no;
                            } else if ($type == 5 || $type == 3) {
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
                                    <!-- <tr onclick="showSuppInvDtls(<?= $type ?>,<?= $id ?>,<?= $dn_type ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2"> -->
                                <tr style="cursor: pointer;">
                                <?php } ?>
                                <td align="center"><?= $sl ?></td>
                                <td align="center"><?= $createddate ?></td>
                                <td align="center"><?= $reference ?></td>
                                <td align="center"><?= $particular_name ?></td>
                                <td align="right">&#8377;<?= $dr ?></td>
                                <td align="right">&#8377;<?= $cr ?></td>
                                <td align="right">&#8377;<?= $bal ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="4" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                <td align="right">&#8377;<strong><?= $bal ?> <?php if ($bal < 0) echo "Dr.";
                                                                                else if ($bal > 0) echo "Cr."; ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?= $ob ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
} else if ($action == "getSprj-Val_Crl") {
    // This Concept is Changed Previously this is based on the project and Subproject but Now as per ther requrment only Project wise is present
    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
        //$extraCondition  = " AND x.pay_request_id !='$editpageId' ";
        $extraCondition_chqReqId  = " AND id !='$editpageId' ";
        $extraCondition  = '';
    } else {
        $extraCondition          = '';
        $extraCondition_chqReqId = '';
    }
    // Start session
    session_start();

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
        //'chequeAssignImport' => 0, 
        //'sprjChqReqPendingAmount' => 0, 
        'totchequeReqAprved_but_NotSignChq' => 0, 
        'sprjChqReqPendingAmount' => 0, 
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
                'conditions' => " y.prjnm = '$p_id' ", //x.sub_prj = '$Sp_id' AND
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
                'conditions' => "y.prjctnm = '$p_id' $extraCondition", //AND y.sprjctnm = '$Sp_id'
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
                if ($BankTranscDate > '2024-01-01' && $request_for != 'Expense' && $request_for != 'LC_Discounting') {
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

    // LC PAYMENT ENTRY AND REQEUST START HEre
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='LC_Processing' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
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
    // LC PAYMENT ENTRY AND REQEUST END HEAR
    
    //=========== Chequest Request ====== By Puja=================
    
    // Cheque Request 
    $sqlReqChq = mysqli_query($con, "SELECT `id` AS chqReqId,`amount` AS chqReqAmount, `prjct`, `subprjct`, `aprvl_status`,`chquniqnm`,created_on AS chqReqCreatedAt FROM `chq_rqentry` WHERE `prjct`='$p_id' AND `aprvl_status` NOT IN ('6','1') $extraCondition_chqReqId "); // AND subprjct = '$Sp_id'
    if (mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $aprvl_status = $fetchReq->aprvl_status;
            $chqReqId = $fetchReq->chqReqId;
            $chqReqAmount = $fetchReq->chqReqAmount;
            $chquniqnm = $fetchReq->chquniqnm;
            $chqReqCreatedAt = $fetchReq->chqReqCreatedAt;
            
            // if ($aprvl_status != '1') {
            //     $variables['sprjReqPendingAmount'] += $chqReqAmount;
            // }else if($aprvl_status == '1' && $chqReqId != '' && $chqReqCreatedAt > '2024-01-01'){
                
            // }
            $variables['sprjChqReqPendingAmount'] += $chqReqAmount;
        }
    }
    
    $sqlReqChq1 = mysqli_query($con, "SELECT r.id,r.amount, c.id AS isuChqId,c.reqno, SUM(CASE WHEN c.approvestatus != '6' THEN 1 ELSE 0 END) AS cntNot6, 
    SUM(CASE WHEN c.approvestatus = '6' THEN 1 ELSE 0 END) AS cnt6 FROM chq_rqentry r 
    LEFT JOIN chqissueentry c ON c.reqno = r.id AND c.prj_id = '$p_id' WHERE r.prjct = '$p_id' AND r.aprvl_status = '1' GROUP BY r.id");
    
    $requestPending = 0;
    while ($row = mysqli_fetch_object($sqlReqChq1)) {
        // Skip-> both if exist (not6 > 0 AND cnt6 > 0)
        if ($row->cntNot6 > 0 && $row->cnt6 > 0) continue;
        // Skip-> if exist not6 
        if ($row->cntNot6 > 0 && $row->cnt6 == 0) continue;
        // ADD-> chqissueentry (cntNot6=0, cnt6=0) or cnt6 exit
        $requestPending += $row->amount;

        /*echo "Request ID: ".$row->id." | ";
        echo "Amount: ".$row->amount." | ";
        echo "Issue ID: ".$row->isuChqId."<br>";*/
    }
    /*$sqlReqChq1 = mysqli_query($con, "SELECT `id` AS chqReqId,`amount` AS chqReqAmount, `prjct`, `subprjct`, `aprvl_status`,`chquniqnm`,created_on AS chqReqCreatedAt FROM `chq_rqentry` WHERE `prjct`='$p_id' AND `aprvl_status` IN ('1') "); // AND subprjct = '$Sp_id'
    $requestPending = 0;
    if (mysqli_num_rows($sqlReqChq1) > 0) {
        while ($fetchReq1 = mysqli_fetch_object($sqlReqChq1)) {
            $chqReqId = $fetchReq1->chqReqId;
             $chqReqAmount = $fetchReq1->chqReqAmount;
            
            $sqlReqChq2 = mysqli_query($con, "SELECT x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount as chqIssueAmount, x.created_on AS chqReqEntCretDt , y.no_ofchq, z.chquniqnm, x.approvestatus FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) WHERE x.prj_id='$p_id' AND x.`reqno`='$chqReqId'"); //AND y.sprjctnm = '$Sp_id'
            
            if (mysqli_num_rows($sqlReqChq2) > 0) {
                while ($fetchReq2 = mysqli_fetch_object($sqlReqChq2)) {
                    $approvestatus  = $fetchReq2->approvestatus;
                    $chqIssueAmount  = $fetchReq2->chqIssueAmount;
                    
                    if($approvestatus =='6'){
                        $requestPending += $chqReqAmount;
                    }else {
                        $requestPending += ($chqReqAmount - $chqIssueAmount);
                    }
                    
                }
            }else{
                $requestPending += $chqReqAmount;
            }
        }
    }*/
    $variables['totchequeReqAprved_but_NotSignChq'] = $requestPending;
    //=========== Chequest Request ====== By Puja=================
    
    
    
    //================Cheque Signing==================
    // Cheq Assign request and Etnry start hear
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
                    //$BankingImpPendingAmtSubprj += $totl_amt_discunt;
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
    // Cheq Assign request and Etnry END hear
    //================Cheque Signing==================
    

    // Trade PAYMENT ENTRY AND REQEUST START HEre
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Bill_Discounting' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.discount_req_no,x.finacer_id, x.created_on,x.prj_id,x.subprj_id,x.request_amount,x.status FROM `fin_rxil_discounting` x WHERE x.status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $rxild_uniqueId = $fetchReq->discount_req_no;
            //$lc_no_id = $fetchReq->finacer_id;
            $totl_amt_discunt = $fetchReq->request_amount;
            $aproval_status = $fetchReq->status;
            $created_dt = $fetchReq->created_on;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $rxild_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$rxild_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }
    // Trade PAYMENT ENTRY AND REQEUST END HEAR


    $variables['sprjTotPaidBalance'] = $AssignApprovedAmountSubprj;

    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $AssignPendingAmountSubprj;   // Pending to Assign

    $variables['sprjReqBankingImpPending'] = $variables['sprjReqApprovAmount'] - $AssignAllAmountSubprj;  // Banking Import Pending
    if ($variables['sprjReqBankingImpPending'] < 0) $variables['sprjReqBankingImpPending'] = 0;
    $variables['sprjReqBankingImpPending'] += $BankingImpPendingAmtSubprj; // Supplier payment Request banking import adding 

    //$variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'];
    
    $variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'] + $variables['totchequeReqAprved_but_NotSignChq'] + $variables['sprjChqReqPendingAmount'];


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
    // if ($OverAllBalance > $variables['project_value']) {
    //     $OverAllBalance =  $variables['project_value'];
    // } changed as per janmejay said to show balance in negative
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
} else if ($action == 'sprjDRCRDtlsview') {
    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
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
} else if ($action == 'sprjDtlsview') {
    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
        //$extraCondition  = " AND x.pay_request_id !='$editpageId' ";
        $extraCondition_chqReqId  = " AND x.id !='$editpageId' ";
        $extraCondition  = '';
    } else {
        $extraCondition          = '';
        $extraCondition_chqReqId = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'];

    $totInprcesAmntSubprjwise = $db->formatIndianCurrencySP($_POST['variable3'], '1');
    $totPenPayreqSubprjWise = $db->formatIndianCurrencySP($_POST['variable4'], '1');
    $totPenPayAsignSubprjWise = $db->formatIndianCurrencySP($_POST['variable5'], '1');
    $totPenBankImpSubprjWise = $db->formatIndianCurrencySP($_POST['variable6'], '1');
    $totsprjChqReqPendingAmount = $db->formatIndianCurrencySP($_POST['variable7'], '1');
    $totchequeReqAprved_but_NotSignChq = $db->formatIndianCurrencySP($_POST['variable8'], '1');

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname;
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
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> <br> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="DetailsViewofThis('Pending Cheque Requests', 'PR0999-CHQReq')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Cheque Requests </th>
                        <th style="text-align: right;"><?php echo $totsprjChqReqPendingAmount; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Approval Cheque Requests Cheque Signing Not Included', 'PR0998-CHQSign')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Approval Cheque Requests (Cheque Signing Not Included) </th>
                        <th style="text-align: right;"><?php echo $totchequeReqAprved_but_NotSignChq; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $totPenPayreqSubprjWise ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-SP')" class="tot" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th>Total Request Amount pending for Banking Import or Initial Assignment</th>
                        <th style="text-align: right;"><?php echo $totPenBankImpSubprjWise ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Assignment', 'PA01-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th>Total Pending Amount For Final Approval (final Assignment)</th>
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
} else if ($action == 'getSubdetails') { // Complet Done
    if (isset($_POST['allreq_suplr_id']) && $_POST['allreq_suplr_id'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['allreq_suplr_id']);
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
            <?php if ($subdtlstype == 'sprjOveralPaidAmount') { // Total paid Amount Listing Subproject-Wise Filter 
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align: middle;width:2%">Sl. No.</th>
                            <th class="text-center" style="vertical-align: middle;width:10%">Request For</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">Request Number</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">PMT Unique No.</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Payee Name</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Bank Transaction Ref.</th>
                            <th class="text-center" style="vertical-align: middle;width:12%">Bank Transaction Date</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            $sql = "SELECT x.id AS EntId, r.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.pmt_no,r.reference ,y.payee_nm FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat ='2'";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'PayRequestNum' => $res->PayRequestNum,
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'pmt_no' => $res->pmt_no,
                                        'reference' => $res->reference,
                                        'payee_nm' => $res->payee_nm,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm' "], //AND x.sub_prjct ='$subPrj'
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];
                                echo '<tr>
                                <td class="text-center">' . $sl . '</td>
                                <td class="text-center">' . $category['request_for'] . '</td>
                                <td class="text-center">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['pmt_no'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['payee_nm'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['reference'], 25) . '</td>
                                <td class="text-center">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                <td class="text-right">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        $sqLCEnt = mysqli_query($con, "SELECT x.payent_id, x.lc_id, y.preqnum, y.trnscto, y.pay_approval_stat, z.transac_dt,y.pmt_no,z.reference, x.total_amt,y.payee_nm  FROM fin_payment_entry y  INNER JOIN fin_payment_entry_lc x ON (y.id = x.payent_id)  INNER JOIN fin_banking_imports z ON (z.id = y.bnkimprt_id)  INNER JOIN fin_lcr a ON (y.preqnum = a.lcrno)  INNER JOIN fin_lcr_po_dtls b ON (a.id = b.lcr_id)  INNER JOIN prj_po_order c ON (b.po_no = c.id)  WHERE a.aprv_status = '3' AND y.pay_approval_stat ='2'  AND c.prj_id = '$prjnm'  AND y.trnsc_type ='Debit'"); //AND c.sp_id = '$subPrj'

                        if ($sqLCEnt) {
                            while ($res = mysqli_fetch_object($sqLCEnt)) {
                                $sl++; // Increment serial number for each LC entry
                                $PayAssignAmnt = $res->total_amt;
                                $PayRequestNum = $res->preqnum;
                                $request_for = $res->trnscto; // Assuming this is set correctly
                                $BankTranscDate = $res->transac_dt;
                                $pmt_no = $res->pmt_no;
                                $reference = $res->reference;
                                $payee_nm = $res->payee_nm;

                                echo '<tr>
                                    <td class="text-center">' . $sl . '</td>
                                    <td class="text-center">' . $request_for . '</td>
                                    <td class="text-center">' . breakLineWithSpace($PayRequestNum) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($pmt_no, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($payee_nm, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($reference, 25) . '</td>
                                    <td class="text-center">' . date($dateFormat, strtotime($BankTranscDate)) . '</td>
                                    <td class="text-right">' . $db->formatIndianCurrencySP($PayAssignAmnt, '1') . '</td>
                                    </tr>';

                                // Update the total amount
                                $AssignAllAmountSubprj += $PayAssignAmnt; // If needed
                            }
                        }

                        // Cheque processing Payment Assignment Unable to find (There is no data present in table and no column referent present for filter sub-project wise & project wise)
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 1; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subdtlstype == 'sprjOveralCollection') { // Total Received Amount listing Subproject-Wise Filter (Collection) 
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
}

?>