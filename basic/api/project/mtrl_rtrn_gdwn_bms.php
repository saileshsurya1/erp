<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
//include_once '../config.php';
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->prj_id) && !empty($data->subprj_id)){  

    
    $prj_id = $data->prj_id; 
    $subprj_id = $data->subprj_id; 

    // $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    // $result1 = mysqli_query($con,$sql1); 
    // $count1= mysqli_num_rows($result1);
    // if($count1 > 0){ 

        $sql = "SELECT * from `prj_sub_bms` where `project_id`=$prj_id AND bms_type = 'Work' AND FIND_IN_SET($subprj_id,`sproject_id`) ";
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