<?php
/**
 * API: Get Vendor Job Orders
 * File: get_dpr_vendor_jo_api.php
 * Method: POST
 *
 * Required: p_id, hab_nm, sub_work, vendor_id
 * Optional: vlg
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

$required = ['p_id','hab_nm','sub_work','vendor_id'];
foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '') {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "$field is required."]);
        exit();
    }
}

$id        = mysqli_real_escape_string($con, $data['p_id']);
$hab_nm    = mysqli_real_escape_string($con, $data['hab_nm']);
$sub_work  = mysqli_real_escape_string($con, $data['sub_work']);
$vendor_id = mysqli_real_escape_string($con, $data['vendor_id']);
$vlg       = isset($data['vlg']) ? mysqli_real_escape_string($con, $data['vlg']) : '';

 $sql = "SELECT a.vendor_jo
        FROM prj_order x
        JOIN prj_vendor_assign a     ON a.project_id = x.id
        JOIN prj_vndr_all_assign b   ON a.unique_id  = b.unique_id
        JOIN prj_vendor c            ON a.vendor_id  = c.id
        JOIN prj_vndr_bms_assign v   ON b.habitat    = v.habitat
        JOIN prj_joborder_req k      ON a.vendor_jo  = k.jon AND a.vendor_id = k.vendor
        WHERE a.status           = '1'
          AND x.project_name     = '$id'
          AND b.habitat          = '$hab_nm'
          AND a.vendor_id        = '$vendor_id'
          AND v.bms              = '$sub_work'
          AND k.app_status       = '1'
          AND k.jo_status        = '0'
          AND k.block_req_raise != '1'
          AND k.raise_reqs      != '1'
        GROUP BY a.vendor_jo";

$res = mysqli_query($con, $sql);

if (!$res) {
    http_response_code(500);
    echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
    exit();
}

$result = [];
while ($row = mysqli_fetch_array($res)) {
    $result[] = [
        "jo_no" => $row['vendor_jo'],
    ];
}

echo json_encode([
    "status"        => "200",
    "message"       => "Job orders fetched successfully.",
    "total_records" => count($result),
    "resultset"     => $result,
]);
?>