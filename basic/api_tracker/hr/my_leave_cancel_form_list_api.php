<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
//include_once('../../workflownotif.php');
include_once('../functions.php');
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->req_no)){    

    $user_id = $data->user_id;
    $req_no = $data->req_no;
    $auth = $data->auth; 
    $pm_id = $data->rtrn_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        $sql2 = "SELECT A.* FROM hr_chk_leave A INNER JOIN hr_leave_app B ON A.unique_id = B.unique_id WHERE B.req_no = '$req_no' ";
        $res = mysqli_query($con, $sql2);
        $appliedDate = mysqli_fetch_all($res, MYSQLI_ASSOC);
        
        $sql3 = "SELECT A.dated FROM hr_chk_lv_cancel A INNER JOIN hr_leave_cancel B ON A.unique_id = B.unique_id WHERE B.lv_app_req = '$req_no' ";
        $res = mysqli_query($con, $sql3);
        $cancelledDate = mysqli_fetch_all($res, MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";   
        $result['appliedDate'] = $appliedDate;     
        $result['cancelledDate'] = $cancelledDate;   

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