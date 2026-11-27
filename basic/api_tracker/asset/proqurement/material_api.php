<?php
// require_once('../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

header("Access-Control-Allow-Origin:*");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, GET, DELETE, PUT, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Request-With");

session_start();

$data = [];

$empQryStmnt = "SELECT id, name, status FROM aset_item_creation WHERE status = 1";
$empDtlsQry = mysqli_query($con, $empQryStmnt);

if ($empDtlsQry) {

    while ($row = mysqli_fetch_assoc($empDtlsQry)) {
        $data[] = $row;
    }

}

echo json_encode($data);
?>