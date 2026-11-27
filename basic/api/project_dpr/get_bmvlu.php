<?php
/**
 * API: Get BMS Value
 * File: get_bmvlu_api.php
 * Method: POST
 *
 * Required: pid, s_id, sp_id, vndr_id, habt, jono
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

include_once('../../config.php');

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate ─────────────────────────────────────────────────────────────────
$required = ['pid', 's_id', 'sp_id', 'vndr_id', 'habt', 'jono'];
foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '') {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "$field is required."]);
        exit();
    }
}

// ─── Sanitize ─────────────────────────────────────────────────────────────────
$id      = intval($data['pid']);
$s_id    = intval($data['s_id']);
$sp_id   = intval($data['sp_id']);
$vndr_id = intval($data['vndr_id']);
$habt    = mysqli_real_escape_string($con, $data['habt']);
$jonb    = mysqli_real_escape_string($con, $data['jono']);

// ─── Step 1: Check for old_jono ───────────────────────────────────────────────
$rest = mysqli_query($con, "SELECT x.old_jono 
                             FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y 
                             WHERE x.`proj_id`              = $id 
                               AND x.`vendor`               = $vndr_id 
                               AND x.`uniqval`              = y.`uniqcode` 
                               AND y.`sub_proj_id`          = $sp_id 
                               AND y.`bm`                   = $s_id 
                               AND x.`first_stage_approve`  = '1' 
                               AND x.`second_stage_approve` = '1'");

if (!$rest) {
    http_response_code(500);
    echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
    exit();
}

$fetch_oldjo = mysqli_fetch_object($rest);
$oldjono     = $fetch_oldjo->old_jono ?? '';

$bms_value = 0;

// ─── Step 2: Old JO path ──────────────────────────────────────────────────────
if ($oldjono != '') {

    $selb = mysqli_query($con, "SELECT a.`amount`, y.`gstval` 
                                 FROM `prj_joborder_req` x, 
                                      `prj_joborder_req_dtls` y, 
                                      `prj_temp_vendor_assign` z, 
                                      `prj_tmp_vndr_all_assign` a 
                                 WHERE x.`proj_id`              = $id 
                                   AND x.`vendor`               = '$vndr_id' 
                                   AND x.`uniqval`              = y.`uniqcode` 
                                   AND y.`sub_proj_id`          = $sp_id 
                                   AND y.`bm`                   = $s_id 
                                   AND x.`proj_id`              = z.`project_id` 
                                   AND x.`vendor`               = z.`vendor_id` 
                                   AND y.`sub_proj_id`          = z.`spj_id` 
                                   AND x.`job_req_no`           = z.`job_req_no` 
                                   AND z.`unique_id`            = a.`unique_id` 
                                   AND a.`habitat`              = '$habt' 
                                   AND a.`bms`                  = '$s_id' 
                                   AND x.`first_stage_approve`  = '1' 
                                   AND x.`second_stage_approve` = '1'");

    $fetc = mysqli_fetch_object($selb);

    if (isset($fetc->amount)) {
        $ttl       = $fetc->amount;
        $tqty      = $fetc->gstval;
        $bms_value = $ttl + $tqty;
    }
    // Note: if no amount found, bms_value stays 0 (same as original which echoed nothing)

// ─── Step 3: New JO path ──────────────────────────────────────────────────────
} else {

    $resb = mysqli_query($con, "SELECT y.`total`, y.`qty` 
                                 FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y 
                                 WHERE x.`proj_id`              = $id 
                                   AND x.`vendor`               = $vndr_id 
                                   AND x.`uniqval`              = y.`uniqcode` 
                                   AND y.`sub_proj_id`          = $sp_id 
                                   AND y.`bm`                   = $s_id 
                                   AND x.`first_stage_approve`  = '1' 
                                   AND x.`second_stage_approve` = '1' 
                                   AND x.`jon`                  = '$jonb'");

    $fetc = mysqli_fetch_object($resb);

    $qry = mysqli_query($con, "SELECT SUM(y.`qty`) as asqty 
                                FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y 
                                WHERE x.`vendor_id`  = '$vndr_id' 
                                  AND x.`unique_id`  = y.`unique_id` 
                                  AND y.`habitat`    = '$habt' 
                                  AND y.`bms`        = '$s_id' 
                                  AND x.`vendor_jo`  = '$jonb'");

    $ftch_qry = mysqli_fetch_object($qry);
    $qts      = $ftch_qry->asqty ?? 0;

    if (isset($fetc->total)) {
        $ttl       = $fetc->total;
        $tqty      = $fetc->qty;
        $bms_value = ($tqty > 0) ? ($ttl / $tqty) * $qts : 0;
    }
    // Note: if no total found, bms_value = 0 (same as original echo "0")
}

// ─── Response ─────────────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"    => "200",
    "message"   => "BMS value fetched successfully.",
    "bms_value" => $bms_value,
]);
?>