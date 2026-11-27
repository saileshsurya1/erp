<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->user_id)){  
        
    $user_id = $data->user_id; 
    $passed_array=$data->time_comp;
    $response2=array();

        //$passed_array = unserialize($passed_array);

            foreach($passed_array as $date)
            {
                $scheduledate=$date;
                $result2['schedule_date']=$scheduledate;
                array_push($response2,$result2);
            }
          
                

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $response2;

    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>