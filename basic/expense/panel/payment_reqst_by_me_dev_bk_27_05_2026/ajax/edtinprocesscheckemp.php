<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
?>
<?php
$action = $_REQUEST['action'];
function getSubtypelinkid($con, $lnkwith)
{
    // Prepare the query
    $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
    if (!$stmt) {
        // Log or handle prepare error
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("s", $lnkwith);

    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    $stmt->bind_result($id);
    $subtypeIds = [];
    while ($stmt->fetch()) {
        $subtypeIds[] = $id;
    }
    $stmt->close();

    // Convert the array of IDs to a comma-separated string
    return implode(',', $subtypeIds);
}

if ($action == "editedid") {
    $cust_id = $_POST['cust_id'];
    $editedid = $_POST['acteditedid'];
    $nm = $_POST['actoid'];

    // Sreedhar Commented as per the Request of Gayatri mam new work update below 08/10/2025
    // $sql = "SELECT crdt_amt_spcl from prj_credit_lmt_empl where emp_name_spcl=$nm and `second_is_approve`='1' ORDER BY `id` DESC LIMIT 1";
    // $res = mysqli_query($con, $sql);
    // if (mysqli_num_rows($res) > 0) {
    //     $row = mysqli_fetch_object($res);
    //     $crdlmt = $row->crdt_amt_spcl;
    // }
    $today = date('Y-m-d'); // Current date
    $sql = " SELECT from_date, to_date, created_on, crdt_amt_spcl FROM prj_credit_lmt_empl WHERE emp_name_spcl = '$nm' AND apv_status = '1' AND '$today' >= from_date AND '$today' <= to_date ORDER BY created_on DESC LIMIT 1";
    $res = mysqli_query($con, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_object($res);
        $crdlmt     = $row->crdt_amt_spcl;
    } else {
        $crdlmt = "NA";
        $sql = "SELECT x.id as empID,x.date_of_joining,x.total_ctc, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$nm' UNION (SELECT x.id as empID,x.date_of_joining,x.total_ctc, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')";
        $res = mysqli_query($con, $sql);
        $row = mysqli_fetch_object($res);
        $ctc = $row->total_ctc;
        $doj = $row->date_of_joining;

        $from = date_create(date('Y-m-d'));
        $to = date_create($doj);
        $diff = date_diff($to, $from);
        $days = $diff->format('%a');

        $timestamp = (86400 * $days) / 31556926;
        $expyr = number_format(floor($timestamp * 100) / 100, 2);

        $sql1 = "SELECT * FROM prj_credit_lmt_empl WHERE '$expyr'>=`s_period` AND `apv_status`='1' ORDER BY `id` DESC LIMIT 1";
        $res1 = mysqli_query($con, $sql1);
        if (mysqli_num_rows($res1) > 0) {
            $row1 = mysqli_fetch_object($res1);
            $percentage = $row1->s_age;
            $crdlmt = $row1->s_age * $ctc;
        } else {
            $crdlmt = "0";
        }
    }
    $crd_limit = number_format((float)$crdlmt, 2, '.', '');

    // Edited Inprocess Amount Details
    $bene_id = $nm;
    $lnkwith = 'mstr_emp';
    $subtypes = getSubtypelinkid($con, $lnkwith);

    $varTotinprocess = [
        'ReqApvAmountExp' => 0,
        'ReqPendingAmountExp' => 0,

        'AssignAllAmountExpense' => 0,   //!=6
        'AssignPendingAmountOth' => 0,
        'AssignAllAmountOth' => 0,
        'AssignPendingAmountExpense' => 0,

        'ReqApvAmountAdj' => 0,  // Adjustment Approve
        'ReqPendingAmountAdj' => 0, // Adjustment Pending

        'TotPendingPayReq' => 0, //# Total Pending  Request ( !=6, !=1)
        'TotApprovePayReq' => 0,    //# Total Approve Payment Request  (=1)

        'TotAllPayAssign' => 0,
        'TotPendingPayAssign' => 0,

        'TotPending4BankImport' => 0,  //Banking import Not Done(Pending)
        'TotInprocss4Expense' => 0,  //Total Inprocess Amount Vendor Wise

    ];

    // Journal Expense amount but not approve
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending 
                     FROM exp_journal_expenditure a 
                     INNER JOIN exp_journal_entry b ON b.id = a.journal_id 
                     WHERE FIND_IN_SET(a.expense_reasons, '$subtypes')
                     AND a.expense_reasons_subgroup = '$nm' 
                     AND b.finl_aprvl !=2 AND b.`id`!=$editedid
                     GROUP BY a.expense_reasons_subgroup");
    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $ReqPendingAmountJrnlExp = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $ReqPendingAmountJrnlExp = '0.0'; // Default in case of error
    }

    // Expense Payemnet Request amount but not approve 
    function calculateExpTotalAmounts($con, $nm, $editedid)
    {
        $totalExpApprovedAmount = 0.0;
        $totalExpPendingAmount = 0.0;

        $reqstExpQuery = "SELECT b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars ,b.is_approve_show AS approvestatus FROM exp_payment_request b WHERE b.req_for=$nm  AND b.`id`!=$editedid AND b.is_approve_show!='6'";
        $result = mysqli_query($con, $reqstExpQuery);
        if ($result) {
            while ($res = mysqli_fetch_object($result)) {
                // Add to approved amount (with date condition)
                if ($res->approvestatus == '1' && $res->createddate > '2024-01-01') {
                    $totalExpApprovedAmount += $res->dr;
                }
                // Add to pending amount (without date condition)
                if ($res->approvestatus != '1') {
                    $totalExpPendingAmount += $res->dr;
                }
            }
        }
        return [
            'totalExpApprovedAmount' => $totalExpApprovedAmount ?: '0.0',
            'totalExpPendingAmount' => $totalExpPendingAmount ?: '0.0',
        ];
    }

    // Adjustment Entry Payemnet Request amount but not approve
    function calculateAdjstTotalAmounts($con, $nm, $subtypes)
    {
        $totalAdjustApprovedAmount = 0.0;
        $totalAdjustPendingAmount = 0.0;

        $reqstAdjustQuery = "SELECT a.id, a.adj_no AS invoice_no,b.crdt AS cr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars,a.status AS approvestatus FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status !='6' AND b.dc_typ=2 AND FIND_IN_SET(b.`inv_typ`, '$subtypes')  AND b.nm=$nm ";
        $resultAdjust = mysqli_query($con, $reqstAdjustQuery);
        if ($resultAdjust) {
            while ($res1 = mysqli_fetch_object($resultAdjust)) {
                // Add to approved amount (with date condition)

                if ($res1->approvestatus == '1' && $res1->createddate > '2024-01-01') {
                    $totalAdjustApprovedAmount += $res1->cr;
                }
                // Add to pending amount (without date condition)
                if ($res1->approvestatus != '1') {
                    $totalAdjustPendingAmount += $res1->cr;
                }
            }
        }
        return [
            'totalAdjustApprovedAmount' => $totalAdjustApprovedAmount ?: '0.0',
            'totalAdjustPendingAmount' => $totalAdjustPendingAmount ?: '0.0',
        ];
    }

    // All Payment Request amount but not approve
    function calculateAllPayTotalAmounts($con, $nm, $subtypes)
    {
        $totalAllPayApprovedAmount = 0.0;
        $totalAllPayPendingAmount = 0.0;

        $reqstAllPayQuery = "SELECT  a.id, a.pr_num AS invoice_no, NULL AS cr, a.payreq_amt AS dr, a.payreq_dt AS createddate, NULL AS invtype, b.prtclr AS particulars,a.payreq_status AS approvestatus FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id WHERE a.request_for LIKE 'Others' AND b.prtclr = '$nm' AND a.payreq_status !='6' AND FIND_IN_SET(b.`othrhead`, '$subtypes') ";

        $resultAllPay = mysqli_query($con, $reqstAllPayQuery);
        if ($resultAllPay) {
            while ($res2 = mysqli_fetch_object($resultAllPay)) {
                // Add to approved amount (with date condition)
                if ($res2->approvestatus == '1' && $res2->createddate > '2024-01-01') {
                    $totalAllPayApprovedAmount += $res2->dr;
                }
                // Add to pending amount (without date condition)
                if ($res2->approvestatus != '1') {
                    $totalAllPayPendingAmount += $res2->dr;
                }
            }
        }
        return [
            'totalAllPayApprovedAmount' => $totalAllPayApprovedAmount ?: '0.0',
            'totalAllPayPendingAmount' => $totalAllPayPendingAmount ?: '0.0',
        ];
    }


    $restButNotApprv = [
        'totalExpApprovedAmount' => 0,
        'totalAdjustApprovedAmount' => 0,
        'totalAllPayApprovedAmount' => 0,
        'totalExpPendingAmount' => 0,
        'totalAdjustPendingAmount' => 0,
        'totalAllPayPendingAmount' => 0
    ];

    $expTotals = calculateExpTotalAmounts($con, $nm, $editedid);
    $adjTotals = calculateAdjstTotalAmounts($con, $nm, $subtypes);
    $allPayTotals = calculateAllPayTotalAmounts($con, $nm, $subtypes);


    $restButNotApprv['totalExpApprovedAmount'] = isset($expTotals['totalExpApprovedAmount']) ? $expTotals['totalExpApprovedAmount'] : 0;
    $restButNotApprv['totalAdjustApprovedAmount'] = isset($adjTotals['totalAdjustApprovedAmount']) ? $adjTotals['totalAdjustApprovedAmount'] : 0;
    $restButNotApprv['totalAllPayApprovedAmount'] = isset($allPayTotals['totalAllPayApprovedAmount']) ? $allPayTotals['totalAllPayApprovedAmount'] : 0;

    $restButNotApprv['totalExpPendingAmount'] = isset($expTotals['totalExpPendingAmount']) ? $expTotals['totalExpPendingAmount'] : 0;
    $restButNotApprv['totalAdjustPendingAmount'] = isset($adjTotals['totalAdjustPendingAmount']) ? $adjTotals['totalAdjustPendingAmount'] : 0;
    $restButNotApprv['totalAllPayPendingAmount'] = isset($allPayTotals['totalAllPayPendingAmount']) ? $allPayTotals['totalAllPayPendingAmount'] : 0;

    $varTotinprocess['TotApprovePayReq'] = $restButNotApprv['totalExpApprovedAmount'] + $restButNotApprv['totalAdjustApprovedAmount'] + $restButNotApprv['totalAllPayApprovedAmount'];

    $varTotinprocess['TotPendingPayReq'] = $restButNotApprv['totalExpPendingAmount'] + $restButNotApprv['totalAdjustPendingAmount'] + $restButNotApprv['totalAllPayPendingAmount'] + (isset($ReqPendingAmountJrnlExp) ? $ReqPendingAmountJrnlExp : 0);


    //Request amount pending to assign 
    function calculateAssignedAmounts($table, $col_name, $nm, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = "SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$nm'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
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
                if ($AssignStatus != '2') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                    //echo $PaidAmnt;
                }
                if ($BankTranscDate > '2024-01-01') {

                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT req_time FROM exp_payment_request WHERE id = '$PayRequestId' OR req_no = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $req_time = $resCheck->req_time;
                                // Approved: Add to approved total only if both BankTranscDate and req_time conditions are met
                                if ($req_time > '2024-01-01') {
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

    function calculateAssignedAmountsOthr($table, $col_name, $nm, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$nm'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignAllAmountot' => 0.0,
            'AssignPendingAmountot' => 0.0
        ];
        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus != '2') {
                    $amounts['AssignPendingAmountot'] += $PaidAmnt;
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
                                    $amounts['AssignAllAmountot'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }

    // Calculate for 'Expense'
    $expenseAmounts = calculateAssignedAmounts('fin_payment_entry_expense', 'expns_for', $nm, 'Expense', 'x.paid_exp_amt', '', $con);
    $varTotinprocess['AssignAllAmountExpense'] = $expenseAmounts['AssignAllAmount'];
    $varTotinprocess['AssignPendingAmountExpense'] = $expenseAmounts['AssignPendingAmount'];

    //Calculate for 'Others' 
    $otherAmounts = calculateAssignedAmountsOthr('fin_payment_entry_others', 'particlr', $nm, 'Others', 'paid_othr_amt', "AND x.othrhd='$subtypes'", $con);
    $varTotinprocess['AssignAllAmountOth'] = $otherAmounts['AssignAllAmountot'];
    $varTotinprocess['AssignPendingAmountOth'] = $otherAmounts['AssignPendingAmountot'];

    $varTotinprocess['TotPendingPayAssign'] = $expenseAmounts['AssignPendingAmount'] + $otherAmounts['AssignPendingAmountot']; //# Total Pending Payment Assign (=0,=1) 
    $varTotinprocess['TotAllPayAssign'] = ($varTotinprocess['AssignAllAmountOth'] + $varTotinprocess['AssignAllAmountExpense']); //# Total Approve Payment Assign (=2)


    //banking import
    //$calculatedValue = $varTotinprocess['TotApprovePayReq'] - $varTotinprocess['TotAllPayAssign'];
    $calculatedValue =  ($varTotinprocess['TotApprovePayReq'] - ($varTotinprocess['TotAllPayAssign']));
    $varTotinprocess['TotPending4BankImport'] = $calculatedValue;

    //   Total Inprocess Amount
    $calculatedValueInpsAmt = $varTotinprocess['TotPendingPayReq'] + $varTotinprocess['TotPendingPayAssign'] + $varTotinprocess['TotPending4BankImport'];
    $varTotinprocess['TotInprocss4Expense'] = $calculatedValueInpsAmt;

    $sql = "SELECT opnbalamt from fin_opening_balance WHERE seltypname=$nm";
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_object($res);
        $opnbal = $row->opnbalamt;
    } else {
        $opnbal = "NA";
    }
    $from_date = "2015-01-01";
    $to_date = date("Y-m-d");
    $orgns = "1000";
    $cust_id = $_POST['actoid'];
    $fmfd = date("d-m-Y", strtotime($from_date));
    $fmtd = date("d-m-Y", strtotime($to_date));

    //echo"<br>from_date=".$from_date;
    //==============use function=========
    $en_ledgdtls = $db->getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    if (count($filter_ledg_array) > 0) {
        $sl = 0;
        $all_dr = 0;
        $all_cr = 0;
        $all_bal = 0;
        foreach ($filter_ledg_array as $key => $custrec) {
            $type = $custrec['type'];
            $id = $custrec['id'];
            $invoice_no = $custrec['invoice_no'];
            if ($type == 6 || $type == 5 || $type == 3 || $type == 2) {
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
            if ($type == 7) {
            } else {
            }
        }
        $all_dr = number_format((float)$all_dr, 2, '.', '');
        $all_cr = number_format((float)$all_cr, 2, '.', '');
        $all_bal = number_format((float)$all_bal, 2, '.', '');
    } else {
        $bal = "0.00";
    }
    echo $crd_limit . '*' . $bal . '*' . $calculatedValueInpsAmt . '*' . $varTotinprocess['TotPendingPayReq'] . '*' . $calculatedValue . '*' . $varTotinprocess['TotPendingPayAssign'];
}
?>