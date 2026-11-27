<?php include("../config.php"); ?>
<?php

	if(isset($_POST['gstinno'])) {

		$gst = mysqli_real_escape_string($con, $_POST['gstinno']);
		$getstqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$gst'");

		if (mysqli_num_rows($getstqr) > 0) {
			$fthstid = mysqli_fetch_object($getstqr);
			$stateid = $fthstid->sid;
			$stqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stateid'");
			$fchstate = mysqli_fetch_object($stqr);
			echo $fchstate->sname;
		}

		else {
			echo "";
		}
	}

?>