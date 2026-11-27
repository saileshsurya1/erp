<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="ViewEmpPaymentLifecycle.xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    //echo "\xEF\xBB\xBF"; 

    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../dbFun.php');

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

    function formatIndianCurrency($amount) {
        $total_amount_str = number_format($amount, 2, '.', '');
        $decimal_part = substr($total_amount_str, -3);
        $num = substr($total_amount_str, 0, -3); 
    
        // Apply Indian numbering format manually
        $last3 = substr($num, -3); 
        $rest_units = substr($num, 0, -3);
        if ($rest_units != '') {
            $last3 = ',' . $last3;
        }
        return preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
    }

    if (!isset($_GET['employeeid']) || empty($_GET['employeeid'])) {
        die("Invalid request.");
    }
    $employeeid = mysqli_real_escape_string($con, $_GET['employeeid']);

    $sql_fetch = mysqli_query($con, "SELECT `id`, `mstr_ref_id`, `status`, `fullname`, `contact`, `uemail`, `designation`, `gender`, `addr`, `uname`, `upass`, `utype`, `created_on`, `auth_key`, `work_status`, `login_attempt`, `reset_link_token`, `android_id`, `mnu_class`, `role`, `updated_at` FROM `mstr_emp` WHERE `id`='$employeeid'");
    $fetch = mysqli_fetch_object($sql_fetch);

    if (!$fetch) {
        die("Employee Details not found.");
    }
    $db = new dbFun($con);
    $bene_id = $employeeid;
    $lnkwith = 'mstr_emp';
    $subtypes = getSubtypelinkid($con, $lnkwith);
?>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='4' style="color: #7030A0; text-align: center;">
                <h2><b>Employee Payment Life Cycle Details</b></h2>
            </td>
        </tr>
        <tr>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Employee Name</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Employee Department Name</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Employee Designation</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Employee Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="font-weight: bold; text-align: center;"><?php echo $fetch->fullname; ?></td>
            <td style="font-weight: bold; text-align: center;">
                <?php
                    if (isset($_GET['employeeid'])) {
                        $employeeid = mysqli_real_escape_string($con, $_GET['employeeid']);  
                        $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$employeeid'  
                        UNION 
                        SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$employeeid' ");

                        if ($row = mysqli_fetch_assoc($sqlmove)) {
                            $departmentName = $row['dept_name'];
                            echo "<strong>$departmentName</strong>";
                        }
                    }
                ?>
            </td>
            <td style="font-weight: bold; text-align: center;"><?php echo htmlspecialchars($fetch->designation); ?></td>
            <td style="font-weight: bold; text-align: center;">
                <?php
                    if (isset($_GET['employeeid'])) {
                        $employeeid = mysqli_real_escape_string($con, $_GET['employeeid']);  // Ensure the employeeid is sanitized
                        $sqlmove = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$employeeid'  
                        UNION 
                        SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, d.id AS dept_id, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$employeeid' ");
                        
                        if ($sqlmove && mysqli_num_rows($sqlmove) > 0) {
                            $fetchmove = mysqli_fetch_object($sqlmove);
                            if ($fetchmove->status == '1') {
                                echo '<span style="color: green; font-weight: bold;"><strong>Active Employee</strong></span>';
                            } else {
                                echo '<span style="color: red; font-weight: bold;"><strong>Resigned Employee</strong></span>';
                            }
                        } else {
                            echo '<span style="color: orange; font-weight: bold;">No data found for the given Employee ID.</span>';
                        }
                    }
                ?>
            </td>
        </tr>
    </tbody>
</table>
<br>

<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='8' style="color: #7030A0; text-align: center;">
                <h2><b>Payment Request Details</b></h2>
            </td>
        </tr>
        <tr>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Sl. No</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Type</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Number</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request For</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request By</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Date</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Status</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Amount</th>     
        </tr>
    </thead>
    <tbody>
        <?php
            $sl_no = 1;
            $totatl_pendingamt = 0;
            $totatl_approveamt = 0;
            $total_finalamt = 0;

            $sqlexppayreqstdtls = mysqli_query($con,"SELECT 2 AS type, x.`id`, x.`req_by`,x.`req_no` AS invoice_no, x.`req_time`, x.`req_for`AS particulars,x.`total_amount`AS ReqstTotalamount, x.`stg_count_progrs`,x.`is_approve_show` AS approvestatus,x.`created_on`AS createddate, x.`pay_type`, e.fullname AS req_by FROM `exp_payment_request` x LEFT JOIN mstr_emp e ON e.id = x.req_by WHERE x.req_for = $employeeid AND x.is_approve_show IN ('0', '2', '4','1')  ORDER BY x.id DESC");
            if (!$sqlexppayreqstdtls) {
                die("Error in Expense Pay Request Query: " . mysqli_error($con));
            }
            $rowcheckExpense = mysqli_num_rows($sqlexppayreqstdtls);

            


            $sqlotherpayreqtdtls = mysqli_query($con,"SELECT 4 AS type,x.`id`,x.`pay_request_id`,x.`pr_num` AS invoice_no,x.`payreq_dt`AS createddate,x.`request_for`,x.`payreq_amt` AS ReqstTotalamount,x.`payreq_status` AS approvestatus,y.`id`, y.`payreq_id`,y.`othrhead`,y.`prtclr` AS particulars,e.fullname AS req_by FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON y.payreq_id = x.pay_request_id LEFT JOIN mstr_emp e ON e.id = x.payreq_by_id WHERE x.request_for LIKE 'Others' AND y.prtclr = '$employeeid' AND x.payreq_status IN ('0', '2', '4','5','1') AND FIND_IN_SET(y.`othrhead`, '$subtypes') ORDER BY x.id DESC ");
            if (!$sqlotherpayreqtdtls) {
                die("Error in Other Pay Request Query: " . mysqli_error($con));
            }
            $rowcheckOther = mysqli_num_rows($sqlotherpayreqtdtls);

            if (($rowcheckExpense == 0 && $rowcheckAdjust == 0 && $rowcheckOther == 0)){
        ?>
        <tr>
            <td class="text-center" colspan="9"><b style="color:red;text-align:center">No Record Found!</b></td>
        </tr>
        <?php        
            }else{
                while ($rowReqExpense = mysqli_fetch_object($sqlexppayreqstdtls)){
                    $checkAssign = 0;
                    $style4NotAssign = '';
                    $invoice_no = $rowReqExpense->invoice_no;
                    $approvestatus = $rowReqExpense->approvestatus;
                    if (($invoice_no != '') && ($approvestatus == '1')) {
                        $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$invoice_no'");
                        if ($checkAssign == 0) { 
                            $style4NotAssign = 'background: #f5b6b6;color:black'; 
                        } elseif ($checkAssign >= 2) { 
                            $style4NotAssign = 'background: #8c8cff;color:black'; 
                        }
                    }
                    $req_time = date('d-m-y', strtotime($rowReqExpense->createddate));
                    $emp_id = $rowReqExpense->particulars;
                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                    $emp_result = mysqli_query($con, $emp_query);
                    $emp_fullname = "";
                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_result);
                        $emp_fullname = $emp_row['fullname'];
                    }
                    if ($rowReqExpense->type == '2'){
                        $type_display = "Expense";
                        $pay_type_query = "SELECT pay_type,is_approve_show,id,stg_count_progrs,prj_org_id,sub_project_id,created_by,total_amount FROM exp_payment_request WHERE req_no = '{$rowReqExpense->invoice_no}'";
                        $pay_type_result = mysqli_query($con, $pay_type_query);
                        if ($pay_type_result && mysqli_num_rows($pay_type_result) > 0) {
                            $pay_type_row = mysqli_fetch_assoc($pay_type_result);
                            if ($pay_type_row['pay_type'] == 'Infra') {
                                $type_display .= " (Infra)";  
                            } else {
                                $type_display .= " (Payment)";  
                            }
                        }
                    }
                    $statdtls =$rowReqExpense->approvestatus;
                    $ReqstTotalamount =$rowReqExpense->ReqstTotalamount;
                    if ($statdtls == 1){
                        $messg = "Finally Approved";
                        $color = "#058f1c";
                        $totatl_approveamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 0 || $statdtls == 2) {
                        $messg =  "Pending";
                        $color = "#B34C04";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 5) {
                        $messg = "Object";
                        $color = "darkred";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 4) {
                        $messg = "Hold";
                        $color = "#fb506e";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                ?>
                <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == 0 ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . ' times' : '')); ?>">
                    <td style="font-weight: bold; text-align: center;"><?php echo $sl_no++; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $invoice_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $emp_fullname; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $rowReqExpense->req_by; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $req_time; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                    <td style="font-weight: bold; text-align: right;">&#8377;<?php echo formatIndianCurrency($ReqstTotalamount); ?></td>
                </tr>
                <?php
                }

                while ($rowcheckOther = mysqli_fetch_object($sqlotherpayreqtdtls)){
                    $checkAssign = 0;
                    $style4NotAssign = '';
                    $invoice_no = $rowcheckOther->invoice_no;
                    $approvestatus = $rowcheckOther->approvestatus;
                    if (($invoice_no != '') && ($approvestatus == '1')) {
                        $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$invoice_no'");
                        if ($checkAssign == 0) { 
                            $style4NotAssign = 'background: #f5b6b6;color:black'; 
                        } elseif ($checkAssign >= 2) { 
                            $style4NotAssign = 'background: #8c8cff;color:black'; 
                        }
                    }
                    $req_time = date('d-m-y', strtotime($rowcheckOther->createddate));
                    $emp_id = $rowcheckOther->particulars;
                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                    $emp_result = mysqli_query($con, $emp_query);
                    $emp_fullname = "";
                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_result);
                        $emp_fullname = $emp_row['fullname'];
                    }
                    if ($rowcheckOther->type == '4'){
                        $type_display = "Other";
                    }
                    $statdtls =$rowcheckOther->approvestatus;
                    $ReqstTotalamount =$rowcheckOther->ReqstTotalamount;
                    if ($statdtls == 1){
                        $messg = "Finally Approved";
                        $color = "#058f1c";
                        $totatl_approveamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 0 || $statdtls == 2) {
                        $messg =  "Pending";
                        $color = "#B34C04";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 5) {
                        $messg = "Object";
                        $color = "darkred";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                    else if ($statdtls == 4) {
                        $messg = "Hold";
                        $color = "#fb506e";
                        $totatl_pendingamt += $ReqstTotalamount;
                        $total_finalamt += $ReqstTotalamount;
                    }
                ?>
                <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == 0 ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . ' times' : '')); ?>">
                    <td style="font-weight: bold; text-align: center;"><?php echo $sl_no++; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $invoice_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $emp_fullname; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $rowcheckOther->req_by; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $req_time; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                    <td style="font-weight: bold; text-align: right;">&#8377; <?php echo formatIndianCurrency($ReqstTotalamount); ?></td>
                </tr>
                <?php
                }
            }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" class="text-right" style="background-color: #FFFF99;"><b><i>Pending Payment Request</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($totatl_pendingamt); ?></th>
        </tr>
        <tr>
            <th colspan="7" class="text-right" style="background-color: #FFFF99;"><b><i>Approved Payment Request</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($totatl_approveamt); ?></th>
        </tr>
        <tr>
            <th colspan="7" class="text-right" style="background-color: #FFFF99;"><b><i>Total Payment Request</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($total_finalamt); ?></th>
        </tr>
    </tfoot>
</table>
<br>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <td colspan='8' style="color: #7030A0; text-align: center;">
                <h2><b>Payment Assignment Details</b></h2>
            </td>
        </tr>
        <tr>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Sl. No</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Type</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">PMT Number</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Number</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request For</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request By</th>
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Date</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Status</th> 
            <th class="text-center" style="color: #0F6E99; font-weight: bolder;">Request Amount</th>     
        </tr>
    </thead>
    <tbody>
        <?php
            $sl_no = 1;
            $totatl_assignpendamt = 0;
            $totatl_assignapproveamt = 0;
            $total_assignfinalamt = 0;

            $sqlexpenspayasigndtls = mysqli_query($con,"SELECT x.id AS EntId, x.paid_exp_amt AS ReqstAssignAmt, y.preqnum AS invoice_no, x.pay_rqst_id AS PayRequestId,y.pmt_no, y.pay_approval_stat, r.transac_dt AS BankTranscDate,e.req_time AS createddate,m.fullname AS req_by, e.created_by,x.expns_for AS particulars,r.reference FROM fin_payment_entry_expense x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id LEFT JOIN exp_payment_request e ON x.pay_rqst_id = e.id LEFT JOIN mstr_emp m ON m.id = e.req_by  WHERE x.expns_for = '$employeeid'  AND y.trnscto = 'Expense' AND y.trnsc_type = 'Debit' AND y.pay_approval_stat IN ('0','1','2') ORDER BY x.id DESC");
            if (!$sqlexpenspayasigndtls) {
                die("Error in Vendor Pay Request Query: " . mysqli_error($con));
            }
            $rowcheckAssignexp = mysqli_num_rows($sqlexpenspayasigndtls);

            $sqlotherpayasigndtls = mysqli_query($con,"SELECT x.id AS EntId,x.paid_othr_amt AS ReqstAssignAmt,y.preqnum AS invoice_no,x.pay_rqst_id AS PayRequestId,y.pmt_no,y.pay_approval_stat,r.transac_dt AS BankTranscDate,x.particlr AS particulars,r.reference FROM fin_payment_entry_others x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.particlr = '$employeeid'  AND y.trnscto = 'Others' AND y.trnsc_type = 'Debit' AND x.othrhd='$subtypes' AND y.pay_approval_stat IN ('0','1','2') ORDER BY x.id DESC");
            if (!$sqlotherpayasigndtls) {
                die("Error in Vendor Pay Request Query: " . mysqli_error($con));
            }
            $rowcheckAssignotr = mysqli_num_rows($sqlotherpayasigndtls);

            if (($rowcheckAssignexp == 0 && $rowcheckAssignotr == 0)){
        ?>
        <tr>
            <td class="text-center" colspan="9"><b style="color:red;text-align:center">No Record Found!</b></td>
        </tr>
        <?php        
            }else{
                $referenceCount = [];
                while ($rowcheckAssignexp = mysqli_fetch_object($sqlexpenspayasigndtls)){
                    $invoice_no = $rowcheckAssignexp->invoice_no ?: 'Not Available';
                    $reference = $rowcheckAssignexp->reference;

                    if ($reference != '' && $reference != 'Not Available') {
                        if (isset($referenceCount[$reference])) {
                            $referenceCount[$reference]++;
                        } else {
                            $referenceCount[$reference] = 1;
                        }
                    }
                    $styleduplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';
                    if ($rowcheckAssignexp->invoice_no == '') {
                        $styleduplicateTrnscNo = 'background: #73a8e4; color: black;';
                    }
                    $ReqstAssignAmt = $rowcheckAssignexp->ReqstAssignAmt;
                    $AssignStatus = $rowcheckAssignexp->pay_approval_stat;
                    $BankTranscDate = $rowcheckAssignexp->BankTranscDate;
                    $emp_id = $rowcheckAssignexp->particulars;
                    $pmt_no = $rowcheckAssignexp->pmt_no;
                    $req_by = $rowcheckAssignexp->req_by ?: 'Not Available';
                    $emp_query = "SELECT fullname FROM mstr_emp WHERE id = $emp_id";
                    $emp_result = mysqli_query($con, $emp_query);
                    $emp_fullname = "";
                    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                        $emp_row = mysqli_fetch_assoc($emp_result);
                        $emp_fullname = $emp_row['fullname'];
                    }
                    $type_display = "Expense";
                    $BankTranscDateFormatted = date('d-m-y', strtotime($BankTranscDate));
                    if ($AssignStatus == '2') {
                        $messg = "Final Assign";
                        $color = "Green";
                        $totatl_assignapproveamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                    else if ($AssignStatus == '1' || $pmt_no == '') {  
                        $messg = "Pending for final assign";
                        $color = "Red";
                        $totatl_assignapproveamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                    elseif ($payreq_status == '0' || $payreq_status == '1') {
                        $messg = "Pending";
                        $color = "#B34C04";
                        $totatl_assignpendamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    } else {
                        $messg = "No_Status";
                        $color = "darkred";
                        $totatl_assignpendamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                ?>
                <tr style="<?php echo $styleduplicateTrnscNo; ?>">
                    <td style="font-weight: bold; text-align: center;"><?php echo $sl_no++; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $pmt_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $invoice_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $emp_fullname; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $req_by; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $BankTranscDateFormatted; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                    <td style="font-weight: bold; text-align: right;">&#8377;<?php echo formatIndianCurrency($ReqstAssignAmt); ?></td>
                </tr>
                <?php
                }
                while ($rowcheckAssignotr = mysqli_fetch_object($sqlotherpayasigndtls)){
                    $invoice_no = $rowcheckAssignotr->invoice_no ?: 'Not Available';
                    $reference = $rowcheckAssignotr->reference;
                    if ($reference != '' && $reference != 'Not Available') {
                        if (isset($referenceCount[$reference])) {
                            $referenceCount[$reference]++;
                        } else {
                            $referenceCount[$reference] = 1;
                        }
                    }
                    $styleduplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';
                    if ($rowcheckAssignexp->invoice_no == '') {
                        $styleduplicateTrnscNo = 'background: #73a8e4; color: black;';
                    }
                    $ReqstAssignAmt = $rowcheckAssignotr->ReqstAssignAmt;
                    $AssignStatus = $rowcheckAssignotr->pay_approval_stat;
                    $BankTranscDate = $rowcheckAssignotr->BankTranscDate;
                    $emp_id = $rowcheckAssignotr->particulars;
                    $req_by = $rowcheckAssignotr->req_by ?: 'Not Available';
                    $req_by = "";
                    if (!empty($invoice_no)) {
                        $sqlPayRequest = "SELECT payreq_by_id FROM fin_all_pay_request WHERE pr_num = '$invoice_no'";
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
                    $type_display = "Other";

                    if ($AssignStatus == '2') {
                        $messg = "Final Assign";
                        $color = "Green";
                        $totatl_assignapproveamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                    else if ($AssignStatus == '1' || $pmt_no == '') {  
                        $messg = "Pending for final assign";
                        $color = "Red";
                        $totatl_assignapproveamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                    elseif ($payreq_status == '0' || $payreq_status == '1') {
                        $messg = "Pending";
                        $color = "#B34C04";
                        $totatl_assignpendamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    } else {
                        $messg = "No_Status";
                        $color = "darkred";
                        $totatl_assignpendamt += $ReqstAssignAmt;
                        $total_assignfinalamt += $ReqstAssignAmt;
                    }
                ?>
                <tr style="<?php echo $styleduplicateTrnscNo; ?>">
                    <td style="font-weight: bold; text-align: center;"><?php echo $sl_no++; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color: #0f0f0f;"><b><?php echo $type_display; ?></b></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $pmt_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $invoice_no; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $emp_fullname; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $req_by ?: 'Not Available'; ?></td>
                    <td style="font-weight: bold; text-align: center;"><?php echo $BankTranscDateFormatted; ?></td>
                    <td style="font-weight: bold; text-align: center;" style="color:<?php echo $color; ?>"><b><?php echo $messg; ?></b></td>
                    <td style="font-weight: bold; text-align: right;">&#8377;<?php echo formatIndianCurrency($ReqstAssignAmt); ?></td>
                </tr>
                <?php
                }
            }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8" class="text-right" style="background-color: #FFFF99;"><b><i>Pending Payment Assign</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($totatl_assignpendamt); ?></th>
        </tr>
        <tr>
            <th colspan="8" class="text-right" style="background-color: #FFFF99;"><b><i>Approved Payment Assign</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($totatl_assignapproveamt); ?></th>
        </tr>
        <tr>
            <th colspan="8" class="text-right" style="background-color: #FFFF99;"><b><i>Total Payment Assign</i></b></th>
            <th colspan="1" style="font-weight: bold; text-align: right; background-color: #FFFF99;">&#8377;<?php echo formatIndianCurrency($total_assignfinalamt); ?></th>
        </tr>
    </tfoot>
</table>