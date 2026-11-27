<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once('../../config.php');

$data = json_decode(file_get_contents("php://input"));
$response=array();
$response1=array();
$result   =array();
?>
<?php
if(!empty($data->user_id) && !empty($data->issue_id) && !empty($data->msg) && !empty($data->action)){  

     $user_id = $data->user_id;
     $issue_id = $data->issue_id;
     $msg = $data->msg;;
     $action = $data->action;
     $approve_date = date('Y-m-d H:i:s');
      
      if($action == 'Approve'){
   
       mysqli_query($con,"UPDATE prj_mtrl_issue SET first_stage_aprrove='1' WHERE id='$issue_id'");
   
       $squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_issue_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$issue_id','$msg','$user_id','$approve_date','1')");
   
      }
      else{
           $sql_svp = mysqli_query($con,"SELECT unique_id FROM prj_mtrl_issue WHERE id='$issue_id'"); 
             $row_svp = mysqli_fetch_object($sql_svp);
             
             
             $updSql_SVP ="UPDATE `prj_store_material_transaction_svp` SET `transac_stat`='0' WHERE `transac_refNo`='".$row_svp->unique_id."'";
             mysqli_query($con,$updSql_SVP);
             
             $updSql_SVP ="UPDATE `prj_vendor_material_transaction_svp` SET `transac_stat`='0' WHERE `transac_refNo`='".$row_svp->unique_id."'";
             mysqli_query($con,$updSql_SVP);
             
             
           
            mysqli_query($con,"UPDATE prj_mtrl_issue SET first_stage_aprrove='3' WHERE id='$issue_id'");
        
             $squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_issue_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$issue_id','$msg','$user_id','$approve_date','4')");
           
      }
      
      $response1['status'] = "200";
    $response1['message'] = "Action Successfully Done.";
}else{
    $response1['status'] = "400";
    $response1['message'] = "Data is incomplete.";
}
echo json_encode($response1);
?>


