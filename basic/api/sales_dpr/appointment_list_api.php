<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));
function getDistance($lat1, $lon1, $lat2, $lon2) {

  $pi80 = M_PI / 180;
  $lat1 *= $pi80;
  $lon1 *= $pi80;
  $lat2 *= $pi80;
  $lon2 *= $pi80;

  $r = 6372.797; // mean radius of Earth in km
  $dlat = $lat2 - $lat1;
  $dlon = $lon2 - $lon1;
  $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $km = $r * $c;

  //echo '<br/>'.$km;
  return $km;
}
function hoursandmins($time, $format = '%02d:%02d')
{
    if ($time < 60) {
       $res = $time. ' Min';
        return $res;
    }
    $hours = floor($time / 60);
    $minutes = ($time % 60);
    return sprintf($format, $hours, $minutes);
}
if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    $result123=array();
    if($count1 > 0){ 
        
        $sql_visit = "SELECT 
                id,
                sales_executive_id,
                title,
                description,
                client,
                f_day,
                from_date,
                need_time,
                to_date,
                need_time1,
                wher_e,
                category,
                purpose,
                image,
                status,
                CASE
                    WHEN need_time IS NOT NULL AND need_time1 IS NOT NULL THEN 
                        ROUND(TIMESTAMPDIFF(MINUTE, 
                            STR_TO_DATE(CONCAT(from_date, ' ', need_time), '%Y-%m-%d %H:%i:%s'), 
                            STR_TO_DATE(CONCAT(to_date, ' ', need_time1), '%Y-%m-%d %H:%i:%s')
                        ) / 60, 2)
                    WHEN need_time IS NOT NULL AND need_time1 IS NULL THEN 
                        ROUND(TIMESTAMPDIFF(MINUTE, 
                            STR_TO_DATE(CONCAT(from_date, ' ', need_time), '%Y-%m-%d %H:%i:%s'), 
                            to_date
                        ) / 60, 2)
                    WHEN need_time IS NULL AND need_time1 IS NOT NULL THEN 
                        ROUND(TIMESTAMPDIFF(MINUTE, 
                            from_date, 
                            STR_TO_DATE(CONCAT(to_date, ' ', need_time1), '%Y-%m-%d %H:%i:%s')
                        ) / 60, 2)
                    ELSE 
                        ROUND(TIMESTAMPDIFF(MINUTE, 
                            from_date, 
                            to_date
                        ) / 60, 2)
                END AS time_difference_in_hours,
                CASE
                    WHEN need_time IS NOT NULL THEN 
                        STR_TO_DATE(CONCAT(from_date, ' ', need_time), '%Y-%m-%d %H:%i:%s')
                    ELSE 
                        from_date
                END AS combined_from_datetime,
                CASE
                    WHEN need_time1 IS NOT NULL THEN 
                        STR_TO_DATE(CONCAT(to_date, ' ', need_time1), '%Y-%m-%d %H:%i:%s')
                    ELSE 
                        to_date
                END AS combined_to_datetime
            FROM 
                rtl_add_appointment
            WHERE 
                sales_executive_id = '$user_id' 
                AND from_date = '$date'";

$query_visit = mysqli_query($con, $sql_visit);

$i = 0;
$result123 = []; // Prepare array for data

while ($fetchDeta_visit = mysqli_fetch_object($query_visit)) {
    // Fetch location data
    $ftch_lolavv = mysqli_query($con, "SELECT langitude,longitude FROM `image_device_information` WHERE user_pic='$fetchDeta_visit->image'");
    $get_lolavv = mysqli_fetch_object($ftch_lolavv);

    // Fetch purpose and category details
    $sql12v = "SELECT `mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-salesdprpurpose' AND id='$fetchDeta_visit->purpose'";
    $stoppagePurposev = mysqli_fetch_object(mysqli_query($con, $sql12v))->mstr_type_name;

    $sql123v = "SELECT `mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-salesdprcategory' AND id='$fetchDeta_visit->category'";
    $stoppageCategoryv = mysqli_fetch_object(mysqli_query($con, $sql123v))->mstr_type_name;

    $image_paths = $fetchDeta_visit->image;

    // Add data to array
    $result123[$i] = [
        'id' => $fetchDeta_visit->id,
        'time_difference_in_hours' => $fetchDeta_visit->time_difference_in_hours,
        'combined_from_datetime' => $fetchDeta_visit->combined_from_datetime,
        'combined_to_datetime' => $fetchDeta_visit->combined_to_datetime,
        'title' => $fetchDeta_visit->title,
        'latitude' => $get_lolavv->langitude ?? '',
        'longitude' => $get_lolavv->longitude ?? '',
        'purpose' => $stoppagePurposev,
        'category' => $stoppageCategoryv,
        'image_path' => $image_paths
    ];

    $i++;
}
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";    
        $result['UnplannedStoppage'] = $result123;   
    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['resultset'] = $resultset;    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>