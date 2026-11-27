<?php 
    include("../../../config.php"); 

	if(isset($_POST['sup_id'])) { 

		$suplier_id = $_POST['sup_id'];

		// Getting Supplier Overall Credit Limit
		$amount = 0;
		$curnt_date = date('Y-m-d');
		$crlimqr = mysqli_query($con, "SELECT id,fromdt,todt_Expdt,suplr_amount FROM `prj_credit_lmt_suplr` WHERE `suplr_id`='$suplier_id' AND `credit_type`='Overalllimt' AND `approve_status`='1' ORDER BY `prj_credit_lmt_suplr`.`id` DESC");
	
		if (mysqli_num_rows($crlimqr) > 0) {
			$selectedRecord = null;
			while ($fthcrlim = mysqli_fetch_object($crlimqr)) {
				$fromDate = $fthcrlim->fromdt;
				$expiryDate = $fthcrlim->todt_Expdt;
				if ($curnt_date < $fromDate) {
					$selectedRecord = $fthcrlim;
					break;
				} elseif ($curnt_date >= $fromDate && $curnt_date <= $expiryDate) {
					if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
						$selectedRecord = $fthcrlim;
					}
				}
			}
			if ($selectedRecord !== null) {
				$suplramntcrltm = $selectedRecord->suplr_amount;
				$suplr_ovralid = $selectedRecord->id;
				$suplramntcrltm = number_format($suplramntcrltm, 2, ".", "");
			} else {
				$suplramntcrltm ='NA';
				$suplr_ovralid=0;
			}
		} else {
			$suplramntcrltm= "0.00";
			$suplr_ovralid = 0;
		}

		// Getting Project Details
		$sql_fetchs = mysqli_query($con,"SELECT x.prj_id,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplier_id' GROUP BY y.`id` ORDER BY y.pname ASC");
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
		$final_data = ['suplr_ovralid' => $suplr_ovralid,  'suplramntcrltm' => $suplramntcrltm, 'prjnames' => $prjlist];
		echo json_encode($final_data);
	}
?>