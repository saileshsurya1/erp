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
    $fdate = $data->fdate; 
    $tdate = $data->tdate; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        if($fdate != '' && $tdate != ''){
            $cond="AND coll_dpr.dpr_date BETWEEN '$fdate' AND '$tdate'";
        }
        else{
            $cond="AND 1=1";
        }
        

        $sql="SELECT coll_dpr.id,coll_dpr.dpr_date,coll_dpr.projectID,coll_dpr.subprojectID,coll_dpr.created_by,coll_dpr.created_on,coll_dpr.status,coll_dpr.approval_date,coll_dpr.approve_reason,mstr_emp.fullname,prj_project.pname,prj_subproject.spname,X.fullname AS approvedBy FROM coll_dpr
            INNER JOIN mstr_emp ON coll_dpr.created_by = mstr_emp.id
            LEFT JOIN mstr_emp X ON coll_dpr.by_Approve_ID = X.id 
            INNER JOIN prj_project ON coll_dpr.projectID = prj_project.id
            INNER JOIN prj_subproject ON coll_dpr.subprojectID = prj_subproject.id
          WHERE coll_dpr.created_by=".$user_id." $cond AND  coll_dpr.id IN  ( SELECT MAX(id) FROM coll_dpr GROUP BY dpr_date, created_by) ORDER BY dpr_date DESC";

        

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