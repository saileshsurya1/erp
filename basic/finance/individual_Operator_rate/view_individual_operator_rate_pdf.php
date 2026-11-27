<?php
ob_start();
if (session_id() == "") {
    session_start();
}
// START: 25-09-2026
require_once('../../config.php');
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
include_once('../../approvalmatrixfunction.php');
// 12-11-2026 start by sailesh
require_once('rate_helpers.php');
// 12-11-2026 end by sailesh

if (!isset($_SESSION['ERP_SESS_ID']) || trim($_SESSION['ERP_SESS_ID']) == '') {
    header("location:" . SITE_URL . "/index.php?msg=3");
    exit();
}

if (file_exists('../../mpdf/mpdf/vendor/autoload.php')) {
    require_once('../../mpdf/mpdf/vendor/autoload.php');
} elseif (file_exists('../../mpdf/mpdf/mpdf.php')) {
    @include_once('../../mpdf/mpdf/mpdf.php');
}
// END: 25-09-2026

$id = 0;
if (isset($_GET['view_id']) && !empty($_GET['view_id'])) {
    $id = intval($_GET['view_id']);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
}

if ($id <= 0) {
    die("Invalid Record ID.");
}

if (!function_exists('convertToIndianCurrency')) {
    function convertToIndianCurrency($number) {
        $no = floor($number);
        $decimal = round($number - $no, 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty',
            30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy',
            80 => 'Eighty', 90 => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($i < $digits_length) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
            } else $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? "And " . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
    }
}
// end 21-09-2026

$query = "SELECT a.*, b.organisation, c.pname, d.spname, e.distname, f.blockname, 
                 g.operatorname, g.operatorid as optr_code, h.sname, i.fullname, j.gpname 
          FROM fin_individual_operator_rate a 
          LEFT JOIN prj_organisation b ON (a.organisation_id = b.id) 
          LEFT JOIN prj_project c ON (a.projectid = c.id) 
          LEFT JOIN prj_subproject d ON (a.subprojectid = d.id) 
          LEFT JOIN prj_district e ON (a.distid = e.id) 
          LEFT JOIN prj_block f ON (a.blockid = f.id) 
          LEFT JOIN prj_optr_master g ON (a.operatorid = g.id OR a.operatorid = g.operatorid) 
          LEFT JOIN mstr_emp i ON (a.created_by = i.id) 
          LEFT JOIN prj_state h ON (a.stateid = h.id) 
          LEFT JOIN prj_gpanchayat j ON (a.gpid = j.id) 
          WHERE a.id = '$id'";

$res = mysqli_query($con, $query);
if (!$res || mysqli_num_rows($res) == 0) {
    die("Record not found.");
}

$row = mysqli_fetch_object($res);
// 21-09-2026 start by sailesh
$date_format = function_exists('getdateformat') ? getdateformat($con) : (function_exists('getDateFormat') ? getDateFormat($con) : 'd-m-Y');
$created_date = !empty($row->created_on) ? date($date_format . ' h:i A', strtotime($row->created_on)) : 'NA';
// 12-11-2026 start by sailesh
$from_date_val = formatMonthYearDisplay($row->fromdate ?? '', 'NA');
$to_date_val   = formatMonthYearDisplay($row->todate ?? '', 'NA');

$url    = "finance/individual_Operator_rate/Pending_individual_Operator_rate.php";
$menuid = function_exists('getMenuById') ? getMenuById($con, $url) : '';
$dept_id = function_exists('getdeptid') ? getdeptid($con, $row->created_by) : 0;
list($status, $statusdetail) = getOperatorRateStatusAndDetails(
    $con,
    $menuid,
    $row->id,
    $row->aprvstatus,
    $row->aprvl_stage_no,
    $row->projectid,
    $row->subprojectid,
    $dept_id,
    $row->optrrate,
    $row->created_by,
    $row->organisation_id
);
// 12-11-2026 end by sailesh
$rate_words = convertToIndianCurrency((float)$row->optrrate);
// end 21-09-2026

// 11-10-2026 start by sailesh
$trail_req_ids = [(int)$id];
$prev_rates_sql = mysqli_query($con, "SELECT id FROM fin_individual_operator_rate WHERE operatorid = '" . mysqli_real_escape_string($con, $row->operatorid) . "' AND organisation_id = '" . mysqli_real_escape_string($con, $row->organisation_id) . "' AND projectid = '" . mysqli_real_escape_string($con, $row->projectid) . "' AND subprojectid = '" . mysqli_real_escape_string($con, $row->subprojectid) . "' AND stateid = '" . mysqli_real_escape_string($con, $row->stateid) . "' AND distid = '" . mysqli_real_escape_string($con, $row->distid) . "' AND blockid = '" . mysqli_real_escape_string($con, $row->blockid) . "' AND gpid = '" . mysqli_real_escape_string($con, $row->gpid) . "' AND id <= '$id' ORDER BY id ASC");
if ($prev_rates_sql && mysqli_num_rows($prev_rates_sql) > 0) {
    while ($pr_row = mysqli_fetch_object($prev_rates_sql)) {
        $trail_req_ids[] = (int)$pr_row->id;
    }
}
$trail_req_ids = array_values(array_unique(array_filter($trail_req_ids)));
$trail_req_ids_str = implode(',', $trail_req_ids);

$hist_query = "SELECT h.*, e.fullname as approver_name, r.uniqueid AS req_uniqueid, r.optrrate AS req_rate, r.fromdate AS req_fromdate, r.todate AS req_todate 
               FROM fin_individual_operator_rate_approval_details h 
               LEFT JOIN mstr_emp e ON h.approvedby = e.id 
               LEFT JOIN fin_individual_operator_rate r ON r.id = h.rate_req_id 
               WHERE h.rate_req_id IN ($trail_req_ids_str) 
               ORDER BY h.id ASC";
// 11-10-2026 end by sailesh
$hist_res = mysqli_query($con, $hist_query);

// START: 25-09-2026
if (class_exists('\Mpdf\Mpdf')) {
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'default_font_size' => 10,
        'default_font' => 'Arial',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 15,
        'margin_bottom' => 15,
        'margin_header' => 5,
        'margin_footer' => 5,
        'orientation' => 'P'
    ]);
} else {
    $mpdf = new mPDF('c', 'A4', 10, 'Arial', 10, 10, 15, 15, 5, 5, 'P');
}
// END: 25-09-2026
$mpdf->setFooter('Page {PAGENO} of {nbpg}');
$mpdf->SetHTMLHeader('<table width="100%" style="border:none;font-size:10px;padding-bottom:5px;"><tr><td align="left"><b>Suryam Group</b> - Individual Operator Rate</td><td align="right">Record #' . $id . ' | ' . date('d-m-Y H:i A') . '</td></tr></table><hr style="margin:0;"/>');

$html = '
<style>
    body { font-family: Arial, sans-serif; color: #333; }
    .header-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    .rate-banner { background-color: #2a3f54; color: #fff; padding: 12px 15px; margin-bottom: 15px; border-radius: 4px; }
    .rate-title { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #cbd5e1; }
    .rate-amount { font-size: 20px; font-weight: bold; color: #facc15; }
    .section-title { font-size: 12px; font-weight: bold; color: #2a3f54; border-bottom: 2px solid #2a3f54; padding-bottom: 4px; margin: 15px 0 8px 0; text-transform: uppercase; }
    table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10px; }
    table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 6px 8px; }
    table.data-table th { background-color: #f1f5f9; text-align: left; font-weight: bold; color: #334155; }
    table.hist-table { width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 9px; }
    table.hist-table th, table.hist-table td { border: 1px solid #ccc; padding: 5px 6px; }
    table.hist-table th { background-color: #2a3f54; color: #fff; font-weight: bold; text-align: center; }
</style>

<div style="text-align: center; margin-bottom: 10px;">
    <h2 style="margin: 0; color: #2a3f54;">Individual Operator Rate Details</h2>
    <p style="margin: 3px 0 0 0; font-size: 11px; color: #666;">Request Ref: ' . (!empty($row->uniqueid) ? htmlspecialchars($row->uniqueid) : ('#FIN-OPTR-' . str_pad($row->id, 5, '0', STR_PAD_LEFT))) . '</p>
</div>

<table width="100%" style="margin-bottom: 15px; background-color: #2a3f54; color: #fff; padding: 10px; border-radius: 4px;">
    <tr>
        <td width="60%">
            <span style="font-size: 10px; text-transform: uppercase; color: #cbd5e1;">Operator Rate:</span><br/>
            <span style="font-size: 20px; font-weight: bold; color: #facc15;">INR ' . number_format((float)$row->optrrate, 2) . '</span><br/>
            <span style="font-size: 9px; color: #e2e8f0;">(' . htmlspecialchars($rate_words) . ' Only /-)</span>
        </td>
        <td width="40%" align="right">
            <span style="font-size: 10px; text-transform: uppercase; color: #cbd5e1;">Status:</span><br/>
            <span style="font-size: 14px; font-weight: bold; color: #fff;">' . htmlspecialchars($status) . '</span><br/>
            <!-- 12-11-2026 start by sailesh -->
            <span style="font-size: 9px; color: #e2e8f0;">' . htmlspecialchars($statusdetail) . '</span>
            <!-- 12-11-2026 end by sailesh -->
        </td>
    </tr>
</table>

<div class="section-title">1. Basic & Location Information</div>
<table class="data-table">
    <tr>
        <th width="20%">Operator Name</th>
        <td width="30%"><b>' . htmlspecialchars($row->operatorname ?: '-') . '</b></td>
        <th width="20%">Operator Code</th>
        <td width="30%">' . htmlspecialchars($row->optr_code ?: ($row->operatorid ?: '-')) . '</td>
    </tr>
    <tr>
        <th>State</th>
        <td>' . htmlspecialchars($row->sname ?: '-') . '</td>
        <th>District</th>
        <td>' . htmlspecialchars($row->distname ?: '-') . '</td>
    </tr>
    <tr>
        <th>Block</th>
        <td>' . htmlspecialchars($row->blockname ?: '-') . '</td>
        <th>Gram Panchayat</th>
        <td>' . htmlspecialchars($row->gpname ?: '-') . '</td>
    </tr>
</table>

<div class="section-title">2. Project & System Information</div>
<table class="data-table">
    <tr>
        <th width="20%">Organisation</th>
        <td width="30%">' . htmlspecialchars($row->organisation ?: '-') . '</td>
        <th width="20%">Project</th>
        <td width="30%">' . htmlspecialchars($row->pname ?: '-') . '</td>
    </tr>
    <tr>
        <th>Sub-Project</th>
        <td>' . htmlspecialchars($row->spname ?: '-') . '</td>
        <th>Current Stage</th>
        <td>' . ($row->aprvl_stage_no ? 'Stage ' . $row->aprvl_stage_no : 'Initial') . '</td>
    </tr>
    <!-- 12-11-2026 start by sailesh -->
    <tr>
        <th>Status</th>
        <td>' . htmlspecialchars($status) . '</td>
        <th>Status Details</th>
        <td>' . htmlspecialchars($statusdetail) . '</td>
    </tr>
    <!-- 12-11-2026 end by sailesh -->
    <!-- 11-10-2026 start by sailesh -->
    <tr>
        <th>From Date</th>
        <td>' . htmlspecialchars($from_date_val) . '</td>
        <th>To Date</th>
        <td>' . htmlspecialchars($to_date_val) . '</td>
    </tr>
    <!-- 11-10-2026 end by sailesh -->
    <tr>
        <th>Created By</th>
        <td>' . htmlspecialchars($row->fullname ?: ('User #' . $row->created_by)) . '</td>
        <th>Created Date</th>
        <td>' . $created_date . '</td>
    </tr>
    <tr>
        <th>Message / Remarks</th>
        <td colspan="3">' . nl2br(htmlspecialchars($row->message ?: 'No remarks')) . '</td>
    </tr>
</table>

<div class="section-title">3. Rate & Approval History Audit Trail</div>
<table class="hist-table">
    <thead>
        <tr>
            <th width="4%">#</th>
            <!-- 11-10-2026 start by sailesh -->
            <th width="12%">Request ID</th>
            <th width="9%">Rate</th>
            <th width="9%">From Date</th>
            <th width="9%">To Date</th>
            <!-- 11-10-2026 end by sailesh -->
            <th width="13%">Action / Remark</th>
            <th width="20%">Message / Notes</th>
            <th width="6%">Stage</th>
            <th width="10%">Action By</th>
            <th width="8%">Date & Time</th>
        </tr>
    </thead>
    <tbody>';

if ($hist_res && mysqli_num_rows($hist_res) > 0) {
    $sl = 1;
    while ($hist = mysqli_fetch_object($hist_res)) {
        $hdate = !empty($hist->created_on) ? date('d-m-Y h:i A', strtotime($hist->created_on)) : '-';
        // 11-10-2026 start by sailesh
        $req_label = (!empty($hist->req_uniqueid) ? $hist->req_uniqueid : ('#' . $hist->rate_req_id)) . (((int)$hist->rate_req_id !== (int)$id) ? ' (Prev)' : ' (Curr)');
        // 12-11-2026 start by sailesh
        $h_from = formatMonthYearDisplay($hist->req_fromdate ?? '', 'NA');
        $h_to   = formatMonthYearDisplay($hist->req_todate ?? '', 'NA');
        // 12-11-2026 end by sailesh
        // 11-10-2026 end by sailesh
        $bg = ($sl % 2 == 0) ? '#f8fafc' : '#ffffff';
        $html .= '
        <tr style="background-color: ' . $bg . ';">
            <td align="center">' . $sl++ . '</td>
            <!-- 11-10-2026 start by sailesh -->
            <td align="center">' . htmlspecialchars($req_label) . '</td>
            <td align="right">' . number_format((float)($hist->req_rate ?? 0), 2) . '</td>
            <td align="center">' . htmlspecialchars($h_from) . '</td>
            <td align="center">' . htmlspecialchars($h_to) . '</td>
            <!-- 11-10-2026 end by sailesh -->
            <td><b>' . htmlspecialchars($hist->remark ?: '-') . '</b></td>
            <td>' . nl2br(htmlspecialchars($hist->aprvl_msg ?: '-')) . '</td>
            <td align="center">' . ($hist->stage_no ? 'Stage ' . $hist->stage_no : '-') . '</td>
            <td>' . htmlspecialchars($hist->approver_name ?: ('User #' . $hist->approvedby)) . '</td>
            <td align="center">' . $hdate . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="10" align="center" style="padding: 10px; color: #777;">No history records found.</td></tr>';
}

$html .= '
    </tbody>
</table>';

// START: 25-09-2026
if (ob_get_length()) {
    ob_end_clean();
}
$mpdf->WriteHTML($html);
$mpdf->Output('Individual_Operator_Rate_' . $id . '.pdf', 'D');
exit();
// END: 25-09-2026
