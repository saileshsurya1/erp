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
    $created_on         = date('Y-m-d h:i:s');
    $folderPath         = "../../gallery_pics/";

    $langitude          = $data->langitude;
    $longitude          = $data->longitude;
    $address            = $data->address;
    $pin                = $data->pin;
    $phone              = $data->phone;
    $device_id          = $data->device_id;
    $brand              = $data->brand;
    $model              = $data->model;

    


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                    // $percent = 0.5;
                    // header('Content-Type: image/jpeg');
                    // $dataa = base64_decode($data->file);
                    // $im = imagecreatefromstring($dataa);
                    // $width = imagesx($im);
                    // $height = imagesy($im);
                    // $newwidth = $width * $percent;
                    // $newheight = $height * $percent;
                    // $thumb = imagecreatetruecolor($newwidth, $newheight);
                    // imagecopyresized($thumb, $im, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                    // $file_name3File64 =imagejpeg($thumb);
                    // //$file_name3File64    = base64_decode($data->file);
                    // $file_name3File      = $folderPath .'site_user_pic/'. time() . '.png';
                    // $file_name3FileName  = time() . '.png';
                    // file_put_contents($file_name3File, $file_name3File64);
                    $file_name3File64    = base64_decode($data->file);
                    $file_name3File      = $folderPath . time() . '.png';
                    $file_name3FileName  = time() . '.png';
                    file_put_contents($file_name3File, $file_name3File64);
                    
            
                    $ins="INSERT INTO `image_device_information`(`user_id`,`auth`,`langitude`, `longitude`,`address`,`user_pic`,`pin`,`phone`,`device_id`,`brand`,`model`,`created_at`) VALUES ('$user_id','$auth','$langitude','$longitude','$address','$file_name3FileName','$pin','$phone','$device_id','$brand','$model','$created_on')";
                    $insert = mysqli_query($con,$ins);
        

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