<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
        
$sql = "SELECT * from mstr_emp";

$res = $con -> query($sql);
$resultset = $res -> fetch_all(MYSQLI_ASSOC);

$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['resultset'] = $resultset;

function utf8ize($d)
{ 
    if (is_array($d) || is_object($d))
        foreach ($d as &$v) $v = utf8ize($v);
    else
        return utf8_encode($d);

    return $d;
}


echo json_encode(utf8ize($result));


?>