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
    
    $details_watermark  = $data->details_watermark;
    $count              = count($details_watermark);
    $created_on         = date('Y-m-d h:i:s');
    $folderPath         = "../../site_user_pic/";
    
  


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        for($i=0;$i<$count;$i++){
            $langitude          = $details_watermark[$i]->langitude;
            $longitude          = $details_watermark[$i]->longitude;
            $address            = $details_watermark[$i]->address;
            $pin                = $details_watermark[$i]->pin;
            $phone              = $details_watermark[$i]->phone;
            $device_id          = $details_watermark[$i]->device_id;
            $brand              = $details_watermark[$i]->brand;
            $model              = $details_watermark[$i]->model;
            $date               = $details_watermark[$i]->date;
            $time               = $details_watermark[$i]->time;
            
            $file_name3File64    = base64_decode($details_watermark[$i]->file);
            $nameFile = time() .'_'.rand();
            $file_name3File      = $folderPath.$nameFile.'.png';
            $file_name3FileName  = $nameFile.'.png';
            file_put_contents($file_name3File, $file_name3File64);
            
    
            $ins="INSERT INTO `image_device_information`(`user_id`,`auth`,`langitude`, `longitude`,`address`,`user_pic`,`pin`,`phone`,`device_id`,`brand`,`model`,`created_at`,`click_date`,`click_time`) VALUES ('$user_id','$auth','$langitude','$longitude','$address','$file_name3FileName','$pin','$phone','$device_id','$brand','$model','$created_on','$date','$time')";
            $insert = mysqli_query($con,$ins);
        

        }

    
                   
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $ins;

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