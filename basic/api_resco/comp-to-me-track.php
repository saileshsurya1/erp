<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->comp_id)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $comp_id = $data->comp_id;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT x.id,x.empfname,x.wrkdtls,y.sname,x.created_on FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND x.`complaint_id` = '".$comp_id."' ";
        $res = mysqli_query($con, $sql);

        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['resultset'] = array();
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['resultset'] = array();
}

echo json_encode($result);

?>