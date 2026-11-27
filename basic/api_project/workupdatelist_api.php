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

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        $emplyID = array("1","2","16","215","8","90","392","74","202");
        if (in_array($user_id, $emplyID)) // Only for Choosable Super Admin  
            { 
                $sql= "SELECT DISTINCT z.pname,x.unique_id,x.*, x.id as viewid,x.dpr_value, x.approve,x.created_on as report_date,d.fullname, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d, `prj_subproject` f WHERE x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' ORDER BY x.`id` DESC ";
                $res = mysqli_query($con, $sql);
            }else{
                $sql = "SELECT DISTINCT z.pname,x.unique_id, x.id as viewid,x.*,x.created_on as report_date,d.fullname, e.pmid as approval_id, f.spname FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_project` z, `mstr_emp` d , `prj_dpr_pm` e, `prj_subproject` f, `prj_coordntr_assign` g, `prj_order` h WHERE x.unique_id = e.unique_id AND x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.sub_prj_id = f.id AND x.status ='1' AND g.`project_id` = h.`id` AND h.project_name = z.id AND (x.report_submit_by = $user_id OR e.pmid = $user_id OR g.coordntr_id=$user_id) ORDER BY x.`id` DESC ";
                $res = mysqli_query($con, $sql);
            }

        $result = $res -> fetch_all(MYSQLI_ASSOC);

       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $result;
        //$result['query'] = $sql;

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