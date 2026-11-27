
<?php

	$qry = mysqli_query($con,"SELECT y.reqno,z.spname,a.sub_bms FROM `prj_req_approval` x, `prj_requisition` y, `prj_subproject` z, `prj_sub_bms` a WHERE x.`unique_id` = $uid AND x.`unique_id` = y.`unique_id` AND y.sp_id = z.id AND y.sub_work = a.id");
	$ftch = mysqli_fetch_object($qry);

	$msgapv = "Procurement no. <b>".$ftch->reqno."</b> Approved by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msgapv .= "Sub project: <b>".$ftch->spname."</b> \r\n";
	$msgapv .= "<b>".$ftch->sub_bms."</b> Materials \r\n";
	$msgapv .= "<i>[Kindly Login to Task Portal For More Details.]</i>";

	sendTelegram($msgapv);	

	function sendTelegram($msgapv) {
		$token = "1282732691:AAH4BPwelRwOztDzq-vQ0_K3CxXm_shVMUc";
	    $chatID = "-465269752"; // For Group like this

		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

		$url = $url . "&text=" . urlencode($msgapv)."&parse_mode=html";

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



 