<?php

		$qry = mysqli_query($con, "SELECT x.*,y.`supplier_name`,z.`pname` FROM `prj_po_order` x,`prj_supplier` y,`prj_project` z WHERE x.`supl_name` =y.`id`AND x.`prj_id` = z.`id`  AND x.`unique_id`=".$unique_id );

		$ftch = mysqli_fetch_object($qry);

		$date = $ftch->created_on;
      $dt = new DateTime($date);


			$po_ntfcn = " Po No. <b>".$ftch->po_no."</b> Dated <b> ".$dt->format('Y-m-d')."</b> Generated \r\n";
			

			$po_ntfcn .= "Amount <b>Rs. ".$ftch->total_sum_all."</b> \r\n";
			$po_ntfcn .= "<b>".$ftch->supplier_name."</b> \r\n";
			$po_ntfcn .= "Project <b>".$ftch->pname."</b> \r\n";
	
		
	$po_ntfcn .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($po_ntfcn);	

	function sendTelegram($po_ntfcn) {
		$token = "1266747300:AAF4rjAczXd1PCigw9yDLYbN1D1IPEwdAl0";
	    $chatID = "-1001399833635"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($po_ntfcn)."&parse_mode=html";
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