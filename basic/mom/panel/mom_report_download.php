<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['modification_report']))
{

$filename = "mom_report_sheet.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Name","No. Of Times Participated in MOM","No. Of Given Reviews(s)");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
  
$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC");


// While loop to fetch the records
while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
	{
		
$empid = $EmployeeNameFtch->id;
//----------------- End -----------------//

//--------- Fetching the No. of times participated in mom ------------//
$PartMebQry="SELECT count(*) as `nopartmeb` FROM `mom_participate_member` x, `mom_create_mom` e, `mstr_emp` y WHERE x.`unique_id` = e.`unique_id` AND x.`participate_member`=y.`id` AND x.`participate_member`=".$empid." GROUP BY x.`participate_member` HAVING count(*) > 0";

$PartMemberQry = mysqli_query($con,$PartMebQry);
$PartMemberFtch = mysqli_fetch_object($PartMemberQry); 

//----------------- End -----------------//

//--------- Fetching the No. of given reviews ------------//

$GvnRvwQry = "SELECT count(*) as `nogvnrvw` FROM `mom_create_mom` x, `mom_assign_reviewer` y  where x.unique_id = y.unique_id AND y.`assign_reviewer`=".$empid;

$GivenRevwQry = mysqli_query($con,$GvnRvwQry);
$GivenRevwFtch = mysqli_fetch_object($GivenRevwQry); 

//--------------- End -----------------//
 									 
$fullname = $EmployeeNameFtch->fullname; // Fetches Employee Name 
if ( ! empty( $PartMemberFtch->nopartmeb ) ) { $nopartmeb = $PartMemberFtch->nopartmeb ; } else { $nopartmeb = 0 ;} 
if ( ! empty( $GivenRevwFtch->nogvnrvw ) ) { $nogvnrvw = $GivenRevwFtch->nogvnrvw; } else { $nogvnrvw = 0 ;} 
$lineData = array($fullname,$nopartmeb,$nogvnrvw);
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