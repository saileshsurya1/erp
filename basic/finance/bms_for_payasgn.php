<?php include("../config.php"); ?>
<?php
	if(isset($_POST['subprjct_nm']) && isset($_POST['joucd'])) {

		$spid = mysqli_real_escape_string($con, $_POST['subprjct_nm']);
		$joucd = mysqli_real_escape_string($con, $_POST['joucd']);

		$bmsqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$spid' AND `uniqcode`='$joucd'");
		// echo "SELECT * FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$spid' AND `uniqcode`='$joucd'";
		if (mysqli_num_rows($bmsqr) > 0) {
			echo "<option value=''>--- Pick A BMS ---</option>";
			while ($fthbms = mysqli_fetch_object($bmsqr)) {
				$bmsid = $fthbms->bm;
				$bmsnmqr = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bmsid'");
				$bmsnm = mysqli_fetch_object($bmsnmqr);
				echo "<option value='$bmsid'>".$bmsnm->sub_bms."</option>";
			}
		}
		else {
			echo "<option value=''>No BMS Found</option>";
		}
	}
?>