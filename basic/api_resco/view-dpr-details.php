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


        $sql="SELECT resco_dpr.*,resco_detail_dpr.*,mstr_emp.fullname,prj_project.pname,prj_subproject.spname,resco_prjdetails.unit as UnitName FROM resco_dpr 
           LEFT JOIN mstr_emp ON resco_dpr.adminId = mstr_emp.id
           LEFT JOIN prj_project ON resco_dpr.projectID = prj_project.id
           LEFT JOIN prj_subproject ON resco_dpr.subprojectID = prj_subproject.id
           LEFT JOIN resco_detail_dpr ON resco_dpr.rescoID = resco_detail_dpr.rescoID
           LEFT JOIN resco_prjdetails ON resco_detail_dpr.unit = resco_prjdetails.id
           WHERE resco_dpr.rdate='$date' AND resco_dpr.adminId='$user_id'";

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