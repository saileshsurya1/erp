<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../finance/dbFunctions.php';
$db = new Dbfunctions($con);

// echo 'dkdkdkd';exit;

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id) && isset($_GET['id'])) {
    $data = (object) $_POST;
}

if (empty($data->id)) {
    $headers = getallheaders();
    if (isset($headers['id'])) {
        $data = (object) ['id' => $headers['id']];
    }
}

$response = [
    "status" => 400,
    "data" => [],
    "message" => "Request (id) is required"
];



if (!empty($data->id)) {
    $id = (int)$data->id;
    // Get main payment request record
    $query = mysqli_query($con, "SELECT x.*, y.organisation FROM exp_payment_request x LEFT JOIN prj_organisation y ON (x.prj_org_id = y.id)  WHERE x.id='$id'");
    if (!$query || mysqli_num_rows($query) == 0) {
        echo json_encode(["status" => "error", "message" => "Record not found"]);
        exit;
    }

    $fetch = mysqli_fetch_object($query);

    // Department
    $orgname  =  $fetch->organisation;
    $orgId = $fetch->prj_org_id;
    $department = "NA";
    if ($fetch->dept_id != 0) {
        $dptnmquery = mysqli_query($con, "SELECT id, dept_name FROM hr_department WHERE id='$fetch->dept_id'");
        if ($dptnmquery && mysqli_num_rows($dptnmquery) > 0) {
            $dpt = mysqli_fetch_object($dptnmquery);
            $department = $dpt->dept_name;
            $department_ID = $dpt->id;
        }
    }

    // Request For Employee Details
    $req_for = ["id" => $fetch->req_for, "name" => "Other", "department" => "NA", "position" => "NA", "reqst_for_empCode" => "NA"];

    $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, d.dept_name   FROM hr_employee_service_register x   JOIN mstr_emp y ON x.emp_name = y.id   JOIN hr_department d ON x.department_id = d.id   WHERE x.ref_id = 0 AND x.emp_name ='$fetch->req_for' AND y.status = '1'  UNION   SELECT x.ref_id, x.position,x.employee_id, y.id, y.fullname AS name, d.dept_name   FROM hr_employee_service_register x   JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id   JOIN hr_department d ON x.department_id = d.id   WHERE x.ref_id <> 0 AND y.id ='$fetch->req_for' AND y.status = '1' ");

    if ($sqlmove && mysqli_num_rows($sqlmove) > 0) {
        $fetchmove = mysqli_fetch_object($sqlmove);
        $req_for["name"] = $fetchmove->name;
        $req_for["department"] = $fetchmove->dept_name;
        $req_for["position"] = $fetchmove->position;
        $req_for["reqst_for_empCode"] = $fetchmove->employee_id;
    }

    // --- Selected project ---
    $project = ["id" => $fetch->project_id, "name" => null];
    if ($fetch->project_id != 0) {
        $p = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
        if ($p && mysqli_num_rows($p) > 0) {
            $project["name"] = mysqli_fetch_object($p)->pname;
        }
    }

    // --- Selected subproject ---
    $sub_project = ["id" => $fetch->sub_project_id, "name" => null];
    if ($fetch->sub_project_id != 0) {
        $sp = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='$fetch->sub_project_id'");
        if ($sp && mysqli_num_rows($sp) > 0) {
            $sub_project["name"] = mysqli_fetch_object($sp)->spname;
        }
    }

    // --- Selected billing milestone ---
    $billing_milestone = ["id" => $fetch->bill_milestone, "name" => null];
    if ($fetch->bill_milestone != 0) {
        $bm = mysqli_query($con, "SELECT sub_bms FROM prj_sub_bms WHERE id='$fetch->bill_milestone'");
        if ($bm && mysqli_num_rows($bm) > 0) {
            $billing_milestone["name"] = mysqli_fetch_object($bm)->sub_bms;
        }
    }

    // --- Selected organisation ---
    $organisation = ["id" => $fetch->prj_org_id, "name" => null];
    if ($fetch->prj_org_id != 0) {
        $org = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='$fetch->prj_org_id'");
        if ($org && mysqli_num_rows($org) > 0) {
            $organisation["name"] = mysqli_fetch_object($org)->organisation;
        }
    }

    // Expenditure details
    $expenditure = [];
    $expenditureQuery = mysqli_query($con, "SELECT amount, description FROM exp_expenditure WHERE payreq_id='$fetch->id'");
    while ($row = mysqli_fetch_object($expenditureQuery)) {
        $expenditure[] = [
            "amount" => $row->amount,
            "description" => $row->description
        ];
    }



    $nm =  $fetch->req_for;

    $sql = "SELECT crdt_amt_spcl from prj_credit_lmt_empl where emp_name_spcl=$nm and `second_is_approve`='1' ORDER BY `id` DESC LIMIT 1";
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_object($res);
        $crdlmt = $row->crdt_amt_spcl;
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

        $sql1 = "SELECT * FROM prj_credit_lmt_empl WHERE '$expyr'>=`s_period` AND `second_is_approve`='1' ORDER BY `id` DESC LIMIT 1";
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
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending  FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE FIND_IN_SET(a.expense_reasons, '$subtypes') AND a.expense_reasons_subgroup = '$nm'  AND b.finl_aprvl !=2 AND b.`id`!=$id GROUP BY a.expense_reasons_subgroup");
    if ($sqJrnalExpReq) {
        $res = mysqli_fetch_object($sqJrnalExpReq);
        $ReqPendingAmountJrnlExp = ($res && isset($res->sum_for_pending)) ? $res->sum_for_pending : '0.0';
    } else {
        $ReqPendingAmountJrnlExp = '0.0'; // Default in case of error
    }

    // Expense Payemnet Request amount but not approve 
    function calculateExpTotalAmounts($con, $nm, $id)
    {
        $totalExpApprovedAmount = 0.0;
        $totalExpPendingAmount = 0.0;

        $reqstExpQuery = "SELECT b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars ,b.is_approve_show AS approvestatus FROM exp_payment_request b WHERE b.req_for=$nm  AND b.`id`!=$id AND b.is_approve_show!='6'";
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

    $expTotals = calculateExpTotalAmounts($con, $nm, $id);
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
    $cust_id = $fetch->req_for;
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

    if ($bal > 0) {
        $baltype = "Credit";
    } elseif ($bal < 0) {
        $baltype = "Debit";
    } else {
        $baltype = "";
    }

    $famnt = 0; // Initialize famnt

    if ($bal == 0.00) {
        $famnt = $crd_limit - $calculatedValueInpsAmt;
    } elseif ($baltype == "Debit") {
        $chkamnt = $crd_limit + $bal;
        $famnt = $chkamnt - $calculatedValueInpsAmt;
    } elseif ($baltype == "Credit") {
        $chkamnt = $crd_limit + $bal;
        $famnt = $chkamnt - $calculatedValueInpsAmt;
    }

    // --- Assigning values to variables for the front end ---

    // These are the values you would use to build the response string
    $inprogamnt = $calculatedValueInpsAmt;
    $pendingtoApprove = $varTotinprocess['TotPendingPayReq'];
    $bankimport = $calculatedValue;
    $pendingtoAsignDtls = $varTotinprocess['TotPendingPayAssign'];
    $avalamnt = $famnt;


    // Response
    $response = [
        "status" => "success",
        "data" => [
            "id" => $fetch->id,
            "req_by_emp_code" => $fetch->req_by_emp_code,
            "req_by_emp_ID" => $fetch->req_by,
            "req_for" => $req_for,
            "dr_cr_balnc" => $fetch->dr_cr_balnc,
            "credit_limit" => $fetch->credit_limit,
            "req_time" => $fetch->req_time,
            "dept_name" => $department_ID,
            "amounts" => $expenditure,
            "total_amount" => $fetch->total_amount,
            // Only selected values (no options)
            "project" => $project,
            "sub_project" => $sub_project,
            "billing_milestone" => $billing_milestone,
            "organisation" => $orgname,
            "organisationId" => $orgId,
            // On load calculation values
            "inprogamnt" => $inprogamnt,
            "pendingtoApprove" => $pendingtoApprove,
            "bankimport" => $bankimport,
            "pendingtoAsignDtls" => $pendingtoAsignDtls,
            "avalamnt" => $avalamnt,
            "purpose_data" => $fetch->purpose,
        ]
    ];

}
    echo json_encode($response, JSON_PRETTY_PRINT);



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
