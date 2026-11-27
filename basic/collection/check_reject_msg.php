<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['message']) || isset($_POST['reject_id'])){
	$reject_id = $_POST['reject_id'];
	//echo $reject_id;
	$message  = $_POST['message'];

	if($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '13') {

    $sql_update = mysqli_query($con,"UPDATE prj_billprint SET first_approve_status ='4',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
}elseif ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '18') {
	 $sql_update = mysqli_query($con,"UPDATE prj_billprint SET second_approve_status ='4',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
}
}
?>
