<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->rescoid) && !empty($data->desc)){   
   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $dpr_id = $data->rescoid; 
    $desc = $data->desc; 

    $dpr_value = 'NO';
    $CreatedAt = date('Y-m-d h:i:sa');

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        
        $queryd = "INSERT INTO additional_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$dpr_id', '$user_id', '$desc', 'user') ";

        $stmt = mysqli_query($con , $queryd);

        if($stmt){
            $stat = '200';
            $msg = 'Remark added successfully';
        }else{
            $stat = '406';
            $msg = 'Something went wrong.';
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