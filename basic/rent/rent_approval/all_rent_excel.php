<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}

$query = isset($_POST['query']) ? trim($_POST['query']) : '';

// only a SELECT on rent_approval is allowed
if (
    !preg_match('/^select\s.+?\sfrom\s+`?rent_approval`?(\s|$)/is', $query)
    || preg_match('/\binto\s+(outfile|dumpfile)\b/i', $query)
) {
    http_response_code(400);
    exit('Invalid request');
}

$result = mysqli_query($con, $query);
if (!$result) {
    http_response_code(500);
    exit('SQL Error: ' . mysqli_error($con));
}

$menuid = getMenuById($con, "basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
$datefomat = getdateformat($con);

// 6-10-26 delay function
$histrytable = "rent_apprvl_stgs";
$history_action_by = "approved_by";
$history_refclmn_name = "rent_req_id";
$history_stage = "stage_no";
$history_approve_status = "check_status";
$maxApprover = getmaxapprover($con, $histrytable, $history_action_by, $history_refclmn_name, $history_approve_status, $history_stage);
// end 6-10-26

header('Content-Type: text/csv; charset=utf-8');
echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
$out = fopen('php://output', 'w');

$headers = [
    'Sl. No.', 'Organisation', 'Req No.', 'Created Dt.', 'Req By', 'Project', 'Sub Project',
    'Type', 'Purpose', 'Owner', 'Rent Rate', 'Mode', 'Status', 'Status Details', 'Stage Remark'
];
$headers = array_merge($headers, getApprovalCsvHeaders($maxApprover));   // 6-10-26
fputcsv($out, $headers, ',', '"', '\\');

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $stat = $fetch->check_status;
    $stage_no = $fetch->stage_no;
    $refid = $fetch->id;
    $empid = $fetch->req_no_rt_by;
    $deptid = getdeptid($con, $empid);
    $project_id = $fetch->prj_id;
    $subproj_id = $fetch->sub_prj_id;
    $orgn_id = $fetch->ptype_org;
    $request_amount = 0;

    $table = "rent_apprvl_stgs";
    $fieldname = "rent_req_id";
    $dtlsapprovercol = "approved_by";

    $dts = $fetch->created_on ? date($datefomat, strtotime($fetch->created_on)) . ' ' . date('H:i:s', strtotime($fetch->created_on)) : '';

    $status = ($stat == '0') ? 'Raised' : getstatus($con, $table, $fieldname, '"' . $refid . '"', 'remark', 'check_status');

    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, 'check_status', 'id', $refid, 'stage_no', $orgn_id);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, 'check_status');
    }
    $data = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $data))));

    $stage_remark = '';
    $rmq = mysqli_query($con, "SELECT COALESCE(NULLIF(`remark`, ''), `message`) AS remarks FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `id` DESC LIMIT 1");
    if ($rmq && mysqli_num_rows($rmq) > 0) {
        $rmrow = mysqli_fetch_object($rmq);
        $stage_remark = $rmrow->remarks;
    }

    $owner = !empty($fetch->companynm) ? $fetch->companynm : (isset($fetch->owner_name) ? $fetch->owner_name : '');

    $row = [
        $i,
        $fetch->organisation,
        $fetch->req_no_rt,
        $dts,
        $fetch->fullname,
        $fetch->pname,
        $fetch->spname,
        $fetch->rent_type,
        $fetch->purpose,
        $owner,
        $fetch->rate,
        $fetch->mode,
        strip_tags((string) $status),
        $data,
        $stage_remark
    ];

    // 6-10-26 delay data
    $approver_array = getApprover_delay($con, $histrytable, $history_refclmn_name, $history_approve_status, $history_stage, $history_action_by, 'created_on', $refid);
    $row = array_merge($row, getApprovalCsvData($approver_array, $maxApprover));

    fputcsv($out, $row, ',', '"', '\\');
    $i++;
}
fclose($out);