<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->type) && !empty($data->remarks) && !empty($data->remarks_id)){   
   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $type = $data->type; 
    $RemarkData = $data->remarks; 
    $RemarkId = $data->remarks_id; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        if($type == 1){
            $sql  = "UPDATE api_user_gps_status SET remarks='".$RemarkData."', remarks_stat='0' WHERE id =".$RemarkId;
            $stmt = mysqli_query($con,$sql);
            if($stmt){
                $stat = '200';
                $msg = 'GPS Data hasbeen updated Successfully.';
            }else{
                $stat = '406';
                $msg = 'Something went wrong.';
            }
        }
        else{
            $sql  = "UPDATE api_user_internet_status SET remarks='".$RemarkData."', remarks_stat='0' WHERE id =".$RemarkId;
            $stmt = mysqli_query($con,$sql);
            if($stmt){
                $stat = '200';
                $msg = 'Internet Data hasbeen updated Successfully.';
            }else{
                $stat = '406';
                $msg = 'Something went wrong.';
            }
        }
        $result['status'] = $stat;
        $result['message'] = $msg;   
    }else{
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