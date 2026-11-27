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
    $empid            = $data->user_id;
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $date               = date('Y-m-d');
    $present_date       = date('Y-m-d');
    $schedule_dates     = $data->schedule_dates;
    $unique             = $data->unique;
    $unit               = $data->unit;
    $habitat            = $data->habitat;
    $p_id               = $data->p_id;
    $s_id               = $data->s_id;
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
      $issue = $test_status;
    }
    else{
      $issue = '';
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                $pmngr = count($schedule_dates);
                for($n=0;$n<$pmngr;$n++){
                    $scedule_order = $schedule_dates[$n]->schedule_date;
                    $letter_no     = $schedule_dates[$n]->letter_no;
                     "INSERT INTO `main_test_update`(`unique_id`,`scedule_date`,`letter_no`,`status`,`present_date`) VALUES ('$unique','$scedule_order','$letter_no','1','$present_date')";
                    $data_insert=mysqli_query($con,"INSERT INTO `main_test_update`(`unique_id`,`scedule_date`,`letter_no`,`status`,`present_date`) VALUES ('$unique','$scedule_order','$letter_no','1','$present_date')");
                    $last_id = mysqli_insert_id($con);

                    $count = count($image);
                    for($i=0;$i<$count;$i++){
                        $file_name3File64 = base64_decode($image[$i]->file);
                        $file_name3File           = $folderPath .'testedwater_doc/'. time() .$i. '.png';
                        $file_name3FileName       = time() .$i. '.png';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    $nfile = implode(",", $attachment);
                    $pic_insert = mysqli_query($con,"INSERT INTO `main_test_pic_attach_update`(`update_id`,`picture_name`) VALUES ('$last_id','$nfile')");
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