<?php
	$qry = mysqli_query($con,"SELECT `spname` FROM prj_subproject WHERE id = $sub_project ");
	$ftch = mysqli_fetch_object($qry);

	// $qry1 = mysqli_query($con,"SELECT `sub_bms` FROM prj_sub_bms WHERE id = $sub_work ");
	// $ftch1 = mysqli_fetch_object($qry1);

	$msg1 = "Procurement no. <b>".$auto_ser."</b> raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msg1 .= "Sub project: <b>".$ftch->spname."</b> \r\n";
	$msg1 .= "<b>".'BM1S1'."</b> Materials \r\n";
	$msg1 .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";

	sendTelegram($msg1);	

	function sendTelegram($msg1) {
		$token = "1329259105:AAHFNnwd1P_x9FpytDjXdD2KNDqhOfgF3vg";
	    $chatID = "-1001305566805"; // For Group like this

		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

		$url = $url . "&text=" . urlencode($msg1)."&parse_mode=html";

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


 