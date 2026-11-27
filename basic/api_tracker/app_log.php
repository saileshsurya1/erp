<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->time) &&
!empty($data->user_id) && !empty($data->auth)){    

    $status = $data->status;
    $time = $data->time;
    $user_id = $data->user_id;
    $auth = $data->auth;    
    $created = date('Y-m-d H:i:s'); 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
    
        $sql="INSERT INTO `api_applog`(`status`, `user`, `time`, `auth`, `created_at`) VALUES ('".$status."','".$user_id."','".$time."','".$auth."','".$created."')";
        $query1 = mysqli_query($con,$sql);
        if($query1)
        {         
            echo json_encode(array("status" => "200","message" => "App status was created."));
        } else{               
            echo json_encode(array("status" => "503","message" => "Unable to create App status."));
        }
    }
    else{
        echo json_encode(array("status" => "404","message" => "Credential Mismatched"));
    }
}else{      
    echo json_encode(array("status" => "400","message" => "Unable to create App status. Data is incomplete."));
}
?>