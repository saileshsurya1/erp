<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id)){    

    
    $user_id = $data->user_id; 

    // $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    // $result1 = mysqli_query($con,$sql1); 
    // $count1= mysqli_num_rows($result1);
    // if($count1 > 0){ 
        
        // $sql = "SELECT DISTINCT y.`pname`,y.`id`  FROM `prj_order` x, `prj_project` y, `prj_manpower` a WHERE a.`site_empl`= $user_id AND a.`prj_id` = x.`id`  AND x.`project_name` = y.`id` and x.`first_stage_aprrove`='1' and x.`sec_stage_approve`='1' ";
        
        $sql = "SELECT DISTINCT y.`pname`,y.`id`  FROM `prj_order` x, `prj_project` y, `prj_manpower` a,`prj_supervisor_assign` b WHERE b.`company_supervisor`= $user_id AND a.`prj_id` = x.`id`  AND x.`project_name` = y.`id` and x.`first_stage_aprrove`='1' and x.`sec_stage_approve`='1' and a.`unique_id`=b.`unique_id` ";
        
        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;
        //$result['query'] = $sql;

    // }else{
    //     http_response_code(401);
    //     $result['status'] = "401";
    //     $result['message'] = "Credential mis Matched.";    
    // }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>