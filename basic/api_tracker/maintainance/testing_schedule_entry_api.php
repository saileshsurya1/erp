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
    $date               = date('Y-m-d');
    $current_date       = date('Y-m-d');
    $schedule_date      = $data->schedule_date;
    $unique             = $data->unique;
    $project            = $data->project;
    $unit               = $data->unit;
    $standard_value     = $data->standard_value;
    $total_unit         = $data->total_unit;
    $unit_no            = $data->unit_no;
    $raw_water_value    = $data->raw_water_value;
    $treated_water_value= $data->treated_water_value;
    $sample_no          = $data->sample_no;
    $test_status        = $data->test_status;
    $folderPath         = "../../maintenance/cmc_panel/";
    $image              = $data->image;

    if($test_status == 'Issue')
    {
      $issue = $data->issue;
    }
    else{
      $issue = '';
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


                $count = count($image);
                for($i=0;$i<$count;$i++){
                    $file_name3File64 = base64_decode($image[$i]->file);
                    $file_name3File           = $folderPath .'testingwater_update/'. time() .$i. '.png';
                    $file_name3FileName       = time() .$i. '.png';
                    file_put_contents($file_name3File, $file_name3File64);
                    $attachment[] = $file_name3FileName;
                }
                $nfile = implode(",", $attachment);
                $backwash_update = mysqli_query($con,"INSERT INTO `main_test_report`(`scedule_date`,`date`,`standard_val`,`updated_by`,`unit_no`,`raw_water_value`,`treated_water_value`,`sample_no`, `testing_photo`,`testing_status`,`issue`,`unique_id`,`status`,`present_date`) VALUES ('$schedule_date','$date','$standard_value','$user_id','$unit_no','$raw_water_value','$treated_water_value','$sample_no','$nfile','$test_status','$issue','$unique','1','$current_date')");
                $last_id = mysqli_insert_id($con);

                if($test_status == 'Issue')
                {
                $id = mysqli_insert_id($con);
                $action_taken = '';
               
               
                $issue_update = mysqli_query($con,"INSERT INTO `main_issue` (`unique_id`,`scedule_date`,`issue`,`updated_by` ,`status`, `issue_date`,`present_date`) VALUES ('$unique','$schedule_date','$issue','$user_id','1','$current_date','$current_date')");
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