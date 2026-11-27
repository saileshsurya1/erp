<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->s_id) && !empty($data->sub_proj)&& !empty($data->dist_id)){    
    
    $id = $data->dist_id;
    $s_id = $data->s_id;
    $subid = $data->sub_proj;

    $resultset = array();

        $sql =  mysqli_query($con,"SELECT DISTINCT z.*,y.bid FROM `prj_order` x, `prj_order_add` y, `prj_block` z, `prj_order_details` a WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`did` = '$id'  AND a.`sp_name` = $subid AND y.`bid` = z.`id` AND z.status='1'");
        while($row = mysqli_fetch_object($sql))
        {

        $get_sdata[] = $row->bid;
        }
        $sql1 = mysqli_query($con,"SELECT DISTINCT x.* , z.*  FROM `main_prj_add` x , `prj_block` z WHERE x.project_id=$s_id AND x.subprj_id= $subid AND  x.bid = z.id AND x.did = $id AND x.status='1' GROUP BY x.bid");
        
        while($rows = mysqli_fetch_object($sql1))
        {

        $get_sdata[] = $rows->bid;
        }

        foreach($get_sdata as $val)

        {
        $sql3=mysqli_query($con,"SELECT * FROM `prj_block` WHERE `id` ='$val' "); 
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