<?php
	
	$msg_apprvl = "Po Term No. <b> ".$_GET['fnl_id']."</b>";
	
	
	
		$qry = mysqli_query($con, "SELECT x.*,y.`fullname`,z.`pname`,a.`total_sum_all`,b.`supplier_name` FROM `pur_po_terms` x,`mstr_emp` y,`prj_project` z,`prj_quotation` a,`prj_supplier` b WHERE  x.`prj_id` =z.`id` AND x.`supl_name`=b.`id` AND x.`final_approved_by`=y.`id` AND x.`unique_id`= a.`unique_id` AND x.`id`=".$_GET['fnl_id']);

		$ftch = mysqli_fetch_object($qry);

		$date = $ftch->created_on;
      $dt = new DateTime($date);


				
			$msg_apprvl .= " Date <b>".$dt->format('Y-m-d')."</b> Approved By <b> ".$ftch->fullname."</b> \r\n";

			$msg_apprvl .= "Amount <b>Rs. ".$ftch->total_sum_all."</b> \r\n";
			$msg_apprvl .= "<b>".$ftch->supplier_name."</b> \r\n";
			$msg_apprvl .= "Project <b>".$ftch->pname."</b> \r\n";
	
		
	$msg_apprvl .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($msg_apprvl);	

	function sendTelegram($msg_apprvl) {
		$token = "1172235530:AAHzJcJaLTUTPWbPjSbzdJFWRopB9B53XIE";
	    $chatID = "-1001327500718"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($msg_apprvl)."&parse_mode=html";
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