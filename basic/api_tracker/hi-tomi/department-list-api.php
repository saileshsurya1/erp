<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$sql="SELECT * FROM `hr_department`";

$res = $con -> query($sql);

// Fetch all
$Dtls = $res -> fetch_all(MYSQLI_ASSOC);

$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['dprDtls'] = $Dtls;

echo json_encode($result);

?>