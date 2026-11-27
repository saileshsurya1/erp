<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->gpanchayat)){    

    
    $gpanchayat = $data->gpanchayat;


    $sql="SELECT DISTINCT z.* FROM `prj_order` x, `prj_order_add` y, `prj_village` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND  a.`unique_id` = y.`unique_id` AND y.`gid` = '$gpanchayat' AND y.`vid` = z.`id` ";
    

    $res = $con -> query($sql);

    // Fetch all
    $resultset = $res -> fetch_all(MYSQLI_ASSOC);

    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $resultset;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>