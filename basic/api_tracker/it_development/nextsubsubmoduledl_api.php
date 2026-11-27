<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->nextsubmodule_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $nextsubmoduleid = $data->nextsubmodule_id; 
    $response=array();
    $nodata = 'success but no data';
    
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        $submodules = []; // Initialize an empty array
        $eq = "SELECT * FROM `master_menu` WHERE `parent_id`=".$nextsubmoduleid."";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
		while ($getsprj = mysqli_fetch_object($efq))
			{
				$nextsubsubmodules[] = [
                    'id' => $getsprj->id,
                    'name' => $getsprj->menu_nme
                ];
			}
		}else{
            $nextsubsubmodules[] =[
                    'id' => '',
                    'name' => $nodata
                ];
        } 
      
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['nextsubmodule_details'] = $nextsubsubmodules;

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