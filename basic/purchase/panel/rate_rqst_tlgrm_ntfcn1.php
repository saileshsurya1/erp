<?php
$qry = mysqli_query($con, "SELECT x.*,y.`fullname`,z.`pname` FROM `pur_rate_request`x,`mstr_emp` y,`prj_project` z WHERE x.`prj_id`=z.`id` AND x.`req_rr_by_id`=y.`id` AND x.`unique_id`=".$unique_id);
$ftch = mysqli_fetch_object($qry);

$msg_rr  = "Rate Req No. <b> ".$ftch->req_no_rr."</b>\r\n";
$msg_rr .= "Raised by : <b> ".$ftch->fullname."</b>\r\n";
$msg_rr .= "Materials : <b> ".$ftch->mtrls."</b>\r\n";
$msg_rr .= "Project : <b> ".$ftch->pname."</b>\r\n";
$msg_rr .= "Supplier : <b> ".$ftch->supplier."</b>\r\n";
$msg_rr .= "Location : <b> ".$ftch->location."</b>\r\n";
$msg_rr .= "<b>Please Confirm</b>\r\n";

	
	$msg_rr .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($msg_rr);	

	function sendTelegram($msg_rr) {
		$token = "1649355558:AAFln8XwlC10D25b62AEWaUfNDK9PDZDhZs";
	    $chatID = "-1001202070812"; 
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($msg_rr)."&parse_mode=html";
		$curl = curl_init(); 
		$optArray = array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true
		);
		curl_setopt_array($curl, $optArray);
		$resp = curl_exec($curl); 
		curl_close($curl); 
	}

?>