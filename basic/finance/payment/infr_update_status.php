<?php
require_once('../../auth.php');
require_once('../../config.php');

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
$sql = mysqli_query($con,"INSERT INTO `infr_fin_all_payment_finapprv`(`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `created_on`) VALUES ('$req_type', '$id', '$apprvstg', '$bank', '$apprvr', '$apprvmesg', '$created_at')");
if($sql) {
	if ($stsval == "1") {
		if ($req_type = "1") {
			$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		}
		if ($req_type = "2") {
			$datamove=mysqli_query($con,"UPDATE `infra_exp_payment_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		}
	}
	if ($stsval == "2") {
		if ($req_type = "1") {
		$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		}
		if ($req_type = "2") {
		$datamove=mysqli_query($con,"UPDATE `infra_exp_payment_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		}
	}
	if ($stsval == "3") {
		if ($req_type = "1") {
		$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='0' WHERE `id`='$id'");
		}
		if ($req_type = "3") {
		$datamove=mysqli_query($con,"UPDATE `infra_exp_payment_request` SET `bank_payment_sts`='0' WHERE `id`='$id'");
		}
	}
}
if ($sql) {
	echo "1"; // Success
}else{
	echo "0";
}
?>
