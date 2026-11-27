<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$id = $_POST['reqid'];
$stsval = $_POST['stsval'];
$apprvmesg = $_POST['apprvmesg'];
$apprvr = $_POST['apprvr'];
$bankid = $_POST['bankid'];
$reqstfor = $_POST['reqstfor'];
$opr_id = $_POST['opr_id'];
if($bankid == ""){
   $bank = "0"; 
}else{
   $bank = $_POST['bankid']; 
}
$apprvstg = $_POST['apprvstg'];
$req_type = $_POST['req_type'];
$created_by = $_SESSION['ERP_SESS_ID'];
$created_at = date("Y-m-d H:i:s");

$validation = mysqli_query($con, "SELECT id FROM fin_all_payment_finapprv WHERE operator_id = '$opr_id' AND apprv_by = '$created_by' AND stg_no = '$apprvstg' AND payreq_id = '$id' AND req_type = '1'");
if(mysqli_num_rows($validation) > 0){
	echo "duplicate";
	exit;
}
$sql = mysqli_query($con,"INSERT INTO `fin_all_payment_finapprv`(`req_type`, `payreq_id`, `operator_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `created_on`, `reqstfor`) VALUES ('$req_type', '$id', '$opr_id', '$apprvstg', '$bank', '$apprvr', '$apprvmesg', '$created_at', 'Operator')");
if($sql) {
	if($stsval == "1"){
		$datamove=mysqli_query($con,"UPDATE `prj_optr_payrqst` SET `opr_bank_payment_sts`='$apprvstg' WHERE `id`='$opr_id'");
	}
	if($stsval == "2"){
		$datamove=mysqli_query($con,"UPDATE `prj_optr_payrqst` SET `opr_bank_payment_sts`='$apprvstg' WHERE `id`='$opr_id'");
	}
	if ($stsval == "3") {
		$datamove=mysqli_query($con,"UPDATE `prj_optr_payrqst` SET `opr_bank_payment_sts`='0' WHERE `id`='$opr_id'");
	}
}
if ($sql) {
	echo "1"; // Success
}else{
	echo "0";
}
?>
