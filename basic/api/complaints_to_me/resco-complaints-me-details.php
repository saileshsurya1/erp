<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->comp_id)){    
    
    $comp_id = $data->comp_id;

    $resultset = array();

        $sql =  mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,i.unit ,a.created_on as created_dt,k.complain_name FROM `main_complaints` a,  
        `prj_project` b,`prj_subproject` c, `mstr_status` d ,`resco_prjdetails` i,`mstr_resco_complain_type` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` 
        AND a.`hid`=i.`unit` AND a.`complaint_status`=d.`id` AND a.`status`='2' AND a.`cid`=k.`id` AND a.`id`=".$comp_id);
        
       $resultset = mysqli_fetch_all($sql,MYSQLI_ASSOC);
        
   


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $resultset;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>