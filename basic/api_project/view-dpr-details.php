<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT prj_dpr.*,mstr_emp.fullname,prj_village.villagename,prj_gpanchayat.gpname,prj_block.blockname,prj_district.distname,prj_state.sname,prj_project.pname,prj_subproject.spname,prj_inventory.inventory_name FROM prj_dpr 
           LEFT JOIN mstr_emp ON prj_dpr.created_by = mstr_emp.id
           LEFT JOIN prj_village ON prj_dpr.vid = prj_village.id
           LEFT JOIN prj_gpanchayat ON prj_dpr.gid = prj_gpanchayat.id
           LEFT JOIN prj_block ON prj_dpr.bid = prj_block.id
           LEFT JOIN prj_district ON prj_dpr.did = prj_district.id
           LEFT JOIN prj_state ON prj_dpr.sid = prj_state.id
           LEFT JOIN prj_project ON prj_dpr.projectID = prj_project.id
           LEFT JOIN prj_subproject ON prj_dpr.subprojectID = prj_subproject.id
           LEFT JOIN prj_inventory ON prj_dpr.godown = prj_inventory.id
           WHERE prj_dpr.dpr_date='$date' AND prj_dpr.created_by='$user_id'";

        $res = $con -> query($sql);

        // Fetch all
        $dprDtls = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dprDtls'] = $dprDtls;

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