<?php include("../../../config.php"); ?>
<?php
	if(isset($_POST['subprjid']) && isset($_POST['bmsid']) && isset($_POST['joucd']) && isset($_POST['jobodrnum'])) {

		$subprjid = mysqli_real_escape_string($con, $_POST['subprjid']);
		$bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
		$joucd = mysqli_real_escape_string($con, $_POST['joucd']);
		$jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);

		$wrkvalqr = mysqli_query($con, "SELECT * FROM `prj_joborder_req_dtls` WHERE `sub_proj_id`='$subprjid' AND `bm`='$bmsid' AND `uniqcode`='$joucd'");
		if (mysqli_num_rows($wrkvalqr) > 0) {
			while ($fthwrkval = mysqli_fetch_object($wrkvalqr)) {
				/*$inprocessamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."'");*/
				$inprocessamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."' AND jobodrnum = '".$jobodrnum."' AND subproject.status != '6' AND vendorrequest.status != '6'");
				$processamt = mysqli_fetch_object($inprocessamount);
				$paidamount = mysqli_query($con, "SELECT SUM(amt_paid) as amt_paid FROM fin_payment_request_vendor_subprj where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."'");
        		$paidamt = mysqli_fetch_object($paidamount);
        		//available qty in case of rate contract
        		$jobordetype = mysqli_query($con, "SELECT joborder_type FROM prj_joborder_req where uniqval = '".$joucd."' and jon = '".$jobodrnum."'");
        		$jobordetyp = mysqli_fetch_object($jobordetype);
				/* ==== commented as sushant sir*/
        		/*
        		$paidvalue = $paidamt->amt_paid;
        		$processamnt = $processamt->sum_request;
				$work = $fthwrkval->work_descp;
				$totalamt = $fthwrkval->total;
        		if($jobordetyp->joborder_type == '2'){
        			$jovrate = mysqli_query($con, "SELECT * FROM fin_payment_request_vendor_subprj WHERE subprjid ='".$subprjid."' and bmsid ='".$bmsid."'");
        			if (mysqli_num_rows($jovrate) > 0) {
						$usedqty = 0;
						while ($usedqtyr = mysqli_fetch_object($jovrate)) {
							$usedqty += $usedqtyr->rate_contract_qty;
						}
						$jovalqr = mysqli_query($con, "SELECT a.totl,a.subproj,a.bm,b.status,b.joborder,c.id,c.jon FROM fin_voucher_details a INNER JOIN fin_voucher b ON a.voucher_id=b.id INNER JOIN prj_joborder_req c ON b.joborder = c.id WHERE a.subproj ='".$subprjid."' and a.bm='".$bmsid."' and b.status = '3' and c.jon = '".$jobodrnum."'");
						$jobqty = 0;
						while ($fthjoval = mysqli_fetch_object($jovalqr)) {
							$jobqty += $fthjoval->totl;
						}
						$balance = $jobqty-$usedqty;
					}else{
						$jovalqr = mysqli_query($con, "SELECT a.totl,a.subproj,a.bm,b.status,b.joborder,c.id,c.jon FROM fin_voucher_details a INNER JOIN fin_voucher b ON a.voucher_id=b.id INNER JOIN prj_joborder_req c ON b.joborder = c.id WHERE a.subproj ='".$subprjid."' and a.bm='".$bmsid."' and b.status = '3' and c.jon = '".$jobodrnum."'");
						if (mysqli_num_rows($jovalqr) > 0) {
							$jobqty = 0;
							while ($fthjoval = mysqli_fetch_object($jovalqr)) {
								$jobqty += $fthjoval->totl;
							}
						}else {
							$jobqty = '0.00';
						}
						$usedqty = $jobqty;
						$balance = $usedqty;
					}
        		}else{
        			$balance = $totalamt - $processamnt;
        		}*/
        		// end
        		$paidvalue = $paidamt->amt_paid;
        		$processamnt = $processamt->sum_request;
				$work = $fthwrkval->work_descp;
				$totalamt = $fthwrkval->total;
				$balance = $totalamt - $processamnt;
				//echo $work."#".$totalamt."#".$processamnt."#".$paidvalue."#".$balance."#".$availableqty;

				echo $work."#".$totalamt."#".$processamnt."#".$paidvalue."#".$balance;
			}
		}
	}
?>