<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->s_id) && !empty($data->sub_proj)){    
    
    $s_id = $data->s_id;
    $id = $data->sub_proj;

    $resultset = array();

    $sql =  mysqli_query($con,"SELECT x.* , y.*,  z.*  FROM `prj_order_details` x , `prj_order` y, `prj_state` z WHERE x.unique_id =y.unique_id AND  x.sid = z.id AND x.sp_name = $id AND y.`project_name` = '$s_id' AND x.status='1'");

    while($row = mysqli_fetch_object($sql))
    {
        $get_sdata[] = $row->sid;
    }
    $sql1 = mysqli_query($con,"SELECT x.* , z.*  FROM `main_prj_add` x , `prj_state` z WHERE   x.sid = z.id AND x.project_id=$s_id AND x.subprj_id = $id AND x.status='1' GROUP BY x.sid");

    while($rows = mysqli_fetch_object($sql1))
    {
        $get_sdata[] = $rows->sid;
    }

    foreach($get_sdata as $val)
    {
        $sql3=mysqli_query($con,"SELECT *   FROM prj_state  WHERE  id =  $val "); 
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