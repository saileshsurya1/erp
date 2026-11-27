<?php
	
	
	
	
	
		$qry = mysqli_query($con, "SELECT x.*,y.`supplier_name`,a.`pname`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_po_order` z,`prj_project` a,`prj_inventory` b WHERE x.`ref_unq_id` = z.`unique_id` AND x.`suplr_name_id`=y.`id` AND z.`prj_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`unique_id`=".$unique_id);

		$ftch = mysqli_fetch_object($qry);

		 $date = $ftch->created_on;
       $dt = new DateTime($date);



$desp_msg = "Transit No. :<b> ".$ftch->unique_id." </b>Dated <b>".$dt->format('Y-m-d')."</b> \r\n";
				
			 $desp_msg .= "Supplier :<b>".$ftch->supplier_name."</b> \r\n";
			 
			$desp_msg .= "Project :<b>".$ftch->pname."</b> \r\n";
			$desp_msg .= "QTY :<b>".$ftch->no_of_bags."</b> \r\n";
			$desp_msg .= "Godown :<b>".$ftch->inventory_name."</b> \r\n";
			$desp_msg .= "Transporter :<b>".$ftch->transporter."</b>,Consignment No. :<b>".$ftch->consgnmnt_no."</b> \r\n";
			$desp_msg .= "Dispatched From :<b>".$ftch->dispatch_from.",".$ftch->trpt_mode."</b> \r\n";
			$desp_msg .= "Vehicle No. :<b>".$ftch->vehicle."</b> \r\n";
			$desp_msg .= "Contact No. Source :<b>".$ftch->dsptch_frm_cntct_no."</b>,Destination.:<b>".$ftch->dsptch_to_cntct_no."</b> \r\n";


			if($ftch->freight_type == 'Paid'){

				$desp_msg .= "Freight Type :<b>".$ftch->freight_type."</b> \r\n";
			}
			else {
                $desp_msg .= "Freight Type :<b>".$ftch->freight_type."</b>,TO Pay :<b>Rs.".$ftch->final_amnt."</b> \r\n";

			}
	
		
	$desp_msg .= "<i>[Kindly Login to ERP For More Details.]</i>";
	sendTelegram($desp_msg);	

	function sendTelegram($desp_msg) {
		$token = "1337294905:AAF1vnEPOwblYz47TW_zO7ECdF3n5JQIpL4";
	    $chatID = "-8308046"; // For Channel like this
		
		
		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
		$url = $url . "&text=" . urlencode($desp_msg)."&parse_mode=html";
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