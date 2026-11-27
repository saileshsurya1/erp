<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        $sql = "SELECT * FROM api_user_gps_status WHERE user_id='$user_id' AND gps='GPS OFF' AND date='$date'";
        $res = $con -> query($sql);
        $gpsResultset = $res -> fetch_all(MYSQLI_ASSOC);

        $sql = "SELECT * FROM api_user_internet_status WHERE user_id='$user_id' AND time_gap >=1 AND date='$date'";
        $res = $con -> query($sql);
        $InternetResultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "201";
        $result['message'] = "Credential Matched.";    
        $result['GPS'] = $gpsResultset;   
        $result['Internet'] = $InternetResultset;
    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['resultset'] = $resultset;    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>