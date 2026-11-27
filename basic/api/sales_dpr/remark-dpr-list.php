<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->dpr_id)){   
   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $dpr_id = $data->dpr_id; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        
       

       //$sql="SELECT * FROM additional_dpr_admin_review WHERE dpr_id='$dpr_id'";
        $sql="SELECT additional_dpr_admin_review.*,mstr_emp.fullname FROM additional_dpr_admin_review LEFT JOIN mstr_emp ON additional_dpr_admin_review.Reviewby = mstr_emp.id WHERE additional_dpr_admin_review.dpr_id='$dpr_id'";

        $res = $con -> query($sql);

        // Fetch all
        $dprDtls = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dprDtls'] = $dprDtls;
        $result['dprDtls'] = $dprDtls;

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