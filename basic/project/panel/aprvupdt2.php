<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];
$apv_dt = date('Y-m-d');
$id = $_GET['id'];
$aprv = $_GET['aprvs'];

if($aprv == 2){
	$stap = 0;
}else{
	$stap = 1;
}

mysqli_query($con,"update prj_joborder_req set second_stage_approve='$aprv', apv_dt='$apv_dt', first_stage_approve = '$stap', second_stage_approve_by='$empid' where id='$id'") or die(mysqli_error($con));
include_once('Telegram/server/JobRqstApv1Tlgrm.php'); // Telegram Notification

?>
<script>
showTable();
</script>