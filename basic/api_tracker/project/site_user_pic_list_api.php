<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id)){    

    
    $user_id            = $data->user_id;
    $date               = $data->date; 
    
    if($date != ''){
        $cnd = "`click_date` = '$date'"; 
    }
    else{
        $cnd = "1=1";
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $res = array();
    if($count1 > 0){ 
        $sql1="SELECT * FROM image_device_information WHERE user_id ='$user_id' AND $cnd";
        $result1 = mysqli_query($con,$sql1); 
        $res = mysqli_fetch_all($result1, MYSQLI_ASSOC);
        
                   
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['res'] = $res;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";
        
        $result['res'] = $res;
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>