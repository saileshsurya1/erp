<?php
//Array ( [ERP_SESS_ID] => 215 [ERP_SESS_FULLNAME] => Prabhat pani [ERP_SESS_USER] => prabhatp [ERP_SESS_USERTYPE] => 1 [AD_adminid] => 1 )	
//For So entry notification for Approval
function soEntryNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm FROM `crmwtp_po_details` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer = z.id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "A New SO NO<b> ".$fch_soentry->ref_id."</b> is generated \r\n";

	
	$msg .= "Order received By: <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Amount: <b> Rs. ".$fch_soentry->po_amount." /-</b>. \r\n";
	$msg .= "Plz approve the Order. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1375654472:AAG3F_ptkNRj9daSSGs9xztKBhFOEQWtUDU"; // MANUFACTURING SALES ORDER
	$chatID = "-1001485977278"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For So Approved notification BY Finance
function soApproveNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm FROM `crmwtp_po_details` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer = z.id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "SO NO:<b> ".$fch_soentry->ref_id."</b>  \r\n";

	
	$msg .= "Order received By: <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Amount: <b> Rs. ".$fch_soentry->po_amount." /-</b>. \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1375654472:AAG3F_ptkNRj9daSSGs9xztKBhFOEQWtUDU"; // MANUFACTURING SALES ORDER
	$chatID = "-1001485977278"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For So Reject notification BY Finance
function soRejectNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm FROM `crmwtp_po_details` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer = z.id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = " SO NO: <b> ".$fch_soentry->ref_id."</b> \r\n";

	
	$msg .= "Order received By: <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Amount: <b> Rs. ".$fch_soentry->po_amount." /-</b>. \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1375654472:AAG3F_ptkNRj9daSSGs9xztKBhFOEQWtUDU"; // MANUFACTURING SALES ORDER
	$chatID = "-1001485977278"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}

function collectionEntryNotification($con,$unique_code)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer_id = z.id AND x.unique_code = '$unique_code'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);

	
	$msg = "Amount of <b> Rs. ".$fch_soentry->total_amount." /-</b> UTR NO.<b>".$fch_soentry->utr_no."</b> is received \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b> dtd. <b>".$fch_soentry->coll_date."</b> \r\n";
	//$msg .= "Against PO No: <b> ".getPono($con,$unique_code)."</b>. \r\n";
	$msg .= "Factory :<b> ".getFactoryNameCol($con,$fch_soentry->factory)."</b>  \r\n";
	$msg .= "is raised by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";
	$msg .= "Plz confirm the same. \r\n";
	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1453336022:AAGbSG0FlAFZ_UFFqEFihiTj6Q6GMoSt3_o"; // MANUFACTURING PAYMENT CONFIRMATION
	$chatID = "-365424205"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
function collectionApproveNotification($con,$unique_code)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer_id = z.id AND x.unique_code = '$unique_code'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);

	
	$msg = "Amount of <b> Rs. ".$fch_soentry->total_amount." /-</b> UTR NO.<b>".$fch_soentry->utr_no."</b> is received \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b> dtd. <b>".$fch_soentry->coll_date."</b> \r\n";
	//$msg .= "Against PO No: <b>  ".getPono($con,$unique_code)."</b>. \r\n";
	$msg .= "Factory :<b> ".getFactoryNameCol($con,$fch_soentry->factory)."</b>  \r\n";
	$msg .= "is confirmed by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";
	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1453336022:AAGbSG0FlAFZ_UFFqEFihiTj6Q6GMoSt3_o"; // MANUFACTURING PAYMENT CONFIRMATION
	$chatID = "-365424205"; // For Group like this

	//$token = "1190914629:AAGbWoAk6wl2NUHp3y1PNtNaN-U4VHf2kVk"; //my test telegram token
	//$chatID = "-482070004"; 

	 sendTelegram($msg,$token,$chatID);	
}

function collectionRejectNotification($con,$unique_code)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,SUM(x.collected_amount) as total_amount FROM `crmwtp_collection_list` x, `mstr_emp` y, fin_customers z where x.created_by = y.id AND x.customer_id = z.id AND x.unique_code = '$unique_code'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);

	
	$msg = "Amount of <b> Rs. ".$fch_soentry->total_amount." /-</b> UTR NO.<b>".$fch_soentry->utr_no."</b> is received \r\n";
	$msg .= "From: <b>".$fch_soentry->companynm."</b> dtd.<b>".$fch_soentry->coll_date."</b> \r\n";
	//$msg .= "Against PO No: <b>  ".getPono($con,$unique_code)."</b>. \r\n";
	$msg .= "Factory :<b> ".getFactoryNameCol($con,$fch_soentry->factory)."</b>  \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";
	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1453336022:AAGbSG0FlAFZ_UFFqEFihiTj6Q6GMoSt3_o"; // MANUFACTURING PAYMENT CONFIRMATION
	$chatID = "-365424205"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}

//For DO entry notification for Approval
function doEntryNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name FROM `crmwtp_solist` x, `mstr_emp` y, fin_customers z,crmwtp_factory f where x.created_by = y.id AND x.customer_id = z.id AND f.id=x.factory AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "A New DO NO<b> ".$fch_soentry->so_no."</b> is generated dtd: <b>".$fch_soentry->so_date."</b> \r\n";

	
	$msg .= "Raised for : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "Against PO No: <b> ".$fch_soentry->po_no." </b> dtd: <b>".$fch_soentry->date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "Plz confirm the same. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1352320882:AAFmBqGb2vRs3uOBS3tkIQbP1U2hOq9eHs8"; // DISPATCH ORDER REQUEST
	$chatID = "-1001382226827"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Do Approved notification BY Finance
function doApproveNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name FROM `crmwtp_solist` x, `mstr_emp` y, fin_customers z,crmwtp_factory f where x.created_by = y.id AND x.customer_id = z.id AND f.id=x.factory AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "DO NO:<b> ".$fch_soentry->so_no."</b>   dtd: <b>".$fch_soentry->so_date." </b> \r\n";

	
	$msg .= "Raised for : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "Against PO No: <b>  ".$fch_soentry->po_no."</b> dtd: <b>".$fch_soentry->date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1479128060:AAFHWuA4z2BzpR33y3sfZDJqzZFkVKjrKtQ"; // DISPATCH ORDER APPROVAL
	$chatID = "-1001313854339"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Do Reject notification BY Finance
function doRejectNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name FROM `crmwtp_solist` x, `mstr_emp` y, fin_customers z,crmwtp_factory f where x.created_by = y.id AND x.customer_id = z.id AND f.id=x.factory AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "DO NO: <b> ".$fch_soentry->so_no."</b>  dtd: <b>".$fch_soentry->so_date." </b> \r\n";

	
	$msg .= "Raised for : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "Against PO No: <b> ".$fch_soentry->po_no."</b> dtd: <b>".$fch_soentry->date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1479128060:AAFHWuA4z2BzpR33y3sfZDJqzZFkVKjrKtQ"; // DISPATCH ORDER APPROVAL
	$chatID = "-1001313854339"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Challan entry notification for Approval
function challanEntryNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name,s.so_no,s.so_date FROM `crmwtp_dispatch_details` x, `mstr_emp` y, fin_customers z,crmwtp_factory f, crmwtp_solist s where x.created_by = y.id AND x.customer = z.id AND f.id=s.factory AND s.id=x.do_id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "A New Challan NO<b> ".$fch_soentry->challan_no."</b> is generated dtd: <b>".$fch_soentry->challan_date."</b> \r\n";

	
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "To : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Against DO No: <b>  ".$fch_soentry->so_no."</b> dtd: <b>".$fch_soentry->so_date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "Plz confirm the same. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1433361019:AAFvqMs1gpHgdtVMB_op_ANAb6ZxO9PNLjk"; // MANUFACTURING SALES BILL
	$chatID = "-1001278478044"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Challan Approved notification BY Finance
function challanApproveNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name,s.so_no,s.so_date FROM `crmwtp_dispatch_details` x, `mstr_emp` y, fin_customers z,crmwtp_factory f, crmwtp_solist s where x.created_by = y.id AND x.customer = z.id AND f.id=s.factory AND s.id=x.do_id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "Challan NO: <b> ".$fch_soentry->challan_no."</b>  dtd: <b>".$fch_soentry->challan_date."</b> \r\n";

	
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "To : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Against DO No: <b>  ".$fch_soentry->so_no."</b> dtd: <b>".$fch_soentry->so_date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "is approved by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1433361019:AAFvqMs1gpHgdtVMB_op_ANAb6ZxO9PNLjk"; // MANUFACTURING SALES BILL
	$chatID = "-1001278478044"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Challan Reject notification BY Finance
function challanRejectNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name,s.so_no,s.so_date FROM `crmwtp_dispatch_details` x, `mstr_emp` y, fin_customers z,crmwtp_factory f, crmwtp_solist s where x.created_by = y.id AND x.customer = z.id AND f.id=s.factory AND s.id=x.do_id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);


	$msg = "Challan NO: <b> ".$fch_soentry->challan_no."</b>  dtd: <b>".$fch_soentry->challan_date."</b> \r\n";

	
	$msg .= "Raised by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "To : <b>".$fch_soentry->companynm."</b>. \r\n";
	$msg .= "Against DO No: <b> ".$fch_soentry->so_no."</b> dtd: <b>".$fch_soentry->so_date."</b>. \r\n";
	$msg .= "Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";
	$msg .= "is rejected by <b>".$_SESSION['ERP_SESS_FULLNAME']."</b>. \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1433361019:AAFvqMs1gpHgdtVMB_op_ANAb6ZxO9PNLjk"; // MANUFACTURING SALES BILL
	$chatID = "-1001278478044"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}
//For Challan entry notification for Approval
function InvoiceGenerateNotification($con,$last_id)
{
	
	$qry_soentry = mysqli_query($con, "SELECT x.*,y.fullname,z.companynm,f.factory_name,s.so_no,s.so_date FROM `crmwtp_dispatch_details` x, `mstr_emp` y, fin_customers z,crmwtp_factory f, crmwtp_solist s where x.approved_by_id = y.id AND x.customer = z.id AND f.id=s.factory AND s.id=x.do_id AND x.id = '$last_id'");

	$fch_soentry = mysqli_fetch_object($qry_soentry);

	 $total_amt = 0;
    $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmwtp_po_items` x,crmwtp_dispatch_items y ,crmwtp_po_details z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$last_id' ORDER BY x.`id` ASC ");
             while($row2=mysqli_fetch_object($result2))
             {
               $amount=$row2->dispatch_qty*$row2->rate;
                $igst=($amount*$row2->igst)/100;
                $cgst=($amount*$row2->cgst)/100;
                $sgst=($amount*$row2->sgst)/100;
                $tot_gst=$igst+$cgst+$sgst;
                $tot_amount=$amount+$tot_gst;

                $total_amt+=$tot_amount;
            }


	$msg = "A New Invoice NO<b> ".$fch_soentry->invoice_no."</b> is generated dtd: <b>".$fch_soentry->invoice_date."</b> \r\n";
	$msg .= "Amount: <b> Rs. ".$total_amt." /-</b>. \r\n";
	$msg .= "Generated by : <b>".$fch_soentry->fullname."</b>. \r\n";
	$msg .= "To : <b>".$fch_soentry->companynm."</b>. \r\n";

	$msg .= "From Factory :<b> ".$fch_soentry->factory_name."</b>  \r\n";

	$msg .= "<i>[Kindly Login to CRMWTP Portal For More Details.]</i>";

	$token = "1433361019:AAFvqMs1gpHgdtVMB_op_ANAb6ZxO9PNLjk"; // MANUFACTURING SALES BILL
	$chatID = "-1001278478044"; // For Group like this

	 sendTelegram($msg,$token,$chatID);	
}

//GET po no list
function getPono($con,$ucode)
{
	$qry_soentry = mysqli_query($con, "SELECT x.* FROM `crmwtp_collection_list` x where  x.unique_code = '$ucode'");
	$po_no=array();
     while($fch_soentry = mysqli_fetch_object($qry_soentry))
     {
     	array_push($po_no,$fch_soentry->po_no);
     }
     $pnos=implode(',',$po_no);
     return $pnos;
}
//GET Factory name
function getFactoryNameCol($con,$factid)
	{
		$splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factid'");
		$fthst = mysqli_fetch_object($splyqr);
		return $fthst->factory_name;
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