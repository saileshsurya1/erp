<?php
// Query to get `Department Name`.
$qry = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`  AND x.`id`='$last_ins_id'");
//echo "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`  AND x.`id`='$last_ins_id'";
$fch_All = mysqli_fetch_object($qry);

		
	$msg .= "JR Number <b>".$fch_All->jrno."</b> Raised by <b>".$fch_All->dept_name."</b> Department\r\n";
	$msg .= "for the Post of <b>".$fch_All->job_title."</b> \r\n";
	$msg .= "Location <b>".$fch_All->location."</b> Office\r\n";
	$msg .= "Hierarchy Level: <b>".$fch_All->hier_level."</b> \r\n";
	sendTelegram($msg);
	

	function sendTelegram($msg) {
		$token = "1263312175:AAE1HTcfxK9Kp2mYMsIXJ9P0Gj8xyWGoVLU"; // local
		$chatID = "-126365626";								 // local
		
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