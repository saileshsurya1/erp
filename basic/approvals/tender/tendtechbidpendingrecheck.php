<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php

    $tbdida = $_POST['tbdida'];
    $rjctna =  $_POST['rjctna'];
	$stg_id = $_POST['stg_ida'];  
	$rjct_on = date('Y-m-d H:i:s');

	$updrjct = mysqli_query($con, "UPDATE `tend_final_approval` SET `rjct_rsn`='$rjctna',`rjct_on`='$rjct_on' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdida' AND `aprvlstg`='$stg_id'");
		

		if ($updrjct) {
			$upd = mysqli_query($con, "UPDATE `tend_final_approval` SET `status`='0' WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbdida'");
			
			$updtbdistg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='0', `final_approval`='0' WHERE `id`='$tbdida'");

			echo "Tech Bidding Has Been Rejected";
		}
		else {
			echo "Tech Bidding Can not Be Rejected";
		}	

 ?>