<?php
/**
 * API: Get Subprojects by Project ID
 * File: get_subproject_api.php
 * Method: POST
 *
 * Required: prid (Project ID)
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

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate ─────────────────────────────────────────────────────────────────
if (empty($data['prid'])) {
    http_response_code(400);
    echo json_encode([
        "status"  => "400",
        "message" => "Data is incomplete. 'prid' is required."
    ]);
    exit();
}

// ─── Sanitize ─────────────────────────────────────────────────────────────────
$prid = intval($data['prid']);

// ─── Query ────────────────────────────────────────────────────────────────────
$sql = "SELECT DISTINCT x.id AS spj_id, x.spname 
        FROM `prj_subproject` x
        JOIN `prj_joborder_req`      y ON y.proj_id  = x.pid
        JOIN `prj_joborder_req_dtls` z ON y.uniqval  = z.uniqcode
        WHERE x.pid          = $prid
          AND x.id           = z.sub_proj_id
          AND y.app_status   = '1'
        ORDER BY x.spname ASC";

$res = mysqli_query($con, $sql);

// ─── Handle Query Failure ─────────────────────────────────────────────────────
if (!$res) {
    http_response_code(500);
    echo json_encode([
        "status"  => "500",
        "message" => "Database query failed.",
        "error"   => mysqli_error($con) // Remove in production
    ]);
    exit();
}

// ─── Build Result ─────────────────────────────────────────────────────────────
$resultset = [];
while ($row = mysqli_fetch_assoc($res)) {
    $resultset[] = [
        "spj_id"     => $row['spj_id'],
        "spname" => $row['spname'],
    ];
}

// ─── Response ─────────────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"        => "200",
    "message"       => "Subprojects fetched successfully.",
    "total_records" => count($resultset),
    "resultset"     => $resultset,
]);
?>