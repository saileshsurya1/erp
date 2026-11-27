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

if (!isset($_SESSION['ERP_SESS_ID']) || trim($_SESSION['ERP_SESS_ID']) == '') {
    header("location:" . SITE_URL . "/index.php?msg=3");
    exit();
}

if (file_exists('../../mpdf/mpdf/vendor/autoload.php')) {
    require_once('../../mpdf/mpdf/vendor/autoload.php');
} elseif (file_exists('../../mpdf/mpdf/mpdf.php')) {
    @include_once('../../mpdf/mpdf/mpdf.php');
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
// 11-10-2026 start by sailesh
if (!empty($_GET["fromDate"]) && !empty($_GET["toDate"])) {
    $fdate = date("Y-m-d", strtotime(str_replace('/', '-', $_GET["fromDate"])));
    $tdate = date("Y-m-d", strtotime(str_replace('/', '-', $_GET["toDate"])));
    $wherecon .= " AND ((DATE(a.created_on) BETWEEN '" . $fdate . "' AND '" . $tdate . "') OR (DATE(a.fromdate) BETWEEN '" . $fdate . "' AND '" . $tdate . "') OR (DATE(a.todate) BETWEEN '" . $fdate . "' AND '" . $tdate . "')) ";
} elseif (!empty($_GET["fromDate"])) {
    $fdate = date("Y-m-d", strtotime(str_replace('/', '-', $_GET["fromDate"])));
    $wherecon .= " AND (DATE(a.created_on) >= '" . $fdate . "' OR DATE(a.fromdate) >= '" . $fdate . "') ";
} elseif (!empty($_GET["toDate"])) {
    $tdate = date("Y-m-d", strtotime(str_replace('/', '-', $_GET["toDate"])));
    $wherecon .= " AND (DATE(a.created_on) <= '" . $tdate . "' OR (a.todate IS NOT NULL AND a.todate != '0000-00-00' AND DATE(a.todate) <= '" . $tdate . "')) ";
}
if (!empty($_GET['search_input_all'])) {
    $s = mysqli_real_escape_string($con, $_GET['search_input_all']);
    $wherecon .= " AND ( b.`organisation` LIKE '%$s%' OR i.fullname LIKE '%$s%' OR DATE_FORMAT(a.created_on, '%d-%m-%Y') LIKE '%$s%' OR DATE_FORMAT(a.fromdate, '%d-%m-%Y') LIKE '%$s%' OR DATE_FORMAT(a.todate, '%d-%m-%Y') LIKE '%$s%' OR a.optrrate LIKE '%$s%' OR c.pname LIKE '%$s%' OR d.spname LIKE '%$s%' OR e.distname LIKE '%$s%' OR f.blockname LIKE '%$s%' OR j.gpname LIKE '%$s%' OR g.operatorname LIKE '%$s%' OR h.sname LIKE '%$s%' ) ";
}
// 11-10-2026 end by sailesh

$query .= $wherecon;
if (stripos($query, 'ORDER BY') === false) {
    $query .= " ORDER BY a.id DESC ";
}

$result = mysqli_query($con, $query);
$total_rows = $result ? mysqli_num_rows($result) : 0;
$date_format = getDateFormat($con);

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

// 11-10-2026 start by sailesh
$html = '
<h3 align="center" style="margin: 10px 0 5px 0; color: #2a3f54; font-family: Arial;">Individual Operator Rate Requests Report</h3>
<p align="center" style="font-size: 11px; margin-bottom: 12px; color: #555; font-family: Arial;">Total Records: ' . $total_rows . '</p>
<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 9px; font-family: Arial; border: 1px solid #ccc;">
    <thead>
        <tr style="background-color: #2a3f54; color: #ffffff;">
            <th width="3%">#</th>
            <th width="10%">Organisation</th>
            <th width="9%">Project</th>
            <th width="9%">Sub-Project</th>
            <th width="7%">State</th>
            <th width="7%">District</th>
            <th width="7%">Block</th>
            <th width="7%">GP</th>
            <th width="10%">Operator Name</th>
            <th width="6%">Rate (INR)</th>
            <th width="6%">From Date</th>
            <th width="6%">To Date</th>
            <th width="7%">Created By</th>
            <th width="6%">Date</th>
        </tr>
    </thead>
    <tbody>';

if ($total_rows > 0) {
    $sl = 1;
    while ($row = mysqli_fetch_object($result)) {
        $created_date_val = !empty($row->created_on) ? $row->created_on : '';
        $payreq_dt = !empty($created_date_val) ? date($date_format, strtotime($created_date_val)) : 'NA';
        $from_dt = (!empty($row->fromdate) && $row->fromdate != '0000-00-00') ? date($date_format, strtotime($row->fromdate)) : 'NA';
        $to_dt = (!empty($row->todate) && $row->todate != '0000-00-00') ? date($date_format, strtotime($row->todate)) : 'NA';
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
            <td align="center">' . $from_dt . '</td>
            <td align="center">' . $to_dt . '</td>
            <td>' . htmlspecialchars($fullname) . '</td>
            <td align="center">' . $payreq_dt . '</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="14" align="center" style="color: red; padding: 15px;">No records found matching criteria.</td></tr>';
}
// 11-10-2026 end by sailesh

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
