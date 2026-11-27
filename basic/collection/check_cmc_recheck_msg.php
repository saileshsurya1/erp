<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['message']) || isset($_POST['bill_rchk_id'])){
	$bill_rchk_id = $_REQUEST['bill_rchk_id'];
	//echo $reject_id;
	$message  = $_POST['message'];



	
if ($_SESSION['ERP_SESS_ID'] == '215' || $_SESSION['ERP_SESS_ID'] == '74') {

	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET first_approve_status='2',update_status='0',recheck_msg='$message',rechecked_by='$_SESSION[ERP_SESS_ID]' WHERE id='$bill_rchk_id'");
}
elseif ($_SESSION['ERP_SESS_ID'] == '216' || $_SESSION['ERP_SESS_ID'] == '74') {

	$sql_update = mysqli_query($con,"UPDATE coll_cmc_billprint SET second_approve_status='2',first_approve_status='0',update_status='0',recheck_msg='$message',rechecked_by='$_SESSION[ERP_SESS_ID]'  WHERE id='$bill_rchk_id'");
}
}
?>