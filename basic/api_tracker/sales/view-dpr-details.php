<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 
    $response7=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        if($date != ''){
            $cond="AND additional_dpr.pdate = '$date'";
        }
        else{
            $cond="AND 1=1";
        }
        

        $sql="SELECT additional_dpr.*,mstr_emp.fullname,X.fullname AS approvedBy,additional_dpr.approve_reason 
        FROM additional_dpr 
        INNER JOIN mstr_emp ON additional_dpr.created_by = mstr_emp.id 
        INNER JOIN mstr_emp X ON additional_dpr.by_Approve_ID = X.id 
        WHERE additional_dpr.created_by=".$user_id." $cond AND  additional_dpr.id IN  ( SELECT MAX(id) FROM additional_dpr GROUP BY pdate, created_by) ORDER BY pdate DESC";

        $res = $con -> query($sql);
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $qryvchl="SELECT aset_vehicle_report.*,additional_dpr.* FROM additional_dpr 
        LEFT JOIN aset_vehicle_report ON additional_dpr.created_on = aset_vehicle_report.created_time 
        WHERE aset_vehicle_report.date = '$date' AND aset_vehicle_report.updated_by = '$user_id' GROUP BY additional_dpr.created_on";
            $resulths = mysqli_query($con,$qryvchl);
            $fetch = mysqli_fetch_object($resulths);
            $result7['asset_no']=$fetch->aset_no;
            $result7['vechile_name']=$fetch->vname;
            $result7['present_reading']=$fetch->pr_reading;
            $result7['reading']=$fetch->reading;
            array_push($response7,$result7);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;
        $result['aastDtls'] = $response7;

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