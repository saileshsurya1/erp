<?php
/**
 * API: Get Assigned Quantity
 * File: get_asgn_qty_api.php
 * Method: POST
 *
 * Required: vid, sid, hab_nm, zi, p_nm, sp_nm, jo_no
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

$required = ['vid','sid','hab_nm','p_nm','sp_nm','jo_no'];
foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '') {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "$field is required."]);
        exit();
    }
}

$vid    = mysqli_real_escape_string($con, $data['vid']);
$sid    = mysqli_real_escape_string($con, $data['sid']);
$hab_nm = mysqli_real_escape_string($con, $data['hab_nm']);
$p_nm   = mysqli_real_escape_string($con, $data['p_nm']);
$sp_nm  = mysqli_real_escape_string($con, $data['sp_nm']);
$jo_no  = mysqli_real_escape_string($con, $data['jo_no']);

// Assigned qty
$qry = mysqli_query($con, "SELECT SUM(y.qty) as asqty
                            FROM prj_vendor_assign x, prj_vndr_bms_assign y
                            WHERE x.vendor_id = '$vid'
                              AND x.unique_id  = y.unique_id
                              AND y.habitat    = '$hab_nm'
                              AND y.bms        = '$sid'
                              AND x.vendor_jo  = '$jo_no'");
$ftch_qry = mysqli_fetch_object($qry);

// Working unit (Completed, not rejected)
$qry1 = mysqli_query($con, "SELECT SUM(x.wrkng_unit) as wrkunt
                             FROM prj_dpr_subwork x, prj_dpr_work y
                             WHERE x.project_name = '$p_nm'
                               AND x.sub_prj_id   = '$sp_nm'
                               AND x.habitat       = '$hab_nm'
                               AND x.sub_work      = '$sid'
                               AND x.vendor_name   = '$vid'
                               AND x.activity      = 'Completed'
                               AND x.unique_id     = y.unique_id
                               AND y.approve       != '6'");
$ftch_qry1 = mysqli_fetch_object($qry1);

$allqty  = isset($ftch_qry->asqty) ? $ftch_qry->asqty : 0;
$unt_prc = ($allqty > 0) ? number_format(100 / $allqty, 2) : '0';
$unty    = $ftch_qry1->wrkunt ?? 0;
$mns     = $allqty - $unty;

echo json_encode([
    "status"        => "200",
    "message"       => "Assigned quantity fetched successfully.",
    "asgnd_unit"    => $allqty,
    "lft_unit"      => $mns,
    "unit_prcnt"    => $unt_prc,
]);
?>