<?php include("../../../config.php"); ?>
<?php
	if(isset($_POST['orgid']) && isset($_POST['stateid'])) {

		$orgid = mysqli_real_escape_string($con, $_POST['orgid']);
		$stateid = mysqli_real_escape_string($con, $_POST['stateid']);

	  $sql = mysqli_query($con,"SELECT * FROM `pur_address` WHERE `status`='1' AND `org_id`='$orgid' AND `sid`='$stateid' AND `addrss_type`='Billing Address'");

	  if (mysqli_num_rows($sql) > 0) {
	  	$fthgst = mysqli_fetch_object($sql);
	  	echo $fthgst->gst_no;
	  }
	  else {
	  	echo "NA";
	  }
	}
?>