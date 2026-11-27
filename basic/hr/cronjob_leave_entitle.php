<?php
	// File Set For `cron job` : Changing The `entitle leave` fixed to 1.5 days on each month start. 
    // Running Monthly
	require_once('../config.php');

	
	$qry = mysqli_query($con,"SELECT * from `hr_leave_entitled`");
	
	while($ftch = mysqli_fetch_object($qry))
	{
	$id	= $ftch->id;
	$days = $ftch->paid_lv_balnc+(1.5);
		
	$t = mysqli_query($con,"UPDATE `hr_leave_entitled` SET `paid_lv_balnc` = '$days' where `id`='$id' AND `status`='1'");
	
	//echo "UPDATE `hr_leave_entitled` SET `paid_lv_balnc` = '$days' where `id`='$id' AND `status`=1";
	}
?>