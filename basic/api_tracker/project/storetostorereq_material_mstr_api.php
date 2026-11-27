<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

     if( !empty($data->user_id) ){  

    $resultarr=array();
    $user_id = $data->user_id; 

        $sql = "SELECT id,material_name from prj_material WHERE status= '1' ORDER BY id DESC";
        $sql_fetch = mysqli_query($con,$sql);
           while($row = mysqli_fetch_assoc($sql_fetch)){
           $mtid=$row['id'];
           $nw_ftch = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id`=$mtid and status ='1' ");
           $ftmt = mysqli_fetch_object($nw_ftch);
           $uom=$ftmt->uom;
            $resultarr[]=['id' => $row['id'],"name" => $row['material_name'],"name" => $row['material_name'],"uom" => $uom];
           }
           
        // $res = $con -> query($sql);
        // $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultarr;
        //$result['query'] = $sql;
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>