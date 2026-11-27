<?php
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('function.php');
include_once("mpdf/mpdf.php");
include_once("../../workflownotif.php");

$referrer=basename($_SERVER['HTTP_REFERER']);

$jondt = date('Y-m-d');
$empid = $_SESSION['ERP_SESS_ID'];
$jon = $_GET['jid'];

$approve_date = date('Y-m-d H:i:s');


mysqli_query($con,"update prj_joborder_req set raise_reqs='1',jon_cancel_first_stage='0',jon_cancel_sec_stage ='0',raise_reqsby='$empid' where jon='$jon'") or die(mysqli_error($con));

mysqli_query($con,"INSERT INTO `jon_cancel_aprrove`(`jon_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$jon','Request for cancel','$empid','$approve_date','0')");



    $status_type = "Request for cancel";
    $notmsg = "Joborder no. ". $jon. " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    
    sendWfnotification($con,$notmsg,$jon,"Joborder Cancel",$jon,"","18","approvals/pendingapprovals.php",$empid);



//include_once('Telegram/server/JobOrderTlgrm.php'); // Telegram Notification

?>
<script>
	document.location = "detail_list_of_jo.php";
</script>


