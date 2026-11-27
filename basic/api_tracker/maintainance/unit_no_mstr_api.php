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

        $unit_tested = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$unique'AND `scedule_date`='$schedule_date'");
        $unit_array = array();

        while($fetch_testedunit = mysqli_fetch_object($unit_tested))
        {
            $unit_array[] = $fetch_testedunit->unit_no;
        }

                if(!empty($unit_array))
                {
                    foreach ($unit_array as $value) {
                    
                        for($i=1; $i<=$total; $i++)
                        {
                            if($i != $value)
                            {
                            $unit_no= $i; 
                            $result2['unit_no']=$unit_no;
                            array_push($response2,$result2);
                            } 
                        }
                    }
                }else{
                    for($i=1; $i<=$total; $i++)
                        {
                            $unit_no= $i; 
                            $result2['unit_no']=$unit_no;
                            array_push($response2,$result2);
                        }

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