<?php include("../../../config.php");
if (isset($_POST['subprjid']) && isset($_POST['joucd'])) {



	$spid = mysqli_real_escape_string($con, $_POST['subprjid']);
	$joucd = mysqli_real_escape_string($con, $_POST['joucd']);
	$job_type = mysqli_real_escape_string($con, $_POST['jotype']);

	// Select BMS table and column based on job type
	if ($job_type == 8) {

		$tablename = 'tbl_dc_order_subbms_w';
		$namecolumn = 'sub_bmw_name';
	} elseif ($job_type == 2 || $job_type == 3 || $job_type == 6) {

		$tablename = 'prj_sub_bms_rate';
		$namecolumn = 'sub_bms';
	} else {

		$tablename = 'prj_sub_bms';
		$namecolumn = 'sub_bms';
	}

	// Fetch BMS listing
	$bmsqr = mysqli_query($con, "SELECT req.bm AS bmsid, bms.`$namecolumn` AS bmsname FROM prj_joborder_req_dtls AS req LEFT JOIN `$tablename` AS bms  ON bms.id = req.bm WHERE req.sub_proj_id = '$spid' AND req.uniqcode = '$joucd' ") or die(mysqli_error($con));

	if (mysqli_num_rows($bmsqr) > 0) {

		echo "<option value=''>--- Pick A BMS ---</option>";
		while ($row = mysqli_fetch_object($bmsqr)) {
			$bmsid = htmlspecialchars($row->bmsid, ENT_QUOTES, 'UTF-8');
			$bmsname = !empty($row->bmsname) ? htmlspecialchars($row->bmsname, ENT_QUOTES, 'UTF-8') : 'Name Not Available'; 
			echo "<option value='$bmsid'>$bmsname</option>";
		}
	} else {

		echo "<option value=''>No BMS Found</option>";
	}
}
