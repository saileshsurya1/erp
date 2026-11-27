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
    $dpr_id = $data->dpr_id; 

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
        

            $sql="SELECT additional_dpr.*,mstr_emp.fullname,X.fullname AS approvedBy
        FROM additional_dpr 
        LEFT JOIN mstr_emp ON additional_dpr.created_by = mstr_emp.id 
        LEFT JOIN mstr_emp X ON additional_dpr.by_Approve_ID = X.id 
        WHERE additional_dpr.id=".$dpr_id;


        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);
        
         $sql2 ="SELECT aset_vehicle_report.* FROM additional_dpr 
            LEFT JOIN aset_vehicle_report ON additional_dpr.created_on = aset_vehicle_report.created_time 
            WHERE aset_vehicle_report.date = '".$resultset[0]['pdate']."' AND aset_vehicle_report.updated_by = '$user_id' AND additional_dpr.created_on= '".$resultset[0]['created_on']."' GROUP BY additional_dpr.created_on";

         $res2 = $con -> query($sql2);

        // Fetch all
        $resultset2 = $res2 -> fetch_all(MYSQLI_ASSOC);
        

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;
        $result['vehicle_dtls'] = $resultset2;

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