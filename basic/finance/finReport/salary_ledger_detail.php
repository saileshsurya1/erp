<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: salary_ledger_detail.php
# About Page: Returns employee-wise detail HTML for the Salary & Wages ledger modal.
#             ?type=salary&id=..  -> hr_employee_salary_report
#             ?type=arrear&id=..  -> hr_employee_salary_arrear_report
#             ?type=bonus&id=..   -> hr_bonus_emp_list
#             ?type=fnf&id=..     -> hr_fnf_settlements
# Creation By: Alok Kumar Dash
# Creation Date: 06-11-26
//======================================================================================
require_once('../../auth.php');
require_once('../../config.php');
include "funcation_gen_ledg.php";

$db   = new Dbfunctions($con);
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ------------------------------------------------------------------ helpers
function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES);
}

function money($v)
{
    return number_format((float)$v, 2);
}

// name from a master table by id ('-' when id is empty)
function nm($db, $col, $table, $id)
{
    $id = (int)$id;
    return $id > 0 ? h($db->shownamefromidAlt($col, $table, "id=$id")) : '-';
}

// employee code from service register (latest row), same join as the rest of the ERP
function empCode($db, $empId)
{
    $empId = (int)$empId;
    if ($empId <= 0) {
        return '-';
    }
    $q = $db->getRecordsfromDatabase(
        "x.employee_id AS emp_code",
        "hr_employee_service_register x INNER JOIN mstr_emp y ON ((x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id))",
        "y.id = $empId",
        "x.id DESC",
        "1"
    );
    $r = $q->fetch_assoc();
    return $r ? h($r['emp_code']) : '-';
}

// 4-column key/value grid  [label, value, label, value]
function infoGrid(array $pairs)
{
    echo '<table class="table table-bordered table-condensed" style="margin-bottom:12px;"><tbody>';
    for ($i = 0; $i < count($pairs); $i += 2) {
        echo '<tr>';
        echo '<th style="width:18%;background:#f5f5f5;">' . $pairs[$i][0] . '</th><td style="width:32%;">' . $pairs[$i][1] . '</td>';
        if (isset($pairs[$i + 1])) {
            echo '<th style="width:18%;background:#f5f5f5;">' . $pairs[$i + 1][0] . '</th><td style="width:32%;">' . $pairs[$i + 1][1] . '</td>';
        } else {
            echo '<th style="background:#f5f5f5;"></th><td></td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}

// amount table : $heads = column titles, $rows = [ [label, v1, v2 ...], ... ]  (section rows : ['__section', 'Title'])
function amountTable(array $heads, array $rows)
{
    echo '<table class="table table-bordered table-condensed table-striped"><thead><tr class="info">';
    foreach ($heads as $k => $t) {
        echo '<th style="text-align:' . ($k == 0 ? 'left' : 'right') . ';">' . $t . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $r) {
        if ($r[0] === '__section') {
            echo '<tr><td colspan="' . count($heads) . '" style="background:#fcf8e3;font-weight:bold;">' . $r[1] . '</td></tr>';
            continue;
        }
        echo '<tr>';
        foreach ($r as $k => $v) {
            echo '<td style="text-align:' . ($k == 0 ? 'left' : 'right') . ';">' . $v . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}

function notFound()
{
    echo '<p class="text-danger text-center" style="padding:30px;">No details found.</p>';
}

// ------------------------------------------------------------------ main
if ($id <= 0 || !in_array($type, ['salary', 'arrear', 'bonus', 'fnf'], true)) {
    notFound();
    exit;
}

try {
    // =============================================== SALARY : hr_employee_salary_report
    if ($type === 'salary') {
        $q = $db->getRecordsfromDatabase("*", "hr_employee_salary_report", "id=$id", "", "1");
        $r = $q->fetch_assoc();
        if (!$r) { notFound(); exit; }

        $month = $db->shownamefromidAlt("month", "hr_employee_salary_processing", "id=" . (int)$r['unique_id']);
        $month = (strtotime($month) !== false && $month !== 'No records found') ? date('M-Y', strtotime($month)) : '-';

        infoGrid([
            ['Employee',      nm($db, 'fullname', 'mstr_emp', $r['emp_id'])],
            ['Employee ID',   h($r['employ_id'])],
            ['Request No.',   h($r['req_id'])],
            ['Salary Month',  h($month)],
            ['Organisation',  nm($db, 'organisation', 'prj_organisation', $r['org_nm'])],
            ['Project',       nm($db, 'pname', 'prj_project', $r['prj_id'])],
            ['Sub-project',   nm($db, 'spname', 'prj_subproject', $r['subprj_id'])],
            ['Location Type', h($r['location_type'])],
            ['Pay Days',      h($r['pay_days'])],
            ['Arrear Days',   h($r['arrear_day'])],
            ['ESI Applicable', h($r['esi'])],
            ['EPF Applicable', h($r['epfappli'])],
        ]);

        amountTable(['Particulars', 'Monthly', 'Earned', 'Arrear'], [
            ['__section', 'Earnings'],
            ['Basic',       money($r['basic']), money($r['basic_pay']), money($r['basic_arrear'])],
            ['HRA',         money($r['hra']),   money($r['hra_pay']),   money($r['hra_arrear'])],
            ['Conveyance',  money($r['ca']),    money($r['ca_pay']),    money($r['ca_arrear'])],
            ['Medical',     money($r['ma']),    money($r['ma_pay']),    money($r['ma_arrear'])],
            ['Incentive',   money($r['inc']),   money($r['inc_pay']),   money($r['inc_arrear'])],
            ['Special Pay', money($r['sp']),    money($r['sp_pay']),    money($r['sp_arrear'])],
            ['<b>Gross</b>', '<b>' . money($r['gross']) . '</b>', '<b>' . money($r['gross_pay']) . '</b>', '<b>' . money($r['gross_arrear']) . '</b>'],
            ['__section', 'Deductions / Contributions'],
            ['EPF (Employee)', money($r['epf']),      money($r['epf_pay']),      money($r['epf_arrear'])],
            ['ESI (Employee)', money($r['esi_emye']), money($r['esi_emye_pay']), money($r['esi_emye_arrear'])],
            ['ESI (Employer)', money($r['esi_empr']), money($r['esi_empr_pay']), money($r['esi_empr_arrear'])],
            ['Fooding',        money($r['fooding']),  money($r['fooding_pay']),  money($r['fooding_arrear'])],
        ]);

        amountTable(['Summary', 'Amount'], [
            ['CTC Pay',            money($r['ctc_pay'])],
            ['Arrear CTC Pay',     money($r['arrear_ctc_pay'])],
            ['OT Hours',           h($r['ot_hrs'])],
            ['OT Pay',             money($r['ot_pay'])],
            ['Salary Advance',     money($r['s_adv'])],
            ['Loan Advance',       money($r['l_adv'])],
            ['Asset Finance',      money($r['ast_fin'])],
            ['Current Net Pay',    money($r['cur_net_pay'])],
            ['Arrear Net Pay',     money($r['arr_net_pay'])],
            ['<b>Net Pay</b>',     '<b>' . money($r['net_pay']) . '</b>'],
        ]);
    }

    // =============================================== ARREAR : hr_employee_salary_arrear_report
    if ($type === 'arrear') {
        $q = $db->getRecordsfromDatabase("*", "hr_employee_salary_arrear_report", "id=$id", "", "1");
        $r = $q->fetch_assoc();
        if (!$r) { notFound(); exit; }

        // arrear period from the processing record
        $pq = $db->getRecordsfromDatabase("frm_mnth,to_month", "hr_employee_salary_arrear_processing", "id=" . (int)$r['unique_id'], "", "1");
        $pr = $pq->fetch_assoc();
        $period = $pr ? date('M-Y', strtotime($pr['frm_mnth'] . '-01')) . ' to ' . date('M-Y', strtotime($pr['to_month'] . '-01')) : '-';

        infoGrid([
            ['Employee',      nm($db, 'fullname', 'mstr_emp', $r['emp_id'])],
            ['Employee ID',   h($r['employ_id'])],
            ['Request No.',   h($r['req_id'])],
            ['Arrear Period', h($period)],
            ['Organisation',  nm($db, 'organisation', 'prj_organisation', $r['org_nm'])],
            ['Location Type', h($r['location_type'])],
        ]);

        amountTable(['Particulars', 'Amount'], [
            ['Arrear Days',    h($r['arrear_day'])],
            ['CTC Pay',        money($r['ctc_pay'])],
            ['Arrear CTC Pay', money($r['arrear_ctc_pay'])],
            ['<b>Net Pay</b>', '<b>' . money($r['net_pay']) . '</b>'],
        ]);
    }

    // =============================================== BONUS : hr_bonus_emp_list
    if ($type === 'bonus') {
        $q = $db->getRecordsfromDatabase("*", "hr_bonus_emp_list", "id=$id", "", "1");
        $r = $q->fetch_assoc();
        if (!$r) { notFound(); exit; }

        $bq = $db->getRecordsfromDatabase("req_no,b_type,b_mode,salary_date,org_id", "hr_bonus_request", "id=" . (int)$r['ebr_id'], "", "1");
        $br = $bq->fetch_assoc();

        infoGrid([
            ['Employee',        nm($db, 'fullname', 'mstr_emp', $r['emp_id'])],
            ['Employee ID',     empCode($db, $r['emp_id'])],
            ['Bonus Slip No.',  h($r['emp_sl_id'])],
            ['Request No.',     $br ? h($br['req_no']) : '-'],
            ['Bonus Type',      $br ? h(ucwords(strtolower($br['b_type']))) : '-'],
            ['Bonus Mode',      $br ? h(ucwords(strtolower($br['b_mode']))) : '-'],
            ['Salary Month',    $br ? h($br['salary_date']) : '-'],
            ['Organisation',    $br ? nm($db, 'organisation', 'prj_organisation', $br['org_id']) : '-'],
        ]);

        amountTable(['Particulars', 'Value'], [
            ['Bonus On',       h($r['bns_on'])],
            ['Rate',           money($r['bns_rate'])],
            ['Percentage',     h($r['bns_pre']) . ' %'],
            ['Days',           h($r['bns_days'])],
            ['<b>Bonus Amount</b>', '<b>' . money($r['bns_amt']) . '</b>'],
        ]);
    }

    // =============================================== FNF : hr_fnf_settlements
    if ($type === 'fnf') {
        $q = $db->getRecordsfromDatabase("*", "hr_fnf_settlements", "id=$id", "", "1");
        $r = $q->fetch_assoc();
        if (!$r) { notFound(); exit; }

        infoGrid([
            ['Employee',       nm($db, 'fullname', 'mstr_emp', $r['emp_id'])],
            ['Employee ID',    empCode($db, $r['emp_id'])],
            ['FNF No.',        h($r['fnf_unique_id'])],
            ['Settlement No.', h($r['settlement_unique_id'])],
            ['Organisation',   nm($db, 'organisation', 'prj_organisation', $r['organization_id'])],
            ['Project',        nm($db, 'pname', 'prj_project', $r['project_id'])],
            ['Sub-project',    nm($db, 'spname', 'prj_subproject', $r['subproject_id'])],
            ['Created On',     h(date('d-m-Y h:i A', strtotime($r['created_on'])))],
            ['Notice Wave Off', h($r['notice_wave_off'])],
            ['Remark',         h($r['settlement_remark'])],
        ]);

        amountTable(['Particulars', 'Extract', 'Allowed', 'Amount'], [
            ['__section', 'Earnings'],
            ['Salary Pending',    h($r['salary_pending_extract']),    h($r['salary_pending_allowed']),    money($r['salary_pending_amount'])],
            ['Leave Encashment',  h($r['leave_encashment_extract']),  h($r['leave_encashment_allowed']),  money($r['leave_encashment_amount'])],
            ['Notice Period',     h($r['notice_period_extract']),     h($r['notice_period_allowed']),     money($r['notice_period_amount'])],
            ['Other Earnings' . ($r['other_earnings_reason'] != '' ? ' (' . h($r['other_earnings_reason']) . ')' : ''), '', '', money($r['other_earnings_amount'])],
            ['<b>Total Earnings</b>', '', '', '<b>' . money($r['total_earnings']) . '</b>'],
            ['__section', 'Deductions'],
            ['Department',        h($r['department_extract']),        money($r['department_allowed']),    money($r['department_amount'])],
            ['Finance',           h($r['finance_extract']),           money($r['finance_allowed']),       money($r['finance_amount'])],
            ['Management',        h($r['management_extract']),        money($r['management_allowed']),    money($r['management_amount'])],
            ['HR',                h($r['hr_extract']),                money($r['hr_allowed']),            money($r['hr_amount'])],
            ['Notice Deduction',  h($r['notice_deduction_extract']),  h($r['notice_deduction_allowed']),  money($r['notice_deduction_amount'])],
            ['Other Deduction' . ($r['other_deduction_reason'] != '' ? ' (' . h($r['other_deduction_reason']) . ')' : ''), '', money($r['other_deduction_allowed']), money($r['other_deduction_amount'])],
            ['<b>Total Deduction</b>', money($r['total_deduction_extract']), money($r['total_deduction_allowed']), '<b>' . money($r['total_deduction_amount']) . '</b>'],
            ['__section', 'Final Settlement'],
            ['<b>Final Amount</b>', '', '', '<b>' . money($r['final_amount']) . '</b>'],
        ]);
    }
} catch (Exception $e) {
    echo '<p class="text-danger text-center" style="padding:30px;">Could not load details.</p>';
}
