<?php

		//$qry = mysqli_query($con, "SELECT x.*,y.`id` as transt_id ,y.`created_on` as transt_dte,z.`fullname`,b.`pname`,c.`inventory_name`,d.`supplier_name`  FROM `prj_mrn` x,`prj_dispatch` y,`mstr_emp` z,`prj_po_order` a,`prj_project` b,`prj_inventory` c,`prj_supplier` d WHERE x.`inv_no`=y.`inv_no` AND a.`unique_id`= y.`ref_unq_id` AND x.`createdby_id`=z.`id` AND y.`prj_id`=b.`id` AND x.`godwn_id`=c.`id` AND x.`suplr_name_id`=d.`id` AND y.`unique_id`= x.`unique_id` AND x.`id`=".$_GET['id']);

		$qry = mysqli_query($con, "SELECT x.*, y.`id` as transt_id , y.`created_on` as transt_dte, z.`fullname`, c.`inventory_name`, d.`supplier_name` FROM `prj_mrn` x, `prj_dispatch` y, `mstr_emp` z, `prj_inventory` c, `prj_supplier` d WHERE x.`inv_no` = y.`inv_no` AND x.`createdby_id` = z.`id` AND x.`godwn_id` = c.`id` AND x.`suplr_name_id`=d.`id` AND x.suplr_name_id = y.suplr_name_id AND x.ordr_dt = y.ordr_dte AND x.`id`=".$_GET['id']);

		$ftch = mysqli_fetch_object($qry);

		$date = $ftch->transt_dte;
     $dt = new DateTime($date);

if($ftch->mrn_status ==  1) { $stts= 'Recheck';}else if($ftch->mrn_status ==  2){$stts= 'Submitted';} else { $stts= 'Approved';} 

      $mrn_msg = "MRN No. <b> ".$ftch->mrn_no." </b>Dated <b>".$ftch->mrn_dte."</b> \r\n";

    $mrn_msg .= "Submitted By <b> ".$ftch->fullname." </b> \r\n";
				
	  $mrn_msg .= "Transit No. <b> ".$ftch->transt_id." </b> Dated <b>".$dt->format('Y-m-d')."</b> \r\n";
 		//$mrn_msg .= "Project <b>".$ftch->pname."</b> \r\n";
        $mrn_msg .= "Godown <b>".$ftch->inventory_name."</b> \r\n";
	    $mrn_msg .= "Supplier <b>".$ftch->supplier_name."</b> \r\n";
	     $mrn_msg .= "Status <b>".$stts."</b> \r\n";

	
		
	$mrn_msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($mrn_msg);	

	function sendTelegram($mrn_msg) {
		$token = "1310793444:AAF8r8pabAx_A2LtF5mM91YoPZYD2t_bTW0";
	    $chatID = "-147457675"; // For Channel like this
		
	
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($mrn_msg)."&parse_mode=html";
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