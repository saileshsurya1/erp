<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php

    $tbdid = $_POST['tbdid'];
    $rjctn =  $_POST['rjctn'];
	$stg_id = $_POST['stg_id'];  
	$rjct_on = date('Y-m-d H:i:s');

	$updrjct = mysqli_query($con, "UPDATE `tend_final_approval` SET `rjct_rsn`='$rjctn',`rjct_on`='$rjct_on' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid' AND `aprvlstg`='$stg_id'");
		

		if ($updrjct) {
			$upd = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='0' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdid'");
			
			$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='0', `final_approval`='0' WHERE `id`='$tbdid'");

			echo "Tech Bidding Has Been Rejected";
		}
		else {
			echo "Tech Bidding Can not Be Rejected";
		}	

 ?>