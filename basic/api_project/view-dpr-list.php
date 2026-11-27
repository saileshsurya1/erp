<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $fdate = $data->fdate; 
    $tdate = $data->tdate; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        if($fdate != '' && $tdate != ''){
            $cond="AND prj_dpr.dpr_date BETWEEN '$fdate' AND '$tdate'";
        }
        else{
            $cond="AND 1=1";
        }
        

        $sql="SELECT prj_dpr.id,prj_dpr.dpr_date,prj_dpr.projectID,prj_dpr.subprojectID,prj_dpr.created_by,prj_dpr.created_on,prj_dpr.status,prj_dpr.dpr_value,mstr_emp.fullname,prj_project.pname,prj_subproject.spname, X.fullname AS approvedBy,prj_dpr.approve_reason FROM prj_dpr
            INNER JOIN mstr_emp ON prj_dpr.created_by = mstr_emp.id
            INNER JOIN mstr_emp X ON prj_dpr.by_Approve_ID = X.id 
            INNER JOIN prj_project ON prj_dpr.projectID = prj_project.id
            INNER JOIN prj_subproject ON prj_dpr.subprojectID = prj_subproject.id
          WHERE prj_dpr.created_by=".$user_id." $cond AND  prj_dpr.id IN  ( SELECT MAX(id) FROM prj_dpr GROUP BY dpr_date, created_by) ORDER BY dpr_date DESC";

        

        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;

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