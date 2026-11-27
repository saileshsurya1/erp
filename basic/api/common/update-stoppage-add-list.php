<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 include_once '../../config.php';
$data = json_decode(file_get_contents("php://input"));
if(!empty($data->user_id) && !empty($data->auth) && !empty($data->upstoppageId)){   
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $stoppageName = $data->stoppageName; 
    $stoppagePurpose = $data->stoppagePurpose; 
    $stoppageLat = $data->stoppageLat; 
    $stoppageLng = $data->stoppageLng; 
    $UpdateUPStoppage = $data->upstoppageId; 
    $UpdateUPStoppageunpl = $data->unid;
    $UpdateUPStoppageall = $data->unallid;
    $year=$data->dpr_date;
    $imgid= $data->imgid;
    $dpr_status=$data->dpr_status;
    $CreatedAt = date('Y-m-d h:i:sa');
    $stoppageType = $data->stoppageType;
    $stoppagePur = $data->stoppagePur;
    $stoppageCat = $data->stoppageCat;
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
        if($imgid!=''){
        $sql123 = "SELECT user_pic FROM image_device_information WHERE user_id = '$user_id' AND click_date = '$year' AND id='$imgid'";
            $result123 = mysqli_query($con, $sql123);
            $get_imgdata = mysqli_fetch_object($result123);
            $get_imgdtls = $get_imgdata->user_pic; // Image name from database
            // Define the directory path based on $dpr_status
            if ($dpr_status == '1' || $dpr_status == '2' || $dpr_status == '3' || $dpr_status == '5') {
                $path = '../site_user_pic/';
            } elseif ( $dpr_status == '4') {
                $path = '../../site_user_pic/';
            } else {
                $path = ''; // Default or error handling (if needed)
            }
            // Concatenate the path with the image name from the database
            $get_imgdtls = $path . $get_imgdtls;
        }else{
           $get_imgdtls='';
           $imgid='';
        }
         if($data->updatests=='UPDATE'){       
        if ($stoppageType == "Official") {
        $sql = "INSERT INTO `api_sur_upstoppage`(`upstoppage_name`, `emp_id`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`, `stoppagePur`, `stoppageCat`) 
              VALUES ('$stoppageName', '$user_id', '$stoppagePurpose', '$stoppageLat', '$stoppageLng', '$user_id', '$CreatedAt', '$stoppagePur', '$stoppageCat')";
      $stmt = mysqli_query($con, $sql);
  }
      $sql2 = "INSERT INTO `dpr_all_stoppage`(`upstoppage_name`, `emp_id`,`dpr_status`,`dpr_date`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`, `stoppagePur`, `stoppageCat`, `stoppageAtt`,`imgid`) 
           VALUES ('$stoppageName', '$user_id','1','$year', '$stoppagePurpose', '$stoppageLat', '$stoppageLng', '$user_id', '$CreatedAt', '$stoppagePur', '$stoppageCat', '$get_imgdtls','$imgid')";
  $stmt2 = mysqli_query($con, $sql2);

    $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName', `stopage_type`='$stoppageType', `stopage_purpose`='$stoppagePurpose', `stoppagePur`='$stoppagePur', `stoppageCat`='$stoppageCat', `stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";
   $stmt1 = mysqli_query($con, $sql1);
}elseif($data->updatests=='EDIT'){
     if ($stoppageType == "Official") {
        $sql = "UPDATE `api_sur_upstoppage`  SET `upstoppage_name` = '$stoppageName',`emp_id` = '$user_id',`upstoppage_purpose` = '$stoppagePurpose',`upstoppage_lat` = '$stoppageLat',`upstoppage_lng` = '$stoppageLng',`upstoppage_createdby` = '$user_id',`upstoppage_createdat` = '$CreatedAt',`stoppagePur` = '$stoppagePur',  `stoppageCat` = '$stoppageCat'WHERE `upstoppage_id` = '$UpdateUPStoppageunpl'";
      $stmt = mysqli_query($con, $sql);
     }
      $sql2 = "UPDATE `dpr_all_stoppage` 
          SET `upstoppage_name` = '$stoppageName', 
              `emp_id` = '$user_id', 
              `upstoppage_purpose` = '$stoppagePurpose', 
              `upstoppage_lat` = '$stoppageLat', 
              `upstoppage_lng` = '$stoppageLng', 
              `upstoppage_createdby` = '$user_id', 
              `upstoppage_createdat` = '$CreatedAt', 
              `stoppagePur` = '$stoppagePur', 
              `stoppageCat` = '$stoppageCat', 
              `stoppageAtt` = CASE 
                                  WHEN '$get_imgdtls' != '' THEN '$get_imgdtls' 
                                  ELSE `stoppageAtt` 
                              END
          WHERE `upstoppage_id` = '$UpdateUPStoppageall'";
  $stmt2 = mysqli_query($con, $sql2);
  $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName', `stopage_type`='$stoppageType', `stopage_purpose`='$stoppagePurpose', `stoppagePur`='$stoppagePur', `stoppageCat`='$stoppageCat', `stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";
  $stmt1 = mysqli_query($con, $sql1);
 
    
}
        $result['status'] = 200;
        $result['message'] = "Update Successfully";   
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