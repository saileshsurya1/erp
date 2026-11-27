<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['smtdown_treport']))
{

$filename = "weekly_report_sheet.csv";

$file = fopen($filename,"w");

$lineData = array("Employee Name","Dept","OB By Him","Task this week By Him","Solve this week By Him","Total cmplt By Him","Closing Bal By Him","OB To Him","Task this week To Him","Solve this week To Him","Total cmplt To Him","Closing Bal To Him");
fputcsv($file,$lineData);

$getid = $_GET['emp_id'];
	if($getid == 'ALL'){

$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");

while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
	{

$weeks = $_GET['week_no'];
$expwk = explode('_',$weeks);
$stwk  = $expwk[0];
$stwk1 = $expwk[1];

$empid = $EmployeeNameFtch->id;

//------------- Fetching the department of Employee ---------------//
    $Dptqry = mysqli_query($con,"SELECT y.`dept_name` FROM `hr_assign_department` x, `hr_department` y WHERE x.`empname_id` = '$empid' AND x.`department_id` = y.`id` ");
    $Dptftch = mysqli_fetch_object($Dptqry);
//------------- End ---------------//

//------------- Fetching the Total task assigned by him ---------------//

    $TaskGvnQry = "SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskGivenQry = mysqli_query($con,$TaskGvnQry);
    $TaskGivenFtch = mysqli_fetch_object($TaskGivenQry);
//------------- End ---------------//

//------------- Fetching the total task assigned to him ---------------//

    $TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry = mysqli_query($con,$TaskPndngQry);
    $TaskPendingFtch = mysqli_fetch_object($TaskPendingQry);
//------------- End ---------------//

//------------- Fetching the task assigned by him in particular week ---------------//

    $TaskGvnQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskGivenQry1 = mysqli_query($con,$TaskGvnQry1);
    $TaskGivenFtch1 = mysqli_fetch_object($TaskGivenQry1);
//------------- End ---------------//

//------------- Fetching the task assigned to him in particular week ---------------//

    $TaskPndngQry1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry1 = mysqli_query($con,$TaskPndngQry1);
    $TaskPendingFtch1 = mysqli_fetch_object($TaskPendingQry1);
//------------- End ---------------//

//------------- Fetching the task completed by him in particular week ---------------//
    $TaskCmpltQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
    $TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry);
//------------- End ---------------//

//------------- Fetching the task completed by him ---------------//
    $TaskCmpltQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskCompletedQry1 = mysqli_query($con,$TaskCmpltQry1);
    $TaskCompletedFtch1 = mysqli_fetch_object($TaskCompletedQry1);
//------------- End ---------------//

//------------- Fetching the task completed to him in particular week ---------------//
    $TaskPndngQrycmp="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp = mysqli_query($con,$TaskPndngQrycmp);
    $TaskPendingFtchcmp = mysqli_fetch_object($TaskPendingQrycmp);
//--------------   End -----------------//

//------------- Fetching the task completed to him ---------------//
    $TaskPndngQrycmp1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp1 = mysqli_query($con,$TaskPndngQrycmp1);
    $TaskPendingFtchcmp1 = mysqli_fetch_object($TaskPendingQrycmp1);
//--------------   End -----------------//

if(isset($TaskGivenFtch->nogiventask)){$gvn = $TaskGivenFtch->nogiventask;}else{$gvn = 0;}
if(isset($TaskGivenFtch1->nogiventask)){$gvn1 = $TaskGivenFtch1->nogiventask;}else{$gvn1 = 0;}

$mixtask = $gvn + $gvn1;

if(isset($TaskCompletedFtch->nogiventask)){$tsk = $TaskCompletedFtch->nogiventask;}else{$tsk = 0;}
if(isset($TaskCompletedFtch1->nogiventask)){$tsk1 = $TaskCompletedFtch1->nogiventask;}else{$tsk1 = 0;}
$mixcmpt = $tsk + $tsk1;
//echo $mixcmpt;

$lefttsk = $mixtask - $mixcmpt;

if(isset($TaskPendingFtch->nopendingtask)){$pndn = $TaskPendingFtch->nopendingtask;}else{$pndn = 0;}
if(isset($TaskPendingFtch1->nopendingtask)){$pndn1 = $TaskPendingFtch1->nopendingtask;}else{$pndn1 = 0;}
$totask = $pndn + $pndn1;

if(isset($TaskPendingFtchcmp->nopendingtask)){$cmt = $TaskPendingFtchcmp->nopendingtask;}else{$cmt = 0;}
if(isset($TaskPendingFtchcmp1->nopendingtask)){$cmt1 = $TaskPendingFtchcmp1->nopendingtask;}else{$cmt1 = 0;}
$topendtask = $cmt + $cmt1;

$pndtask = $totask - $topendtask;
							 
$fullname = $EmployeeNameFtch->fullname; 
if ( ! empty( $Dptftch->dept_name ) ) { $deptnm = $Dptftch->dept_name ; }else{$deptnm = '';}
if ( ! empty( $TaskGivenFtch->nogiventask ) ) { $gvntsk = $TaskGivenFtch->nogiventask; } else { $gvntsk = 0 ;}
if ( ! empty( $TaskGivenFtch1 ) ) { $gvntsk1 = $TaskGivenFtch1->nogiventask; }else{$gvntsk1 = 0;}
if ( ! empty( $TaskCompletedFtch ) ) { $cmplt = $TaskCompletedFtch->nogiventask; }else{$cmplt = 0;}
if ( ! empty( $TaskCompletedFtch1 ) ) { $cmplt1 = $TaskCompletedFtch1->nogiventask; }else{$cmplt1 = 0;}
if ( ! empty( $TaskPendingFtch ) ) { $pndntsk = $TaskPendingFtch->nopendingtask; }else{$pndntsk = 0;}
if ( ! empty( $TaskPendingFtch1 ) ) { $pndntsk1 = $TaskPendingFtch1->nopendingtask; }else{$pndntsk1 = 0;}
if ( ! empty( $TaskPendingFtchcmp ) ) { $pndcmplt = $TaskPendingFtchcmp->nopendingtask; }else{$pndcmplt = 0;}
if ( ! empty( $TaskPendingFtchcmp1 ) ) { $pndcmplt1 = $TaskPendingFtchcmp1->nopendingtask; }else{$pndcmplt1 = 0;}

	
$lineData = array($fullname,$deptnm,$gvntsk,$gvntsk1,$cmplt,$cmplt1,$lefttsk,$pndntsk,$pndntsk1,$pndcmplt,$pndcmplt1,$pndtask);
fputcsv($file,$lineData);
} 
}else{
		$empid = $_GET['emp_id'];

		$weeks = $_GET['week_no'];
    $expwk = explode('_',$weeks);
    $stwk = $expwk[0];
    $stwk1 = $expwk[1];

//------------- Fetching the name of Employee ---------------//
    $EmpnameQry="SELECT `fullname` FROM `mstr_emp` WHERE `id` =".$empid;  
    $EmployeeNameQry = mysqli_query($con,$EmpnameQry);
    $EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry);
//------------- End ---------------//

//------------- Fetching the department of Employee ---------------//
    $Dptqry = mysqli_query($con,"SELECT y.`dept_name` FROM `hr_assign_department` x, `hr_department` y WHERE x.`empname_id` = '$empid' AND x.`department_id` = y.`id` ");
    $Dptftch = mysqli_fetch_object($Dptqry);
//------------- End ---------------//

//------------- Fetching the Total task assigned by him ---------------//

    $TaskGvnQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskGivenQry = mysqli_query($con,$TaskGvnQry);
    $TaskGivenFtch = mysqli_fetch_object($TaskGivenQry);
//------------- End ---------------//

//------------- Fetching the total task assigned to him ---------------//

    $TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`='$empid' AND x.`taskto_id`!=y.`taskby_id` GROUP BY x.`taskto_id` " ;

    $TaskPendingQry = mysqli_query($con,$TaskPndngQry);
    $TaskPendingFtch = mysqli_fetch_object($TaskPendingQry);
//------------- End ---------------//

//------------- Fetching the task assigned by him in particular week ---------------//

    $TaskGvnQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskGivenQry1 = mysqli_query($con,$TaskGvnQry1);
    $TaskGivenFtch1 = mysqli_fetch_object($TaskGivenQry1);
//------------- End ---------------//

//------------- Fetching the task assigned to him in particular week ---------------//

    $TaskPndngQry1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry1 = mysqli_query($con,$TaskPndngQry1);
    $TaskPendingFtch1 = mysqli_fetch_object($TaskPendingQry1);
//------------- End ---------------//

//------------- Fetching the task completed by him in particular week ---------------//
    $TaskCmpltQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
    $TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry);
//------------- End ---------------//

//------------- Fetching the task completed by him ---------------//
    $TaskCmpltQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskCompletedQry1 = mysqli_query($con,$TaskCmpltQry1);
    $TaskCompletedFtch1 = mysqli_fetch_object($TaskCompletedQry1);
//------------- End ---------------//

//------------- Fetching the task completed to him in particular week ---------------//
    $TaskPndngQrycmp="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp = mysqli_query($con,$TaskPndngQrycmp);
    $TaskPendingFtchcmp = mysqli_fetch_object($TaskPendingQrycmp);
//--------------   End -----------------//

//------------- Fetching the task completed to him ---------------//
    $TaskPndngQrycmp1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp1 = mysqli_query($con,$TaskPndngQrycmp1);
    $TaskPendingFtchcmp1 = mysqli_fetch_object($TaskPendingQrycmp1);
//--------------   End -----------------//

    if(isset($TaskGivenFtch->nogiventask)){$gvn = $TaskGivenFtch->nogiventask;}else{$gvn = 0;}
    if(isset($TaskGivenFtch1->nogiventask)){$gvn1 = $TaskGivenFtch1->nogiventask;}else{$gvn1 = 0;}

    $mixtask = $gvn + $gvn1;
    
    if(isset($TaskCompletedFtch->nogiventask)){$tsk = $TaskCompletedFtch->nogiventask;}else{$tsk = 0;}
    if(isset($TaskCompletedFtch1->nogiventask)){$tsk1 = $TaskCompletedFtch1->nogiventask;}else{$tsk1 = 0;}
    $mixcmpt = $tsk + $tsk1;
    //echo $mixcmpt;

    $lefttsk = $mixtask - $mixcmpt;

    if(isset($TaskPendingFtch->nopendingtask)){$pndn = $TaskPendingFtch->nopendingtask;}else{$pndn = 0;}
    if(isset($TaskPendingFtch1->nopendingtask)){$pndn1 = $TaskPendingFtch1->nopendingtask;}else{$pndn1 = 0;}
    $totask = $pndn + $pndn1;

    if(isset($TaskPendingFtchcmp->nopendingtask)){$cmt = $TaskPendingFtchcmp->nopendingtask;}else{$cmt = 0;}
    if(isset($TaskPendingFtchcmp1->nopendingtask)){$cmt1 = $TaskPendingFtchcmp1->nopendingtask;}else{$cmt1 = 0;}
    $topendtask = $cmt + $cmt1;

    $pndtask = $totask - $topendtask;

	$fullname = $EmployeeNameFtch->fullname; 
	if ( ! empty( $Dptftch->dept_name ) ) { $deptnm = $Dptftch->dept_name ; }else{$deptnm = '';}
	if ( ! empty( $TaskGivenFtch->nogiventask ) ) { $gvntsk = $TaskGivenFtch->nogiventask; } else { $gvntsk = 0 ;}
	if ( ! empty( $TaskGivenFtch1 ) ) { $gvntsk1 = $TaskGivenFtch1->nogiventask; }else{$gvntsk1 = 0;}
	if ( ! empty( $TaskCompletedFtch ) ) { $cmplt = $TaskCompletedFtch->nogiventask; }else{$cmplt = 0;}
	if ( ! empty( $TaskCompletedFtch1 ) ) { $cmplt1 = $TaskCompletedFtch1->nogiventask; }else{$cmplt1 = 0;}
	if ( ! empty( $TaskPendingFtch ) ) { $pndntsk = $TaskPendingFtch->nopendingtask; }else{$pndntsk = 0;}
	if ( ! empty( $TaskPendingFtch1 ) ) { $pndntsk1 = $TaskPendingFtch1->nopendingtask; }else{$pndntsk1 = 0;}
	if ( ! empty( $TaskPendingFtchcmp ) ) { $pndcmplt = $TaskPendingFtchcmp->nopendingtask; }else{$pndcmplt = 0;}
	if ( ! empty( $TaskPendingFtchcmp1 ) ) { $pndcmplt1 = $TaskPendingFtchcmp1->nopendingtask; }else{$pndcmplt1 = 0;}

	
	$lineData = array($fullname,$deptnm,$gvntsk,$gvntsk1,$cmplt,$cmplt1,$lefttsk,$pndntsk,$pndntsk1,$pndcmplt,$pndcmplt1,$pndtask);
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