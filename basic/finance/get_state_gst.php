<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

	if(isset($_REQUEST['state']))
	{
		$state = $_REQUEST['state'];
	}

	$stgst = "SELECT * FROM `pur_address` WHERE `addrss_type`='Billing Address' AND `sid`='$state' AND `status`='1'";

	$fthgst = mysqli_query($con,$stgst); 
	$getgst = mysqli_fetch_object($fthgst);
?>

<input type="text" class="form-control" name="orggst" id="orggst" value="<?php echo $getgst->gst_no; ?>" readonly>