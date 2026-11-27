<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        
        $twoDaysAgo = date('Y-m-d', strtotime('-2 days', strtotime($date)));
        
        $sql = "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$user_id' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')";
        $mrn_block = mysqli_query($con, "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$user_id' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')");
        $mrn_block_count = mysqli_num_rows($mrn_block);
        if ($mrn_block_count == '0') {
    
            $sql2="SELECT * FROM coll_dpr WHERE created_by ='$user_id' AND dpr_date ='$date' AND status <> '3'";
            $result2 = mysqli_query($con,$sql2); 
            $count2= mysqli_num_rows($result2);
          
            if($count2 > 0){
                $result['status'] = "406";
                $result['message'] = "Date Not Available";
            }
            else{
                $result['status'] = "202";
                $result['message'] = "Date Available";
            }
        }
        else{
            $result['status'] = "403";
            $result['message'] = "You have some Pending MRN.";
        }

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