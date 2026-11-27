<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

     if( !empty($data->mat_id) && !empty($data->str_id)  && !empty($data->org_id) ){  

    $resultarr=array();
    $mat_id = $data->mat_id; 
    $str_id = $data->str_id; 
    $org_id = $data->org_id; 
$qty = 0;
        $sql = "SELECT (SUM(`transac_receivedQty`) - SUM(`transac_issuedQty`)) AS stockQty FROM `prj_store_material_transaction_svp` WHERE `transac_material` = '$mat_id' AND `transac_organisation` = '$org_id' AND `transac_store` = '$str_id' ;";
        $sql_fetch = mysqli_query($con,$sql);
           while($row = mysqli_fetch_assoc($sql_fetch)){
           
            $qty = $row['stockQty'];
           }
           
        // $res = $con -> query($sql);
        // $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $qty;
        //$result['query'] = $sql;
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>