<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../../config.php';
include_once '../../../approvalmatrixfunction.php';

$data = json_decode(file_get_contents("php://input"));
function getSubtypelinkid($con, $lnkwith)
{
    $sql = "SELECT id FROM fin_grouping_subtype WHERE lnkwith = ?";
    $stmt = $con->prepare($sql);

    if (!$stmt) {
        return ""; 
    }

    $stmt->bind_param("s", $lnkwith);

    if (!$stmt->execute()) {
        $stmt->close();
        return "";
    }

    $result = $stmt->get_result();
    $subtypeIds = [];
    while ($row = $result->fetch_assoc()) {
        $subtypeIds[] = $row['id'];
    }
    $stmt->close();

    if (!empty($subtypeIds)) {
        return implode(',', $subtypeIds);
    } else {
        return "";
    }
}

if (isset($data->code) && isset($data->cust_id)) {
    $action = $data->code;
    $cust_id = $data->cust_id;

    $lnkwith   = 'mstr_emp';
    $subtypes  = getSubtypelinkid($con, $lnkwith);

    $allList = [];

    if ($action == 'p1') {
        $query = "SELECT * FROM (
                SELECT 2 AS type, b.id, b.req_no AS invoice_no, b.total_amount AS PendingAmt, b.created_on AS createddate, 
                       NULL AS invtype, b.req_for AS particulars, e.fullname AS req_by, b.is_approve_show AS approvestatus,
                       b.stg_count_progrs AS approvalstg,b.prj_org_id,b.sub_project_id,b.created_by 
                FROM exp_payment_request b 
                LEFT JOIN mstr_emp e ON e.id = b.req_by 
                WHERE b.req_for = '$cust_id' AND b.is_approve_show NOT IN ('1', '6')
                
                UNION ALL
                
                SELECT 5 AS type,a.id,a.adj_no AS invoice_no,b.dbt AS PendingAmt,a.entry_date AS createddate,
                       b.inv_typ AS invtype,b.nm AS particulars,e.fullname AS req_by,a.status AS approvestatus,
                       a.stageNo AS approvalstg,b.prj AS prj_org_id,b.subprj AS sub_project_id,b.created_by AS created_by 
                FROM adjustment_entry a  
                RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id 
                LEFT JOIN mstr_emp e ON e.id = b.nm 
                WHERE a.status NOT IN ('1', '6') AND b.dc_typ = 1  
                AND FIND_IN_SET(inv_typ , '$subtypes') 
                AND b.nm = '$cust_id' 

                UNION ALL

                SELECT 7 AS type,a.id,a.pr_num AS invoice_no,a.payreq_amt AS PendingAmt,a.payreq_dt AS createddate, 
                       NULL AS invtype,b.prtclr AS particulars,e.fullname AS req_by, a.payreq_status AS approvestatus,
                       a.current_aprvl_stage AS approvalstg,NULL AS prj_org_id,NULL AS sub_project_id,NULL AS created_by 
                FROM fin_all_pay_request a 
                INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id 
                LEFT JOIN mstr_emp e ON e.id = a.payreq_by_id 
                WHERE a.request_for = 'Others' 
                AND b.prtclr = '$cust_id' 
                AND a.payreq_status NOT IN ('1', '6') 
                AND FIND_IN_SET(b.othrhead, '$subtypes') 

                UNION ALL

                SELECT 8 AS type,NULL AS id,b.ref_no AS invoice_no,SUM(a.amount) AS PendingAmt,MAX(b.dt) AS createddate,
                       NULL AS invtype,a.expense_reasons_subgroup AS particulars,e.fullname AS req_by,
                       b.finl_aprvl AS approvestatus,b.apprvl_stg AS approvalstg, 
                       NULL AS prj_org_id, NULL AS sub_project_id, NULL AS created_by 
                FROM exp_journal_expenditure a 
                INNER JOIN exp_journal_entry b ON b.id = a.journal_id 
                LEFT JOIN mstr_emp e ON e.id = b.entered_by 
                WHERE FIND_IN_SET(a.expense_reasons, '$subtypes') 
                AND a.expense_reasons_subgroup = '$cust_id' 
                AND b.finl_aprvl IN ('0', '3', '9') 
                GROUP BY a.expense_reasons_subgroup
            ) AS results ORDER BY createddate ASC";

        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $req_time = date('d-m-Y', strtotime($row['createddate']));

                // resolve employee fullname
                $emp_fullname = "";
                if (!empty($row['particulars'])) {
                    $emp_id = $row['particulars'];
                    $emp_query = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id'");
                    if ($emp_query && mysqli_num_rows($emp_query) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_query);
                        $emp_fullname = $emp_row['fullname'];
                    }
                }

                // default values
                $type_display = "Unknown";
                $status_label = "";
                $approval_details = "";

                // approval status label
                $statdtls = $row['approvestatus'];
                if ($statdtls == 1) $status_label = "Approved";
                elseif ($statdtls == 0) $status_label = "Request Raised";
                elseif ($statdtls == 2) $status_label = "Pending";
                elseif ($statdtls == 3) $status_label = "Recheck";
                elseif ($statdtls == 4) $status_label = "Hold";
                elseif ($statdtls == 6) $status_label = "Reject";

                if ($row['type'] == '2') { // Expense
                    $type_display = "Expense";
                    $pay_type_query = mysqli_query($con, "SELECT pay_type,is_approve_show,id,stg_count_progrs,prj_org_id,sub_project_id,created_by,total_amount 
                                                     FROM exp_payment_request WHERE req_no = '{$row['invoice_no']}'");
                    if ($pay_type_query && mysqli_num_rows($pay_type_query) > 0) {
                        $pay_type_row = mysqli_fetch_assoc($pay_type_query);
                        $type_display .= ($pay_type_row['pay_type'] == 'Infra') ? " (Infra)" : " (Payment)";

                        $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                        $menuid = getMenuById($con, $url);

                        $aprvla_mnstatus = $pay_type_row['is_approve_show'];
                        $aprvla_mnstage  = $pay_type_row['stg_count_progrs'];
                        $projectid       = $pay_type_row['prj_org_id'];
                        $subprjectid     = $pay_type_row['sub_project_id'];
                        $requestamt      = $pay_type_row['total_amount'];
                        $refid           = $pay_type_row['id'];
                        $empid           = $pay_type_row['created_by'];
                        $deptid          = getdeptid($con, $empid);

                        if ($aprvla_mnstatus == 0 || $aprvla_mnstatus == 2) {
                            $approval_details = payliststatuswith($con, $menuid, $aprvla_mnstage, $aprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        } else {
                            $approval_details = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $aprvla_mnstatus, 'aprvr_id');
                        }
                    }
                } elseif ($row['type'] == '5') { // Adjustment
                    $type_display = "Adjustment";
                    $url = "finance/AdjustmentAll/adjustmentApvList.php";
                    $menuid = getMenuById($con, $url);
                    $aprvla_mnstatus = $row['approvestatus'];
                    $aprvla_mnstage  = $row['approvalstg'];
                    $refid           = $row['id'];
                    $empid           = $row['created_by'];
                    $deptid          = getdeptid($con, $empid);

                    if ($aprvla_mnstatus == 0 || $aprvla_mnstatus == 2) {
                        $approval_details = payliststatuswith($con, $menuid, $aprvla_mnstage, $aprvla_mnstatus, '', '', $deptid, '', $empid);
                    } else {
                        $approval_details = statuswithother($con, 'adjustment_actn_history', 'adj_id', $refid, $aprvla_mnstatus, 'CreatedBy');
                    }
                } elseif ($row['type'] == '7') { // Other Payments
                    $type_display = "Other Payments";
                    $url = "finance/payapproval_others.php";
                    $menuid = getMenuById($con, $url);
                    $aprvla_mnstatus = $row['approvestatus'];
                    $aprvla_mnstage  = $row['approvalstg'];
                    $refid           = $row['id'];
                    $empid           = $row['created_by'];
                    $deptid          = getdeptid($con, $empid);

                    if ($aprvla_mnstatus == 0 || $aprvla_mnstatus == 2) {
                        $approval_details = payliststatuswith($con, $menuid, $aprvla_mnstage, $aprvla_mnstatus, '', '', $deptid, '', $empid);
                    } else {
                        $approval_details = statuswithother($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $refid, $aprvla_mnstatus, 'stat_msg_by');
                    }
                } elseif ($row['type'] == '8') { // Journal Expense
                    $type_display = "Journal Expense";
                    $approval_details = ""; // if needed can extend same logic
                }

                $allList[] = [
                    "id"             => $row['id'],
                    "type"           => $type_display,
                    "invoice_no"     => $row['invoice_no'],
                    "emp_fullname"   => $emp_fullname,
                    "request_date"   => $req_time,
                    "req_by"         => $row['req_by'],
                    "request_amt"    => (float)$row['PendingAmt'],
                    "status"         => $status_label,
                    "approval_stage" => $row['approvalstg'],
                    "approval_with"  => $approval_details 
                ];
                $total_amount += isset($row['PendingAmt']) ? $row['PendingAmt'] : (isset($row['cr']) ? $row['cr'] : 0);
            }
            // Accumulate the total amount
            
            $total_amount_str = number_format($total_amount, 2, '.', '');
            $decimal_part = substr($total_amount_str, -3); 
            $num = substr($total_amount_str, 0, -3); 

            
            $last3 = substr($num, -3); 
            $rest_units = substr($num, 0, -3);
            if ($rest_units != '') {
                $last3 = ',' . $last3;
            }
            $formatted_amount = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
            $response = ["status" => 200, "list" => $allList, "total_amount" => $total_amount,"message" => "records found"];
        } else {
            $response = ["status" => 204, "list" => [], "message" => "No records found"];
        }
    }


    //ACTION REPPAMT 
    else if ($action == 'p3') {
        $total_amount = 0;
        $allList = [];

        // Expense Assignments
        $sql = "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber,y.expns_for AS particulars, 
                       x.pay_approval_stat AS aprvlStatus, y.pay_rqst_id AS ReqId, y.paid_exp_amt AS assignAmount 
                FROM fin_payment_entry x 
                INNER JOIN fin_payment_entry_expense y ON x.id = y.payent_id 
                INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id 
                WHERE y.expns_for='$cust_id' AND x.trnsc_type LIKE 'Debit' AND x.pay_approval_stat NOT IN ('2','3','6')";
        $sqAssignEnt = mysqli_query($con, $sql);

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->assignAmount;
                $PayRequestNum = $res->ReqNumber;
                $AssignStatus = $res->aprvlStatus;
                $BankTranscDateFormatted = date('d-m-y', strtotime($res->trnsctionDate));

                $emp_fullname = "";
                if (!empty($res->particulars)) {
                    $emp_result = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = {$res->particulars}");
                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_result);
                        $emp_fullname = $emp_row['fullname'];
                    }
                }

                $status_label = "";
                if ($AssignStatus == 1) $status_label = "Pending for Confirmation Assign";
                else if ($AssignStatus == 0) $status_label = "Pending for Initial Assign";
                else if ($AssignStatus == 2) $status_label = "Pending for Final Assign";
                else if ($AssignStatus == 3) $status_label = "Reject Assign";

                $allList[] = [
                    "type"       => "Expense",
                    "req_number" => $PayRequestNum ?: "Not Available",
                    "emp_name"   => $emp_fullname ?: "Not Available",
                    "date"       => $BankTranscDateFormatted,
                    "amount"     => (float)$PaidAmnt,
                    "status"     => $status_label
                ];

                $total_amount += $PaidAmnt;
            }
        }

        // Others Assignments
        $sql = "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber, x.pay_approval_stat AS aprvlStatus,
                       y.particlr, y.pay_rqst_id AS ReqId, y.paid_othr_amt AS assignAmount  
                FROM fin_payment_entry x  
                INNER JOIN fin_payment_entry_others y ON x.id = y.payent_id  
                INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id  
                WHERE x.trnscto LIKE 'Others' AND FIND_IN_SET(y.othrhd, '$subtypes') 
                      AND y.particlr='$cust_id' AND x.trnsc_type LIKE 'Debit' 
                      AND x.pay_approval_stat NOT IN ('2','3','6')";
        $sqAssignEnt = mysqli_query($con, $sql);

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->assignAmount;
                $PayRequestNum = $res->ReqNumber;
                $AssignStatus = $res->aprvlStatus;
                $BankTranscDateFormatted = date('d-m-y', strtotime($res->trnsctionDate));

                $emp_fullname = "";
                if (!empty($res->particlr)) {
                    $emp_result = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = {$res->particlr}");
                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_result);
                        $emp_fullname = $emp_row['fullname'];
                    }
                }

                $status_label = "";
                if ($AssignStatus == 1) $status_label = "Pending for Confirmation Assign";
                else if ($AssignStatus == 0) $status_label = "Pending for Initial Assign";
                else if ($AssignStatus == 2) $status_label = "Pending for Final Assign";
                else if ($AssignStatus == 3) $status_label = "Reject Assign";

                $allList[] = [
                    "type"       => "Other Payment Request",
                    "req_number" => $PayRequestNum ?: "Not Available",
                    "emp_name"   => $emp_fullname ?: "Not Available",
                    "date"       => $BankTranscDateFormatted,
                    "amount"     => (float)$PaidAmnt,
                    "status"     => $status_label
                ];

                $total_amount += $PaidAmnt;
            }
        }

        $response = ["status" => 200, "list" => $allList, "total_amount" => $total_amount, "message" => "records found"];
    }

    else if ($action == 'p2') {
        $totalAmount = 0;
        $i = 0;
        $allList = [];

        // Expenses
        $sqlBnkimpExpense = mysqli_query($con, "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num, a.req_for AS pmtFor,
                a.total_amount AS payreq_amt, a.req_by AS payreq_by_id, a.created_on AS payreq_dt, 
                m.fullname AS payreq_by_fullname, e.fullname AS req_for_name 
                FROM exp_payment_request a  
                LEFT JOIN mstr_emp m ON m.id = a.req_by 
                LEFT JOIN mstr_emp e ON e.id = a.req_for 
                WHERE a.is_approve_show = '1' AND a.req_for = '$cust_id'  
                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry x WHERE a.req_no = x.preqnum AND x.pay_approval_stat NOT IN ('3','6'))");

        if ($sqlBnkimpExpense) {
            while ($row = mysqli_fetch_assoc($sqlBnkimpExpense)) {
                $i++;
                $totalAmount += $row['payreq_amt'];

                $allList[] = [
                    "sl_no"          => $i,
                    "request_for"    => $row['request_for'],
                    "req_number"     => $row['pr_num'],
                    "emp_name"       => $row['req_for_name'],
                    "date"           => date("d-m-Y", strtotime($row['payreq_dt'])),
                    "req_by"         => $row['payreq_by_fullname'],
                    "amount"         => (float)$row['payreq_amt']
                ];
            }
        }

        // Others
        $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt,  
                b.prtclr, m.fullname AS payreq_by_fullname, e.fullname AS req_for_name 
                FROM fin_all_pay_request a  
                INNER JOIN fin_payment_request_others b ON a.pay_request_id = b.payreq_id  
                LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id 
                LEFT JOIN mstr_emp e ON e.id = b.prtclr 
                WHERE a.request_for LIKE 'Others' AND a.payreq_status = '1' 
                AND b.prtclr = '$cust_id' 
                AND NOT EXISTS (SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6'))");

        if ($sqlBnkimpOthr) {
            while ($row = mysqli_fetch_assoc($sqlBnkimpOthr)) {
                $i++;
                $totalAmount += $row['payreq_amt'];

                $allList[] = [
                    "sl_no"          => $i,
                    "request_for"    => $row['request_for'],
                    "req_number"     => $row['pr_num'],
                    "emp_name"       => $row['req_for_name'],
                    "date"           => date("d-m-Y", strtotime($row['payreq_dt'])),
                    "req_by"         => $row['payreq_by_fullname'],
                    "amount"         => (float)$row['payreq_amt']
                ];
            }
        }

        if ($i == 0) {
            $response = ["status" => 204, "list" => [], "total_amount" => 0, "message" => "No data found"];
        } else {
            $response = ["status" => 200, "list" => $allList, "total_amount" => $totalAmount, "message" => "records found"];
        }
    }
} else {
    $response = ["status" => 400, "list" => [], "message" => "action and cust_id are required"];
}

echo json_encode($response, JSON_PRETTY_PRINT);
