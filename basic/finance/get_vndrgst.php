<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

	if(isset($_REQUEST['vid']))
	{
		$vndrid = $_REQUEST['vid'];
	}

	$vdrgst = "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid' AND `status`='1'";

	$fthgst = mysqli_query($con,$vdrgst); 
	$getgst = mysqli_fetch_object($fthgst);
?>

<input type="text" class="form-control" name="vndrgst" id="vndrgst" value="<?php echo $getgst->tin_no; ?>" readonly>