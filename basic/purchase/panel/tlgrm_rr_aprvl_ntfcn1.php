<?php

$qry = mysqli_query($con, "SELECT x.*,y.`req_no_rr`,y.`mtrls`,y.`supplier`,y.`location`,y.`current_stage`,z.`fullname` as `raised_by`,(SELECT z.`fullname` FROM `mstr_emp` z WHERE x.`approved_by`=z.`id`)as `approve_by`,a.`pname` FROM `pur_rate_request_apprvl` x,`pur_rate_request` y,`mstr_emp` z,`prj_project` a WHERE x.`rate_req_id`=y.`id` AND x.`id`='$last_id' AND y.`id`='$id' AND y.`req_rr_by_id`=z.`id` AND y.`prj_id`=a.`id` ");
$ftch = mysqli_fetch_object($qry);

$msg_aprvl  = "Rate Req No. <b> ".$ftch->req_no_rr."</b>\r\n";
$msg_aprvl .= "Raised by : <b> ".$ftch->raised_by."</b>\r\n";
$msg_aprvl .= "Materials : <b> ".$ftch->mtrls."</b>\r\n";
$msg_aprvl .= "Project : <b> ".$ftch->pname."</b>\r\n";
$msg_aprvl .= "Supplier : <b> ".$ftch->supplier."</b>\r\n";
$msg_aprvl .= "Location : <b> ".$ftch->location."</b>\r\n";
$msg_aprvl .= "Approved By : <b> ".$ftch->approve_by."</b>\r\n";

	
	$msg_aprvl .= "<i>[Kindly Login to ERP For More Details.]</i>";
	$stg_var=$ftch->current_stage;
	sendTelegram($msg_aprvl,$stg_var);	

	function sendTelegram($msg_aprvl,$stg_var) {

		if($stg_var == "Stage 1"){
		$token = "1629346956:AAGUPVsF5VTe6LoMIwmg4AiOy_G8-Y_TzzY";
	    $chatID = "-1001201546557"; 
		}
			else if($stg_var == "Stage 2"){
		$token = "1672852006:AAHex-sflKCPKI3z6GusDk6siT6cfmFg44s";
	    $chatID = "-454420152"; 
		}
		else if($stg_var == "Stage 3") {
		$token = "1671040474:AAFXiQqxm357kL58N4qocuLqhjr8WBtjSbA";
	    $chatID = "-1001342638509";
		}
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($msg_aprvl)."&parse_mode=html";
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