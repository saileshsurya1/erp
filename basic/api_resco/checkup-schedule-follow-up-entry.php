<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) ){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $folderPath         = "../resco/resco_panel/imageall/checkupdata/";

    $date               = $data->date; 
    $unique             = $data->unique; 
    $material_id        = $data->material_id; 
    $total_qty          = $data->total_qty; 
    $used_qty           = $data->used_qty; 
    $notes              = $data->notes; 
    $test_value         = $data->test_value; 
    $issue_message      = $data->issue_message; 
    $issue_date         = $data->issue_date; 
    $WrkFile64          = base64_decode($data->WrkFile);
    $WrkFile            = $folderPath . time() . '.png';
    $FileName           = time() . '.png';

    file_put_contents($labourExpFile, $labourExpFile64);

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="INSERT INTO `resco_checkup_followup`(`unique_id`,`follow_date`,`material`,`qty`,`comp_qty`,`totl_sum_qty`,`notes`,`attach_photo`,`test_status`,`issue`,`issue_date`,`status`,`present_date`) VALUES ('$unique','$date','$material','$total_qty','$used_qty','0','$notes','$FileName','$test_value','$issue_message','$date','1','$date')";

        $stmt = mysqli_query($con, $sql);

        if ($stmt) {
            $stat = 202;
            $msg = "Followup Successful";
        }
        else{
            $stat = 406;
            $msg = "FSomething went Wrong";
        }
        $result['status'] = $stat;
        $result['message'] = $msg;
        //$result['dprDtls'] = $Dtls;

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