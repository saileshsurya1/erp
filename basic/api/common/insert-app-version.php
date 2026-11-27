<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->version_code) && !empty($data->auth) && !empty($data->user_id)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $version_code = $data->version_code; 
    $createdAt = date('Y-m-d H:i:s');


    if($user_id == '693'){
        $id = time();
        $sql = "INSERT INTO `api_app_version_svp`(`version_id`, `version_code`, `app_name`, `created_at`) 
        VALUES ('$id','$version_code','1','$createdAt')";
        
        if ($con->query($sql) === TRUE) {
          $result['status'] = "200";
          $result['message'] = "Version added successfully.vesion is = ".$version_code;
        } else {
          $result['status'] = "502";
        $result['message'] = "Woops!! Something went wrong.";
        }
    }else{      
        $result['status'] = "403";
        $result['message'] = "You have no right to do this.";
    }
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}


echo json_encode($result);

?>