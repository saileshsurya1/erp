<?php

	$qry = mysqli_query($con, "SELECT x.`po_no`,x.`created_on` as `po_dte`,y.`follow_msg`,z.`pname`,a.`supplier_name`,b.`sname` FROM `prj_po_order` x,`prj_po_followup` y,`prj_project` z,`prj_supplier` a,`mstr_status` b WHERE x.`id`=y.`po_tbl_id` AND x.`prj_id`=z.`id` AND x.`supl_name`=a.`id` AND x.`follow_up_status`= b.`id` AND y.`id`='$last_id' AND x.`id`=".$po_tbl_id);
		
		
		//$qry = mysqli_query($con, "SELECT x.`po_no`,x.`created_on` as `po_dte`,y.`follow_msg`,z.`pname`,a.`supplier_name` FROM `prj_po_order` x,`prj_po_followup` y,`prj_project` z,`prj_supplier` a WHERE x.`id`=y.`po_tbl_id` AND x.`prj_id`=z.`id` AND x.`supl_name`=a.`id` AND y.`id`='$last_id' AND x.`id`=".$po_tbl_id);

		$ftch = mysqli_fetch_object($qry);

		  $date = $ftch->po_dte;
     $dt = new DateTime($date);



             $po_flwp_up_msg = "PO No. :<b> ".$ftch->po_no." </b>Dated :<b>".$dt->format('Y-m-d')."</b> \r\n";
             $po_flwp_up_msg .= "Project :<b>".$ftch->pname."</b> \r\n";
 			 $po_flwp_up_msg .= "Supplier :<b>".$ftch->supplier_name."</b> \r\n";
 			
 			$po_flwp_up_msg .= "Status :<b>".$ftch->sname."</b> \r\n";
		    $po_flwp_up_msg .= "Message :<b>".$ftch->follow_msg."</b> \r\n";




	
		
	$po_flwp_up_msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($po_flwp_up_msg);	

	function sendTelegram($po_flwp_up_msg) {
		$token = "1337294905:AAF1vnEPOwblYz47TW_zO7ECdF3n5JQIpL4";
	    $chatID = "-8308046"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($po_flwp_up_msg)."&parse_mode=html";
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