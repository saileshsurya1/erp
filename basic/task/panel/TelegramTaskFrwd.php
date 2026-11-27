<?php

	$msg = "The <b>Task ID ".$task_id."</b> Assigned \r\n";
	
	$qry_taskby = mysqli_query($con, "SELECT fullname FROM `mstr_emp` where id =".$taskby_id);
	$fch_taskby = mysqli_fetch_object($qry_taskby);
	
	$msg .= "By <b>".$fch_taskby->fullname."</b> \r\n";
	$msg .= "is <b>Forwarded To</b> \r\n";
		
	$qry_taskto = mysqli_query($con, "SELECT x.*,y.fullname FROM `task_task_to` x, `mstr_emp` y where x.taskto_id = y.id AND
		x.taskto_id != ".$taskby_id." AND x.taskto_match_id = '$matchid'");
	
	
		$j = 1; 
			while($fch_taskto = mysqli_fetch_object($qry_taskto))
				{
					$msg .= "<b>".$j.") ".$fch_taskto->fullname. "</b> \r\n";	
					$j++;
				}
	
	
	$msg .= "By <i>".$_SESSION['ERP_SESS_FULLNAME']."</i>. \r\n"; 
	$msg .= "<i>[Kindly Login to Task Portal For More Details.]</i>";

	sendTelegram($msg);

	function sendTelegram($msg) {
		$token = "645671483:AAGfY7QRKvu_LXmcotrZ3V9oiNmf5yhTVyo";
	    $chatID = "@suryamtask"; // For Channel like this
		
		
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

 