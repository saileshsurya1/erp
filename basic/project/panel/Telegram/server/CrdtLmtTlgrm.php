
<?php

if($credit_limit_type == 'Vendor'){

	$qry = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x, `prj_vendor` y WHERE x.id = $last_id AND x.vndr_id = y.id");
	$ftch = mysqli_fetch_object($qry);

	$msgapv = "Credit Limit Request no. <b>".$ftch->id."</b> Raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msgapv .= "$credit_limit_type: <b>".$ftch->vendor_name."</b> of amount Rs.$ftch->vendor_amount \r\n";
	$msgapv .= "Job Order No: <b>".$ftch->jo_no."</b> value Rs.$ftch->job_value \r\n";
	$msgapv .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";
}

if($credit_limit_type == 'Supplier'){

	$qry = mysqli_query($con,"SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x, `prj_supplier` y WHERE x.id = $last_id AND x.suplr_id = y.id");
	$ftch = mysqli_fetch_object($qry);

	$msgapv = "Credit Limit Request no. <b>".$ftch->id."</b> Raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msgapv .= "$credit_limit_type: <b>".$ftch->supplier_name."</b> of amount Rs.$ftch->suplr_amount \r\n";
	$msgapv .= "PO No: <b>".$ftch->po_no."</b> value Rs.$ftch->po_value \r\n";
	$msgapv .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";
}

if($credit_limit_type == 'Employee'){

	$qry = mysqli_query($con,"SELECT x.*,y.fullname FROM `prj_credit_lmt_empl` x, `mstr_emp` y WHERE x.id = $last_id AND x.emplr_id = y.id");
	$ftch = mysqli_fetch_object($qry);

	$msgapv = "Credit Limit Request no. <b>".$ftch->id."</b> Raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msgapv .= "$credit_limit_type: <b>".$ftch->fullname."</b> of amount Rs.$ftch->emplr_amount \r\n";
	//$msgapv .= "PO No: <b>".$ftch->po_no."</b> value Rs.$ftch->po_value \r\n";
	$msgapv .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";
}

if($credit_limit_type == 'Others'){

	$qry = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_othr` WHERE id = $last_id");
	$ftch = mysqli_fetch_object($qry);

	$msgapv = "Credit Limit Request no. <b>".$ftch->id."</b> Raised by <b> ".$_SESSION['ERP_SESS_FULLNAME']."</b> \r\n";
	$msgapv .= "$credit_limit_type: <b>".$ftch->othr_name."</b> of amount Rs.$ftch->othr_amount \r\n";
	//$msgapv .= "PO No: <b>".$ftch->po_no."</b> value Rs.$ftch->po_value \r\n";
	$msgapv .= "<i>[Kindly Login to ERP Portal For More Details.]</i>";
}

	sendTelegram($msgapv);	

	function sendTelegram($msgapv) {
		$token = "1182632342:AAFJ269-tlW8Zd6sWK3ZbtN-xnoz4kllN3s";
	    $chatID = "-1001055831339"; // For Group like this

		$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

		$url = $url . "&text=" . urlencode($msgapv)."&parse_mode=html";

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



 