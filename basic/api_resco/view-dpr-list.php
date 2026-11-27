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
            $cond="AND resco_dpr.rdate BETWEEN '$fdate' AND '$tdate'";
        }
        else{
            $cond="AND 1=1";
        }
        

        $sql="SELECT resco_dpr.rescoID,resco_dpr.rdate,resco_dpr.projectID,resco_dpr.SubprojectID,resco_dpr.adminId,resco_dpr.created_date,resco_dpr.status,mstr_emp.fullname,prj_project.pname,prj_subproject.spname, X.fullname AS approvedBy,resco_dpr.approve_reason,resco_dpr.approval_date FROM resco_dpr
            INNER JOIN mstr_emp ON resco_dpr.adminId = mstr_emp.id
            INNER JOIN mstr_emp X ON resco_dpr.by_Approve_ID = X.id 
            INNER JOIN prj_project ON resco_dpr.projectID = prj_project.id
            INNER JOIN prj_subproject ON resco_dpr.SubprojectID = prj_subproject.id
          WHERE resco_dpr.adminId=".$user_id." $cond AND  resco_dpr.rescoID IN  ( SELECT MAX(rescoID) FROM resco_dpr GROUP BY rdate, adminId) ORDER BY rdate DESC";

        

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