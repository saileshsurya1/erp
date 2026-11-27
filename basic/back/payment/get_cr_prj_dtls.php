<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['vendornm'])) {

		$vndrid = mysqli_real_escape_string($con, $_POST['vendornm']);

		// Getting Credit Limit
		$vndrqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `vndr_id`='$vndrid'");
		if (mysqli_num_rows($vndrqr) > 0) {
			$fthcrlim = mysqli_fetch_object($vndrqr);
			$crlim = $fthcrlim->vendor_amount;
		}
		else {
			$crlim = 'NA';
		}

		// Getting Associated Project Names
		$prjqr = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndrid' GROUP BY y.id");
		if (mysqli_num_rows($prjqr) > 0) {
			$prjlist="<option value=''>--- Pick A Project ---</option>";
			while ($fthprj = mysqli_fetch_object($prjqr)) {
				$prjlist .= "<option value='".$fthprj->pid."'>".$fthprj->pname."</option>";
			}
		}
		else {
			$prjlist = "<option value=''>No Project Found</option>";
		}

		$final_data = ['crdtlmt' => $crlim, 'prjnames' => $prjlist];

		echo json_encode($final_data);
	}
?>