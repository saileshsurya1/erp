<?php
require_once('../../auth.php');
require_once('../../config.php');

$id = $_POST['reqid'];
$stsval = $_POST['stsval'];
$apprvmesg = $_POST['apprvmesg'];
$apprvr = $_POST['apprvr'];
$bankid = $_POST['bankid'];
$rnt_id = $_POST['rent_id'];
if($bankid == ""){
   $bank = "0"; 
}else{
   $bank = $_POST['bankid']; 
}
$apprvstg = $_POST['apprvstg'];
$req_type = $_POST['req_type'];

$created_by = $_SESSION['ERP_SESS_ID'];
$created_at = date("Y-m-d H:i:s");

$requestfor = mysqli_query($con, "SELECT payreqfor FROM `fin_payment_request` WHERE `id` = $id");
$fetch_rqfr = mysqli_fetch_object($requestfor);
$reqst_for = $fetch_rqfr->payreqfor;
$validation = mysqli_query($con, "SELECT id FROM fin_all_payment_finapprv WHERE apprv_by = '$created_by' AND stg_no = '$apprvstg' AND payreq_id = '$id' AND req_type = '$req_type' AND created_on >= DATE_SUB('$created_at', INTERVAL 3 MINUTE)");
// prevent duplicate entry
if (mysqli_num_rows($validation)>0){
	echo 'duplicate';
	echo '0';
	exit;
}
	
if(!empty($rnt_id)){
	$sql = mysqli_query($con,"INSERT INTO `fin_all_payment_finapprv`(`req_type`, `payreq_id`, `rent_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `created_on`, `reqstfor`) VALUES ('$req_type', '$id', '$rnt_id', '$apprvstg', '$bank', '$apprvr', '$apprvmesg', '$created_at', 'Rent')");
}else{
    $sql = mysqli_query($con,"INSERT INTO `fin_all_payment_finapprv`(`req_type`, `payreq_id`, `stg_no`, `bank_id`, `apprv_by`, `apprv_msg`, `created_on`,`reqstfor`) VALUES ('$req_type', '$id', '$apprvstg', '$bank', '$apprvr', '$apprvmesg', '$created_at','$reqst_for')");
}
if($sql) {
	if ($stsval == "1") {
		if ($req_type = "1") {
			if(!empty($rnt_id)){
				$datamove=mysqli_query($con,"UPDATE `fin_payment_request_rent_details` SET `rnt_bank_payment_sts`='$apprvstg' WHERE `id`='$rnt_id'");
			}else{
			   $datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg' WHERE `pay_request_id`='$id'");
			}
		}
		if ($req_type = "2") {
			$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		}
	}
	if ($stsval == "2") {
		if ($req_type = "1") {
                  if($apprvstg == '4'){
					if(!empty($rnt_id)){
						$datamove=mysqli_query($con,"UPDATE `fin_payment_request_rent_details` SET `rnt_bank_payment_sts`='$apprvstg' WHERE `id`='$rnt_id'");
						$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET payreq_status` = '6'  WHERE `pay_request_id`='$id'");
					}else{
                        $datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg',`payreq_status` = '6'  WHERE `pay_request_id`='$id'");
					}
                  }else{
                        //$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg' WHERE `pay_request_id`='$id'");
						if(!empty($rnt_id)){
							$datamove=mysqli_query($con,"UPDATE `fin_payment_request_rent_details` SET `rnt_bank_payment_sts`='0' WHERE `id`='$rnt_id'");
							$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `payreq_status` = '1' WHERE `pay_request_id`='$id'");
						}else{
                           $datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='0',`payreq_status` = '1' WHERE `pay_request_id`='$id'");
						}
                  }
		      
		}
		if ($req_type = "2") {
		    //$datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='$apprvstg' WHERE `id`='$id'");
		    if($apprvstg == '4'){
                $datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='$apprvstg',`is_approve_show` = '6'  WHERE `id`='$id'");
            }else{
                //$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='$apprvstg' WHERE `pay_request_id`='$id'");
				if(!empty($rnt_id)){
					$datamove=mysqli_query($con,"UPDATE `fin_payment_request_rent_details` SET `rnt_bank_payment_sts`='0' WHERE `id`='$rnt_id'");
					$datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `is_approve_show` = '1' WHERE `id`='$id'");
				}else{
                    $datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='0',`is_approve_show` = '1' WHERE `id`='$id'");
				}
            }
		}
	}
	if ($stsval == "3") {
		if ($req_type = "1") {
			if(!empty($rnt_id)){
				$datamove=mysqli_query($con,"UPDATE `fin_payment_request_rent_details` SET `rnt_bank_payment_sts`='0' WHERE `id`='$rnt_id'");
			}else{
		        $datamove=mysqli_query($con,"UPDATE `fin_all_pay_request` SET `bank_payment_sts`='0' WHERE `pay_request_id`='$id'");
			}
		}
		if ($req_type = "3") {
		  $datamove=mysqli_query($con,"UPDATE `exp_payment_request` SET `bank_payment_sts`='0' WHERE `id`='$id'");
		}
	}
}
if ($sql) {
	echo "1"; 
}else{// Success 
	echo "0";
}
?>
