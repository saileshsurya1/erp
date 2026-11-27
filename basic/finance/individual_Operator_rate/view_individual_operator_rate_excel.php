<?php
// START: 25-09-2026
ob_start();
if (session_id() == "") {
    session_start();
}
require_once('../../config.php');

if (!isset($_SESSION['ERP_SESS_ID']) || trim($_SESSION['ERP_SESS_ID']) == '') {
    header("location:" . SITE_URL . "/index.php?msg=3");
    exit();
}

include_once('../../approvalmatrixfunction.php');
// 12-11-2026 start by sailesh
require_once('rate_helpers.php');
// 12-11-2026 end by sailesh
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

// START: 25-09-2026
$filename = "Individual_Operator_Rate_Detail_" . $id . "_" . date('Ymd_His') . ".csv";

if (ob_get_length()) {
    ob_clean();
}
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
header("Content-Type: text/csv; charset=UTF-8");
header("Pragma: no-cache");
header("Expires: 0");
// END: 25-09-2026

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

$file = fopen('php://output', 'w');
fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($file, ["Individual Operator Rate Request Details - Record #" . $id]);
fputcsv($file, [""]);

// Details
fputcsv($file, ["Field", "Value"]);
fputcsv($file, ["Record ID", $row->id]);
fputcsv($file, ["Request No", !empty($row->uniqueid) ? $row->uniqueid : ('#REQ-' . str_pad($row->id, 5, '0', STR_PAD_LEFT))]);
fputcsv($file, ["Organisation", $row->organisation ?: '-']);
fputcsv($file, ["Project Name", $row->pname ?: '-']);
fputcsv($file, ["Sub-Project Name", $row->spname ?: '-']);
fputcsv($file, ["State", $row->sname ?: '-']);
fputcsv($file, ["District", $row->distname ?: '-']);
fputcsv($file, ["Block", $row->blockname ?: '-']);
fputcsv($file, ["Gram Panchayat", $row->gpname ?: '-']);
fputcsv($file, ["Operator Name", $row->operatorname ?: '-']);
fputcsv($file, ["Operator Code", $row->optr_code ?: ($row->operatorid ?: '-')]);
fputcsv($file, ["Operator Rate (INR)", $row->optrrate]);
fputcsv($file, ["Operator Rate (In Words)", $rate_words . " Only /-"]);
// 11-10-2026 start by sailesh
fputcsv($file, ["From Date", $from_date_val]);
fputcsv($file, ["To Date", $to_date_val]);
// 11-10-2026 end by sailesh
fputcsv($file, ["Remarks / Message", $row->message ?: '-']);
fputcsv($file, ["Created By", $row->fullname ?: ('User #' . $row->created_by)]);
fputcsv($file, ["Created Date & Time", $created_date]);
fputcsv($file, ["Approval Status", $status]);
// 12-11-2026 start by sailesh
fputcsv($file, ["Status Details", $statusdetail]);
// 12-11-2026 end by sailesh
fputcsv($file, ["Current Stage", $row->aprvl_stage_no ? ('Stage ' . $row->aprvl_stage_no) : 'Initial Stage']);

fputcsv($file, [""]);
fputcsv($file, ["Rate & Approval History Audit Trail"]);
// 11-10-2026 start by sailesh
fputcsv($file, ["Sl. No.", "Request ID", "Rate (INR)", "From Date", "To Date", "Action / Remark", "Message / Details", "Stage", "Action By", "Date & Time", "IP Address"]);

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
$hist_res = mysqli_query($con, $hist_query);

if ($hist_res && mysqli_num_rows($hist_res) > 0) {
    $sl = 1;
    while ($h = mysqli_fetch_object($hist_res)) {
        $hdate = !empty($h->created_on) ? date('d-m-Y h:i A', strtotime($h->created_on)) : '-';
        $req_label = (!empty($h->req_uniqueid) ? $h->req_uniqueid : ('#' . $h->rate_req_id)) . (((int)$h->rate_req_id !== (int)$id) ? ' (Previous)' : ' (Current)');
        // 12-11-2026 start by sailesh
        $h_from = formatMonthYearDisplay($h->req_fromdate ?? '', 'NA');
        $h_to   = formatMonthYearDisplay($h->req_todate ?? '', 'NA');
        // 12-11-2026 end by sailesh
        fputcsv($file, [
            $sl++,
            $req_label,
            $h->req_rate ?? '-',
            $h_from,
            $h_to,
            $h->remark ?: '-',
            $h->aprvl_msg ?: '-',
            $h->stage_no ? ('Stage ' . $h->stage_no) : '-',
            $h->approver_name ?: ('User #' . $h->approvedby),
            $hdate,
            $h->ip_address ?: '-'
        ]);
    }
} else {
    fputcsv($file, ["-", "-", "-", "-", "-", "No history records found", "-", "-", "-", "-", "-"]);
}
// 11-10-2026 end by sailesh

fclose($file);
exit();
