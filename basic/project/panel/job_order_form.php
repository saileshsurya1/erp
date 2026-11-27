<?php
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
include_once("mpdf/mpdf.php");

$jondt = date('Y-m-d');
$empid = $_SESSION['ERP_SESS_ID'];
$jid = $_GET['jid'];


$last_id_qry = mysqli_query($con,"SELECT `jon` FROM `prj_joborder_req` WHERE first_stage_approve = '1' AND second_stage_approve = '1' order by `jon` DESC limit 1;");

$get_last_id = mysqli_fetch_object($last_id_qry);
//echo $get_last_id;
$req_auto_id = $get_last_id->jon+1;

$jon = $req_auto_id;
//echo $jon;

mysqli_query($con,"update prj_joborder_req set jon='$jon', jondt='$jondt' where id='$jid'") or die(mysqli_error($con));
include_once('Telegram/server/JobOrderTlgrm.php'); // Telegram Notification

?>
<script>
	document.location = "vw_job_order_rqst.php";
</script>
