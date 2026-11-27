<?php 
    include("../../../../config.php"); 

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

		// Final Results Passing through JSON Encode
		$final_data = ['suplr_ovralid' => $suplr_ovralid,  'suplramntcrltm' => $suplramntcrltm];
		echo json_encode($final_data);
	}
?>