<?php include("../../../config.php"); ?>

<?php
	if(isset($_POST['sup_id'])) { 

		$suplier_id = $_POST['sup_id'];

		// Getting Credit Limit
		$crlimqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_suplr` WHERE `suplr_id`='$suplier_id'");
		if (mysqli_num_rows($crlimqr) > 0) {
			$fthcrlim = mysqli_fetch_object($crlimqr);
			$crlim = $fthcrlim->suplr_amount;
		}
		else {
			$crlim = 'NA';
		}

		// Getting Project Details
		//$sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplier_id' GROUP BY y.`pname`");//old code commented as per requirement
		$sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplier_id' GROUP BY y.`id`");
		if (mysqli_num_rows($sql_fetchs) > 0) {
			$prjlist = "<option value=''>--- Pick A Project ---</option>";
			while ($row = mysqli_fetch_object($sql_fetchs)) { 
				$prjlist .= "<option value='" .$row->prj_id."'>" .$row->pname."</option>";
			}
		}
		else {
			$prjlist = "<option value=''> NO Project Found</option>";
		}

		// Final Results Passing through JSON Encode
		$final_data = ['crdtlmt' => $crlim, 'prjnames' => $prjlist];
		echo json_encode($final_data);
	}
?>