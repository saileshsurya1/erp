<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
//include_once '../config.php';
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->user_id)){  

    
    $user_id     = $data->user_id;

    // $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    // $result1 = mysqli_query($con,$sql1); 
    // $count1= mysqli_num_rows($result1);
    // if($count1 > 0){ 
    
    $sqq="SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, x.`orgn_id`, o.`organisation`,
    f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, 
    `prj_subproject` z, `prj_vendor` e, `prj_inventory` f , `prj_organisation` o
    WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`orgn_id` = o.id
    AND x.`resp_prsn_id`='$user_id'  ORDER BY x.`created_on` DESC";

    $sql_fetchs = mysqli_query($con,$sqq);
    
    $i = 0;
    
    $resultset = array();
    
    $fetchs = mysqli_fetch_all($sql_fetchs,MYSQLI_ASSOC);


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $fetchs;
        //$result['query'] = $sql;

    // }else{
    //     http_response_code(401);
    //     $result['status'] = "401";
    //     $result['message'] = "Credential mis Matched.";    
    // }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>