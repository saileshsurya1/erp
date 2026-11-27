<?php require_once('../../config.php'); ?>
<?php session_start(); ?>
<?php
    $csrchid = $_POST['csrchid'];

    $canlrsn =  $_POST['canlrsn'];
  
	$canl_on = date('Y-m-d H:i:s');

	$updsrch = mysqli_query($con, "UPDATE `nbi_searching` SET `approval_stage`='7', `final_approval`='2',`cancel_rsn`='$canlrsn', `cancel_on`='$canl_on'  WHERE `id`='$csrchid'");


	if ($updsrch) {
	
				echo "Searching Has Been Cancel";
			}
			else {
				echo "Searching Can not Be Cancel";
			}

 ?>