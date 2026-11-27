<?php

	$qry = mysqli_query($con,"SELECT x.`id`,y.`pname` FROM prj_rate_rqst_prjct x, prj_project y WHERE x.`id` = $last_id AND x.`prj_id` = y.`id` ");
	$ftch = mysqli_fetch_object($qry);


	$msgrate = "Rate Request no. <b>".$ftch->id."</b> raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> for \r\n";
	$msgrate .= "Project: <b>".$ftch->pname."</b> \r\n";
	//$msg .= "<b>".$ftch1->sub_bms."</b> Materials \r\n";
	$msgrate .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";

	sendTelegram($msgrate);	

	function sendTelegram($msgrate) {
		$token = "1184533072:AAGDmVxKiNQ6rOMOliv81gLRKYd9P_iyv-4";
	    $chatID = "-1001334259310"; // For Group like this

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



 