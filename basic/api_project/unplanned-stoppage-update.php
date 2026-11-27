<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->upstoppageId)){   
   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $stoppageName = $data->stoppageName; 
    $stoppagePurpose = $data->stoppagePurpose; 
    $stoppageLat = $data->stoppageLat; 
    $stoppageLng = $data->stoppageLng; 
    $upstoppageId = $data->upstoppageId; 
    $stoppageType = $data->stoppageType; 

    $CreatedAt = date('Y-m-d h:i:sa');

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        if($stoppageType == "Official"){
            $sql = "INSERT INTO `api_sur_upstoppage`(`upstoppage_name`, `emp_id`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`) 
                VALUES ('$stoppageName','$user_id','$stoppagePurpose','$stoppageLat','$stoppageLng','$user_id','$CreatedAt')";
            $stmt = mysqli_query($con,$sql);
        }

       $sql = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName',`stopage_type`='$stoppageType',`stopage_purpose`='$stoppagePurpose',
        `stopage_stat`= 1 WHERE `id` = '$upstoppageId'";
      $stmt = mysqli_query($con,$sql);

        $result['status'] = 200;
        $result['message'] = "Update Successfully";   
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