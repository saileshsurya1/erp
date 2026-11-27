<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{

$filename = "wtpenquiry_report_sheet.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","No. Of Enquiry","No. Of Enquiry Pending","No. Of Enquiry Completed","No. Of Enquiry Cancelled");
    fputcsv($file,$lineData);



$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('272','273','34','35','305','19','280','295','296','33','323','70','337') order by `fullname` ASC");


while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
	{
		
$empid = $EmployeeNameFtch->id;


$EnqryGvnQry="SELECT count(*) as `nogivenenqry` FROM crmwtp_enquiry WHERE `createdby_id`=".$empid ;

$EnqryGivenQry = mysqli_query($con,$EnqryGvnQry);
$EnqryGivenFtch = mysqli_fetch_object($EnqryGivenQry); 



$EnqryPndngQry="SELECT count(*) as `nopendingenqry` FROM crmwtp_enquiry  where enqry_status IN (1,2,3,6)  AND `createdby_id`=".$empid;

$EnqryPendingQry = mysqli_query($con,$EnqryPndngQry);
$EnqryPendingFtch = mysqli_fetch_object($EnqryPendingQry); 



$EnqryCmpltQry="SELECT count(*) as `nocompltedenqry` FROM crmwtp_enquiry  where enqry_status=5 AND `createdby_id`=".$empid;

$EnqryCompletedQry = mysqli_query($con,$EnqryCmpltQry);
$EnqryCompletedFtch = mysqli_fetch_object($EnqryCompletedQry);

$EnqryCancelQry="SELECT count(*) as `nocanceldenqry` FROM crmwtp_enquiry  where enqry_status=4 AND `createdby_id`=".$empid;

$EnqryCancelledQry = mysqli_query($con,$EnqryCancelQry);
$EnqryCancelledFtch = mysqli_fetch_object($EnqryCancelledQry);  


 									 
$fullname = $EmployeeNameFtch->fullname; 
if ( ! empty( $EnqryGivenFtch->nogivenenqry ) ) { $nogivenenqry = $EnqryGivenFtch->nogivenenqry ; } else { $nogivenenqry = 0 ;} 
if ( ! empty( $EnqryPendingFtch->nopendingenqry ) ) { $nopendingenqry = $EnqryPendingFtch->nopendingenqry; } else { $nopendingenqry = 0 ;} 
if ( ! empty( $EnqryCompletedFtch->nocompltedenqry ) ) { $nocompltedenqry = $EnqryCompletedFtch->nocompltedenqry; } else { $nocompltedenqry = 0 ;}
if ( ! empty( $EnqryCancelledFtch->nocanceldenqry ) ) { $nocanceldenqry = $EnqryCancelledFtch->nocanceldenqry; } else { $nocanceldenqry = 0 ;} 
	
		
		
$lineData = array($fullname,$nogivenenqry,$nopendingenqry,$nocompltedenqry,$nocanceldenqry);
fputcsv($file,$lineData);
	}

fclose($file); 



header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);


exit();
										
} 
?>