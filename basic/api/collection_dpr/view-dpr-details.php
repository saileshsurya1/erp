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
    //$result7='';

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT coll_dpr.*,coll_detail_dpr.mtwhm,coll_detail_dpr.discussion,mstr_emp.fullname,prj_project.pname,prj_subproject.spname FROM coll_dpr 
           LEFT JOIN mstr_emp ON coll_dpr.created_by = mstr_emp.id
           LEFT JOIN coll_detail_dpr ON coll_dpr.id = coll_detail_dpr.id
           LEFT JOIN prj_project ON coll_dpr.projectID = prj_project.id
           LEFT JOIN prj_subproject ON coll_dpr.subprojectID = prj_subproject.id
           WHERE coll_dpr.dpr_date='$date' AND coll_dpr.created_by='$user_id'";

        $res = $con -> query($sql);

        // Fetch all
        $dprDtls = $res -> fetch_all(MYSQLI_ASSOC);
        $response7=array();
            
        $qryvchl="SELECT aset_vehicle_report.*,coll_dpr.* FROM coll_dpr 
        LEFT JOIN aset_vehicle_report ON coll_dpr.created_on = aset_vehicle_report.created_time 
        WHERE aset_vehicle_report.date = '$date' AND aset_vehicle_report.updated_by = '$user_id' GROUP BY coll_dpr.created_on";
            $resulths = mysqli_query($con,$qryvchl);
            $fetch = mysqli_fetch_object($resulths);
            if(mysqli_num_rows($resulths) > 0){
            $result7['asset_no']=$fetch->aset_no;
            $result7['vechile_name']=$fetch->vname;
            $result7['present_reading']=$fetch->pr_reading;
            $result7['reading']=$fetch->reading;
            $result7['image']=$fetch->today_image;
            
            array_push($response7,$result7);
            }
            
    
    

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dprDtls'] = $dprDtls;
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