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
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../../hitomi/";
    $hi_status          = $data->hi_status;
    $hid                = $data->id;
    $hi_update_date     = $data->hi_update_date;
    $hi_message         = $data->hi_message;
    $image              = $data->image;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

            $resultpv = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$user_id'");
            $fetchpv = mysqli_fetch_object($resultpv);
            $ename = $fetchpv->fullname;
            $resultsr = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_parentid = '$hid'  AND hi_status IN ('0','1','4','5')");
            $numrows = mysqli_num_rows($resultsr);
            if ((($hi_status == '2') || ($hi_status == '3')) && ($numrows > '0')) {
                $existmsg = "Failed to Complete as Sub tasks of current task are not closed.";
                 $result['status'] = "201";
                 $result['message'] = "Failed to Complete as Sub tasks of current task are not closed.";
            } else {
                $query = "UPDATE `hi_tomi_details` SET `hi_status`='$hi_status' WHERE hi_id = '$hid'";
                $sql = mysqli_query($con, $query);

                if ($hi_status == '1') {
                $action = 'Work is Started by  -'.$ename;
                $statusmsg = 'Started';
                }

        if (($hi_status == '4') || ($hi_status == '2') || ($hi_status == '3')|| ($hi_status == '5')) {
            if (!empty($data->hi_message)) {
              $hi_message = mysqli_real_escape_string($con, $data->hi_message);
            }
            if (!empty($data->hi_update_date)) {
               $updated_date = mysqli_real_escape_string($con, $data->hi_update_date);
             }else{
               $updated_date = '';
             }
            if ($hi_status == '2') {
              $user_type = 'responsible person';
              $action = 'Task is completed by Responsible person -'.$ename;
              $statusmsg = 'completed by Responsible person';
            }
            if ($hi_status == '3') {
              $user_type = 'raiser';
              $action = 'Task is completed by Raiser person -'.$ename;
              $statusmsg = 'completed by Raiser person';
            }else{
               $user_type = '';
            }
              if (($hi_status == '2') || ($hi_status == '3')){
              $status_type = '3';
            }
            if ($hi_status == '5') {
               $status_type = '5';
               $action = 'Task is Hold by  -'.$ename;
               $statusmsg = 'Hold';
            }
            if ($hi_status == '4') {
               $status_type = '1';
               $action = 'Task is Reopened by  -'.$ename;
               $statusmsg = 'Reopened';
            }
            
            $count = count($image);
            for($i=0;$i<$count;$i++){
                $file_name3File64 = base64_decode($image[$i]->file);
                $file_name3File           = $folderPath .'uploads/'. time() .$i. '.png';
                $file_name3FileName       = time() .$i. '.png';
                file_put_contents($file_name3File, $file_name3File64);
                $attachment[] = $file_name3FileName;
            }
            $nfile = implode(",", $attachment);
            $queryst = "INSERT INTO `hi_tomi_status_details`(`task_id`, `remark`, `task_started`, `end_date`, `updated_date`,
            `extended_date`, `attachment`, `user_type`, `status_type`, `updated_by_id`, `updated_by_name`, `updated_on`) VALUES
             ('$hid','$hi_message','','','$updated_date','','$nfile','$user_type','$status_type','$user_id','$ename','$created_on')";
            $sqlst = mysqli_query($con, $queryst);
           
          }


          if ($sql) {
            //  $msg = $ename . "  Updated the status of the work.";
             $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`) VALUES (NULL,'$hid','$action','0','$created_on','$user_id')";
             $sqls = mysqli_query($con, $querys);
             $queryu = "UPDATE `hi_tomi_details` SET `hi_lastupdatedt`='$created_on' WHERE hi_id = '$hid'";
             $sqlu = mysqli_query($con, $queryu);
          }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryd;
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