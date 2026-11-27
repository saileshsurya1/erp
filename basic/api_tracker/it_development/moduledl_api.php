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
    $response=array();
    $nodata = 'success but no data';
    
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        $modules = []; // Initialize an empty array

            $module1 = mysqli_query($con, "SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' ORDER BY menu_nme DESC");
            $module1rw = mysqli_num_rows($module1);
            if($module1rw >0){
            while ($rowmodule = mysqli_fetch_object($module1)) {
                $modules[] = [
                    'id' => $rowmodule->id,
                    'name' => $rowmodule->menu_nme
                ];
            }
            }else{
                $modules[] = [
                    'id' => '',
                    'name' => $nodata
                ];
            }
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['module_details'] = $modules;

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