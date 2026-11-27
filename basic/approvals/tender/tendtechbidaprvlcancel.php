<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php

    $tbdid = $_POST['tbdid'];

    $cancelreason =  $_POST['cancelreason'];

	$stg_id =  $_POST['stg_id'];
  
	$cancel_on = date('Y-m-d H:i:s');

	$updrcancel = mysqli_query($con, "UPDATE `tend_final_approval` SET `cancelrea`='$cancelreason',`cancel_on`='$cancel_on' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid' AND `aprvlstg`='$stg_id'");

	if ($updrcancel) {
		$upd = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='0' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid'");

		$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='5', `final_approval`='0' WHERE `id`='$tbdid'");

		echo "Tech Bidding Has Been Canceled";
		
		}
		else {
			echo "Tech Bidding Can not Be Canceled";
		}

 ?>