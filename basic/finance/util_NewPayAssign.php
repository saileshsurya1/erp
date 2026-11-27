<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$id = $_POST['id'];
$getModalType = $_POST['getModalType'];
$action = $_POST['action'];


function formatVal($val)
{
    return (is_null($val) || trim($val) === '') ? '<span class="text-danger">Not Available</span>' : $val;
}

if ($action == 'PaymentAssignment') {
    $pmtid = mysqli_real_escape_string($con, $_POST['id']);

    $PayreqeustId = '';
    $trnscto = '';

    // Primary Query
    $pdtlqry = mysqli_query($con, "SELECT a.*, c.*, d.upload_by, d.upload_dt, org.organisation, m.fullname as UploadByNm  FROM fin_payment_entry a  INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN fin_statement_preview d ON a.statement_id = d.id  LEFT JOIN prj_organisation org ON (org.id = a.orgnsn_name)  LEFT JOIN mstr_emp m ON (m.id = d.upload_by)  WHERE a.id = '$pmtid'");

    if ($pdtlqry && mysqli_num_rows($pdtlqry) > 0) {
        $pdtlrec = mysqli_fetch_assoc($pdtlqry);

        $trnscto       = strtolower($pdtlrec['trnscto'] ?? '');
        $payment_mode  = strtolower($pdtlrec['payment_mode'] ?? '');
        $transac_dt    = !empty($pdtlrec['transac_dt']) ? date("d-m-Y", strtotime($pdtlrec['transac_dt'])) : formatVal(null);
        $upload_dt     = !empty($pdtlrec['upload_dt']) ? date("d-m-Y", strtotime($pdtlrec['upload_dt'])) : formatVal(null);
        $organisation  = formatVal($pdtlrec['organisation'] ?? '');
        $fullname      = formatVal($pdtlrec['UploadByNm'] ?? '');
        $accnm         = formatVal($db->shownamefromidAlt("accnm", "fin_bankaccount", "id=" . ($pdtlrec['bankacc_id'] ?? 0)));
        $payment_by    = formatVal(null);
        $payrequestNo  = $pdtlrec['preqnum'];

        if ($payment_mode === 'online') {
            $sqlOn = mysqli_query($con, "SELECT payment_by FROM fin_online_payment_details WHERE request_number = '{$pdtlrec['preqnum']}' ORDER BY id DESC LIMIT 1");
            if ($sqlOn && mysqli_num_rows($sqlOn) > 0) {
                $fetchOn = mysqli_fetch_assoc($sqlOn);
                $payment_by = formatVal($db->shownamefromidAlt('fullname', 'mstr_emp', "id=" . ($fetchOn['payment_by'] ?? 0)));
            }
            $paymentMode = 'Online';
        } else {
            $paymentMode = 'Manually/Offline';
        }
    } else {
        echo "<div class='alert alert-danger'>No payment details found for ID: $pmtid</div>";
        exit;
    } ?>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="2" class="bg-danger"><strong>1. Payment Assignment Details</strong></td>
                </tr>
                <tr>
                    <td width="50%">
                        <strong>Reference No: </strong><?php echo formatVal($pdtlrec['pmt_no'] ?? ''); ?><br>
                        <strong>PR No: </strong><?php echo formatVal($pdtlrec['preqnum'] ?? ''); ?><br>
                        <strong>Transaction Type: </strong><?php echo formatVal($pdtlrec['transac_type'] ?? ''); ?><br>
                        <strong>Transaction Amount: </strong><?php echo formatVal($pdtlrec['transac_amt'] ?? ''); ?><br>
                        <strong>Transaction Date: </strong><?php echo $transac_dt; ?><br>
                        <strong class="text-danger">Payment Mode: <?php echo $paymentMode; ?></strong><br>
                        <strong>Description: </strong><?php echo formatVal($pdtlrec['dscrptn'] ?? ''); ?><br>
                        <strong>Bank Name: </strong><?php echo $accnm; ?><br>

                        <?php if ($payment_mode === 'online') { ?>
                            <strong>Payment By: </strong><?php echo $payment_by; ?><br>
                        <?php } else { ?>
                            <strong>Statement Uploaded On: </strong><?php echo $upload_dt; ?><br>
                            <strong>Statement Uploaded By: </strong><?php echo $fullname; ?><br>
                        <?php } ?>
                    </td>
                    <td width="50%">
                        <strong>Organisation: </strong><?php echo $organisation; ?><br>
                        <strong>Payee Name: </strong><?php echo formatVal($pdtlrec['payee_nm'] ?? ''); ?><br>

                        <?php

                        if ($trnscto == 'patty_cash') {
                            $sqlget = mysqli_query($con, "SELECT x.*, p.pname, sp.spname, oth.subtypenm as OtherChrgReson  FROM `fin_payment_entry_patty_cash` x  LEFT JOIN prj_project p ON (p.id = x.prj_id)  LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id)  LEFT JOIN fin_grouping_subtype oth ON (oth.id = x.other_charges_id)  WHERE x.parent_id = '$pmtid'");

                            if ($sqlget && mysqli_num_rows($sqlget) > 0) {
                                $fetchGet = mysqli_fetch_assoc($sqlget);
                                $user_name = "Not Available";
                                $subtypenm = "Not Available";
                                $PayreqeustId = $fetchGet['pc_req_id'] ?? '';

                                $head_id = $fetchGet['head_id'] ?? '';
                                $supquery = mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$head_id'");
                                if ($res = mysqli_fetch_assoc($supquery)) {
                                    $subtypenm = $res['subtypenm'];
                                    if (!empty($res['lnkwith']) && !empty($res['col_nm'])) {
                                        $creditor_id = $fetchGet['payment_creditor'];
                                        $query = mysqli_query($con, "SELECT `{$res['col_nm']}` AS col_value FROM `{$res['lnkwith']}` WHERE id ='$creditor_id'");
                                        if ($innerRes = mysqli_fetch_assoc($query)) {
                                            $user_name = $innerRes['col_value'];
                                        }
                                    }
                                }

                                echo "<strong>Head Name: </strong>" . formatVal($subtypenm) . "<br>";
                                echo "<strong>Actual Payee Name: </strong>" . formatVal($user_name) . "<br>";
                                echo "<strong>Project Name: </strong>" . formatVal($fetchGet['pname'] ?? '') . "<br>";
                                echo "<strong>Sub-project Name: </strong>" . formatVal($fetchGet['spname'] ?? '') . "<br>";
                                echo "<strong>Request Amount: </strong>" . formatVal($fetchGet['request_amount'] ?? '') . "<br>";
                                echo "<strong>Other Charges (" . formatVal($fetchGet['OtherChrgReson'] ?? '') . "): </strong>" . formatVal($fetchGet['other_charge_amt'] ?? '') . "<br>";
                                echo "<strong>Total Assignment Amount: </strong>" . formatVal($pdtlrec['transac_amt'] ?? '') . "<br>";
                                echo "<strong>Message During Assignment: </strong>" . formatVal($fetchGet['remark'] ?? '') . "<br>";
                            } else {
                                echo "<strong class='text-danger'>Patty Cash Assignment Details Not Found</strong>";
                            }
                        } else if ($trnscto == 'fnf') {
                            $sqlget = mysqli_query($con, "SELECT x.*, p.pname, sp.spname, oth.subtypenm as OtherChrgReson, m.fullname  FROM `fin_payment_entry_fnf` x  LEFT JOIN prj_project p ON (p.id = x.prj_id)  LEFT JOIN prj_subproject sp ON (sp.id = x.subprj_id)  LEFT JOIN fin_grouping_subtype oth ON (oth.id = x.other_charges_reason_id) LEFT JOIN mstr_emp m ON (m.id = x.emp_id) WHERE x.parent_id = '$pmtid'");

                            if ($sqlget && mysqli_num_rows($sqlget) > 0) {
                                $fetchGet = mysqli_fetch_assoc($sqlget);
                                $user_name_id = $fetchGet['emp_id'] ?? '';
                                $user_name = $fetchGet['fullname'] ?? '';
                                $subtypenm = "Employee";
                                $PayreqeustId = $fetchGet['fnf_settlement_id'] ?? '';



                                echo "<strong>Head Name: </strong>" . formatVal($subtypenm) . "<br>";
                                echo "<strong>Actual Payee Name: </strong>" . formatVal($user_name) . "<br>";
                                echo "<strong>Project Name: </strong>" . formatVal($fetchGet['pname'] ?? '') . "<br>";
                                echo "<strong>Sub-project Name: </strong>" . formatVal($fetchGet['spname'] ?? '') . "<br>";
                                echo "<strong>Request Amount: </strong>" . formatVal($fetchGet['request_amount'] ?? '') . "<br>";
                                echo "<strong>Other Charges (" . formatVal($fetchGet['OtherChrgReson'] ?? '') . "): </strong>" . formatVal($fetchGet['other_charge_amt'] ?? '') . "<br>";
                                echo "<strong>Total Assignment Amount: </strong>" . formatVal($pdtlrec['transac_amt'] ?? '') . "<br>";
                                echo "<strong>Message During Assignment: </strong>" . formatVal($fetchGet['remark'] ?? '') . "<br>";
                            } else {
                                echo "<strong class='text-danger'>FNF  Assignment Details Not Found</strong>";
                            }
                        } else if ($trnscto == 'cheque') {
                            $sqlget = mysqli_query($con, "SELECT x.id, x.payent_id, x.pay_rqst_id, x.chqno,x.purpose,x.chqmessage,x.chq_rqst_amt, y.supplier_name, z.fullname FROM `fin_payment_entry_chq` x LEFT JOIN prj_supplier y ON (x.chqclient = y.id) LEFT JOIN mstr_emp z ON (x.req_by = z.id) WHERE x.payent_id = '$pmtid'");

                            if ($sqlget && mysqli_num_rows($sqlget) > 0) {
                                $fetchGet = mysqli_fetch_assoc($sqlget);

                                $PayreqeustId = $fetchGet['pay_rqst_id'] ?? '';

                                echo "<strong>Actual Payee Name: </strong>" . formatVal($fetchGet['supplier_name'] ?? '') . "<br>";
                                echo "<strong>Cheque Number: </strong>" . formatVal($fetchGet['chqno'] ?? '') . "<br>";
                                echo "<strong>Cheque Message: </strong>" . formatVal($fetchGet['chqmessage'] ?? '') . "<br>";
                                echo "<strong>Request Amount: </strong>" . formatVal($fetchGet['chq_rqst_amt'] ?? '') . "<br>";
                                echo "<strong>Request By: </strong>" . formatVal($fetchGet['fullname'] ?? '') . "<br>";
                                echo "<strong>Total Assignment Amount: </strong>" . formatVal($pdtlrec['transac_amt'] ?? '') . "<br>";
                                echo "<strong>Message During Assignment: </strong>" . formatVal($fetchGet['purpose'] ?? '') . "<br>";
                            } else {
                                echo "<strong class='text-danger'>Patty Cash Assignment Details Not Found</strong>";
                            }
                        }else if ($trnscto == 'direct_customer') {
                            $sqlget = mysqli_query($con, "SELECT x.expns_for, p.pname,sp.spname,x.taxprefer, x.ref_no, dc.pri_cnt_name FROM `fin_payment_entry_dir_cstmr` x LEFT JOIN prj_project p ON (x.prjct = p.id) LEFT JOIN prj_subproject sp ON (sp.id = x.sub_prjct) LEFT JOIN tbl_dc_customer dc ON (dc.id = x.expns_for) WHERE x.payent_id = '$pmtid'");

                            if ($sqlget && mysqli_num_rows($sqlget) > 0) {
                                $fetchGet = mysqli_fetch_assoc($sqlget);

                                $PayreqeustId =  '';

                                echo "<strong>Actual Payee Name: </strong>" . formatVal($fetchGet['pri_cnt_name'] ?? '') . "<br>";
                                echo "<strong>Cheque Message: </strong>" . formatVal($fetchGet['chqmessage'] ?? '') . "<br>";
                                echo "<strong>Ref. No: </strong>" . formatVal($fetchGet['ref_no'] ?? '') . "<br>";
                                echo "<strong>Project Name: </strong>" . formatVal($fetchGet['pname'] ?? '') . "<br>";
                                echo "<strong>Sub Project Name: </strong>" . formatVal($fetchGet['spname'] ?? '') . "<br>";
                                echo "<strong>Total Assignment Amount: </strong>" . formatVal($pdtlrec['transac_amt'] ?? '') . "<br>";
                                echo "<strong>Message During Assignment: </strong>" . formatVal($fetchGet['taxprefer'] ?? '') . "<br>";
                            } else {
                                echo "<strong class='text-danger'>Direct Customer Assignment Details Not Found</strong>";
                            }
                        }  ?>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="bg-danger" style="color:white; background-color: #337ab7;"><strong>2. Payment Request Details</strong></td>
                </tr>
                <tr>
                    <?php
                    if (empty($PayreqeustId)) {
                        echo "<td colspan='2' class='text-center'><p class='text-danger' style='margin:10px;'>Not Available (No linked Payment Request found)</p></td>";
                    } else {
                        $unique_id = $organisationkd = $pname = $spname = $bank_branch = $acc_name = $patty_acc_number = $req_amount = $request_by = $remark = "";
                        $created_on = "00-00-0000";

                        if ($trnscto == 'patty_cash') {
                            $sqlReq = mysqli_query($con, "SELECT x.*, o.organisation, pr.pname, sp.spname, fp.bank_branch, fp.acc_name, y.fullname  FROM fin_patty_cash_request x  LEFT JOIN fin_patty_cash fp ON fp.acc_number = x.patty_acc_number  LEFT JOIN mstr_emp y ON x.created_by = y.id  LEFT JOIN prj_project pr ON x.prj_id = pr.id  LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id  LEFT JOIN prj_organisation o ON x.org_id = o.id  WHERE x.id = '$PayreqeustId'");

                            if ($sqlReq && mysqli_num_rows($sqlReq) > 0) {
                                $fetchReq = mysqli_fetch_assoc($sqlReq);

                                $unique_id         = $fetchReq['unique_id'] ?? '';
                                $organisationkd    = $fetchReq['organisation'] ?? '';
                                $pname             = $fetchReq['pname'] ?? '';
                                $spname            = $fetchReq['spname'] ?? '';
                                $bank_branch       = $fetchReq['bank_branch'] ?? '';
                                $acc_name          = $fetchReq['acc_name'] ?? '';
                                $patty_acc_number  = $fetchReq['patty_acc_number'] ?? '';
                                $req_amount        = $fetchReq['req_amount'] ?? '';
                                $request_by        = $fetchReq['fullname'] ?? '';
                                $remark            = $fetchReq['remark'] ?? '';
                                $created_on        = (!empty($fetchReq['created_on']) && $fetchReq['created_on'] != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetchReq['created_on'])) : '00-00-0000';
                            } ?>
                            <td>
                                <strong>Request No: </strong><?php echo formatVal($unique_id); ?><br>
                                <strong>Organisation: </strong><?php echo formatVal($organisationkd); ?><br>
                                <strong>Project Name: </strong><?php echo formatVal($pname); ?><br>
                                <strong>Sub Project Name: </strong><?php echo formatVal($spname); ?><br>
                                <strong>Bank & Branch: </strong><?php echo formatVal($bank_branch); ?><br>
                                <strong>Account Name: </strong><?php echo formatVal($acc_name); ?><br>
                                <strong>PettyCash Account No: </strong><?php echo formatVal($patty_acc_number); ?><br>
                            </td>
                            <td>
                                <strong>Request Amount: </strong><?php echo formatVal($req_amount); ?><br>
                                <strong>Created On: </strong><?php echo $created_on; ?><br>
                                <strong>Created By : </strong><?php echo formatVal($request_by); ?><br>
                                <strong>Remark : </strong><?php echo formatVal($remark); ?><br>
                            </td>
                        <?php } else if ($trnscto == 'cheque') {

                            $query = mysqli_query($con, "SELECT x.id,x.entrydate,x.chquniqnm,x.amount,x.descrip,
                                s.supplier_name, m.fullname,o.organisation, p.pname, sp.spname 
                                FROM chq_rqentry x
                                LEFT JOIN prj_supplier s ON x.prtynm = s.id AND s.status = '1'
                                LEFT JOIN mstr_emp m ON x.created_by=m.id
                                LEFT JOIN prj_organisation o ON x.organisation=o.id
                                LEFT JOIN prj_project p ON x.prjct = p.id
                                LEFT JOIN prj_subproject sp ON x.subprjct = sp.id
                                WHERE x.status = '1' AND (x.id='$PayreqeustId' OR x.chquniqnm='$payrequestNo')");

                            $fetch = mysqli_fetch_object($query);

                            $entrydate     = $fetch->entrydate;
                            $chquniqnm     = $fetch->chquniqnm;
                            $organisation  = $fetch->organisation;
                            $supplier_name = $fetch->supplier_name;
                            $createdBy     = $fetch->fullname;
                            $pname         = $fetch->pname;
                            $spname        = $fetch->spname;
                            $req_amount    = $fetch->amount;
                            $description   = $fetch->descrip; ?>
                            <td>
                                <strong>Request No: </strong><?= formatVal($chquniqnm); ?><br>
                                <strong>Organisation: </strong><?= formatVal($organisation); ?><br>
                                <strong>Party: </strong><?= formatVal($supplier_name); ?><br>
                                <strong>Project Name: </strong><?= formatVal($pname); ?><br>
                                <strong>Sub Project Name: </strong><?= formatVal($spname); ?><br>
                            </td>

                            <td>
                                <strong>Request Amount: </strong><?= formatVal($req_amount, 'amount'); ?><br>
                                <strong>Created On: </strong><?= formatVal($entrydate, 'date', 'd-m-Y'); ?><br>
                                <strong>Created By: </strong><?= formatVal($createdBy); ?><br>
                                <strong>Remark: </strong><?= formatVal($description); ?><br>
                            </td>
                        <?Php } else if ($trnscto == 'fnf') {
                            $id = $PayreqeustId;

                            $result = mysqli_query($con, "SELECT s.*, s.id as set_id, x.position, f.id AS reg_id, f.emp, f.joindt, f.regndt, f.lastdt, 
                                        f.noticeprd, f.totalprd, f.noticeprd_apc, f.location_id, f.department_id, f.notice_deviation, 
                                        x.employee_id, f.prj_id, f.subprj_id, f.organization_id,
                                        dc.total_amount_dept, man.total_amount_mang, fc.total_entry, hra.total_amount_hr,
                                        y.fullname AS name, l.lname, o.organisation, p.pname, sp.spname, d.dept_name

                                        FROM hr_employee_service_register x
                                        LEFT JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)
                                        LEFT JOIN hr_department d ON x.department_id = d.id
                                        LEFT JOIN hr_location l ON x.location_id = l.id
                                        LEFT JOIN fin_fnf f ON f.emp = y.id

                                        LEFT JOIN hr_fnf_dept_clearance dc ON dc.id = (SELECT id FROM hr_fnf_dept_clearance WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)
                                        LEFT JOIN hr_fnf_clearance_management man ON man.id = (SELECT id FROM hr_fnf_clearance_management WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)
                                        LEFT JOIN hr_fnf_clearance_finance fc ON fc.id = (SELECT id FROM hr_fnf_clearance_finance WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)
                                        LEFT JOIN hr_fnf_clearance_hr_admin hra ON hra.id = (SELECT id FROM hr_fnf_clearance_hr_admin WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)

                                        LEFT JOIN hr_fnf_settlements s ON f.emp = s.emp_id
                                        LEFT JOIN prj_organisation o ON f.organization_id = o.id
                                        LEFT JOIN prj_project p ON f.prj_id = p.id
                                        LEFT JOIN prj_subproject sp ON f.subprj_id = sp.id

                                        WHERE y.id = '$user_name_id' AND s.id = $id");

                            $fetch = mysqli_fetch_object($result);

                            //================ BASIC INFO =================
                            $emp_id        = $fetch->emp;
                            $employee_id   = $fetch->employee_id;
                            $emp_fullname  = $fetch->emp ? strip_tags(getAllemployeedetails($con, $fetch->emp)) : 'NA';
                            $fnf_unique_id = $fetch->fnf_unique_id ?? 'NA';

                            $lname     = $fetch->lname ?? 'NA';
                            $dept_name = $fetch->dept_name ?? 'NA';
                            $dsgntn    = $fetch->position ?? 'NA';
                            $totalprd  = $fetch->totalprd ?? 'NA';

                            $joindt = ($fetch->joindt && $fetch->joindt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->joindt)) : 'NA';
                            $regndt = ($fetch->regndt && $fetch->regndt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->regndt)) : 'NA';
                            $lastdt = ($fetch->lastdt && $fetch->lastdt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->lastdt)) : 'NA';

                            $noticeprd        = $fetch->noticeprd ?? 0;
                            $notice_deviation = $fetch->notice_deviation ?? 0;

                            $organisation = $fetch->organisation ?? 'NA';
                            $pname        = $fetch->pname ?? 'NA';
                            $spname       = $fetch->spname ?? 'NA';

                            //================ CREATED INFO =================
                            $created_on = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00')
                                ? date('d-m-Y H:i:s', strtotime($fetch->created_on))
                                : 'NA';

                            $created_by = $fetch->created_by ?? 0;
                            $createdby  = $created_by ? getAllemployeedetails($con, $created_by) : "Not Available";

                            //================ AMOUNTS =================
                            $total_amount_hr   = $fetch->total_amount_hr ?? 0;
                            $total_amount_mang = $fetch->total_amount_mang ?? 0;
                            $total_amount_dept = $fetch->total_amount_dept ?? 0;
                            $total_entry       = $fetch->total_entry ?? 0;

                            //================ EARNINGS =================
                            $salary_pending_extract = $fetch->salary_pending_extract ?? 0;
                            $salary_pending_allowed = $fetch->salary_pending_allowed ?? 0;
                            $salary_pending_amount  = $fetch->salary_pending_amount ?? 0;

                            $leave_encashment_extract = $fetch->leave_encashment_extract ?? 0;
                            $suffix = ($leave_encashment_extract == 1) ? 'day' : 'days';
                            $leave_encashment_allowed = $fetch->leave_encashment_allowed ?? 0;
                            $leave_encashment_amount  = $fetch->leave_encashment_amount ?? 0;

                            $notice_period_extract = $fetch->notice_period_extract ?? 0;
                            $notice_period_allowed = $fetch->notice_period_allowed ?? 0;
                            $notice_period_amount  = $fetch->notice_period_amount ?? 0;

                            //================ DEDUCTIONS =================
                            $department_allowed = $fetch->department_allowed ?? 0;
                            $department_amount  = $fetch->department_amount ?? 0;

                            $finance_allowed = $fetch->finance_allowed ?? 0;
                            $finance_amount  = $fetch->finance_amount ?? 0;

                            $management_allowed = $fetch->management_allowed ?? 0;
                            $management_amount  = $fetch->management_amount ?? 0;

                            $hr_allowed = $fetch->hr_allowed ?? 0;
                            $hr_amount  = $fetch->hr_amount ?? 0;

                            $notice_deduction_extract = $fetch->notice_deduction_extract ?? 0;
                            $notice_deduction_allowed = $fetch->notice_deduction_allowed ?? 0;
                            $notice_deduction_amount  = $fetch->notice_deduction_amount ?? 0;

                            $other_deduction_allowed = $fetch->other_deduction_allowed ?? 0;
                            $other_deduction_amount  = $fetch->other_deduction_amount ?? 0;

                            $notice_wave_off       = $fetch->notice_wave_off ?? 'NA';
                            $other_earnings_amount = $fetch->other_earnings_amount ?? 'NA';

                            //================ TOTAL =================
                            $total_deduction_extract = $fetch->total_deduction_extract ?? 0;
                            $total_deduction_allowed = $fetch->total_deduction_allowed ?? 0;
                            $total_deduction_amount  = $fetch->total_deduction_amount ?? 0;

                            $total_earnings = $fetch->total_earnings ?? 0;

                            $final_amount = (!empty($fetch->final_amount))
                                ? number_format($fetch->final_amount, 2) . ' (' . convertToIndianCurrency($fetch->final_amount) . ' Only)'
                                : '0.00 (Rupees Zero Only)';

                            $settlement_remark    = $fetch->settlement_remark ?? 'NA';
                            $settlement_unique_id = $fetch->settlement_unique_id ?? 'NA';

                            $other_earnings_reason  = $fetch->other_earnings_reason ?? 'NA';
                            $other_deduction_reason = $fetch->other_deduction_reason ?? 'NA'; ?>

                            <td colspan="2"> <!-- adjust colspan based on your parent table -->

                                <!-- ===== BASIC INFO ===== -->
                                <div class="row">
                                    <div>
                                        <h5 class="text-center text-danger" style="margin-top:5px;">FNF Reqeust Details</h5>
                                        <div class="col-md-6">
                                            <strong>Name:</strong> <?= formatVal($emp_fullname); ?><br>
                                            <strong>Request No:</strong> <?= formatVal($fnf_unique_id); ?><br>
                                            <strong>Employee ID:</strong> <?= formatVal($employee_id); ?><br>
                                            <strong>Department:</strong> <?= formatVal($dept_name); ?><br>

                                            <strong>Designation:</strong> <?= formatVal($dsgntn); ?><br>
                                            <strong>Joining Date:</strong> <?= formatVal($joindt, 'date', 'd-m-Y'); ?><br>
                                            <strong>Resignation Date:</strong> <?= formatVal($regndt, 'date', 'd-m-Y'); ?><br>
                                            <strong>Last Working Date:</strong> <?= formatVal($lastdt, 'date', 'd-m-Y'); ?><br>

                                            <strong>Service Length:</strong> <?= formatVal($totalprd); ?><br>
                                            <strong>Notice Period:</strong> <?= formatVal($fetch->noticeprd_apc ?? 0); ?><br>
                                            <strong>Worked Days:</strong> <?= formatVal($noticeprd); ?><br>
                                            <strong>Location:</strong> <?= formatVal($lname); ?><br>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Deviation:</strong> <?= formatVal($notice_deviation); ?><br>
                                            <strong>Organisation:</strong> <?= formatVal($organisation); ?><br>
                                            <strong>Project:</strong> <?= formatVal($pname); ?><br>
                                            <strong>Sub Project:</strong> <?= formatVal($spname); ?><br>
                                            <strong>Created By:</strong> <?= formatVal($createdby); ?><br>
                                            <strong>Created On:</strong> <?= formatVal($created_on, 'date', 'd-m-Y H:i:s'); ?><br>
                                            <strong>Settlement ID:</strong> <?= formatVal($settlement_unique_id); ?><br>
                                            <strong>Remark:</strong> <?= formatVal($settlement_remark); ?><br>
                                        </div>
                                    </div>
                                </div>
                                <!-- ===== SETTLEMENT TABLE ===== -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <h5 class="text-danger" style="margin-top:5px;">Settlement Details</h5>
                                        <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                            <thead>
                                                <tr>
                                                    <th colspan="4" class="bg-success text-center">Earnings</th>
                                                    <th colspan="4" class="bg-success text-center">Deductions</th>
                                                </tr>
                                                <tr>
                                                    <th class="bg-dark text-center"></th>
                                                    <th class="bg-dark text-center">Extract</th>
                                                    <th class="bg-dark text-center">Allowed</th>
                                                    <th class="bg-dark text-center">Amount</th>
                                                    <th class="bg-dark text-center"></th>
                                                    <th class="bg-dark text-center">Extract</th>
                                                    <th class="bg-dark text-center">Allowed</th>
                                                    <th class="bg-dark text-center">Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>Salary Pending</td>
                                                    <td><?= $salary_pending_extract ?></td>
                                                    <td><?= $salary_pending_allowed ?></td>
                                                    <td><?= $salary_pending_amount ?></td>

                                                    <td>Department</td>
                                                    <td><?= $total_amount_dept ?></td>
                                                    <td><?= $department_allowed ?></td>
                                                    <td><?= $department_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td>Leave Encashment</td>
                                                    <td><?= $leave_encashment_extract . ' ' . $suffix ?></td>
                                                    <td><?= $leave_encashment_allowed . ' ' . $suffix ?></td>
                                                    <td><?= $leave_encashment_amount ?></td>

                                                    <td>Finance</td>
                                                    <td><?= $total_entry ?></td>
                                                    <td><?= $finance_allowed ?></td>
                                                    <td><?= $finance_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td>Notice Period</td>
                                                    <td><?= $notice_period_extract . ' ' . $suffix ?></td>
                                                    <td><?= $notice_period_allowed . ' ' . $suffix ?></td>
                                                    <td><?= $notice_period_amount ?></td>

                                                    <td>Management</td>
                                                    <td><?= $total_amount_mang ?></td>
                                                    <td><?= $management_allowed ?></td>
                                                    <td><?= $management_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td>Other Earnings</td>
                                                    <td colspan="2"><?= htmlspecialchars($other_earnings_reason) ?></td>
                                                    <td><?= $other_earnings_amount ?></td>

                                                    <td>HR & Admin</td>
                                                    <td><?= $total_amount_hr ?></td>
                                                    <td><?= $hr_allowed ?></td>
                                                    <td><?= $hr_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td>Notice Deduction</td>
                                                    <td><?= $notice_deduction_extract ?></td>
                                                    <td><?= $notice_deduction_allowed ?></td>
                                                    <td><?= $notice_deduction_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="3" align="right">Wave Off</td>
                                                    <td><?= $notice_wave_off ?></td>

                                                    <td>Other Deduction</td>
                                                    <td><?= htmlspecialchars($other_deduction_reason) ?></td>
                                                    <td><?= $other_deduction_allowed ?></td>
                                                    <td><?= $other_deduction_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="3" align="right"><strong>Total Earnings</strong></td>
                                                    <td><?= $total_earnings ?></td>

                                                    <td><strong>Total Deduction</strong></td>
                                                    <td><?= $total_deduction_extract ?></td>
                                                    <td><?= $total_deduction_allowed ?></td>
                                                    <td><?= $total_deduction_amount ?></td>
                                                </tr>

                                                <tr>
                                                    <td colspan="4"><strong>Final Amount</strong></td>
                                                    <td colspan="4"><?= $final_amount ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- ===== APPROVAL HISTORY ===== -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <h5 class="text-danger" style="margin-top:5px;">Action Message</h5>

                                        <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                            <thead>
                                                <tr>
                                                    <th class="bg-dark text-center">Sl.No</th>
                                                    <th class="bg-dark text-center">Status</th>
                                                    <th class="bg-dark text-center">Action By</th>
                                                    <th class="bg-dark text-center">Date</th>
                                                    <th class="bg-dark text-center">Message</th>
                                                    <th class="bg-dark text-center">IP</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $resqry = "SELECT * FROM hr_fnf_settlements_approval WHERE settlements_id='$PayreqeustId' ORDER BY id DESC";
                                                $resultapp = mysqli_query($con, $resqry);

                                                if (mysqli_num_rows($resultapp) == 0) {
                                                    echo '<tr><td colspan="6">No record found</td></tr>';
                                                } else {
                                                    $i = 1;
                                                    while ($row = mysqli_fetch_object($resultapp)) {

                                                        $emp = mysqli_fetch_object(mysqli_query(
                                                            $con,
                                                            "SELECT fullname FROM mstr_emp WHERE id='$row->act_prsn' AND status='1'"
                                                        ));
                                                ?>
                                                        <tr>
                                                            <td><?= $i++ ?></td>
                                                            <td><?= $row->stage_remark ?></td>
                                                            <td><?= $emp->fullname ?? 'NA' ?></td>
                                                            <td><?= ($row->act_time && $row->act_time != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->act_time)) : 'NA' ?></td>
                                                            <td><?= $row->msg ?></td>
                                                            <td><?= $row->ip_add ?></td>
                                                        </tr>
                                                <?php }
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </td>
                    <?php
                        }
                    } ?>
                </tr>
            </table>
        </div>
    </div>
<?php
}
?>



<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .vlSp {
        vertical-align: middle !important;
    }

    .vlSpF {
        vertical-align: middle !important;
        padding: 2px 4px 2px 3px !important;
    }

    .overflowsp {
        max-height: 350px;
        overflow-y: auto;
        position: relative;
    }

    /*Ensure table layout is stable */
    .overflowsp table {
        width: 100%;
        border-collapse: collapse;
    }

    /*Fix thead */
    .overflowsp thead {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    /*Fix tfoot */
    .overflowsp tfoot {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 10;
    }

    /*Add box-shadow to separate head & foot visually */
    .overflowsp thead th,
    .overflowsp tfoot td {
        box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1);
    }

    /*Optional: Prevent text from wrapping */
    .overflowsp th,
    .overflowsp td {
        white-space: nowrap;
    }
</style>