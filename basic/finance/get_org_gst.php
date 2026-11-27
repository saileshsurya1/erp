<?php include("../config.php"); ?>
<?php
	if(isset($_POST['orgid']) && isset($_POST['state_id'])) {

		$orgid = mysqli_real_escape_string($con, $_POST['orgid']);
		$stateid = mysqli_real_escape_string($con, $_POST['state_id']);

	  $sql = mysqli_query($con,"SELECT * FROM `prj_gst` WHERE `status`='1' AND `org_id`='$orgid' AND `state_id`='$stateid'");

	  if (mysqli_num_rows($sql) > 0) {
	  	$fthgst = mysqli_fetch_object($sql);
	  	echo $fthgst->gst_no;
	  }
	  else {
	  	echo "NA";
	  }
	}
?>