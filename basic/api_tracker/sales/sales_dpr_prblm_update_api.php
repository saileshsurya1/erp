<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id            = $data->user_id;
    $empid              = $data->user_id;
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $date               = date('Y-m-d');
    $present_date       = date('Y-m-d');
    $approve_date = date('Y-m-d H:i:s');
    $getid              = $data->id;
    $dpr_id             = $data->dpr_id;
    $dtls_msg           = $data->dtls_msg;
    $status             = $data->status;
    $aprv_type          = $data->aprv_type;

    $folderPath         = "../../maintenance/cmc_panel/";
    $image              = $data->image;


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){

                if($aprv_type == "admin_approve"){
                    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");
                    while($rows = mysqli_fetch_object($ftchmstrdata))
                    {
                        $get_data[] = $rows->empID;
                    }
                    $frstapprvr= implode(",",$get_data);
                    $squeryl = mysqli_query($con,"INSERT INTO `additional_dpr_prblm_dtls`(`prblm_id`,`dpr_id`,`update_msg`,`update_by`,`update_on`,`status`,`type`) VALUES ('$getid','$dpr_id','$dtls_msg','$user_id','$approve_date','$status','admin')");
                    $query_user_reviews = mysqli_query($con, "UPDATE `additional_dpr_problem` set `status`='2'  WHERE id = '$getid'" );
                    if($status=='1'){
                        $query_user_reviewsupdt = mysqli_query($con, "UPDATE `additional_dpr_problem` set `status`='1' ,solved_on='$approve_date',solved_by='$prsnid'  WHERE id = '$getid'" );
                    }
                    if($status=='3'){
                        $query_user_reviewsupdts = mysqli_query($con, "UPDATE `additional_dpr_problem` set `status`='3' ,solved_on='$approve_date',solved_by='$prsnid'  WHERE id = '$getid'" );
                    }
                    if($status=='5'){
                        $query_user_reviewsupdts = mysqli_query($con, "UPDATE `additional_dpr_problem` set `status`='5'   WHERE id = '$getid'" );
                    }
                }
                if($aprv_type == "approve"){
                    $eq = mysqli_query($con,"SELECT * FROM `additional_dpr_problem` WHERE id = '" . $getid . "' ");
                    $efq = mysqli_fetch_object($eq);
                    $frstapprvr= $efq->raised_by;
                    $squeryl = mysqli_query($con,"INSERT INTO `additional_dpr_prblm_dtls`(`prblm_id`,`dpr_id`,`update_msg`,`update_by`,`update_on`,`status`,`type`) VALUES ('$getid','$dpr_id','$dtls_msg','$user_id','$approve_date','2','user')");
                    $query_user_reviews = mysqli_query($con, "UPDATE `additional_dpr_problem` set `status`='2'  WHERE id = '$getid'" );
                }
               


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryr;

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