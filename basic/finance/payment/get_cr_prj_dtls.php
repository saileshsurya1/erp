<?php include("../../config.php");
// include("payfunction.php") ?>

<?php
if (isset($_POST['vendornm'])) {  // Sreedhar modified below New code as per the new requirements  start hear  
	$vndrid = mysqli_real_escape_string($con, $_POST['vendornm']);
	$vndrqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `vndr_id`='$vndrid' AND status ='1' AND `credit_type`= 'Overalllimt' ");
	if (mysqli_num_rows($vndrqr) > 0) {
		$currentDate = date('Y-m-d');
		$selectedRecord = null;
		while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
			$fromDate = $fthcrlim->fromdt;
			$expiryDate = $fthcrlim->todt_Expdt;
			if ($currentDate < $fromDate) {
				$selectedRecord = $fthcrlim;
				break;
			} elseif ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
				if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
					$selectedRecord = $fthcrlim;
				}
			}
		}
		if ($selectedRecord !== null) {
			$crlim = $selectedRecord->vendor_amount;
			$crlimid = $selectedRecord->id;
			// $crlim = formatIndianCurrency($crlim);
			$crlim = number_format($crlim, 2, ".", "");
		} else {
			$crlim ='NA';
			$crlimid=0;
		}
	} else {
		$crlim= "0.00";
		$crlimid = 0;
	}// Sreedhar modified above new code as per the new requirements for work update ends hear 

	$prjqr = mysqli_query($con, "SELECT x.*,y.pname,y.id as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`vendor`='$vndrid' GROUP BY y.id");
	if (mysqli_num_rows($prjqr) > 0) {
		$prjlist = "<option value=''>--- Pick A Project ---</option>";
		while ($fthprj = mysqli_fetch_object($prjqr)) {
			$prjlist .= "<option value='" . $fthprj->pid . "'>" . $fthprj->pname . "</option>";
		}
	} else {
		$prjlist = "<option value=''>No Project Found</option>";
	}
	$final_data = ['crdtlmt' => $crlim, 'crdtlmtid' => $crlimid, 'prjnames' => $prjlist];
	echo json_encode($final_data);
}
?>