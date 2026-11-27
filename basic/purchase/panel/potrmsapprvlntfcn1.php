<?php
	
	$msg = "Po Term No. <b> ".$_GET['stg2_id']."</b>";
	
	
	
		$qry = mysqli_query($con, "SELECT x.*,y.`fullname`,z.`pname`,a.`total_sum_all`,b.`supplier_name` FROM `pur_po_terms` x,`mstr_emp` y,`prj_project` z,`prj_quotation` a,`prj_supplier` b WHERE  x.`prj_id` =z.`id` AND x.`supl_name`=b.`id` AND x.`stg2_approved_by`=y.`id` AND x.`unique_id`= a.`unique_id` AND x.`id`=".$_GET['stg2_id']);

		$ftch = mysqli_fetch_object($qry);

		$date = $ftch->created_on;
      $dt = new DateTime($date);


				
			$msg .= " Date <b>".$dt->format('Y-m-d')."</b> Approved By <b> ".$ftch->fullname."</b> in 2nd Stage \r\n";

			$msg .= "Amount <b>Rs. ".$ftch->total_sum_all."</b> \r\n";
			$msg .= "<b>".$ftch->supplier_name."</b> \r\n";
			$msg .= "Project <b>".$ftch->pname."</b> \r\n";
	
		
	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($msg);	

	function sendTelegram($msg) {
		$token = "1340113387:AAHXD7WvzBMxZjPD0E0L5TezAvZbsguzytM";
	    $chatID = "-1001428967421"; // For Channel like this
		
		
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