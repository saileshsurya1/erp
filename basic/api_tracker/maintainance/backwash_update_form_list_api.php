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
    $total=$data->unit;
    $unique=$data->unique;
    $schedule_date=$data->schedule_date;
    $response2=array();
    $response3=array();

        $present_update = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id`='$unique'AND`status` ='1'");

        $sl=0;
        while($fetch_data = mysqli_fetch_object($present_update))
        {
            $sl++;
                $result2['sl_no']="$sl";
                $result2['date']=$fetch_data->date;
                $result2['remark']=$fetch_data->remark;
                $result2['remark']=$fetch_data->remark;
                    $file_array = $fetch_data->photo;
                    $array = explode(",",$file_array);
                        foreach ($array as $value)
                        {
                            $result3['sl_no']="$sl";
                            $result3['photo']=$value;
                            array_push($response3,$result3);
                        }
                $result2['completed_unit']=$fetch_data->comp_unit;
                $result2['pending_unit']=$fetch_data->pend_unit; 
                array_push($response2,$result2);
        }
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $response2;
        $result['photo'] = $response3;
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>