<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

$sql="SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='RESCO'";

$res = $con -> query($sql);

// Fetch all
$resultset = $res -> fetch_all(MYSQLI_ASSOC);

$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['resultset'] = $resultset;

echo json_encode($result);

?>