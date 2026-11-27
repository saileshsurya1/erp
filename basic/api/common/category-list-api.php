<?php

  header("Access-Control-Allow-Origin: *");
  header("Content-Type: application/json; charset=UTF-8");
  header("Access-Control-Allow-Methods: POST");
  header("Access-Control-Max-Age: 3600");
  header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
  
  $InputData = file_get_contents("php://input");
  
  include_once '../../config.php';
  
  $data = json_decode($InputData);
  $data = json_decode(file_get_contents("php://input"));

if(!empty($data->dpr_type)){   
  switch ($data->dpr_type){
      case '1':
        $pName = 'master-salesdprcategory';
        break;
      case '2':
        $pName = 'master-rescodprcategory';
        break;
      case '3':
        $pName = 'master-maintenancedprcategory';
        break;
      case '4':
        $pName = 'master-projectdprcategory';
        break;
      case '5':
        $pName = 'master-collectiondprcategory';
        break;
      default:
        $pName = '';
        break;  
  }
  
  $sql2="SELECT id,mstr_type_name FROM master_type_dtls WHERE parent_name='$pName'";
  $stmt2 = $con->query($sql2);
  $data = $stmt2 -> fetch_all(MYSQLI_ASSOC);
 

  $response1['status']='200';
  $response1['categoryList']=$data;
}else{      
    $response1['status'] = "400";
    $response1['message'] = "Data is incomplete.";
}

  $OutputData = json_encode($response1);

  echo $OutputData;
?>