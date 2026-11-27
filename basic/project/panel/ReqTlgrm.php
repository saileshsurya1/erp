<?php require_once('../../config.php'); ?>
<?php

	$qry = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id = $sp_id ");
	$ftch = mysqli_fetch_object($qry);

	$qry1 = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = $sub_work ");
	$ftch1 = mysqli_fetch_object($qry1);

	$msg = "Procurement no. <b>".$reqno."</b> raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msg .= "Sub project: <b>".$ftch->spname."</b> \r\n";
	$msg .= "<b>".$ftch1->sub_bms."</b> Materials \r\n";
	$msg .= "<i>[Kindly Login to Task Portal For More Details.]</i>";

	sendTelegram($msg);	

	function sendTelegram($msg) {
		$token = "1282732691:AAH4BPwelRwOztDzq-vQ0_K3CxXm_shVMUc";
	    $chatID = "-465269752"; // For Group like this

		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

		$url = $url . "&text=" . urlencode($msg)."&parse_mode=html";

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



 