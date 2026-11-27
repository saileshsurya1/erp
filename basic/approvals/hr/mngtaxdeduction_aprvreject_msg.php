<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['message']) || isset($_POST['reject_id'])){
	$reject_id = $_POST['reject_id'];
	$message  = $_POST['message'];
	$date = date('Y-m-d');
	
    $sql_update = mysqli_query($con,"UPDATE hr_tax_deduction_master_basic_info SET approve_status ='2', aprv_reject_msg='$message', approve_date='$date' WHERE id='$reject_id'");
}
if(isset($_POST['aprv_msg']) || isset($_POST['aprv_id'])){
	$aprv_id = $_POST['aprv_id'];
	$aprv_msg  = $_POST['aprv_msg'];
	$date = date('Y-m-d');
	$approvedby = $_SESSION['ERP_SESS_ID'];
	
   $sql_update21 = mysqli_query($con,"UPDATE hr_tax_deduction_master_basic_info SET approve_date = '$date', approve_by='$approvedby', approve_status='1', aprv_reject_msg='$aprv_msg' WHERE id='$aprv_id'");
}

?>