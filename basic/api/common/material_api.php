<?php
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

header("Access-Control-Allow-Origin:*");
header("Content-Type: application/json");

session_start();

$materials = [];

$empQryStmnt = "SELECT id, name, status FROM aset_item_creation WHERE status = 1";

$empDtlsQry = mysqli_query($con, $empQryStmnt);

if ($empDtlsQry) {

    while ($row = mysqli_fetch_object($empDtlsQry)) {

        $materials[] = [
            "mat_id"   => $row->id,
            "mat_name" => $row->name
        ];

    }

}

$response = [
    "status" => "Success",
    "data"   => $materials
];

echo json_encode($response);

?>