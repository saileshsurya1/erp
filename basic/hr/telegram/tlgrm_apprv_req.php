<?php
$id=$_GET['id'];
// Query to get `Department Name`.
$qry = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`  AND x.`id`='$id'");
//echo "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id`  AND x.`id`='$last_ins_id'";
$fch_data = mysqli_fetch_object($qry);

		
	$mesg .= "JR Number <b>".$fch_data->jrno."</b> Raised by <b>".$fch_data->dept_name."</b> Department is Approved\r\n";
	$mesg .= "for the Post of <b>".$fch_data->job_title."</b> \r\n";
	$mesg .= "Location <b>".$fch_data->location."</b> Office\r\n";
	$mesg .= "Hierarchy Level: <b>".$fch_data->hier_level."</b> \r\n";
	sendTelegram($mesg);
	

	function sendTelegram($mesg) {
		$token = "1382519284:AAELrNAfcd5_vozEf3RjyCzPlUr6WvK0cOM"; // local
		$chatID = "-113391064";								 // local
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($mesg)."&parse_mode=html";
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