<?php
	
	
	
	
	
		$qry = mysqli_query($con, "SELECT x.*,y.`created_on` as rfq_dte,y.`req_no`,a.`pname`,b.`req_date` FROM `prj_cs_quotation` x,`prj_rfq` y,`prj_supplier` z,`prj_project` a,`prj_requisition` b WHERE x.`rfq_no` = y.`rfq_no` AND b.`reqno` = y.`req_no` AND x.`prj_id` = a.`id` AND x.`id`=".$last_id);

		$ftch = mysqli_fetch_object($qry);

		 $date = $ftch->created_on;
		 $date2 = $ftch->rfq_dte;
       $dt = new DateTime($date);
       $dt2 = new DateTime($date2);



$pur_msg = "Quotation No.<b> ".$ftch->quote_no." </b>Dated <b>".$dt->format('Y-m-d')."</b> received \r\n";
				
			 $pur_msg .= "From <b>".$ftch->supl_name."</b> \r\n";
			 $pur_msg .= "Against PR No <b>".$ftch->req_no."</b>,Dated <b>".$ftch->req_date."</b> \r\n";
			  $pur_msg .= "And RFQ No <b>".$ftch->rfq_no."</b>,Dated <b>".$dt2->format('Y-m-d')."</b> \r\n";
			$pur_msg .= "Project <b>".$ftch->pname."</b> \r\n";
			

		
	$pur_msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($pur_msg);	

	function sendTelegram($pur_msg) {
		$token = "1082566481:AAGC2vH1IJ9y1LxlDaTd2jZmMpZmxTCNRMI";
	    $chatID = "-1001266788294"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($pur_msg)."&parse_mode=html";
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