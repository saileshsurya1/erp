<?php include("../config.php"); ?>
<?php
	if(isset($_POST['subprj']) && isset($_POST['bmsid'])) {
		$subproj = mysqli_real_escape_string($con, $_POST['subprj']);
		$bmsid = mysqli_real_escape_string($con, $_POST['bmsid']);
		$joborder = mysqli_real_escape_string($con, $_POST['joborder']);
		//Check previous request
		$jovrate = mysqli_query($con, "SELECT * FROM fin_payment_request_vendor_subprj WHERE subprjid ='".$_POST['subprj']."' and bmsid ='".$_POST['bmsid']."'");
		if (mysqli_num_rows($jovrate) > 0) {
			$usedqty = 0;
			while ($usedqtyr = mysqli_fetch_object($jovrate)) {
				$usedqty += $usedqtyr->rate_contract_qty;
			}
			// Total Job Order Value
			$jovalqr = mysqli_query($con, "SELECT a.qty,a.subproj,a.bm,b.status,b.joborder,c.id,c.jon FROM fin_voucher_details a INNER JOIN fin_voucher b ON a.voucher_id=b.id INNER JOIN prj_joborder_req c ON b.joborder = c.id WHERE a.subproj ='".$_POST['subprj']."' and a.bm='".$_POST['bmsid']."' and b.status = '3' and c.jon = '".$joborder."'");
			if (mysqli_num_rows($jovalqr) > 0) {
				$jobqty = 0;
				while ($fthjoval = mysqli_fetch_object($jovalqr)) {
					$jobqty += $fthjoval->qty;
				}
				$jobqty = $jobqty-$usedqty;
			}
			else {
				$jobqty = '0';
			}
			//echo $jobqty;
			$availableqty = $jobqty-$usedqty;
			echo $availableqty;
		}else{
			// Total Job Order Value
			$jovalqr = mysqli_query($con, "SELECT a.qty,a.subproj,a.bm,b.status,b.joborder,c.id,c.jon FROM fin_voucher_details a INNER JOIN fin_voucher b ON a.voucher_id=b.id INNER JOIN prj_joborder_req c ON b.joborder = c.id WHERE a.subproj ='".$_POST['subprj']."' and a.bm='".$_POST['bmsid']."' and b.status = '3' and c.jon = '".$joborder."'");
			if (mysqli_num_rows($jovalqr) > 0) {
				$jobqty = 0;
				while ($fthjoval = mysqli_fetch_object($jovalqr)) {
					$jobqty += $fthjoval->qty;
				}
			}
			else {
				$jobqty = '0';
			}
			$usedqty = $jobqty;
			$availableqty = $usedqty;
			//echo $jobqty;
			echo $availableqty;
		}
	}else{
		echo "";
	}
?>