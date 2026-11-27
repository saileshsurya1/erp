<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
//include_once '../config.php';
include_once('../../config.php');
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->prj_id) && !empty($data->subprj_id)){  

    
    $id         = $data->prj_id;
    $spid       = $data->subprj_id; 
    $bms_id     = $data->bms_id;
    $vndr_id    = $data->vndr_id;
    $orgn_id    = $data->orgn_id;
    $godown     = $data->godown;

    // $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    // $result1 = mysqli_query($con,$sql1); 
    // $count1= mysqli_num_rows($result1);
    // if($count1 > 0){ 

    $sql_fetchs = mysqli_query($con,"SELECT x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_material_info` y, `prj_order` z WHERE y.`project_id` = z.`id` AND z.`project_name` = $id AND y.`sub_id` = $spid AND y.`sub_work_new` = '$bms_id' AND y.`material_name` = x.`id` ");
    
    $i = 0;
    
    $resultset = array();
    
    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
        
        $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_vendor_material_transaction_svp WHERE 
        transac_material = '".$fetchs->id."' AND transac_organisation='$orgn_id' AND transac_store='$vndr_id' AND transac_BMS='$bms_id' AND transac_stat = 1";
        $childFetchQuery1 = mysqli_query($con,$childSql1);
        $childFetch1 = mysqli_fetch_object($childFetchQuery1);
        if($childFetch1->openingBalance != ''){
          $openningBalance = $childFetch1->openingBalance;
        }
        else{
          $openningBalance = 0;
        }   
        
        
      $resultset[$i]['mat_id']      = $fetchs->id;   
      $resultset[$i]['mat_name']    = $fetchs->material_name;;   
      $resultset[$i]['uom']         = $fetchs->uom;   
      $resultset[$i]['stock']       = $openningBalance;   
      $i++;
    }


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;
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