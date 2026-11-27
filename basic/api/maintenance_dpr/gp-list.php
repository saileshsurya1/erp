<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->s_id) && !empty($data->sub_proj)&& !empty($data->block_id)){    
    
    $id = $data->block_id;
    $s_id = $data->s_id;
    $subid = $data->sub_proj;

    $resultset = array();

    $sql =  mysqli_query($con,"SELECT DISTINCT z.*,y.gid FROM `prj_order` x, `prj_order_add` y, `prj_gpanchayat` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`bid` = '$id' AND a.`sp_name` = $subid AND y.`gid` = z.`id`");
    while($row = mysqli_fetch_object($sql))
    {
        $get_sdata[] = $row->gid;
    }
    $sql1 = mysqli_query($con,"SELECT DISTINCT x.* , z.*  FROM `main_prj_add` x , `prj_gpanchayat` z WHERE  x.project_id=$s_id AND x.subprj_id= $subid AND x.gid = z.id AND x.bid = $id AND x.status='1' GROUP BY x.gid");
    
    while($rows = mysqli_fetch_object($sql1))
    {
        $get_sdata[] = $rows->gid;
    }

    foreach($get_sdata as $val)

    {
        $sql3=mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE `id` ='$val' "); 
        $rowss = mysqli_fetch_assoc($sql3);

        $resultset[] = $rowss;
    }


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['resultset'] = $resultset;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>