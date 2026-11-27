<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->comp_id)){    
    
    $comp_id = $data->comp_id;

    $resultset = array();

        $sql =  mysqli_query($con,"SELECT x.*,y.sname FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND 
        x.`complaint_id` = ".$comp_id." AND x.status='1'");
        
        $i = 0;
        while($fetch=mysqli_fetch_object($sql))
        {
            $resultset[$i]['empfname'] = $fetch->empfname;
            $resultset[$i]['wrkdtls'] = $fetch->wrkdtls;
            $resultset[$i]['sname'] = $fetch->sname;
            $resultset[$i]['created_on'] = $fetch->created_on;
            
            $i++;
        }
        
   


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $resultset;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>