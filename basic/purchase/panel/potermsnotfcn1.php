<?php
	
	$msg = "Po Term No. <b> ".$last_id."</b>";
	
	
	
		$qry = mysqli_query($con, "SELECT x.*,y.`fullname`,z.`pname`,a.`total_sum_all`,b.`supplier_name` FROM `pur_po_terms` x,`mstr_emp` y,`prj_project` z,`prj_quotation` a,`prj_supplier` b WHERE x.`maker_id` = y.`id` AND x.`supl_name`=b.`id` AND x.`prj_id` =z.`id` AND x.`unique_id`=".$random." AND a.`unique_id`=".$random);

		$ftch = mysqli_fetch_object($qry);

		$date = $ftch->created_on;
      $dt = new DateTime($date);




				
			$msg .= " Date <b>".$dt->format('Y-m-d')."</b> Raised By <b> ".$ftch->fullname."</b> \r\n";

			$msg .= "Amount <b>Rs. ".$ftch->total_sum_all."</b> \r\n";
			$msg .= "<b>".$ftch->supplier_name."</b> \r\n";
			$msg .= "Project <b>".$ftch->pname."</b> \r\n";
	
		
	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($msg);	

	function sendTelegram($msg) {
		$token = "990514163:AAHbdQJu8rBiFWSc1ZU-RU7-dxCc2hsELAM";
	    $chatID = "-1001459075560"; // For Channel like this
		
		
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