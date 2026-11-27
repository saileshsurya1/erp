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
    $hi_rsdate          = $data->hi_rsdate;
    $hid                = $data->id;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        $resultd = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_id = '$hid' ");
            $fetchd = mysqli_fetch_object($resultd);

            if ($fetchd->no_of_extention > 0) {
                $duedate = date('Y-m-d', strtotime($fetchd->latest_extended_date));
            }else{
                $duedate = $fetchd->hi_duedate;
            }

            $raiser = $fetchd->hi_raname;
            $created_by = $fetchd->hi_created_by;

            $hitomikey = $fetchd->hi_key;
            $eq = "SELECT * FROM `mstr_emp` WHERE `id`=".$raiser."";
            $efq = mysqli_query($con, $eq);
            $egq = mysqli_fetch_object($efq);
            $raisername = $egq->fullname;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$created_by."";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $creatornm = $egqcr->fullname;

            $query = "UPDATE `hi_tomi_details` SET `latest_extended_date`='$hi_rsdate' , no_of_extention = (no_of_extention + 1) ,
            hi_lastupdatedt =  '$created_on' WHERE hi_id = '$hid'";
            $sql = mysqli_query($con, $query);
                if ($sql) {
                    $resultpv = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$user_id'");
                    $fetchpv = mysqli_fetch_object($resultpv);
                    $ename = $fetchpv->fullname;
        
                    $queryst = "INSERT INTO `hi_tomi_status_details`(`task_id`, `remark`, `task_started`, `end_date`,
                    `extended_date`, `attachment`, `user_type`, `status_type`, `updated_by_id`, `updated_by_name`, `updated_on`) VALUES
                    ('$hid','','','','$hi_rsdate','','','2','$user_id','$ename','$created_on')";
                    $sqlst = mysqli_query($con, $queryst);
        
                    $msgg = $ename . "Rescheduled the Due Date From " . $duedate . "  To " . $hi_rsdate . ".";
                    $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`,
                    `ha_created_by`)
                    VALUES (NULL,'$hid','$msgg','0',' $created_on','$user_id')";
                    $sqls = mysqli_query($con, $querys);
        
                    $queryu = "UPDATE `hi_tomi_details` SET `hi_lastupdatedt`='$created_on' WHERE hi_id = '$hid'";
                    $sqlu = mysqli_query($con, $queryu);
                }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryd;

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