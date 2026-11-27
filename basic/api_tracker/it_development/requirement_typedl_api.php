<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $response=array();
    
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
           $reqtyp = [
            ["value" => "", "text" => "Select"],
            ["value" => "4", "text" => "Complain"],
            ["value" => "5", "text" => "Issue"],
            ["value" => "2", "text" => "Modification"],
            ["value" => "6", "text" => "Improvement"],
             ];
        
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['req_typdtls'] = $reqtyp;

    }
    else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>