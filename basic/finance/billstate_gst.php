<?php include("../config.php"); ?>
<?php
	if(isset($_POST['billstate'])) {

		$sttid = mysqli_real_escape_string($con, $_POST['billstate']);

		$sql = "SELECT * FROM `pur_address` WHERE `addrss_type`='Billing Address' AND `sid`='$sttid' AND `status`='1'";
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
			$row = mysqli_fetch_object($res);
			echo $row->gst_no;
  	}
  	else {
  		echo "N/A";
  	}
	}
?>