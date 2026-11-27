<?php
/**
 * API: Get Work Total & Job Order Work Total
 * File: get_worktotal_api.php
 * Method: POST
 *
 * type = "worktotal"    → required: pjd, spjd, did, bid, gid, vid, habitat, sub_work, vendor_name, jo_no
 * type = "jo_worktotal" → required: pjd, spjd, did, bid, gid, vid, habitat, sub_work, vendor_name, jo_no
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

if (empty($data['type'])) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "type is required. (worktotal | jo_worktotal)"]);
    exit();
}

$type = trim($data['type']);

$required = ['pjd','spjd','did','bid','gid','vid','habitat','sub_work','vendor_name','jo_no'];
foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '') {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "$field is required."]);
        exit();
    }
}

$pjd         = intval($data['pjd']);
$spjd        = intval($data['spjd']);
$did         = mysqli_real_escape_string($con, $data['did']);
$bid         = mysqli_real_escape_string($con, $data['bid']);
$gid         = mysqli_real_escape_string($con, $data['gid']);
$vid         = mysqli_real_escape_string($con, $data['vid']);
$habitat     = mysqli_real_escape_string($con, $data['habitat']);
$sub_work    = mysqli_real_escape_string($con, $data['sub_work']);
$vendor_name = mysqli_real_escape_string($con, $data['vendor_name']);
$jo_no       = mysqli_real_escape_string($con, $data['jo_no']);

switch ($type) {

    // ── Work Total (get_worktotal.php) ────────────────────────────────────────
    case 'worktotal':
        // Get old jo and vendor
        $sql      = mysqli_query($con, "SELECT old_jono FROM prj_joborder_req WHERE jon='$jo_no' AND vendor='$vendor_name'");
        $old_jo   = mysqli_fetch_object($sql);
        $get_jono = $old_jo->old_jono ?? '';

        $get_sql  = mysqli_query($con, "SELECT vendor FROM prj_joborder_req WHERE jon='$get_jono'");
        $get_res  = mysqli_fetch_object($get_sql);
        $get_ven  = $get_res->vendor ?? '';

        $get_query = mysqli_query($con, "SELECT SUM(x.habi_work_percent) as wpcnt
                                         FROM prj_dpr_subwork x, prj_dpr_approval y
                                         WHERE x.project_name = $pjd AND x.sub_prj_id = $spjd
                                           AND x.did='$did' AND x.bid='$bid' AND x.gid='$gid' AND x.vid='$vid'
                                           AND x.habitat='$habitat' AND x.sub_work='$sub_work'
                                           AND x.vendor_name='$vendor_name' AND x.jo_no='$get_jono'
                                           AND x.unique_id = y.unique_id AND y.approve = '0'");
        $fetc = mysqli_fetch_object($get_query);

        if (isset($fetc->wpcnt) && $fetc->wpcnt !== null) {
            $wpc = $fetc->wpcnt;
        } else {
            $sqllb = mysqli_query($con, "SELECT SUM(x.work_percent) as wpcnt
                                         FROM prj_dpr_subwork x, prj_dpr_approval y
                                         WHERE x.project_name = $pjd AND x.sub_prj_id = $spjd
                                           AND x.did='$did' AND x.bid='$bid' AND x.gid='$gid' AND x.vid='$vid'
                                           AND x.habitat='$habitat' AND x.sub_work='$sub_work'
                                           AND x.vendor_name='$get_ven' AND x.jo_no='$get_jono'
                                           AND x.unique_id = y.unique_id AND y.approve = '0'");
            $fetc_wp = mysqli_fetch_object($sqllb);
            $wpc     = $fetc_wp->wpcnt ?? 0;
        }

        echo json_encode([
            "status"       => "200",
            "message"      => "Work total fetched successfully.",
            "work_percent" => $wpc,
        ]);
        break;

    // ── Job Order Work Total (joborder_worktotal.php) ─────────────────────────
    case 'jo_worktotal':
        $sql      = mysqli_query($con, "SELECT old_jono FROM prj_joborder_req WHERE jon='$jo_no' AND vendor='$vendor_name'");
        $old_jo   = mysqli_fetch_object($sql);
        $get_jono = $old_jo->old_jono ?? '';

        $get_sql  = mysqli_query($con, "SELECT vendor FROM prj_joborder_req WHERE jon='$get_jono'");
        $get_res  = mysqli_fetch_object($get_sql);
        $get_ven  = $get_res->vendor ?? '';

        // work_percent from old jo vendor
        $sqllb    = mysqli_query($con, "SELECT SUM(x.work_percent) as wpcnt
                                         FROM prj_dpr_subwork x, prj_dpr_approval y
                                         WHERE x.project_name = $pjd AND x.sub_prj_id = $spjd
                                           AND x.did='$did' AND x.bid='$bid' AND x.gid='$gid' AND x.vid='$vid'
                                           AND x.habitat='$habitat' AND x.sub_work='$sub_work'
                                           AND x.vendor_name='$get_ven' AND x.jo_no='$get_jono'
                                           AND x.unique_id = y.unique_id AND y.approve = '0'");
        $fetc_wp  = mysqli_fetch_object($sqllb);
        $wpc      = isset($fetc_wp->wpcnt) ? $fetc_wp->wpcnt : 0;

        // habi_work_percent from current jo
        $get_query = mysqli_query($con, "SELECT SUM(x.habi_work_percent) as wpcnt
                                          FROM prj_dpr_subwork x, prj_dpr_approval y
                                          WHERE x.project_name = $pjd AND x.sub_prj_id = $spjd
                                            AND x.did='$did' AND x.bid='$bid' AND x.gid='$gid' AND x.vid='$vid'
                                            AND x.habitat='$habitat' AND x.sub_work='$sub_work'
                                            AND x.vendor_name='$vendor_name' AND x.jo_no='$jo_no'
                                            AND x.unique_id = y.unique_id AND y.approve = '0'");
        $fetc = mysqli_fetch_object($get_query);

        $wpcnt = isset($fetc->wpcnt) ? ($fetc->wpcnt + $wpc) : $wpc;

        echo json_encode([
            "status"       => "200",
            "message"      => "Job order work total fetched successfully.",
            "work_percent" => $wpcnt,
        ]);
        break;

    default:
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "Invalid type. Use: worktotal | jo_worktotal"]);
        exit();
}
?>