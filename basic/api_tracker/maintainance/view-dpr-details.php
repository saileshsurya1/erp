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
    $response7=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        //   $sql="SELECT main_dpr.*,mstr_emp.fullname,prj_village.villagename,prj_gpanchayat.gpname,prj_block.blockname,prj_district.distname,prj_state.sname,prj_project.pname,prj_subproject.spname,aset_vehicle_report.aset_no,aset_vehicle_report.vname,aset_vehicle_report.pr_reading,aset_vehicle_report.reading FROM main_dpr 
        //   LEFT JOIN mstr_emp ON main_dpr.created_by = mstr_emp.id
        //   LEFT JOIN prj_village ON main_dpr.vid = prj_village.id
        //   LEFT JOIN prj_gpanchayat ON main_dpr.gid = prj_gpanchayat.id
        //   LEFT JOIN prj_block ON main_dpr.bid = prj_block.id
        //   LEFT JOIN prj_district ON main_dpr.did = prj_district.id
        //   LEFT JOIN prj_state ON main_dpr.sid = prj_state.id
        //   LEFT JOIN prj_project ON main_dpr.projectID = prj_project.id
        //   LEFT JOIN prj_subproject ON main_dpr.subprojectID = prj_subproject.id
        //   LEFT JOIN aset_vehicle_report  ON main_dpr.created_on = aset_vehicle_report.created_time 
        //   WHERE main_dpr.pdate='$date' AND main_dpr.created_by='$user_id'";
          $sql="SELECT main_dpr.*,mstr_emp.fullname,prj_village.villagename,prj_gpanchayat.gpname,prj_block.blockname,prj_district.distname,prj_state.sname,prj_project.pname,prj_subproject.spname FROM main_dpr 
           LEFT JOIN mstr_emp ON main_dpr.created_by = mstr_emp.id
           LEFT JOIN prj_village ON main_dpr.vid = prj_village.id
           LEFT JOIN prj_gpanchayat ON main_dpr.gid = prj_gpanchayat.id
           LEFT JOIN prj_block ON main_dpr.bid = prj_block.id
           LEFT JOIN prj_district ON main_dpr.did = prj_district.id
           LEFT JOIN prj_state ON main_dpr.sid = prj_state.id
           LEFT JOIN prj_project ON main_dpr.projectID = prj_project.id
           LEFT JOIN prj_subproject ON main_dpr.subprojectID = prj_subproject.id 
           WHERE main_dpr.pdate='$date' AND main_dpr.created_by='$user_id'";
        $res = $con -> query($sql);
        $dprDtls = $res -> fetch_all(MYSQLI_ASSOC);

        $qryvchl="SELECT aset_vehicle_report.*,main_dpr.* FROM main_dpr 
        LEFT JOIN aset_vehicle_report ON main_dpr.created_on = aset_vehicle_report.created_time 
        WHERE aset_vehicle_report.date = '$date' AND aset_vehicle_report.updated_by = '$user_id' GROUP BY main_dpr.created_on";
            $resulths = mysqli_query($con,$qryvchl);
            $fetch = mysqli_fetch_object($resulths);
            $result7['asset_no']=$fetch->aset_no;
            $result7['vechile_name']=$fetch->vname;
            $result7['present_reading']=$fetch->pr_reading;
            $result7['reading']=$fetch->reading;
            array_push($response7,$result7);



        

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