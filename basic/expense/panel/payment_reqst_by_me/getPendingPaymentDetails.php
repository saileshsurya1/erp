<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>

<?php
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


if (isset($_POST['action']) && isset($_POST['cust_id'])) {
    $action = $_POST['action'];
    $cust_id = $_POST['cust_id'];


    $lnkwith = 'mstr_emp';
    $subtypes = getSubtypelinkid($con, $lnkwith);
    $array = explode(',', $subtypes);
    $array[] = 38;
    $subtypes2 = implode(',', $array);
    $query = "";

    if ($action == 'PPRAINP') {
        $query = "SELECT * FROM (
                SELECT 2 AS type, b.id, b.req_no AS invoice_no, b.total_amount AS PendingAmt, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars, e.fullname AS req_by, b.is_approve_show AS approvestatus,b.stg_count_progrs AS approvalstg,b.prj_org_id,b.sub_project_id,b.created_by 
                FROM exp_payment_request b LEFT JOIN mstr_emp e ON e.id = b.req_by WHERE b.req_for = '$cust_id' AND b.is_approve_show NOT IN ('1', '6')
                
                UNION ALL
            
                SELECT 5 AS type,a.id,a.adj_no AS invoice_no,b.dbt AS PendingAmt,a.entry_date AS createddate,b.inv_typ AS invtype,b.nm AS particulars,e.fullname AS req_by,a.status AS approvestatus,a.stageNo AS approvalstg,b.prj AS prj_org_id,b.subprj AS sub_project_id,b.created_by AS created_by FROM adjustment_entry a  RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id LEFT JOIN mstr_emp e ON e.id = b.nm WHERE a.status NOT IN ('1', '6') AND b.dc_typ = 1  AND FIND_IN_SET(inv_typ , '$subtypes') AND b.nm = '$cust_id' 

                UNION ALL
            
                SELECT 7 AS type,a.id,a.pr_num AS invoice_no,a.payreq_amt AS PendingAmt,a.payreq_dt AS createddate, NULL AS invtype,b.prtclr AS particulars,e.fullname AS req_by, a.payreq_status AS approvestatus,a.current_aprvl_stage AS approvalstg,NULL AS prj_org_id,NULL AS sub_project_id,NULL AS created_by FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp e ON e.id = a.payreq_by_id WHERE a.request_for = 'Others' AND b.prtclr = '$cust_id' AND a.payreq_status NOT IN ('1', '6') AND FIND_IN_SET(b.othrhead, '$subtypes2') 
                UNION ALL
            
                SELECT 8 AS type,NULL AS id,b.ref_no AS invoice_no,SUM(a.amount) AS PendingAmt,MAX(b.dt) AS createddate,NULL AS invtype,a.expense_reasons_subgroup AS particulars,e.fullname AS req_by,b.finl_aprvl AS approvestatus,b.apprvl_stg AS approvalstg, NULL AS prj_org_id, NULL AS sub_project_id, NULL AS created_by FROM exp_journal_expenditure a INNER JOIN exp_journal_entry b ON b.id = a.journal_id LEFT JOIN mstr_emp e ON e.id = b.entered_by WHERE FIND_IN_SET(a.expense_reasons, '$subtypes') AND a.expense_reasons_subgroup = '$cust_id' AND b.finl_aprvl IN ('0', '3', '9') GROUP BY a.expense_reasons_subgroup

            ) AS results ORDER BY createddate ASC";
            


        $result = mysqli_query($con, $query);
        $rows = "";
        if ($result && mysqli_num_rows($result) > 0) {
            $sl_no = 1;
            $total_amount = 0;
            while ($row = mysqli_fetch_assoc($result)) {

                $req_time = date('d-m-y', strtotime($row['createddate']));
                $emp_id = $row['particulars'];
                $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                $emp_result = mysqli_query($con, $emp_query);
                $emp_fullname = "";
                if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                    $emp_row = mysqli_fetch_assoc($emp_result);
                    $emp_fullname = $emp_row['fullname'];
                }

                if ($row['type'] == '2') {
                    $type_display = "Expense";
                    $pay_type_query = "SELECT pay_type,is_approve_show,id,stg_count_progrs,prj_org_id,sub_project_id,created_by,total_amount FROM exp_payment_request WHERE req_no = '{$row['invoice_no']}'";
                    $pay_type_result = mysqli_query($con, $pay_type_query);
                    if ($pay_type_result && mysqli_num_rows($pay_type_result) > 0) {
                        $pay_type_row = mysqli_fetch_assoc($pay_type_result);
                        if ($pay_type_row['pay_type'] == 'Infra') {
                            $type_display .= " (Infra)";
                        } else {
                            $type_display .= " (Payment)";
                        }
                    }
                    $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
                    $menuid = getMenuById($con, $url);
                    $aprvla_mnstatus = $pay_type_row['is_approve_show'];
                    $aprvla_mnstage = $pay_type_row['stg_count_progrs'];
                    $projectid = $pay_type_row['prj_org_id'];
                    $subprjectid = $pay_type_row['sub_project_id'];
                    $requestamt = $pay_type_row['total_amount'];
                    $table = "exp_pyrq_aprvl_rcrd";
                    $fieldname = "exp_pyrq_id";
                    $refid = $pay_type_row['id'];
                    $refcolmn = "approve_status";
                    $empid = $pay_type_row['created_by'];
                    $deptid = getdeptid($con, $empid);
                    $approver_array = [];
                    $employeeid = getapprover($con, $menuid, $aprvla_mnstage, $aprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                    $approver_array[] = $employeeid;
                    if ($aprvla_mnstatus == 0 || $aprvla_mnstatus == 2) {
                        $data = payliststatuswith($con, $menuid, $aprvla_mnstage, $aprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        $color1 = 'color:Red';
                    } else {
                        $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $pay_type_row['id'], $aprvla_mnstatus, 'aprvr_id');
                        $color1 = 'color:Green';
                    }
                } elseif ($row['type'] == '5') {
                    $type_display = "Adjustment";
                    $url = "finance/AdjustmentAll/adjustmentApvList.php";
                    $menuid = getMenuById($con, $url);
                    $adaprvla_mnstatus = $row['approvestatus'];
                    $adaprvla_mnstage = $row['approvalstg'];
                    $projectid = '';
                    $subprjectid = '';
                    $requestamt = '';
                    $table = "adjustment_actn_history";
                    $fieldname = "adj_id";
                    $refid = $row['id'];
                    $refcolmn = "status";
                    $empid = $row['created_by'];
                    $deptid = getdeptid($con, $empid);
                    $approver_array = [];
                    $employeeid = getapprover($con, $menuid, $adaprvla_mnstatus, $adaprvla_mnstage, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                    $approver_array[] = $employeeid;
                    if ($adaprvla_mnstatus == 0 || $adaprvla_mnstatus == 2) {
                        $data = payliststatuswith($con, $menuid, $adaprvla_mnstage, $adaprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        $color1 = 'color:Red';
                    } else {
                        $data = statuswithother($con, 'adjustment_actn_history', 'adj_id', $row['id'], $adaprvla_mnstatus, 'CreatedBy');
                        $color1 = 'color:Green';
                    }
                } elseif ($row['type'] == '7') {
                    $type_display = "Other Payments";
                    $url = "finance/payapproval_others.php";
                    $menuid = getMenuById($con, $url);
                    $adaprvla_mnstatus = $row['approvestatus'];
                    $adaprvla_mnstage = $row['approvalstg'];
                    $projectid = '';
                    $subprjectid = '';
                    $requestamt = '';
                    $table = "fin_payreq_aprvl_msg";
                    $fieldname = "allpayreqid";
                    $refid = $row['id'];
                    $refcolmn = "payreq_status";
                    $empid = $row['pay_request_id'];
                    $deptid = getdeptid($con, $empid);
                    $approver_array = [];
                    $employeeid = getapprover($con, $menuid, $adaprvla_mnstatus, $adaprvla_mnstage, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                    $approver_array[] = $employeeid;
                    if ($adaprvla_mnstatus == 0 || $adaprvla_mnstatus == 2) {
                        $data = payliststatuswith($con, $menuid, $adaprvla_mnstage, $adaprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        $color1 = 'color:Red';
                    } else {
                        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row['id'], $adaprvla_mnstatus, 'stat_msg_by');
                        $color1 = 'color:Green';
                    }
                } else if ($row['type'] == '8') {
                    $type_display = "Journal Expense";
                    $adaprvla_mnstatus = $row['approvestatus'];
                    $adaprvla_mnstage = $row['approvalstg'];
                } else {
                    $type_display = "Unknown";
                }

                $statdtls = $row['approvestatus'];
                $status_label = ""; // Initialize status label variable

                if ($statdtls == 1) {
                    $status_label = "<span style='color: #22ee44;'>Approved</span>";
                } else if ($statdtls == 0) {
                    $status_label = "<span style='color: #f5983b;'>Request Raised</span>";
                } else if ($statdtls == 2) {
                    $status_label = "<span style='color: #0b6ac4;'>Pending</span>";
                } else if ($statdtls == 3) {
                    $status_label = "<span style='color: #f1691a;'>Recheck</span>";
                } else if ($statdtls == 4) {
                    $status_label = "<span style='color: #838b09;'>Hold</span>";
                } else if ($statdtls == 6) {
                    $status_label = "<span style='color: #ff0000f7;'>Reject</span>";
                }



                $rows .= "<tr>
                                <td class='text-center'>" . $sl_no++ . "</td>
                                <td class='text-center'>" . $type_display . "</td>
                                <td class='text-center'>" . $row['invoice_no'] . "</td>
                                <td class='text-center'>" . $emp_fullname . "</td>
                                <td class='text-center'>" . $req_time . "</td>
                                <td class='text-center'>" . $row['req_by'] . "</td>
                                <td class='text-center'>" . '₹ ' . number_format($row['PendingAmt'], 2) . "</td>
                                <td class='text-center'>" . $status_label . "</td>
                                <td class='text-center' style='" . $color1 . "'>" . $data . "</td>
                            </tr>";
                // Accumulate the total amount
                $total_amount += isset($row['PendingAmt']) ? $row['PendingAmt'] : 0;
                $total_amount_str = number_format($total_amount, 2, '.', '');
                $decimal_part = substr($total_amount_str, -3);
                $num = substr($total_amount_str, 0, -3);


                $last3 = substr($num, -3);
                $rest_units = substr($num, 0, -3);
                if ($rest_units != '') {
                    $last3 = ',' . $last3;
                }
                $formatted_amount = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
            }
            $rows .= "<tfoot>
                    <tr class='warning'>
                        <th colspan='8' style='text-align: right; font-weight: bold;'>Grand Total Amount</th>
                        <th style='text-align: center; font-weight: bold;'>₹ " . $formatted_amount . "</th>
                    </tr>
                </tfoot>";
        } else {
            $rows = '<tr><td class="text-center" colspan="8"><b style="color:red;text-align:center">No Record Found!</b></td></tr>';
        }
        echo $rows;
    } else if ($action == 'REPPAMT') {
        $total_amount = 0;

        $sql = "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber,y.expns_for AS particulars, x.pay_approval_stat AS aprvlStatus, y.pay_rqst_id AS ReqId, y.paid_exp_amt AS assignAmount FROM fin_payment_entry x INNER JOIN fin_payment_entry_expense y ON x.id = y.payent_id INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id WHERE y.expns_for='$cust_id' AND x.trnsc_type LIKE 'Debit' AND x.pay_approval_stat NOT IN ('2','3','6')";
        $sqAssignEnt = mysqli_query($con, $sql);
        $amounts = 0;
        $i = 1;
        if ($sqAssignEnt) {
            $recordFound = false;
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->assignAmount;
                $PayRequestNum = $res->ReqNumber;
                $PayRequestId = $res->ReqId;
                $AssignStatus = $res->aprvlStatus;
                $BankTranscDate = $res->trnsctionDate;
                $req_byemp_fullname = "";
                if ($PayRequestId != '0' && $PayRequestId != '') {
                    $sqlCheck = "SELECT req_by FROM exp_payment_request WHERE id = '$PayRequestId' OR req_no = '$PayRequestNum'";
                    $sqlCheckResult = mysqli_query($con, $sqlCheck);
                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                        if ($resCheck->req_by) {
                            $req_by = $resCheck->req_by;
                            $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $req_by";
                            $emp_result = mysqli_query($con, $emp_query);
                            if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                                $emp_row = mysqli_fetch_assoc($emp_result);
                                $req_byemp_fullname = $emp_row['fullname'];
                            }
                        }
                    }
                }

                $emp_id = $res->particulars;
                $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                $emp_result = mysqli_query($con, $emp_query);
                $emp_fullname = "";
                if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                    $emp_row = mysqli_fetch_assoc($emp_result);
                    $emp_fullname = $emp_row['fullname'];
                }
                $BankTranscDateFormatted = date('d-m-y', strtotime($BankTranscDate));

                $statdtls = $AssignStatus;
                $status_label = ""; // Initialize status label variable
                if ($statdtls == 1) {
                    $status_label = "<span style='color: #0ba825;'>Pending for Confirmation Assign</span>";
                } else if ($statdtls == 0) {
                    $status_label = "<span style='color: #f5983b;'>Pending for Inistial Assign</span>";
                } else if ($statdtls == 2) {
                    $status_label = "<span style='color: #0b6ac4;'>Pending for Final Assign</span>";
                } else if ($statdtls == 3) {
                    $status_label = "<span style='color: #ff0000f7;'>Reject Assign</span>";
                }

                if (empty($PayRequestNum)) $PayRequestNum =  'Not Available';
                if (empty($emp_fullname)) $emp_fullname =  'Not Available';

                $amounts += $PaidAmnt; ?>
                <tr>
                    <td class="text-center"><?php echo $i; ?></td>
                    <td class="text-center"><?php echo "Expense"; ?></td>
                    <td class="text-center"><?php echo $PayRequestNum; ?></td>
                    <td class="text-center"><?php echo $emp_fullname; ?></td>
                    <td class="text-center"><?php echo $BankTranscDateFormatted; ?></td>
                    <td class="text-center"><?php echo $req_byemp_fullname; ?></td>
                    <td class="text-center"><?php echo $PaidAmnt; ?></td>
                    <td class="text-center"><?php echo $status_label; ?></td>
                </tr>
                <?php
                $i++;
            }
        }

        $sql = "SELECT z.transac_dt AS trnsctionDate, x.preqnum AS ReqNumber, x.pay_approval_stat AS aprvlStatus,y.particlr, y.pay_rqst_id AS ReqId, y.paid_othr_amt AS assignAmount  FROM fin_payment_entry x  INNER JOIN fin_payment_entry_others y ON x.id = y.payent_id  INNER JOIN fin_banking_imports z ON x.bnkimprt_id = z.id  WHERE x.trnscto LIKE 'Others' AND FIND_IN_SET(y.othrhd, '$subtypes2') AND y.particlr='$cust_id'  AND x.trnsc_type LIKE 'Debit' AND x.pay_approval_stat NOT IN ('2','3','6')";
        $sqAssignEnt = mysqli_query($con, $sql);
  
        if ($sqAssignEnt) {
            $recordFound = false;
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->assignAmount;
                $PayRequestNum = $res->ReqNumber;
                $PayRequestId = $res->ReqId;
                $AssignStatus = $res->aprvlStatus;
                $BankTranscDate = $res->trnsctionDate;
                $emp_id = $res->particlr;

               
                $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                $emp_result = mysqli_query($con, $emp_query);
                $emp_fullname = "";
                if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                    $emp_row = mysqli_fetch_assoc($emp_result);
                    $emp_fullname = $emp_row['fullname'];
                }

                $req_by = $res->req_by;
                $req_by = "NA";
                if (!empty($PayRequestNum)) {
                    $sqlPayRequest = "SELECT payreq_by_id FROM fin_all_pay_request WHERE pr_num = '$PayRequestNum'";
                    $resultPayRequest = mysqli_query($con, $sqlPayRequest);

                    if ($resultPayRequest && mysqli_num_rows($resultPayRequest) > 0) {
                        $payRequestRow = mysqli_fetch_assoc($resultPayRequest);
                        $payreq_by_id = $payRequestRow['payreq_by_id'];

                        $sqlEmp = "SELECT fullname FROM mstr_emp WHERE id = $payreq_by_id";
                        $resultEmp = mysqli_query($con, $sqlEmp);
                        if ($resultEmp && mysqli_num_rows($resultEmp) > 0) {
                            $empRow = mysqli_fetch_assoc($resultEmp);
                            $req_by = $empRow['fullname'];
                        }
                    }
                }
                $BankTranscDateFormatted = date('d-m-y', strtotime($BankTranscDate));
                $amounts += $PaidAmnt;

                $statdtls = $AssignStatus;
                $status_label = "";
                if ($statdtls == 1) {
                    $status_label = "<span style='color: #0a8f20;'>Pending for Confirmation Assign</span>";
                } else if ($statdtls == 0) {
                    $status_label = "<span style='color: #f5983b;'>Pending for Inistial Assign</span>";
                } else if ($statdtls == 2) {
                    $status_label = "<span style='color: #0b6ac4;'>Pending for Final Assign</span>";
                } else if ($statdtls == 3) {
                    $status_label = "<span style='color: #ff0000f7;'>Reject Assign</span>";
                } ?>
                    <tr>
                        <td class="text-center"><?php echo $sl_no++; ?></td>
                        <td class="text-center"><?php echo 'Other Payment Request'; ?></td>
                        <td class="text-center"><?php echo $PayRequestNum; ?></td>
                        <td class="text-center"><?php echo $emp_fullname; ?></td>
                        <td class="text-center"><?php echo $BankTranscDateFormatted; ?></td>
                        <td class="text-center"><?php echo $req_by; ?></td>
                        <td class="text-center"><?php echo $PaidAmnt; ?></td>
                        <td class="text-center"><?php echo $status_label; ?></td>
                    </tr>
                <?php
                        }
                    }

        echo "  <tfoot>
                <tr class='warning'>
                    <th colspan='7' style='text-align: right; font-weight: bold;'>Grand Total Amount</th>
                    <th style='text-align: center; font-weight: bold;'>₹ " . $amounts . "</th>
                </tr>
            </tfoot>";
    } else if ($action == 'PBNK-E') {
        $totalAmount = 0;
        $i = 0;

        // Query to get expenses
        $sqlBnkimpExpense = mysqli_query($con, " SELECT  'Expense' AS request_for,  a.id AS pmtRqId,  a.req_no AS pr_num,  a.req_for AS pmtFor,  a.project_id,  a.sub_project_id,  a.is_approve_show,  a.total_amount AS payreq_amt,  a.req_by AS payreq_by_id,  a.created_on AS payreq_dt,  m.fullname AS payreq_by_fullname, e.fullname AS req_for_name FROM exp_payment_request a  LEFT JOIN mstr_emp m ON m.id = a.req_by LEFT JOIN mstr_emp e ON e.id = a.req_for WHERE a.is_approve_show = '1' AND a.created_on > '2024-01-01'  AND a.req_for = '$cust_id'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x  WHERE a.req_no = x.preqnum  AND x.pay_approval_stat NOT IN ('3','6') )  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_expense y  INNER JOIN fin_payment_entry u ON u.id = y.payent_id  WHERE a.id = y.pay_rqst_id   AND u.pay_approval_stat NOT IN ('3','6') )");

        if ($sqlBnkimpExpense) {
            while ($row = mysqli_fetch_assoc($sqlBnkimpExpense)) {
                $i++;
                $totalAmount += $row['payreq_amt']; ?>
                <tr>
                    <td class='text-center'><?php echo $i; ?></td>
                    <td class='text-center'><?php echo $row['request_for']; ?></td>
                    <td class='text-center'><?php echo $row['pr_num']; ?></td>
                    <td class='text-center'><?php echo $row['req_for_name']; ?></td>
                    <td class='text-center'><?php echo date("d-m-Y", strtotime($row['payreq_dt'])); ?></td>
                    <td class='text-center'><?php echo $row['payreq_by_fullname']; ?></td>
                    <td class='text-center'><?php echo number_format($row['payreq_amt'], 2, '.', ''); ?></td>
                </tr>
            <?php
            }
        }

        // Query to get Other Requests
        $sqlBnkimpOthr = mysqli_query($con, "SELECT  a.pay_request_id,  a.pr_num,  a.payreq_dt,  a.request_for,  a.payreq_amt,  b.id,  b.othrhead,  b.prtclr,  b.reqst_amt AS FromOthReqAmt,  m.fullname AS payreq_by_fullname, e.fullname AS req_for_name FROM fin_all_pay_request a  INNER JOIN fin_payment_request_others b ON a.pay_request_id = b.payreq_id  LEFT JOIN mstr_emp m ON m.id = a.payreq_by_id LEFT JOIN mstr_emp e ON e.id = b.prtclr WHERE a.request_for LIKE 'Others'  AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01'  AND FIND_IN_SET(b.othrhead, '$subtypes2')  AND b.prtclr = '$cust_id'   AND a.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x  WHERE a.pr_num = x.preqnum  AND x.pay_approval_stat NOT IN ('3','6') )  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y  INNER JOIN fin_payment_entry u ON u.id = y.payent_id  WHERE a.pay_request_id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') )");

        if ($sqlBnkimpOthr) {
            while ($row = mysqli_fetch_assoc($sqlBnkimpOthr)) {
                $i++;
                $totalAmount += $row['payreq_amt']; ?>
                <tr>
                    <td class='text-center'><?php echo $i; ?></td>
                    <td class='text-center'><?php echo $row['request_for']; ?></td>
                    <td class='text-center'><?php echo $row['pr_num']; ?></td>
                    <td class='text-center'><?php echo $row['req_for_name']; ?></td>
                    <td class='text-center'><?php echo date("d-m-Y", strtotime($row['payreq_dt'])); ?></td>
                    <td class='text-center'><?php echo $row['payreq_by_fullname']; ?></td>
                    <td class='text-center'><?php echo number_format($row['payreq_amt'], 2, '.', ''); ?></td>
                </tr> 
                <?php
            }
        }

        if ($i == 0) {
            echo "<tr><td colspan='7' class='text-center text-danger'> There is no data found </td></tr>";
        } else {
            echo "<tr><td colspan='6' class='text-right text-danger'> Total Amount </td>";
            echo "<td  class='text-center text-danger'> " . number_format($totalAmount, 2, '.', '') . "</td></tr>";
        }
    }
}
?>