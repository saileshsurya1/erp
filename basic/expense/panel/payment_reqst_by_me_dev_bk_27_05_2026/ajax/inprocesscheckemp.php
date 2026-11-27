<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include "../dbFunctions.php";
$db = new Dbfunctions($con);
?>
<?php
function getSubtypelinkid($con, $lnkwith)
{
    $stmt = $con->prepare("SELECT id FROM fin_grouping_subtype WHERE lnkwith LIKE ?");
    if (!$stmt) {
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
    return implode(',', $subtypeIds);
}

if (isset($_POST['s_nm'])) {
    $nm = $_POST['s_nm'];
    $sql = "SELECT * from hr_assign_department where empname_id=$nm";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_object($res);
        $empcode = $row->emp_cre_id;
        $dept = $row->department_id;
    } else {
        $empcode = "NA";
        $dept = "NA";
    }
    $deptquery = mysqli_query($con, "SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$nm' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$nm')");
    $fetchdept = mysqli_fetch_object($deptquery);
    $dptnmquery = mysqli_query($con, "SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
    $fetchdptnm = mysqli_fetch_object($dptnmquery);
    $department = $fetchdptnm->dept_name;
    echo $empcode . '*' . $department . '*' . $fetchdept->department_id;
}
?>

<?php
if (isset($_POST['actoid'])) {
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

    // Inprocess Amount Calculation
    $bene_id = $nm;
    $lnkwith = 'mstr_emp';
    $subtypes = getSubtypelinkid($con, $lnkwith); // ['2','4']
    //echo $subtypes;

    // Sreedhar Code below 
    $totalInprocessAmount = 0;
    $TotalPendingRequest = 0;
    $totalApprvPmtRequest = 0;
    $bankingImportPending = 0;
    $totAssignPendingAmnt = 0;
    $totAssignAmount = 0;
    $expensePendingReq = 0;
    $JournExpPendingReq = 0;
    $AdjustmentPendingReq = 0;
    $OtherpaymentPenReq = 0;

    // TestingPurposeVarible
    $TESTtotalApvofOther = 0;
    $TestTotalAssignOther = 0;
    $TESTtotalApvofExp = 0;
    $TestTotalAssignExp = 0;

    // Journal Expense amount but not approved
    $sqJrnalExpReq = mysqli_query($con, "SELECT SUM(a.amount) AS sum_for_pending FROM exp_journal_expenditure a  INNER JOIN exp_journal_entry b ON b.id = a.journal_id  WHERE FIND_IN_SET(a.expense_reasons, '$subtypes') AND a.expense_reasons_subgroup = '$nm'  AND b.finl_aprvl IN ('0', '3', '9') GROUP BY a.expense_reasons_subgroup");

    if ($sqJrnalExpReq && $res = mysqli_fetch_assoc($sqJrnalExpReq)) {
        $JournExpPendingReq = $res['sum_for_pending'] ?? 0.0;
    }

    // Adjustment Entry amount but not approved
    $reqstAdjustQuery = mysqli_query($con, "SELECT SUM(b.dbt) AS total_amount FROM adjustment_entry a  RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id  WHERE a.status NOT IN ('1', '6') AND b.dc_typ = 1 AND FIND_IN_SET(b.inv_typ, '$subtypes')  AND b.nm = '$nm' GROUP BY b.nm");

    if ($reqstAdjustQuery && $row = mysqli_fetch_assoc($reqstAdjustQuery)) {
        $AdjustmentPendingReq = $row['total_amount'] ?? 0.0;
    }

    // Other payment Request
    $otherpayreqQuery = mysqli_query($con, "SELECT a.payreq_amt AS total_amount, a.payreq_dt AS createdDate, a.payreq_status AS aprvlStatis FROM fin_all_pay_request a  INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id WHERE a.request_for LIKE 'Others' AND b.prtclr = '$nm' AND a.payreq_status !='6'  AND FIND_IN_SET(b.othrhead, '$subtypes')");

    if ($otherpayreqQuery) {
        while ($row = mysqli_fetch_object($otherpayreqQuery)) {
            if ($row->aprvlStatis != '1') {
                $OtherpaymentPenReq += $row->total_amount;
            } elseif ($row->aprvlStatis == '1' && $row->createdDate > '2024-01-01') {
                $TESTtotalApvofOther += $row->total_amount; // this varibale only for testing purpose / Debug Purpose
                $totalApprvPmtRequest += $row->total_amount;
            }
        }
    }

    // Expense payment Request
    $exppayreqQuery = mysqli_query($con, "SELECT b.total_amount, b.created_on AS createdDate, b.is_approve_show AS aprvlStatis   FROM exp_payment_request b WHERE b.req_for='$nm' AND b.is_approve_show !='6'");

    if ($exppayreqQuery) {
        while ($row = mysqli_fetch_object($exppayreqQuery)) {
            if ($row->aprvlStatis != '1') {
                $expensePendingReq += $row->total_amount;
            } elseif ($row->aprvlStatis == '1' && $row->createdDate > '2024-01-01') {
                $TESTtotalApvofExp += $row->total_amount; // this varibale only for testing purpose / Debug Purpose
                $totalApprvPmtRequest += $row->total_amount;
            }
        }
    }


    $TotalPendingRequest = $expensePendingReq + $JournExpPendingReq + $AdjustmentPendingReq + $OtherpaymentPenReq;

    $TotalPendingRequestDetails = '|  exp - ' . $expensePendingReq . ' , Journal -. ' . $JournExpPendingReq . ' , Adjustment  -. ' . $AdjustmentPendingReq . ' , Other  -. ' . $OtherpaymentPenReq;

    // Other payment Entry Calculation
    $otherPaymentEntrySql = mysqli_query($con, "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber, x.pay_approval_stat AS aprvlStatus, y.pay_rqst_id AS ReqId, y.paid_othr_amt AS assignAmount  FROM fin_payment_entry x  INNER JOIN fin_payment_entry_others y ON x.id = y.payent_id  INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id  WHERE x.trnscto LIKE 'Others' AND FIND_IN_SET(y.othrhd, '$subtypes') AND y.particlr='$nm'  AND x.trnsc_type LIKE 'Debit' AND x.pay_approval_stat NOT IN ('3','6')");

    if ($otherPaymentEntrySql) {
        while ($row = mysqli_fetch_object($otherPaymentEntrySql)) {
            if ($row->aprvlStatus != '2') {
                $totAssignPendingAmnt += $row->assignAmount;
            }
            if ($row->trnsctionDate > '2024-01-01' && ((!empty($row->ReqNumber)) || (!empty($row->ReqId) && $row->ReqId != '0'))) {
                $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '{$row->ReqId}' OR pr_num = '{$row->ReqNumber}'";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                    if ($resCheck->payreq_dt > '2024-01-01') {
                        $TestTotalAssignOther += $row->assignAmount; // this varibale only for testing purpose / Debug Purpose
                        $totAssignAmount += $row->assignAmount;
                    }
                }
            }
        }
    }

    // Expense payment Entry Calculation
    $ExpPayementEntrySql = mysqli_query($con, "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber, x.pay_approval_stat AS aprvlStatus, y.pay_rqst_id AS ReqId, y.paid_exp_amt AS assignAmount FROM fin_payment_entry x INNER JOIN fin_payment_entry_expense y ON x.id = y.payent_id INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id WHERE y.expns_for='$nm' AND x.trnsc_type LIKE 'Debit' AND x.pay_approval_stat NOT IN ('3','6')");

    if ($ExpPayementEntrySql) {
        while ($row = mysqli_fetch_object($ExpPayementEntrySql)) {
            if ($row->aprvlStatus != '2') {
                $totAssignPendingAmnt += $row->assignAmount;
            }
            if ($row->trnsctionDate > '2024-01-01' && ((!empty($row->ReqNumber)) || (!empty($row->ReqId) && $row->ReqId != '0'))) {
                $sqlCheck = "SELECT req_time FROM exp_payment_request WHERE id = '{$row->ReqId}' OR req_no = '{$row->ReqNumber}'";
                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                    if ($resCheck->req_time > '2024-01-01') {
                        $TestTotalAssignExp += $row->assignAmount; // this varibale only for testing purpose / Debug Purpose
                        $totAssignAmount += $row->assignAmount;
                    }
                }
            }
        }
    }

    $bankingImportPending = max(0, $totalApprvPmtRequest - $totAssignAmount);
    $totalInprocessAmount = $TotalPendingRequest + $totAssignPendingAmnt + $bankingImportPending;
    // End of Sreedhar code Above

    $testingSendExp = 'Total Expense payment Approved after (2024) -' . $TESTtotalApvofExp . ' , And Total Assign having status  (0,1,2) -. ' . $TestTotalAssignExp;
    $testingSendOth = 'Total Other payment Approved after (2024) -' . $TESTtotalApvofOther . ' , And Total Assign Having status (0,1,2) -. ' . $TestTotalAssignOther;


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

    echo $crd_limit . '*' . $bal . '*' . $totalInprocessAmount . '*' . $TotalPendingRequest . '*' . $bankingImportPending . '*' . $totAssignPendingAmnt . '*' . $testingSendExp . '*' . $testingSendOth . '*' . $TotalPendingRequestDetails;
}
?>