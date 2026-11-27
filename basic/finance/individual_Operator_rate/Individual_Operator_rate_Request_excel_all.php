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

$query = isset($_GET['query']) && !empty($_GET['query']) ? stripslashes($_GET['query']) : '';
// END: 25-09-2026
if (empty($query)) {
    // 11-10-2026 start by sailesh
    $query = "SELECT a.*,b.organisation,c.pname,d.spname,e.distname,f.blockname,g.operatorname,g.operatorid as optr_code,h.sname,i.fullname,j.gpname 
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

// START: 25-09-2026
$filename = "Individual_Operator_Rate_All_Fields_" . date('Ymd_His') . ".csv";
if (ob_get_length()) {
    ob_clean();
}
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
header("Content-Type: text/csv; charset=UTF-8");
header("Pragma: no-cache");
header("Expires: 0");

$file = fopen('php://output', 'w');
fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
// END: 25-09-2026

// 11-10-2026 start by sailesh
$headers = [
    "Sl. No.",
    "Record ID",
    "Organisation",
    "Project Name",
    "Sub-Project Name",
    "State",
    "District",
    "Block",
    "Gram Panchayat",
    "Operator Name",
    "Operator Rate (INR)",
    "From Date",
    "To Date",
    "Created By",
    "Created Date & Time",
    "Current Stage",
    "Status",
    "Status Details",
    "Latest History Remark",
    "Latest Approver Message"
];
// 11-10-2026 end by sailesh
fputcsv($file, $headers);

$result = mysqli_query($con, $query);
$sl = 1;
$date_format = getDateFormat($con);

$url = "finance/individual_Operator_rate/Pending_individual_Operator_rate.php";
$menuid = getMenuById($con, $url);

if ($result) {
    while ($row = mysqli_fetch_object($result)) {
        $created_date_val = !empty($row->created_on) ? $row->created_on : '';
        $payreq_dt = !empty($created_date_val) ? date($date_format . ' H:i:s', strtotime($created_date_val)) : 'NA';
        // 12-11-2026 start by sailesh
        $from_dt = formatMonthYearDisplay($row->fromdate ?? '', 'NA');
        $to_dt   = formatMonthYearDisplay($row->todate ?? '', 'NA');
        // 12-11-2026 end by sailesh
        $fullname = getemployeedetails($con, $row->created_by);
        $organ = !empty($row->organisation) ? $row->organisation : "Not Available";
        $prj = !empty($row->pname) ? $row->pname : "Not Available";
        $sub_prj = !empty($row->spname) ? $row->spname : "Not Available";
        $state = !empty($row->sname) ? $row->sname : "Not Available";
        $district = !empty($row->distname) ? $row->distname : "Not Available";
        $blockname = !empty($row->blockname) ? $row->blockname : "Not Available";
        $gpname = !empty($row->gpname) ? $row->gpname : "Not Available";
        $optrname = !empty($row->operatorname) ? $row->operatorname : "Not Available";

        $stat = $row->aprvstatus;
        $stage_no = $row->aprvl_stage_no;
        $created_by = $row->created_by;
        $requestamt = $row->optrrate;
        $project_id = $row->projectid;
        $subproj_id = $row->subprojectid;
        $dept_id = getdeptid($con, $created_by);
        // 12-11-2026 start by sailesh
        list($status, $statusdetail) = getOperatorRateStatusAndDetails(
            $con,
            $menuid,
            $row->id,
            $stat,
            $stage_no,
            $project_id,
            $subproj_id,
            $dept_id,
            $requestamt,
            $created_by,
            $row->organisation_id
        );
        // 12-11-2026 end by sailesh

        // Fetch latest history message
        $last_history = mysqli_query($con, "SELECT remark, aprvl_msg FROM fin_individual_operator_rate_approval_details WHERE rate_req_id = '{$row->id}' ORDER BY id DESC LIMIT 1");
        $hist_obj = $last_history ? mysqli_fetch_object($last_history) : null;
        $latest_remark = $hist_obj ? $hist_obj->remark : '-';
        $latest_msg = $hist_obj ? $hist_obj->aprvl_msg : '-';

        // 11-10-2026 start by sailesh
        $lineData = [
            $sl++,
            $row->id,
            $organ,
            $prj,
            $sub_prj,
            $state,
            $district,
            $blockname,
            $gpname,
            $optrname,
            $row->optrrate,
            $from_dt,
            $to_dt,
            $fullname,
            $payreq_dt,
            $row->aprvl_stage_no ? 'Stage ' . $row->aprvl_stage_no : '-',
            $status,
            trim(strip_tags($statusdetail)),
            $latest_remark,
            $latest_msg
        ];
        // 11-10-2026 end by sailesh
        fputcsv($file, $lineData);
    }
}

fclose($file);
exit();
