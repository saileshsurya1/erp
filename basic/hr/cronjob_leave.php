<?php
	// File Set For `cron job` : Changing The `status` as 0 (Zero).
    // Running Annually
	require_once('../config.php');

	$qry = mysqli_query($con,"UPDATE `hr_leave_entitled` SET `status`='0'");
	
	//echo "UPDATE `hr_leave_entitled` SET `paid_lv_balnc` = '$days' where `id`='$id' AND `status`=1";
	
?>