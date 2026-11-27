<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');


if (isset($_GET['request_num'])) {
    $request_num = mysqli_real_escape_string($con, $_GET['request_num']);


$result = mysqli_query($con, "SELECT 
    s.*,s.id as set_id, x.position,
    f.id AS reg_id, f.emp, f.joindt, f.regndt, f.lastdt, f.noticeprd, f.totalprd, 
    f.dsgntn, f.noticeprd_apc, f.location_id, f.department_id, f.notice_deviation,
    x.id AS ser_id, x.employee_id, f.prj_id, f.subprj_id, f.organization_id,
    dc.total_amount_dept, man.total_amount_mang, fc.total_entry, hra.total_amount_hr,
    y.id, y.fullname AS name, x.location_id, l.lname, o.organisation, 
    p.pname, sp.spname, d.dept_name, x.dept_head, x.reporting_person
FROM 
    hr_employee_service_register x

LEFT JOIN mstr_emp y 
    ON (x.ref_id = 0 AND x.emp_name = y.id)
    OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)

LEFT JOIN hr_department d ON x.department_id = d.id
LEFT JOIN hr_location l ON x.location_id = l.id
LEFT JOIN mstr_emp z ON x.dept_head = z.id

LEFT JOIN fin_fnf f ON f.emp = y.id
LEFT JOIN hr_fnf_dept_clearance dc ON dc.id = (SELECT id FROM hr_fnf_dept_clearance WHERE emp_id = f.emp  ORDER BY id DESC LIMIT 1)
LEFT JOIN hr_fnf_clearance_management man ON man.id = (SELECT id FROM hr_fnf_clearance_management WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)
LEFT JOIN hr_fnf_clearance_finance fc ON fc.id = (SELECT id FROM hr_fnf_clearance_finance  WHERE emp_id = f.emp  ORDER BY id DESC LIMIT 1)
LEFT JOIN hr_fnf_clearance_hr_admin hra ON hra.id = ( SELECT id FROM hr_fnf_clearance_hr_admin  WHERE emp_id = f.emp ORDER BY id DESC LIMIT 1)

LEFT JOIN hr_fnf_settlements s ON f.emp = s.emp_id
LEFT JOIN mstr_emp cy ON s.created_by = cy.id
LEFT JOIN prj_organisation o ON f.organization_id = o.id
LEFT JOIN prj_project p ON f.prj_id = p.id
LEFT JOIN prj_subproject sp ON f.subprj_id = sp.id

WHERE 
    s.settlement_unique_id = '$request_num'");

$fetch                 = mysqli_fetch_object($result);
$emp_fullname          = !empty($fetch->emp) ? strip_tags(getAllemployeedetails($con, $fetch->emp)) : 'NA';
$final_amount          = !empty($fetch->final_amount) ? $fetch->final_amount : 'NA';
$final_amount_words    = ($final_amount > 0) ? convertToIndianCurrency($final_amount) : 'NA';
$joindt                = ($fetch->joindt && $fetch->joindt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->joindt)) : 'NA';
$regndt                = ($fetch->regndt && $fetch->regndt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->regndt)) : 'NA';
$lastdt                = ($fetch->lastdt && $fetch->lastdt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->lastdt)) : 'NA';

}
?>
<link rel="stylesheet" href="fnf_pay_assign/fnf_details.css">
<div class="fnf-container">
    <!-- MAIN HEADING -->
    <h4 class="fnf-header">FNF – FULL & FINAL SETTLEMENT DETAILS</h4>
    <!-- ===================== STAGE 1 ===================== -->
    <h5 class="fnf-section-title">Employee Details</h5>
    <div class="row">
    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Name Of The Employee</label>
            <input type="text" class="form-control" value="<?= $emp_fullname ?>" readonly>
        </div>
    </div>
    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Employee ID</label>
            <input type="text" class="form-control" value="<?= $fetch->employee_id ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Department</label>
            <input type="text" class="form-control" value="<?= $fetch->dept_name ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Designation</label>
            <input type="text" class="form-control" value="<?= $fetch->dsgntn ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Organization</label>
            <input type="hidden" name="organization" id="organization"  value="<?= $fetch->organization_id ?>">
            <input type="text" class="form-control" value="<?= $fetch->organisation ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Project</label>
            <input type="hidden" name="project_id" value="<?= $fetch->prj_id ?>">
            <input type="text" class="form-control" value="<?= $fetch->pname ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Sub Project</label>
            <input type="hidden" name="subproject_id" value="<?= $fetch->subprj_id ?>">
            <input type="text" class="form-control" value="<?= $fetch->spname ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Date Of Joining</label>
            <input type="text" class="form-control"  value="<?= $joindt ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Date Of Resignation</label>
            <input type="text" class="form-control" value="<?= $regndt ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Last Working Day</label>
            <input type="text" class="form-control"  value="<?= $lastdt ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Service Length</label>
            <input type="text" class="form-control" value="<?= $fetch->totalprd ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Notice Period As per Company</label>
            <input type="text" class="form-control" value="<?= $fetch->noticeprd_apc ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Deviation In Notice Days</label>
            <input type="text" class="form-control" value="<?= $fetch->notice_deviation ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>Last Working Location</label>
            <input type="text" class="form-control" value="<?= $fetch->lname ?>" readonly>
        </div>
    </div>

    <div class="col-lg-2 col-md-6">
        <div class="form-group">
            <label>No. Of Days Working On Notice Period</label>
            <input type="text" class="form-control" value="<?= $fetch->noticeprd ?>" readonly>
        </div>
    </div>
    <input type="hidden" class="form-control" name="reg_id" value="<?= $fetch->reg_id ?>" readonly>
    <input type="hidden" class="form-control" name="emp_id" value="<?= $fetch->emp_id ?>" readonly>
    <input type="hidden" class="form-control" name="final_amount" value="<?= $fetch->final_amount ?>" readonly>
    <input type="hidden" class="form-control" name="fnf_settlement_id" value="<?= $fetch->set_id ?>" readonly>
    <input type="hidden" name="preqnum" value="<?= $fetch->settlement_unique_id; ?>">
</div>

    <!-- ===================== STAGE 2 ===================== -->
    <div style="border-top:1px solid #ddd; margin-top:20px; padding-top:15px;">
        <h5 class="fnf-section-title">Settlement Details (Earnings & Deductions)</h5>
         <div class="table-responsive">
            <table class="table table-bordered align-middle settlement-table">
                <thead class="table-light">
                    <tr>
                        <th colspan="4" class="bg-success text-white text-center">EARNINGS</th>
                        <th colspan="4" class="bg-success text-white text-center">DEDUCTIONS</th>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <th>Extract</th>
                        <th>Allowed</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Extract</th>
                        <th>Allowed</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr>
                        <td><b>Finance Department</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_extract_earning ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_allowed_earning ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_amount_earning ?>" readonly></td>
                        <td><b>Finance Department</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_extract ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_allowed ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->finance_amount ?>" readonly></td>
                    </tr>
                    <!-- Row 2 -->
                    <tr>
                        <td colspan="4"></td>
                        <td><b>Department</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->total_amount_dept ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->department_allowed ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->department_amount ?>" readonly></td>
                    </tr>           
                    <!-- Row 3 -->
                    <tr>
                        <td colspan="4"></td>
                        <td><b>Management Department</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->total_amount_mang ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->management_allowed ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->management_amount ?>" readonly></td>
                    </tr>
                    <!-- Row 4 -->
                    <tr>
                        <td colspan="4"></td>
                        <td><b>HR & Admin Department</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->total_amount_hr ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->hr_allowed ?>"readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->hr_amount ?>" readonly></td>
                    </tr>
                    <!-- Row 5 -->
                    <tr>
                        <td><b>Salary Pending</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->salary_pending_extract ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->salary_pending_allowed ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->salary_pending_amount ?>" readonly></td>                
                        <td colspan="4"></td>
                    </tr>
                    <!-- Row 6 -->
                    <tr>             
                        <td><b>Leave Encashment</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->leave_encashment_extract.' '.$suffix ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->leave_encashment_allowed.' '.$suffix ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->leave_encashment_amount ?>" readonly></td>
                        <td colspan="2" class="text-end"><b>Notice Period Wave Off</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_wave_off ?>" readonly></td>
                    </tr>
                    <!--------row 7 ------------->
                    <tr>
                        <td><b>Notice Period (Earning)</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_period_extract.' '.$suffix ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_period_allowed.' '.$suffix ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_period_amount ?>" readonly></td>
                        <td><b>	Notice Period Deduction</b></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_deduction_extract.' '.$suffix ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_deduction_allowed.' '.$suffix ?>"readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->notice_deduction_amount ?>" readonly></td>         
                    </tr>
                    <!-- Row 8 -->
                    <tr>
                        <td><b>Other Charge(Reason & Amount)</b></td>
                        <td colspan="2">
                            <textarea class="form-control" readonly><?= !empty($fetch->other_earnings_reason) ? htmlspecialchars($fetch->other_earnings_reason)  : 'NA' ?></textarea>
                        </td>
                        <td><input type="text" class="form-control" value="<?= $fetch->other_earnings_amount ?>"readonly></td>
                        <td><b>Other Deduction (Reason & Amount)</b></td>
                        <td>
                            <textarea class="form-control" readonly><?= !empty($fetch->other_deduction_reason)? htmlspecialchars($fetch->other_deduction_reason) : 'NA' ?></textarea>
                        </td>
                        <td><input type="text" class="form-control" value="<?= $fetch->other_deduction_allowed ?>" readonly></td>
                        <td><input type="text" class="form-control" value="<?= $fetch->other_deduction_amount ?>" readonly></td>
                    </tr>
                    <!-- Row 9 Totals -->
                    <tr class="bg-light">
                        <td colspan="3" class="text-end"><b>Total Earnings</b></td>
                        <td><input type="text" class="form-control fw-bold text-success" value="<?= $fetch->total_earnings ?>" readonly>
                        </td>
                        <td colspan="3" class="text-end"><b>Total Deduction</b></td>
                        <td><input type="text" class="form-control fw-bold" value="<?= $fetch->total_deduction_amount ?>" readonly>
                        </td>
                    </tr>

                    <!-- Final Payable -->
                    <tr>
                        <td colspan="4" class="table-heading final final_amount">Final Amount Be Paid To The Employee</td>
                        <td colspan="4" class="final_amount_cell">
                            <span class="final_amount">
                                <?= $final_amount > 0 
                                    ? number_format($final_amount,2).' ('.$final_amount_words.')' 
                                    : '0 (NA)' ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    <!-- ===================== STAGE 3 ===================== -->
    <div style="border-top:1px solid #ddd; margin-top:20px; padding-top:15px;">
        <h5 class="fnf-section-title">Assignment Details</h5>

        <div class="row">

            <div class="col-lg-3">
                <div class="form-group">
                    <label>Attachment</label>
                    <input type="file" name="fnf_attachment" class="form-control" accept="image/png, image/jpeg">
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label>Other Charges Reason</label>
                    <select class="form-control select2" name="other_charges_reason" id="othres">
                        <option value="">Select Reason</option>
                        <?php                       
                            $other_charges_query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE '%Indivisual%'";
                            $other_charges_result = mysqli_query($con, $other_charges_query);
                            while($row = mysqli_fetch_assoc($other_charges_result)) { ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['subtypenm']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="form-group">
                    <label>Other Charges Amount</label>
                    <input type="number" name="other_charge_amount" id="oth_amount" class="form-control" value="0.00">
                </div>
            </div>

            <div class="col-lg-3">
                <div class="form-group">
                    <label>Remark <span style="color:red;">*</span></label>
                    <textarea name="fnf_remark" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="form-group">
                    <label>Total Requested Amount</label>
                    <input type="text" name="total_reqamount" id="total_requested_amount" class="form-control" value="<?= $final_amount ?>" readonly style="font-weight:bold;">
                </div>
            </div>
        </div>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
document.getElementById('oth_amount').addEventListener('input', function() {
    var baseAmount = parseFloat(<?= json_encode($final_amount) ?>) || 0;
    var otherCharge = parseFloat(this.value) || 0;
    var total = baseAmount + otherCharge;
    
    document.getElementById('total_requested_amount').value = total.toFixed(2);
});
</script>