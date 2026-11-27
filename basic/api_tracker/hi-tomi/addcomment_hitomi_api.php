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
    $c_comment          = $data->c_comment;
    $hid                = $data->id;
    $image              = $data->image;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

            $queryw = "INSERT INTO `hi_tomi_comments`(`hc_hid`, `hc_comment`, `hc_file`, `created_on`, `created_by`, `hc_status`)
            VALUES ('$hid','$c_comment','','$created_on','$user_id','0')";
            $sqlw = mysqli_query($con, $queryw);
            $id = $con->insert_id;

           $count = count($image);
            for($i=0;$i<$count;$i++){
                $file_name3File64 = base64_decode($image[$i]->file);
                $file_name3File           = $folderPath .'uploads/'. time() .$i. '.png';
                $file_name3FileName       = time() .$i. '.png';
                file_put_contents($file_name3File, $file_name3File64);
                $attachment[] = $file_name3FileName;
            }
            $nfile = implode(",", $attachment);
            $query =  mysqli_query($con,"UPDATE `hi_tomi_comments` SET `hc_file`='$nfile' WHERE hc_id = '$id'");
            $sqlf = mysqli_query($con, $queryf);

            if ($sqlw) {
                $resultpv = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$user_id'");
                $fetchpv = mysqli_fetch_object($resultpv);
                $ename = $fetchpv->fullname;
                if (!empty($c_comment)) {
                  $msg = $ename . "  Added a comment .";
                }
                if ($image != '') {
                  $msg = $ename . "  Attached a File .";
                }
                if (($image != '') && (!empty($c_comment))) {
                  $msg = $ename . "  Added a comment and attached a file.";
                }
                $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`)
                 VALUES (NULL,'$hid','$msg','0',' $created_on','$user_id')";
                $sqls = mysqli_query($con, $querys);
                $queryu = "UPDATE `hi_tomi_details` SET `hi_lastupdatedt`='$created_on' WHERE hi_id = '$hid'";
                $sqlu = mysqli_query($con, $queryu);

            }


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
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