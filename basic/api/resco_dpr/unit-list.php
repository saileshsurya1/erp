<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->prj_id) && !empty($data->subprj_id)){    
    
    $prj_id = $data->prj_id; 
    $subprj_id = $data->subprj_id;

    $sql="SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$prj_id' AND `subprj_id` = '$subprj_id' AND `status` ='1'";
    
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