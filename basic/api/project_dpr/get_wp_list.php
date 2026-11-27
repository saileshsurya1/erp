<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Auth ─────────────────────────────────────────────────────────────────────
if (empty($data['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "401", "message" => "Unauthorized. User id is required."]);
    exit();
}

$sessionid    = mysqli_real_escape_string($con, $data['user_id']);
$tab_listdata = isset($data['tab_listdata']) ? trim($data['tab_listdata']) : '';
$menulink_url = 'project/panel/work_update/wp_approver_list.php';
 $menuid = getMenuById($con, $menulink_url); // provide menu id
// ─── Tab Condition ────────────────────────────────────────────────────────────
switch ($tab_listdata) {
    case 'approval_tab': $tab_where = " AND x.approve='1'          AND x.report_submit_by='$sessionid'"; break;
    case 'pending_tab':  $tab_where = " AND x.approve IN ('0','2') AND x.report_submit_by='$sessionid'"; break;
    case 'recheck_tab':  $tab_where = " AND x.approve='3'          AND x.report_submit_by='$sessionid'"; break;
    case 'reject_tab':   $tab_where = " AND x.approve='6'          AND x.report_submit_by='$sessionid'"; break;
    case 'hold_tab':     $tab_where = " AND x.approve='4'          AND x.report_submit_by='$sessionid'"; break;
    default:             $tab_where = " AND x.report_submit_by='$sessionid'"; break;
}

// ─── Tab Count Base Query ─────────────────────────────────────────────────────
$count_base = "
    SELECT DISTINCT x.id FROM `prj_dpr_work` x
    INNER JOIN `prj_dpr_subwork`  p       ON x.unique_id = p.unique_id AND x.id = p.dprwrk_id
    INNER JOIN `prj_dpr_aprrove`  s       ON x.unique_id = s.prjm_id  AND x.id = s.dpr_id
    INNER JOIN `prj_project`      proj    ON p.project_name = proj.id
    INNER JOIN `prj_subproject`   subproj ON p.sub_prj_id   = subproj.id
    INNER JOIN `prj_vendor`       vendor  ON p.vendor_name  = vendor.id
    LEFT  JOIN `mstr_emp`         m       ON x.report_submit_by = m.id
    WHERE x.status='1' AND x.having_wu='Yes' AND x.report_submit_by='$sessionid'
";

$count_all      = mysqli_num_rows(mysqli_query($con, $count_base));
$count_pending  = mysqli_num_rows(mysqli_query($con, $count_base . " AND x.approve IN ('0','2')"));
$count_approved = mysqli_num_rows(mysqli_query($con, $count_base . " AND x.approve='1'"));
$count_recheck  = mysqli_num_rows(mysqli_query($con, $count_base . " AND x.approve='3'"));
$count_hold     = mysqli_num_rows(mysqli_query($con, $count_base . " AND x.approve='4'"));
$count_rejected = mysqli_num_rows(mysqli_query($con, $count_base . " AND x.approve='6'"));

// ─── Main Listing Query ───────────────────────────────────────────────────────
$main_query = "
    SELECT DISTINCT
        x.id AS main_id, x.req_no, x.approve, x.apprv_stage,
        x.report_submit_by, x.dpr_value, p.work_value, x.created_on, x.unique_id,
        p.sub_prj_id, p.project_name, p.jo_no, p.vendor_name AS vendor_id_ref,
        proj.pname,
        subproj.spname,
        vendor.vendor_name
    FROM `prj_dpr_work` x
    INNER JOIN `prj_dpr_subwork`  p       ON x.unique_id = p.unique_id AND x.id = p.dprwrk_id
    INNER JOIN `prj_dpr_aprrove`  s       ON x.unique_id = s.prjm_id  AND x.id = s.dpr_id
    INNER JOIN `prj_project`      proj    ON p.project_name = proj.id
    INNER JOIN `prj_subproject`   subproj ON p.sub_prj_id   = subproj.id
    INNER JOIN `prj_vendor`       vendor  ON p.vendor_name  = vendor.id
    LEFT  JOIN `mstr_emp`         m       ON x.report_submit_by = m.id
    WHERE x.status='1' AND x.having_wu='Yes'
    $tab_where
    ORDER BY x.id DESC
";

$result = mysqli_query($con, $main_query);

if (!$result) {
    http_response_code(500);
    echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
    exit();
}

// ─── Build Records ────────────────────────────────────────────────────────────
$records     = [];
$approve_map = ['0' => 'Request Raised', '1' => 'Approved', '2' => 'Pending', '3' => 'Recheck', '4' => 'Hold', '6' => 'Rejected'];

while ($row = mysqli_fetch_object($result)) {

    $main_id        = $row->main_id;
    $approve_status = $row->approve;
    $created_by     = $row->report_submit_by;

    $histrytable       = "prj_dpr_aprrove";
    $history_fornid    = "dpr_id";
    $histry_apvlid     = "approve_by";
    $histry_act_status = "status";
    $histry_remrk      = "remark";
    $stagenocol        = "apvl_stage";
    $main_id_name      = "id";
    $deptid            = getdeptid($con, $created_by);

    // Status with (next approver)
    if ($approve_status == '0' || $approve_status == '2') {
        $status_with = payliststatuswith(
            $con, $menuid, $row->apprv_stage, $approve_status,
            $row->project_name, $row->sub_prj_id, $deptid, $row->work_value,
            $created_by, $histrytable, $history_fornid,
            $histry_apvlid, $histry_act_status, $main_id_name,
            $main_id, $stagenocol
        );
    } else {
        $status_with = statuswithother(
            $con, $histrytable, $history_fornid, $main_id,
            $approve_status, $histry_apvlid, $histry_act_status
        );
    }

    // Status label
    $status_label = ($approve_status == '0')
        ? 'Request Raised'
        : getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
        
    $records[] = [
        "id"             => $main_id,
        "req_no"         => $row->req_no,
        "unique_id"      => $row->unique_id,
        "project_name"   => $row->pname,
        "sub_project"    => $row->spname,
        "having_work"    => ($row->dpr_value === 'yes') ? 'Yes' : 'No',
        "jo_no"          => $row->jo_no,
        "vendor_name"    => $row->vendor_name,
        "created_by"     => getAllemployeedetails($con, $created_by),
        "created_on"     => date('d-m-Y', strtotime($row->created_on)),
        "approve_code"   => $approve_status,
        "approve_status" => $approve_map[$approve_status] ?? 'Unknown',
        "status_label"   => $status_label,
        "status_with"    => $status_with,
    ];
}

// ─── Response ─────────────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"        => "200",
    "message"       => "Success.",
    "tab_counts"    => [
        "all"      => $count_all,
        "pending"  => $count_pending,
        "approved" => $count_approved,
        "recheck"  => $count_recheck,
        "hold"     => $count_hold,
        "rejected" => $count_rejected,
    ],
    "total_records" => count($records),
    "resultset"     => $records,
]);
?>