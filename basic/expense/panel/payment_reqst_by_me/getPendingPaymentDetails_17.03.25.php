<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
?>

<?php

    if (isset($_POST['action']) && isset($_POST['cust_id'])){
        $action = $_POST['action'];
        $cust_id = $_POST['cust_id'];

        $bene_id = $nm;
        $lnkwith = 'mstr_emp';
        $subtypes = getSubtypeIds($con, $lnkwith);

        $query = "";

        if ($action == 'PPRAINP'){
            $query = "SELECT * FROM (
                        (SELECT 2 AS type, b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars, e.fullname AS req_by, b.is_approve_show AS approvestatus, b.stg_count_progrs AS approvalstg, b.prj_org_id, b.sub_project_id, b.created_by 
                        FROM exp_payment_request b 
                        LEFT JOIN mstr_emp e ON e.id = b.req_by 
                        WHERE b.req_for = '$cust_id' AND b.is_approve_show NOT IN ('1', '6') GROUP BY b.req_no) 
                        UNION ALL 
                        (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars, e.fullname AS req_by, a.status AS approvestatus, a.stageNo AS approvalstg, b.prj AS prj_org_id, b.subprj AS sub_project_id, b.created_by AS created_by 
                        FROM adjustment_entry a 
                        RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id 
                        LEFT JOIN mstr_emp e ON e.id = b.nm 
                        WHERE a.status = 0 AND b.dc_typ = 2 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 1 AND nm = '$cust_id')) 
                        UNION ALL 
                        (SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ AS invtype, b.nm AS particulars, e.fullname AS req_by, a.status AS approvestatus, a.stageNo AS approvalstg, b.prj AS prj_org_id, b.subprj AS sub_project_id, b.created_by AS created_by 
                        FROM adjustment_entry a 
                        RIGHT JOIN adjustment_entry_details b ON a.id = b.adj_id 
                        LEFT JOIN mstr_emp e ON e.id = b.nm 
                        WHERE a.status = 0 AND b.dc_typ = 1 AND a.id IN (SELECT adj_id FROM adjustment_entry_details WHERE inv_typ = 78 AND dc_typ = 2 AND nm = '$cust_id')) 
                        UNION ALL 
                        (SELECT 7 AS type, a.id, a.pr_num AS invoice_no, NULL AS cr, a.payreq_amt AS dr, a.payreq_dt AS createddate, NULL AS invtype, b.prtclr AS particulars, e.fullname AS req_by, a.payreq_status AS approvestatus, a.current_aprvl_stage AS approvalstg, NULL AS prj_org_id, NULL AS sub_project_id, NULL AS created_by 
                        FROM fin_all_pay_request a 
                        INNER JOIN fin_payment_request_others b ON b.payreq_id = a.pay_request_id 
                        LEFT JOIN mstr_emp e ON e.id = a.payreq_by_id
                        WHERE a.request_for = 'Others' AND b.prtclr = '$cust_id' AND a.payreq_status NOT IN ('1', '6') 
                        AND FIND_IN_SET(b.othrhead, '$subtypes'))
                        UNION ALL 
                        (SELECT 8 AS type, a. id, b.ref_no AS invoice_no, NULL AS cr, SUM(a.amount) AS dr, MAX(b.dt) AS createddate, NULL AS invtype, a.expense_reasons_subgroup AS particulars,e.fullname AS req_by, b.finl_aprvl AS approvestatus, NULL AS approvalstg, NULL AS prj_org_id, NULL AS sub_project_id, NULL AS created_by 
                        FROM exp_journal_expenditure a 
                        INNER JOIN exp_journal_entry b ON b.id = a.journal_id 
                        LEFT JOIN mstr_emp e ON e.id = b.entered_by
                        WHERE FIND_IN_SET(a.expense_reasons, '$subtypes') 
                        AND a.expense_reasons_subgroup = '$cust_id'
                        AND b.finl_aprvl IN ('0', '3', '9') 
                        GROUP BY a.expense_reasons_subgroup)
                    ) AS results 
                    ORDER BY createddate ASC";
                

            $result = mysqli_query($con, $query);
            $rows = "";
            if ($result && mysqli_num_rows($result) > 0){
                $sl_no = 1;
                $total_amount = 0;
                while ($row = mysqli_fetch_assoc($result)){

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
                        $aprvla_mnstatus= $pay_type_row['is_approve_show'];
                        $aprvla_mnstage= $pay_type_row['stg_count_progrs'];
                        $projectid= $pay_type_row['prj_org_id'];
                        $subprjectid= $pay_type_row['sub_project_id'];
                        $requestamt = $pay_type_row['total_amount'];
                        $table = "exp_pyrq_aprvl_rcrd";
                        $fieldname = "exp_pyrq_id";
                        $refid = $pay_type_row['id'];
                        $refcolmn = "approve_status";
                        $empid = $pay_type_row['created_by'];
                        $deptid = getdeptid($con, $empid);
                        $approver_array=[];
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
                        $url = "finance/AdjustmentAll/adjustmentEntList.php";	
                        $menuid = getMenuById($con, $url);
                        $adaprvla_mnstatus= $row['approvestatus'];
                        $adaprvla_mnstage= $row['approvalstg'];
                        $projectid= '';
                        $subprjectid= '';
                        $requestamt = '';
                        $table = "adjustment_actn_history";
                        $fieldname = "adj_id";
                        $refid = $row['id'];
                        $refcolmn = "status";
                        $empid = $row['created_by'];
                        $deptid = getdeptid($con, $empid);
                        $approver_array=[];
                        $employeeid = getapprover($con, $menuid, $adaprvla_mnstatus, $adaprvla_mnstage, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        $approver_array[] = $employeeid;
                        if ($adaprvla_mnstatus == 0 || $adaprvla_mnstatus == 2) {
                            $data = payliststatuswith($con, $menuid, $adaprvla_mnstage, $adaprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                            $color1 = 'color:Red';
                        } else {
                            $data = statuswithother($con, 'adjustment_actn_history', 'adj_id', $row['id'], $adaprvla_mnstatus, 'CreatedBy');
                            $color1 = 'color:Green';
                        }

                    }elseif ($row['type'] == '7') {
                        $type_display = "Other Payments";  
                        $url = "finance/payapproval_others.php";	
                        $menuid = getMenuById($con, $url);
                        $adaprvla_mnstatus= $row['approvestatus'];
                        $adaprvla_mnstage= $row['approvalstg'];
                        $projectid= '';
                        $subprjectid= '';
                        $requestamt = '';
                        $table = "fin_payreq_aprvl_msg";
                        $fieldname = "allpayreqid";
                        $refid = $row['id'];
                        $refcolmn = "payreq_status";
                        $empid = $row['pay_request_id'];
                        $deptid = getdeptid($con, $empid);
                        $approver_array=[];
                        $employeeid = getapprover($con, $menuid, $adaprvla_mnstatus, $adaprvla_mnstage, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                        $approver_array[] = $employeeid;
                        if ($adaprvla_mnstatus == 0 || $adaprvla_mnstatus == 2) {
                            $data = payliststatuswith($con, $menuid, $adaprvla_mnstage, $adaprvla_mnstatus, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                            $color1 = 'color:Red';
                        } else {
                            $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row['id'], $adaprvla_mnstatus, 'stat_msg_by');
                            $color1 = 'color:Green';
                        }

                    }else if($row['type'] == '8'){
                        $type_display = "Journal Expense";  
                        $adaprvla_mnstatus= $row['approvestatus'];
                        
                    }  else {
                        $type_display = "Unknown";  
                    }

                    $statdtls = $row['approvestatus'];
                    $status_label = ""; // Initialize status label variable
                    
                    if ($statdtls == 1) {
                        $status_label = "<span style='color: #0ba825;'>Approved</span>";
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
                                <td class='text-center'>" . '₹ ' . number_format($row['dr'], 2) . "</td>
                                <td class='text-center'>" . $status_label . "</td>
                                <td class='text-center' style='" . $color1 . "'>" . ($row['type'] == '8' ? 'Not Available' : $data) . "</td>
                            </tr>";
                    // Accumulate the total amount
                    $total_amount += isset($row['dr']) ? $row['dr'] : (isset($row['cr']) ? $row['cr'] : 0);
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
        }else if($action == 'REPPAMT'){
            $total_amount = 0;
            $sl_no = 1;
            function calculateAssignedAmounts($table, $col_name, $cust_id, $request_for, $paid_amount_column,$adionlCondition, $con){
                global $sl_no;
                $sql = " SELECT x.id AS EntId, x.paid_exp_amt AS PaidAmnt, y.preqnum AS PayRequestNum, x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate,e.req_time AS createddate,m.fullname AS req_by, e.created_by,x.expns_for AS particulars FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id LEFT JOIN exp_payment_request e ON x.pay_rqst_id = e.id LEFT JOIN mstr_emp m ON m.id = e.req_by  WHERE x.$col_name = '$cust_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
                $sqAssignEnt = mysqli_query($con, $sql);
                $amounts = 0;
                if ($sqAssignEnt) {
                    $recordFound = false;
                    while ($res = mysqli_fetch_object($sqAssignEnt)) {
                        $PaidAmnt = $res->PaidAmnt;
                        $PayRequestNum = $res->PayRequestNum;
                        $PayRequestId = $res->PayRequestId;
                        $AssignStatus = $res->pay_approval_stat;
                        $BankTranscDate = $res->BankTranscDate;
                        $emp_id = $res->particulars;
                        $req_by = $res->req_by;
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
                            $status_label = "<span style='color: #22ee44;'>Pending for Confirmation Assign</span>";
                        } else if ($statdtls == 0) {
                            $status_label = "<span style='color: #f5983b;'>Pending for Inistial Assign</span>";
                        } else if ($statdtls == 2) {
                            $status_label = "<span style='color: #0b6ac4;'>Pending for Final Assign</span>";
                        } else if ($statdtls == 3) {
                            $status_label = "<span style='color: #ff0000f7;'>Reject Assign</span>";
                        }
            
                        // Add to pending by default, unless it is an approved record
                        // if ($AssignStatus != '2') {
                        //   echo  $amounts += $PaidAmnt;
                        //     //echo $PaidAmnt;
                        // } 
                        if($AssignStatus != '2') {
                            if(empty($PayRequestNum)) $PayRequestNum =  'Not Available';
                            if(empty($emp_fullname)) $emp_fullname =  'Not Available';
                           
                            // For approved payments, check if BankTranscDate and PayRequest conditions are met
                           // if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                                // $sqlCheck = "SELECT req_time FROM exp_payment_request WHERE id = '$PayRequestId' OR req_no = '$PayRequestNum'";
                                // $sqlCheckResult = mysqli_query($con, $sqlCheck);
                                // if ($sqlCheckResult) {
                                    //while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                        //$req_time = $resCheck->req_time;
                                        // Approved: Add to approved total only if both BankTranscDate and req_time conditions are met
                                        // if ($req_time > '2024-01-01') {
                                            $amounts += $PaidAmnt;
                                        //     $type_display = "Expense";
                                        //     $recordFound = true;
                                        ?>
                                            <tr>
                                                <td class="text-center"><?php echo $sl_no++; ?></td>
                                                <td class="text-center"><?php echo "Expense"; ?></td>
                                                <td class="text-center"><?php echo $PayRequestNum; ?></td>
                                                <td class="text-center"><?php echo $emp_fullname; ?></td>
                                                <td class="text-center"><?php echo $BankTranscDateFormatted; ?></td>
                                                <td class="text-center"><?php echo $req_by; ?></td>
                                                <td class="text-center"><?php echo $PaidAmnt; ?></td>
                                                <td class="text-center"><?php echo $status_label; ?></td>
                                            </tr>
                                        <?php
    
                                       // }
                                    //}
                                // }
                            //}
                        }
                    }
                    if (!$recordFound) {
                        echo '<tr><td class="text-center" colspan="8"><b style="color:red;">No Record Found!</b></td></tr>';
                    }
                }else {
    
                    echo '<tr><td class="text-center" colspan="8"><b style="color:red;">No Record Found!</b></td></tr>';
                }
                return $amounts;  
            }
            function calculateAssignedAmountsOthr($table, $col_name, $cust_id, $request_for, $paid_amount_column,$adionlCondition, $con){
                global $sl_no;
                $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,r.transac_dt AS BankTranscDate,x.particlr AS particulars FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$cust_id'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
                $sqAssignEnt = mysqli_query($con, $sql);
                $amounts = 0;
                if ($sqAssignEnt) {
                    $recordFound = false;
                    while ($res = mysqli_fetch_object($sqAssignEnt)) {
                        $PaidAmnt = $res->PaidAmnt;
                        $PayRequestNum = $res->PayRequestNum;
                        $PayRequestId = $res->PayRequestId;
                        $AssignStatus = $res->pay_approval_stat;
                        $BankTranscDate = $res->BankTranscDate;
                        $emp_id = $res->particulars;
                        $req_by = $res->req_by;
                        $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                        $emp_result = mysqli_query($con, $emp_query);
                        $emp_fullname = "";
                        if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                            $emp_row = mysqli_fetch_assoc($emp_result);
                            $emp_fullname = $emp_row['fullname'];
                        }
                        $req_by = "";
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
                        
                        $statdtls = $AssignStatus;
                        $status_label = ""; 
                        if ($statdtls == 1) {
                            $status_label = "<span style='color: #0ba825;'>Pending for Confirmation Assign</span>";
                        } else if ($statdtls == 0) {
                            $status_label = "<span style='color: #f5983b;'>Pending for Inistial Assign</span>";
                        } else if ($statdtls == 2) {
                            $status_label = "<span style='color: #0b6ac4;'>Pending for Final Assign</span>";
                        } else if ($statdtls == 3) {
                            $status_label = "<span style='color: #ff0000f7;'>Reject Assign</span>";
                        }
                        // Add to pending by default, unless it is an approved record
                        // if ($AssignStatus != '2') {
                        //     $amounts1 += $PaidAmnt;
                        // } 
                        if($BankTranscDate > '2024-01-01' && $AssignStatus != '2') {
                            
                            // For approved payments, check if BankTranscDate and PayRequest conditions are met
                            if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                                $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                                if ($sqlCheckResult) {
                                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                        $payreq_dt = $resCheck->payreq_dt;
                                        // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                        if ($payreq_dt > '2024-01-01') {
                                            $amounts += $PaidAmnt;
                                            $type_display = "Other";
                                            $recordFound = true;
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo $sl_no++; ?></td>
                                            <td class="text-center"><?php echo $type_display; ?></td>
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
                                }
                            }
                        }
                    }
                }
                return $amounts;
                
            }
            $expenseAmounts = calculateAssignedAmounts('fin_payment_entry_expense','expns_for', $cust_id, 'Expense', 'x.paid_exp_amt','', $con);
            $otherAmounts = calculateAssignedAmountsOthr('fin_payment_entry_others','particlr', $cust_id, 'Others', 'paid_othr_amt',"AND x.othrhd='$subtypes'", $con);
            $total_amount = $expenseAmounts +$otherAmounts;
            $total_amount_str = number_format($total_amount, 2, '.', '');
            $decimal_part = substr($total_amount_str, -3); 
            $num = substr($total_amount_str, 0, -3); 

            
            $last3 = substr($num, -3); 
            $rest_units = substr($num, 0, -3);
            if ($rest_units != '') {
                $last3 = ',' . $last3;
            }
            $formatted_amount = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
          echo"  <tfoot>
                <tr class='warning'>
                    <th colspan='7' style='text-align: right; font-weight: bold;'>Grand Total Amount</th>
                    <th style='text-align: center; font-weight: bold;'>₹ " . $formatted_amount . "</th>
                </tr>
            </tfoot>";
        }else if($action == 'PBNK-E'){
            $query = "SELECT `id`, `req_by`, `req_no`, `req_for`,bank_payment_sts FROM `exp_payment_request` WHERE `req_by` = $cust_id OR `req_for` = $cust_id AND bank_payment_sts !='4'";
            $result = mysqli_query($con, $query);

            $req_no_array = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $req_no_array[] = $row['req_no'];
            }

            $sl_no = 1;
            $total_paid_amnt = 0;  
            $total_paid_amntot = 0;  

            if (count($req_no_array) > 0) { 
                foreach ($req_no_array as $req_no) {
                    $req_no_string = $req_no;

                    $bnkimpexp = "SELECT x.`id`, x.`req_by`, x.`req_no`, x.`req_time`, x.`req_for`, x.`total_amount`, x.`is_approve_show`,x.bank_payment_sts, m.fullname,  d.fullname AS req_by FROM exp_payment_request x LEFT JOIN fin_payment_entry_expense e ON x.id = e.pay_rqst_id LEFT JOIN mstr_emp m ON m.id = x.req_for LEFT JOIN mstr_emp d ON d.id = x.req_by WHERE x.is_approve_show = '1' AND x.req_time > '2024-01-01' AND x.req_for = '$cust_id' AND x.req_no = '$req_no_string' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry a WHERE x.req_no = a.preqnum) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry_expense e WHERE x.id = e.pay_rqst_id)";

                    $result_bnkexp = mysqli_query($con, $bnkimpexp);
                    if (mysqli_num_rows($result_bnkexp) > 0) { 
                        while ($row_bnkexp = mysqli_fetch_assoc($result_bnkexp)) {
                            $type_display = "Expense"; 
                            $PayRequestNum = $row_bnkexp['req_no'];
                            $emp_fullname = $row_bnkexp['fullname'];
                            $BankTranscDateFormatted = date("d-m-Y", strtotime($row_bnkexp['req_time']));
                            $req_by = $row_bnkexp['req_by']; 
                            $PaidAmnt = number_format($row_bnkexp['total_amount'], 2);
                            $total_paid_amnt += $row_bnkexp['total_amount']; 

                            echo "<tr>
                                    <td class='text-center'>".$sl_no++."</td>
                                    <td class='text-center'>".$type_display."</td>
                                    <td class='text-center'>".$PayRequestNum."</td>
                                    <td class='text-center'>".$emp_fullname."</td>
                                    <td class='text-center'>".$BankTranscDateFormatted."</td>
                                    <td class='text-center'>".$req_by."</td>
                                    <td class='text-center'>".$PaidAmnt."</td>
                                </tr>";
                        }
                    }
                }

                $query1 = "SELECT far.`id`, far.`payreq_by_id`, far.`pr_num`, far.`request_for`, fpeo.`particlr` 
                            FROM fin_all_pay_request far 
                            LEFT JOIN fin_payment_entry_others fpeo ON fpeo.pay_rqst_id = far.pay_request_id 
                            WHERE fpeo.`particlr` = '$cust_id' OR far.`payreq_by_id` = '$cust_id'";

                $result1 = mysqli_query($con, $query1);
                $reqt_no_array = [];
                while ($row1 = mysqli_fetch_assoc($result1)) {
                    $reqt_no_array[] = $row1['pr_num'];
                }

                if (count($reqt_no_array) > 0) { 
                    foreach ($reqt_no_array as $reqt_no) {
                        $reqt_no_string = $reqt_no;

                      $bnkimpOth = "SELECT x.`id`, x.`pay_request_id`,x.`payreq_by_id`,x.`pr_num`,x.`payreq_dt`,x.`request_for`,x.`payreq_amt`,x.`payreq_status`,y.`id`,y.`payreq_id`,y.`othrhead`,y.`prtclr`,y.`reqst_amt`AS FromOthReqAmt,m.fullname,d.fullname AS req_by FROM `fin_all_pay_request` x LEFT JOIN `fin_payment_request_others` y ON x.pay_request_id = y.payreq_id LEFT JOIN `mstr_emp` m ON m.id= x.payreq_by_id LEFT JOIN mstr_emp d ON d.id = y.prtclr WHERE x.`request_for` LIKE 'Others' AND x.payreq_status ='1' AND x.payreq_dt > '2024-01-01' AND FIND_IN_SET(y.`othrhead`, '$subtypes') AND y.prtclr = '$cust_id' AND x.pr_num = '$reqt_no_string' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry a WHERE x.pr_num = a.preqnum ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others b WHERE x.pay_request_id = b.pay_rqst_id )";

                        $result_bnkoth = mysqli_query($con, $bnkimpOth);
                        if (mysqli_num_rows($result_bnkoth) > 0) { 
                            while ($row_bnkoth = mysqli_fetch_assoc($result_bnkoth)) {
                                $type_display = "Other"; 
                                $PayRequestNum = $row_bnkoth['pr_num'];
                                $emp_fullname = $row_bnkoth['fullname'];
                                $BankTranscDateFormatted = date("d-m-Y", strtotime($row_bnkoth['payreq_dt']));
                                $req_by = $row_bnkoth['payreq_by_id'];  
                                $PaidAmntot = number_format($row_bnkoth['payreq_amt'], 2);
                                $total_paid_amntot += $row_bnkoth['payreq_amt'];  

                                echo "<tr>
                                        <td class='text-center'>".$sl_no++."</td>
                                        <td class='text-center'>".$type_display."</td>
                                        <td class='text-center'>".$PayRequestNum."</td>
                                        <td class='text-center'>".$emp_fullname."</td>
                                        <td class='text-center'>".$BankTranscDateFormatted."</td>
                                        <td class='text-center'>".$req_by."</td>
                                        <td class='text-center'>".$PaidAmntot."</td>
                                    </tr>";
                            }
                        }
                    }
                }

                $total_amount = $total_paid_amnt + $total_paid_amntot;
                $total_amount_str = number_format($total_amount, 2, '.', '');
                $decimal_part = substr($total_amount_str, -3);
                $num = substr($total_amount_str, 0, -3);

                $last3 = substr($num, -3);
                $rest_units = substr($num, 0, -3);
                if ($rest_units != '') {
                    $last3 = ',' . $last3;
                }
                $formatted_amount = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;

                echo "<tfoot>
                        <tr class='warning'>
                            <th colspan='6' style='text-align: right; font-weight: bold;'>Grand Total Amount</th>
                            <th style='text-align: center; font-weight: bold;'>₹ " . $formatted_amount . "</th>
                        </tr>
                    </tfoot>";
            } else {
                echo '<tr><td class="text-center" colspan="8"><b style="color:red;">No Record Found!</b></td></tr>';
            }
        }
    }
?>
