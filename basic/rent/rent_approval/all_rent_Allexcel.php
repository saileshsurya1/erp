<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}

$query = isset($_POST['query']) ? trim($_POST['query']) : '';

// sirf rent_approval ra SELECT query allow (backtick thile bi, na thile bi)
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

header('Content-Type: text/csv; charset=utf-8');
echo "\xEF\xBB\xBF"; // Excel re UTF-8 thik dekhaiba pain
$out = fopen('php://output', 'w');

fputcsv($out, [
    'Sl. No.', 'Req No.', 'Created Dt.', 'Req By', 'Organisation', 'Project Type', 'Project', 'Sub Project',
    'Rent Type', 'Purpose', 'Rent Rate', 'Mode', 'Owner', 'Owner Name', 'Machine Type', 'House Type',
    'House Position', 'Locality', 'Owner Contact No', 'Owner Alt No', 'Owner Email', 'Owner Address',
    'Plot No', 'Pin', 'Location', 'City', 'State', 'Land Mark', 'Address',
    'No. of Stages', 'Current Stage', 'Next Stage', 'Status', 'Status Details', 'Stage Remark'
], ',', '"', '\\');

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

    fputcsv($out, [
        $i,
        $fetch->req_no_rt,
        $dts,
        $fetch->fullname,
        $fetch->organisation,
        $fetch->prj_type,
        $fetch->pname,
        $fetch->spname,
        $fetch->rent_type,
        $fetch->purpose,
        $fetch->rate,
        $fetch->mode,
        $fetch->companynm,
        $fetch->owner_name,
        $fetch->machine_type,
        $fetch->house_type,
        $fetch->house_position,
        $fetch->locality,
        $fetch->owner_cntct_no,
        $fetch->owner_alt_no,
        $fetch->owner_email,
        $fetch->owner_addrs,
        $fetch->plot_no,
        $fetch->pin,
        $fetch->location,
        $fetch->city,
        $fetch->state,
        $fetch->land_mark,
        $fetch->address,
        $fetch->no_of_stge,
        $fetch->current_stage,
        $fetch->next_stage,
        strip_tags((string) $status),
        $data,
        $stage_remark
    ], ',', '"', '\\');
    $i++;
}
fclose($out);