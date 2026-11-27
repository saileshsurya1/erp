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

    $sql1 = "SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        if($fdate != '' && $tdate != ''){
            $cond="AND main_dpr.pdate BETWEEN '$fdate' AND '$tdate'";
        }
        else{
            $cond="AND 1=1";
        }
        
        $sql = "SELECT main_dpr.id,main_dpr.pdate,main_dpr.projectID,main_dpr.subprojectID,main_dpr.created_by,main_dpr.created_on,main_dpr.status,mstr_emp.fullname,prj_project.pname,prj_subproject.spname,X.fullname AS approvedBy,main_dpr.approve_reason,main_dpr.approval_date 
        FROM main_dpr 
        INNER JOIN mstr_emp ON main_dpr.created_by = mstr_emp.id 
        INNER JOIN mstr_emp X ON main_dpr.by_Approve_ID = X.id 
        INNER JOIN prj_project ON main_dpr.projectID = prj_project.id 
        INNER JOIN prj_subproject ON main_dpr.subprojectID = prj_subproject.id 
        WHERE main_dpr.created_by=".$user_id." $cond AND  main_dpr.id IN  ( SELECT MAX(id) FROM main_dpr GROUP BY pdate, created_by) ORDER BY pdate DESC";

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