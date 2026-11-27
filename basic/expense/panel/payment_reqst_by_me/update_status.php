<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$id = $_POST['reqid'];
$stsval = $_POST['stsval'];
$apprvmesg = $_POST['apprvmesg'];
$apprvr = $_POST['apprvr'];
$bankid = $_POST['bankid'];
if($bankid == ""){
   $bank = "0"; 
}else{		
   $bank = $_POST['bankid']; 
}
$apprvstg = $_POST['apprvstg'];
$req_type = $_POST['req_type'];

$created_by = $_SESSION['ERP_SESS_ID'];
$created_at = date("Y-m-d H:i:s");
$validation = mysqli_query($con, "SELECT id FROM fin_all_payment_finapprv WHERE apprv_by = '$created_by' AND stg_no = '$apprvstg' AND payreq_id = '$id' AND req_type = '2' AND created_on >= DATE_SUB('$created_at', INTERVAL 3 MINUTE)");
// prevent duplicate entry
   if (mysqli_num_rows($validation)>0){
		echo 'duplicate';
		exit;
	}
$sql = mysqli_query($con,"INSERT INTO `fin_all_payment_finapprv`(`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `created_on`, `reqstfor`) VALUES ('$req_type', '$id', '$apprvstg', '$bank', '$apprvr', '$apprvmesg', '$created_at', 'Expense')");
if($sql) {
	if($stsval == "1") {// approve
		$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
	}
	if ($stsval == "2") { // reject
		if($apprvstg == '4'){
			$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='$apprvstg',`is_approve_show` = '6'  WHERE `id`='$id'");
		}else{
			$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='0',`is_approve_show` = '1'  WHERE `id`='$id'");
		}
	}
	if($stsval == "3") { // repayment
		$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='0' WHERE `id`='$id'");
	}
}
if ($sql) {
	echo "1"; // Success
	
}else{
	echo "0";
}
?>
