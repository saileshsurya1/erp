<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->prid) && !empty($data->sp_id)){  

    $prid = $data->prid; 
    $sp_id = $data->sp_id; 

        
        $sql = "SELECT  x.* FROM `prj_organisation` x, `prj_order_details` y, `prj_order` z WHERE x.`id`=z.`orgn_name` AND y.`unique_id` = z.`unique_id` AND z.`project_name` = '$prid' AND y.`sp_name`='$sp_id' AND x.`status` = '1' ";
        
        $res = $con -> query($sql);
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $sql2 = "SELECT * from `prj_sub_bms` where `project_id`=$prid AND bms_type = 'Work' AND FIND_IN_SET($sp_id,`sproject_id`) ";
        $res2 = $con -> query($sql2);
        $resultset2 = $res2 -> fetch_all(MYSQLI_ASSOC);



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['organizaion'] = $resultset;
        $result['bms'] = $resultset2;

    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>