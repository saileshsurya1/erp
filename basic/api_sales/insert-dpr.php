<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){   
   
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $dpr_date = $date   = $data->date; 
    $workdtls          = $data->workdtls;
    $CreatedAt          = date('Y-m-d h:i:sa');
    $folderPath         = "../sales_DPR/images/dpr/";

    $bfrwrkpic64     = base64_decode($data->bfrwrkpic);
    $bfrwrkpic       = $folderPath .'HAVING_BEFORE'. time() .$i. '.png';
    $bdocs   = 'HAVING_BEFORE'.time() .$i. '.png';

    $aftrwrkpic64     = base64_decode($data->aftrwrkpic);
    $aftrwrkpic       = $folderPath .'HAVING_AFTER'. time() .$i. '.png';
    $adocs   = 'HAVING_AFTER'.time() .$i. '.png';

    file_put_contents($bfrwrkpic, $bfrwrkpic64);
    file_put_contents($aftrwrkpic, $aftrwrkpic64);

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 

       

          $sql=  "INSERT INTO `additional_dpr` (`pdate`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date', '$workdtls', '$bdocs', '$adocs', '$user_id', '$CreatedAt')";
          $stmt = mysqli_query($con, $sql);
          $last_insert = mysqli_insert_id($con); 
          

        if($stmt){
            $stat = '200';
            $msg = 'DPR has been Updated';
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