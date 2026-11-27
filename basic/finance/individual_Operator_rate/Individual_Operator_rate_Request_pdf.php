<?php
ob_start();
if (session_id() == "") {
    session_start();
}
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
// START: 25-09-2026
require_once('../../config.php');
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
    include_once('../../mpdf/mpdf/mpdf.php');
}

$query = isset($_GET['query']) && !empty($_GET['query']) ? stripslashes($_GET['query']) : '';
// END: 25-09-2026
if (empty($query)) {
    // 11-10-2026 start by sailesh
    $query = "SELECT a.*,b.organisation,c.pname,d.spname,e.distname,f.blockname,g.operatorname,h.sname,i.fullname,j.gpname 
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
              WHERE 1=1 AND a.is_renew = 1 ";
    // 11-10-2026 end by sailesh
}

$wherecon = "";
if (!empty($_GET["organisation"])) {
    $wherecon .= " AND a.organisation_id = '" . mysqli_real_escape_string($con, $_GET["organisation"]) . "' ";
}
if (!empty($_GET["reqby"])) {
    $wherecon .= " AND a.created_by = '" . mysqli_real_escape_string($con, $_GET["reqby"]) . "' ";
}
if (!empty($_GET["project"])) {
    $wherecon .= " AND a.projectid = '" . mysqli_real_escape_string($con, $_GET["project"]) . "' ";
}
if (!empty($_GET["subproj"])) {
    $wherecon .= " AND a.subprojectid = '" . mysqli_real_escape_string($con, $_GET["subproj"]) . "' ";
}
if (!empty($_GET["state_nm"])) {
    $wherecon .= " AND a.stateid = '" . mysqli_real_escape_string($con, $_GET["state_nm"]) . "' ";
}
if (!empty($_GET["dist_nm"])) {
    $wherecon .= " AND a.distid = '" . mysqli_real_escape_string($con, $_GET["dist_nm"]) . "' ";
}
if (!empty($_GET["blockname"])) {
    $wherecon .= " AND a.blockid = '" . mysqli_real_escape_string($con, $_GET["blockname"]) . "' ";
}
if (!empty($_GET["gmname"])) {
    $wherecon .= " AND a.gpid = '" . mysqli_real_escape_string($con, $_GET["gmname"]) . "' ";
}
if (!empty($_GET["optrnm"])) {
    $wherecon .= " AND a.operatorid = '" . mysqli_real_escape_string($con, $_GET["optrnm"]) . "' ";
}
if (!empty($_GET["reqamnt"])) {
    $wherecon .= " AND a.optrrate = '" . mysqli_real_escape_string($con, $_GET["reqamnt"]) . "' ";
}
// 12-11-2026 start by sailesh
$wherecon .= buildOperatorRateRangeSql($con, $_GET["fromDate"] ?? '', $_GET["toDate"] ?? '');
$wherecon .= buildOperatorRateSearchSql($con, $_GET['search_input_all'] ?? '');
// 12-11-2026 end by sailesh

$query .= $wherecon;
if (stripos($query, 'ORDER BY') === false) {
    $query .= " ORDER BY a.id DESC ";
}

$result = mysqli_query($con, $query);
$total_rows = $result ? mysqli_num_rows($result) : 0;
$date_format = getDateFormat($con);
// 12-11-2026 start by sailesh
$url = "finance/individual_Operator_rate/Pending_individual_Operator_rate.php";
$menuid = getMenuById($con, $url);
// 12-11-2026 end by sailesh

// START: 25-09-2026
if (class_exists('\Mpdf\Mpdf')) {
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4-L',
        'default_font_size' => 9,
        'default_font' => 'Arial',
        'margin_left' => 8,
        'margin_right' => 8,
        'margin_top' => 12,
        'margin_bottom' => 12,
        'margin_header' => 5,
        'margin_footer' => 5,
        'orientation' => 'L'
    ]);
} else {
    $mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 5, 5, 'L');
}
// END: 25-09-2026
$mpdf->setFooter('Page {PAGENO} of {nbpg}');
$mpdf->SetHTMLHeader('<table width="100%" style="border:none;font-size:10px;padding-bottom:5px;"><tr><td align="left"><b>Suryam Group</b> - Individual Operator Rate Requests</td><td align="right">Generated: ' . date('d-m-Y H:i A') . '</td></tr></table><hr style="margin:0;"/>');

// 12-11-2026 start by sailesh
$html = '
<h3 align="center" style="margin: 10px 0 5px 0; color: #2a3f54; font-family: Arial;">Individual Operator Rate Requests Report</h3>
<p align="center" style="font-size: 11px; margin-bottom: 12px; color: #555; font-family: Arial;">Total Records: ' . $total_rows . '</p>
<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 8.5px; font-family: Arial; border: 1px solid #ccc;">
    <thead>
        <tr style="background-color: #ffffff; color: #000000;">
            <th width="3%">#</th>
            <th width="8%">Organisation</th>
            <th width="8%">Project</th>
            <th width="7%">Sub-Project</th>
            <th width="6%">State</th>
            <th width="6%">District</th>
            <th width="6%">Block</th>
            <th width="6%">GP</th>
            <th width="8%">Operator Name</th>
            <th width="6%">Rate (INR)</th>
            <th width="5%">From Date</th>
            <th width="5%">To Date</th>
            <th width="6%">Created By</th>
            <th width="5%">Date</th>
            <th width="7%">Status</th>
            <th width="8%">Status Details</th>
        </tr>
    </thead>
    <tbody>';

if ($total_rows > 0) {
    $sl = 1;
    while ($row = mysqli_fetch_object($result)) {
        $created_date_val = !empty($row->created_on) ? $row->created_on : '';
        $payreq_dt = !empty($created_date_val) ? date($date_format, strtotime($created_date_val)) : 'NA';
        $from_dt = formatMonthYearDisplay($row->fromdate ?? '', 'NA');
        $to_dt = formatMonthYearDisplay($row->todate ?? '', 'NA');
        $fullname = getemployeedetails($con, $row->created_by);
        $organ = !empty($row->organisation) ? $row->organisation : "-";
        $prj = !empty($row->pname) ? $row->pname : "-";
        $sub_prj = !empty($row->spname) ? $row->spname : "-";
        $state = !empty($row->sname) ? $row->sname : "-";
        $district = !empty($row->distname) ? $row->distname : "-";
        $blockname = !empty($row->blockname) ? $row->blockname : "-";
        $gpname = !empty($row->gpname) ? $row->gpname : "-";
        $optrname = !empty($row->operatorname) ? $row->operatorname : "-";
        $rate = number_format((float)$row->optrrate, 2);

        $dept_id = getdeptid($con, $row->created_by);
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

        $bg = ($sl % 2 == 0) ? '#f9f9f9' : '#ffffff';

        $html .= '
        <tr style="background-color: ' . $bg . ';">
            <td align="center">' . $sl++ . '</td>
            <td>' . htmlspecialchars($organ) . '</td>
            <td>' . htmlspecialchars($prj) . '</td>
            <td>' . htmlspecialchars($sub_prj) . '</td>
            <td>' . htmlspecialchars($state) . '</td>
            <td>' . htmlspecialchars($district) . '</td>
            <td>' . htmlspecialchars($blockname) . '</td>
            <td>' . htmlspecialchars($gpname) . '</td>
            <td><b>' . htmlspecialchars($optrname) . '</b></td>
            <td align="right"><b>' . $rate . '</b></td>
            <td align="center">' . htmlspecialchars($from_dt) . '</td>
            <td align="center">' . htmlspecialchars($to_dt) . '</td>
            <td>' . htmlspecialchars($fullname) . '</td>
            <td align="center">' . $payreq_dt . '</td>
            <td align="center">' . htmlspecialchars($status) . '</td>
            <td>' . htmlspecialchars($statusdetail) . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="16" align="center" style="color: red; padding: 15px;">No records found matching criteria.</td></tr>';
}
// 12-11-2026 end by sailesh

$html .= '
    </tbody>
</table>';

// START: 25-09-2026
if (ob_get_length()) {
    ob_end_clean();
}
$mpdf->WriteHTML($html);
$mpdf->Output('Individual_Operator_Rate_Requests_' . date('Ymd') . '.pdf', 'D');
exit();
// END: 25-09-2026
