<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{

$filename = "task_report_sheet.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Name","No. Of Given Task","No. Of Pending Task","No. Of Completed Task");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
  
$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC");


// While loop to fetch the records
while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
	{
		
$empid = $EmployeeNameFtch->id;
//----------------- End -----------------//

//--------- Fetching the No. of Task Given ------------//
$TaskGvnQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`=".$empid." GROUP BY x.`taskby_id` HAVING count(*) > 0";

$TaskGivenQry = mysqli_query($con,$TaskGvnQry);
$TaskGivenFtch = mysqli_fetch_object($TaskGivenQry); 

//----------------- End -----------------//

//--------- Fetching the No. of Task Pending ------------//

$TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`=".$empid;

$TaskPendingQry = mysqli_query($con,$TaskPndngQry);
$TaskPendingFtch = mysqli_fetch_object($TaskPendingQry);

//--------------- End -----------------//

//--------- Fetching the No. of Task Completed ------------//

$TaskCmpltQry="SELECT count(*) as `nocompltedtask` FROM `task_task_to` x, `task_task` y  where y.`p_status`=5 AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id`=".$empid;

$TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
$TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry); 

//--------------- End -----------------//
 									 
$fullname = $EmployeeNameFtch->fullname; // Fetches Employee Name 
if ( ! empty( $TaskGivenFtch->nogiventask ) ) { $nogiventask = $TaskGivenFtch->nogiventask ; } else { $nogiventask = 0 ;} // No. of Task Given 
if ( ! empty( $TaskPendingFtch->nopendingtask ) ) { $nopendingtask = $TaskPendingFtch->nopendingtask; } else { $nopendingtask = 0 ;} // No. of Task Pending
if ( ! empty( $TaskCompletedFtch->nocompltedtask ) ) { $nocompltedtask = $TaskCompletedFtch->nocompltedtask; } else { $nocompltedtask = 0 ;} // No. of Task Completed 
	
		
		
$lineData = array($fullname,$nogiventask,$nopendingtask,$nocompltedtask);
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