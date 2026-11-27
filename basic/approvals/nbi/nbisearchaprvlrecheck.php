<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php
    $srchid = $_POST['srchid'];
    $rjctn =  $_POST['rjctn'];
	$stg_id = $_POST['stg_id'];  
	$rjct_on = date('Y-m-d H:i:s');

	$updrjct = mysqli_query($con, "UPDATE `nbi_final_approval` SET `rjct_rsn`='$rjctn',`rjct_on`='$rjct_on' WHERE `fmtype`='Searching' AND `fmid`='$srchid' AND `aprvlstg`='$stg_id'");

		if ($updrjct) {

			$upd = mysqli_query($con, "UPDATE `nbi_final_approval` SET `status`='0' WHERE `fmtype`='Searching' AND `fmid`='$srchid'");

			$updsrch = mysqli_query($con, "UPDATE `nbi_searching` SET `approval_stage`='0', `final_approval`='0' WHERE `id`='$srchid'");

			echo "Searching Has Been Rejected";
		}
		else {
			echo "Searching Can not Be Rejected";
		}

 ?>