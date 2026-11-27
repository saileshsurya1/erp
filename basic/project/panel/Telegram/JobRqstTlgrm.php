<?php

	$qry = mysqli_query($con,"SELECT x.*,SUM(y.`total`) as smttl ,z.`vendor_name`,a.`pname` FROM prj_joborder_req x, prj_joborder_req_dtls y, prj_vendor z, `prj_project` a WHERE x.`id` = $lstid AND x.`uniqval` = y.`uniqcode` AND x.`vendor` = z.`id` AND x.`proj_id` = a.`id` ");

	$ftch = mysqli_fetch_object($qry);


	$msgrate = "Job Order Request no. <b>".$ftch->job_req_no."</b> raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> for \r\n";
	$msgrate .= "Vendor: <b>".$ftch->vendor_name."</b> \r\n";
	$msgrate .= "Amount: <b>Rs. ".$ftch->smttl."</b> \r\n";
	$msgrate .= "Project: <b>".$ftch->pname."</b> \r\n";
	//$msg .= "<b>".$ftch1->sub_bms."</b> Materials \r\n";
	$msgrate .= "<i>[Kindly Login to Task Portal For More Details.]</i>";

	sendTelegram($msgrate);	

	function sendTelegram($msgrate) {
		$token = "1282732691:AAH4BPwelRwOztDzq-vQ0_K3CxXm_shVMUc";
	    $chatID = "-465269752"; // For Group like this

		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

		$url = $url . "&text=" . urlencode($msgrate)."&parse_mode=html";

		$curl = curl_init(); // Get cURL resource

		$optArray = array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true
		);

		curl_setopt_array($curl, $optArray);

		$resp = curl_exec($curl); // Send the request & save response to $resp

		curl_close($curl); // Close request to clear up some resources
	}
?>



 