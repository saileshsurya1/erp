<?php include("../../config.php"); 
session_start();?>

<?php 
$id = $_POST['nww_id'];
$revise_by_id = $_SESSION['ERP_SESS_ID'];
$revise = $_POST['revise_rsn'];
$created_on = date('Y-m-d H:i:s');
$up_qry= mysqli_query($con,"INSERT INTO `pur_rate_request_revise`(`rate_req_id`, `revise_by_id`, `revise_reason`, `created_on`, `status`) VALUES ('$id', '$revise_by_id', '$revise', '$created_on', '1')" );
if($up_qry){

	$sql = mysqli_query($con,"UPDATE `pur_rate_request`  SET `current_no_of_stages`='0',`current_stage`='Revised',`next_stage`='',`apprval_flag` ='0'  WHERE `id`=".$id);

	$del_sql = mysqli_query($con,"DELETE FROM `pur_rate_request_apprvl` WHERE `rate_req_id`='$id'");
}
?>