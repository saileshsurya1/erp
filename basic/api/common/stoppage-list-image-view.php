<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 
     $sql = "SELECT 
    api_user_location.id,
    api_user_location.date,
    api_user_location.latitude,
    api_user_location.longitude,
    api_user_location.created_on,
    api_user_location.end_time,
    api_user_location.time_taken,
    api_user_location.identified_stopage,
    api_user_location.stopage_type,
    api_user_location.stopage_purpose,
    dpr_all_stoppage.upstoppage_name as unplannedstname,
    dpr_all_stoppage.upstoppage_lat,
    dpr_all_stoppage.upstoppage_lng,
    dpr_all_stoppage.imgid,
    image_device_information.langitude,
    image_device_information.longitude as longit,
    image_device_information.address,
    image_device_information.user_pic,
    image_device_information.device_id,
    image_device_information.brand,
    image_device_information.model,
    image_device_information.created_at,
    image_device_information.click_date,
    image_device_information.click_time,
    master_type_dtls_pur.mstr_type_value AS stoppagePur_value,
    master_type_dtls_cat.mstr_type_value AS stoppageCat_value,
    api_sur_upstoppage.upstoppage_id,
    api_sur_upstoppage.upstoppage_name
   
FROM 
    api_user_location
LEFT JOIN 
    dpr_all_stoppage 
    ON dpr_all_stoppage.upstoppage_id = api_user_location.id
LEFT JOIN 
    image_device_information 
    ON image_device_information.id = dpr_all_stoppage.imgid 
LEFT JOIN 
    master_type_dtls AS master_type_dtls_pur 
    ON master_type_dtls_pur.id = dpr_all_stoppage.stoppagePur
LEFT JOIN 
    master_type_dtls AS master_type_dtls_cat 
    ON master_type_dtls_cat.id = dpr_all_stoppage.stoppageCat
LEFT JOIN 
    api_sur_upstoppage  
    ON api_sur_upstoppage.upstoppage_lat = dpr_all_stoppage.upstoppage_lat
    AND api_sur_upstoppage.upstoppage_lng = dpr_all_stoppage.upstoppage_lng
WHERE 
    api_user_location.user_id = '$user_id' 
    AND api_user_location.date = '$date' AND api_user_location.stopage_type!=''";
        $res = $con -> query($sql);
        $UnplannedStoppage = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "201";
        $result['message'] = "Credential Matched.";    
        $result['UnplannedStoppage'] = $UnplannedStoppage;   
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