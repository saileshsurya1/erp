<?php
/**
 * API: Get DPR Unit
 * File: get_dpr_unit_api.php
 * Method: POST
 *
 * Required: p_id, sid (sub project id), hab_nm, sub_work, vendor_name, jo_no
 */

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

// ─── Helper: Send JSON response and exit ─────────────────────────────────────
function sendResponse($status, $message, $data = []) {
    http_response_code((int)$status);
    echo json_encode(array_merge(
        ["status" => (string)$status, "message" => $message],
        $data
    ));
    exit();
}

// ─── Helper: Query error check ────────────────────────────────────────────────
function runQuery($con, $sql) {
    $result = mysqli_query($con, $sql);
    if (!$result) {
        sendResponse(500, "Database query failed: " . mysqli_error($con));
    }
    return $result;
}

// ─── Accept JSON or POST ──────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate Required Fields ─────────────────────────────────────────────────
$required = ['p_id', 'sid', 'hab_nm', 'sub_work', 'vendor_name', 'jo_no'];
foreach ($required as $field) {
    if (!isset($data[$field]) || trim($data[$field]) === '') {
        sendResponse(400, "$field is required.");
    }
}

// ─── Sanitize Inputs ──────────────────────────────────────────────────────────
$id          = intval($data['p_id']);
$s_id        = intval($data['sid']);
$hab_nm      = mysqli_real_escape_string($con, trim($data['hab_nm']));
$sub_work    = mysqli_real_escape_string($con, trim($data['sub_work']));
$vendor_name = mysqli_real_escape_string($con, trim($data['vendor_name']));
$jo_no       = mysqli_real_escape_string($con, trim($data['jo_no']));

// ─── Validate Integer IDs ─────────────────────────────────────────────────────
if ($id <= 0 || $s_id <= 0) {
    sendResponse(400, "p_id and sid must be valid positive integers.");
}

// ─── 1. Get unique_id from prj_order ─────────────────────────────────────────
$sln  = runQuery($con, "SELECT x.unique_id 
                         FROM prj_order x
                         INNER JOIN prj_order_details y ON x.unique_id = y.unique_id
                         WHERE x.project_name = $id 
                           AND y.sp_name = $s_id
                         LIMIT 1");
$ftcn = mysqli_fetch_object($sln);

if (!$ftcn || empty($ftcn->unique_id)) {
    sendResponse(404, "No order found for the given project and sub-project.");
}
$uid = $ftcn->unique_id;

// ─── 2. Get qty from prj_order_add ───────────────────────────────────────────
$sln1  = runQuery($con, "SELECT qty 
                          FROM prj_order_add 
                          WHERE unique_id = '$uid' 
                            AND habitatname = '$hab_nm'
                          LIMIT 1");
$ftcn1 = mysqli_fetch_object($sln1);

if (!$ftcn1) {
    sendResponse(404, "No order quantity found for the given habitat.");
}
$qty = floatval($ftcn1->qty ?? 0);

// ─── 3. Get partial working units ────────────────────────────────────────────
$sln3  = runQuery($con, "SELECT SUM(wrkng_unit) as wrkcmt 
                          FROM prj_dpr_subwork
                          WHERE project_name = $id 
                            AND sub_prj_id = $s_id 
                            AND habitat = '$hab_nm' 
                            AND activity = 'Partial'");
$ftcn3  = mysqli_fetch_object($sln3);
$wrkunt = floatval($ftcn3->wrkcmt ?? 0);

// ─── 4. Get job order qty ─────────────────────────────────────────────────────
$sln4 = runQuery($con, "SELECT SUM(y.qty) as total_order_qty
                         FROM prj_joborder_req x
                         INNER JOIN prj_joborder_req_dtls y ON x.uniqval = y.uniqcode
                         INNER JOIN prj_sub_bms b ON b.id = y.bm
                         WHERE y.bm = '$sub_work'
                           AND y.sub_proj_id = '$s_id'
                           AND x.vendor = '$vendor_name'
                           AND x.jon = '$jo_no'
                         LIMIT 1");
$row_work_qty = mysqli_fetch_object($sln4);
$work_qty     = ($row_work_qty && floatval($row_work_qty->total_order_qty) > 0)
                    ? floatval($row_work_qty->total_order_qty)
                    : 1;

// ─── 5. Calculate & Return Same as Original Echo ─────────────────────────────
$total_unit = $qty * $work_qty;   // same as: $ftcn1->qty * $work_qty
$curnt_unit = $wrkunt;            // same as: $wrkunt

// ─── 6. Send Response ─────────────────────────────────────────────────────────
sendResponse(200, "Unit fetched successfully.", [
    "total_unit" => $total_unit,   // 1st value before * in original echo
    "curnt_unit" => $curnt_unit,   // 2nd value after * in original echo
]);
?>