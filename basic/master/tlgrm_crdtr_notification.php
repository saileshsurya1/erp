<?php 
//Supplier  notification
function SupplierAddNotification($con,$last_id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_supplier` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$last_id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->supplier_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "Plz approve . \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

    $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}

function SupplierApproveNotification($con,$id)
{
	
$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_supplier` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->supplier_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

		$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this
	//$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; //my test telegram token
	//$chatID = "-482070004"; 

	    sendTelegram($msg,$token,$chatID);
	 	
}


function SupplierRejectNotification($con,$id)
{
	
$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_supplier` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->supplier_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this
	//$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; //my test telegram token
	//$chatID = "-482070004"; 

	    sendTelegram($msg,$token,$chatID);
	 	
}



//Vendor Add notification
function VendorAddNotification($con,$last_id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_vendor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$last_id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->vendor_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "Plz approve . \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

  
   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}


function VendorApproveNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_vendor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->vendor_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

    
   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}
function VendorRejectNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_vendor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->vendor_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}





//Transport Add notification
function TransportAddNotification($con,$last_id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_transport` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$last_id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->transport_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "Plz approve . \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";

  
   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}


function TransportApproveNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_transport` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->transport_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}


function TransportRejectNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_transport` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->transport_name."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}


//Creditor Add notification
function CreditorAddNotification($con,$last_id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_creditor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$last_id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->companynm."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "Plz approve . \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}

function CreditorApproveNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_creditor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->companynm."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}

function CreditorRejectNotification($con,$id)
{
	
	$qry_entry = mysqli_query($con, "SELECT z.*,x.`subtypenm`,y.`sname`,a.`fullname` FROM  `prj_creditor` z,`fin_grouping_subtype` x,`prj_state` y,`mstr_emp` a where x.`id`=z.`group_subtype` and z.`bilstate`=y.`id` and z.`created_by`=a.`id` and  z.`id`= '$id'");

	$qry_cusentry = mysqli_fetch_object($qry_entry);

	
	$msg = "Debtor Type: <b>".$qry_cusentry->subtypenm."</b>. \r\n";
	$msg .= "Name: <b>".$qry_cusentry->companynm."</b>. \r\n";
	$msg .= "State: <b>".$qry_cusentry->sname."</b>. \r\n";
	$msg .= "Added by: <b>".$qry_cusentry->fullname."</b>. \r\n";
$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to ERP For More Details.]</i>";


   $token = "1657022061:AAEYbU0Wlf-jyXXTIssLQWNiCcHoLuYIROA"; // Benificiary Customer 
	$chatID = "-1001240252998"; // For Group like this

	/*$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; 
	$chatID = "-482070004";*/ 

	 sendTelegram($msg,$token,$chatID);	
}









//For Telegram Api 
function sendTelegram($msg,$token,$chatID) {

	$url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";

	$url = $url . "&text=" . urlencode($msg)."&parse_mode=html";

	$curl = curl_init(); // Get cURL resource

	$optArray = array(

			CURLOPT_URL => $url,

			CURLOPT_RETURNTRANSFER => true

	);

	curl_setopt_array($curl, $optArray);

	 $resp = curl_exec($curl); // Send the request & save response to $resp
		if (curl_errno($curl)) {
		    return $error_msg = curl_error($curl);
		}
		else{
			return $resp;
		}

	curl_close($curl); // Close request to clear up some resources

}
 ?>