<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)){    
    
    $id = $data->id;
    $subid = $data->sub_proj;

    $resultset = array();

        $sql =  mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,a.created_on as created_dt,l.inventory_name FROM `main_sitereports` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d,`prj_inventory` l WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`complaint_status`=d.`id` AND a.`dmgmatloc`=l.`id` AND a.`status`='1'  AND  a.`id`=".$id);
        $rowss = mysqli_fetch_all($sql,MYSQLI_ASSOC);
        
        $que = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='".$rowss[0]['unique_id']."'");
        $rowss2 = mysqli_fetch_all($que,MYSQLI_ASSOC);
        
        $que2 = mysqli_query($con, "SELECT a.*,b.organisation,c.inventory_name,d.material_name FROM `main_materials_replaced` a,  `prj_organisation` b,`prj_inventory` c, `prj_material` d WHERE a.`organisation`=b.`id` AND a.`godown`=c.`id` AND a.`materials`=d.`id`  AND a.`status`='1' AND a.`unique_id`='".$rowss[0]['unique_id']."'");
        $rowss3 = mysqli_fetch_all($que2,MYSQLI_ASSOC);
      


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $rowss[0];
    $result['problems'] = $rowss2;
    $result['matDtls'] = $rowss3;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>