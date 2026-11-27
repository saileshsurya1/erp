<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['dwnld_todyenqry']))
{

$filename = "today_enquiry_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("Created By","Costumer Name","Email Id","Phone Number","State","District","Place","Follow Up Date","Company Name","GST No.","Billing Address","Shipping Address","Product Name","Enquiry Status","Mode Of Contact","Portal Name","Final Price");
    fputcsv($file,$lineData);


$enqryqry = mysqli_query($con,"SELECT x.*,y.`sname`,z.`distname`,a.`model_name`,b.`fullname`,c.`sname` as status_name FROM `crm_enquiry` x,`crmwtp_state` y,`crmwtp_district` z,`crm_product_details` a,`mstr_emp` b , `crm_status` c WHERE x.`state_id`=y.`id` AND x.`createdby_id`=b.`id` AND x.`enqry_status`=c.`id` AND x.`district_id`=z.`id` AND x.`model_id`=a.`id` AND x.`follow_date`='".date('Y-m-d')."' AND x.`status`= '1' AND x.`enqry_status` IN (1,2,3,6)");
while($fetch = mysqli_fetch_object($enqryqry)){ 

$fullname     = $fetch->fullname; 
$custmr_name  = $fetch->custmr_name; 
$email_id     = $fetch->email_id; 
$mob_no       = $fetch->mob_no; 
$state_id     = $fetch->sname; 
$district_id  = $fetch->distname;  
$place        = $fetch->place; 
$follow_date  = $fetch->follow_date;
$com_name     = $fetch->com_name; 
$gst_no       = $fetch->gst_no; 
$bill_address = $fetch->bill_address; 
$ship_address = $fetch->ship_address; 
$model_name   = $fetch->model_name; 
$enqry_status = $fetch->status_name; 
$mode_contact = $fetch->mode_contact;
$portal_name  = $fetch->portal_name;
$final_price  = $fetch->final_price;


	
$lineData = array($fullname,$custmr_name,$email_id,$mob_no,$state_id,$district_id,$place,$follow_date,$com_name,$gst_no,$bill_address,$ship_address,$model_name,$enqry_status,$mode_contact,$portal_name,$final_price);
fputcsv($file,$lineData);
	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 
?>