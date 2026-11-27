<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['dwnld_enqry']))
{

$filename = "allwtp_enquiry_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("Executive Name","Customer Interacted","Phone No.","Product","Feed Back","Next Follow Up Date");
    fputcsv($file,$lineData);


$enqryqry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `crmwtp_enquiry` x,`mstr_emp` y WHERE x.`createdby_id` = y.`id` AND x.`status`='1'");

while($fetch = mysqli_fetch_object($enqryqry)){ 

$fullname     = $fetch->fullname; 
$custmr_name  = $fetch->custmr_name; 
$mob_no = $fetch->mob_no;

$ftch_qry = mysqli_query($con,"SELECT x.*,y.`model_name` FROM `crmwtp_enquiry_prdcts` x,`crmwtp_product_details` y WHERE x.`model_id`=y.`id`  AND x.`unique_id` = ".$fetch->unique_id); 
										$k = 1;
										while($ftch_dtls = mysqli_fetch_object($ftch_qry))
												{											
												
												$hold_datas[] = '('.$k.') '.$ftch_dtls->model_name;
												
												$k++;
												} 
$product = implode("  ", $hold_datas);


$feed_qry = mysqli_query($con,"SELECT * FROM `crmwtp_enquiry_updates`  WHERE `enquiry_id` = ".$fetch->id); 
								if(mysqli_num_rows($feed_qry) > 0)
											{
										$l = 1;
										while($fdbck = mysqli_fetch_object($feed_qry))
												{											
												
												$hold_fd[] = '('.$l.') '.$fdbck->follow_msg;
												
												$l++;
												} 
												$feedback = implode("  ", $hold_fd);

											} else { $feedback = "";}



$nw_dt = $fetch->follow_date;

	
$lineData = array($fullname,$custmr_name,$mob_no,$product,$feedback,$nw_dt );
fputcsv($file,$lineData);


unset($hold_datas); // Emptying an Array before start a new loop.
unset($hold_fd); // Emptying an Array before start a new loop.
	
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