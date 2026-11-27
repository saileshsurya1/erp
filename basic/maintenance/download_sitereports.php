<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_rpt']))
{
$emp_id = $_POST['emp_id'];

$filename = "site_reports_sheet.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
$lineData = array("Report From","Ticket Number","Complaint Details","Cost Center","Location","Action Taken","Status","Report Date");
fputcsv($file,$lineData);

//Mysql query to get records from database.
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

if($emp_id == 'All') { 
	$sql = mysqli_query($con,"SELECT x.*,a.vname,b.gpname,c.bname,d.pname,e.complaint,f.sname FROM `main_sitereports` x, `main_village` a, `main_gp` b, `main_block` c, `main_project` d, `main_complaints` e, `mstr_status` f WHERE x.`complaint_status`=f.`id` AND x.`ticket_number`=e.`ticket_number` AND x.`costcent`=d.`id` AND x.`bid`=c.`id` AND x.`gpid`=b.`id` AND x.`vid`=a.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
}
else {
	$sql = mysqli_query($con,"SELECT x.*,a.vname,b.gpname,c.bname,d.pname,e.complaint,f.sname FROM `main_sitereports` x, `main_village` a, `main_gp` b, `main_block` c, `main_project` d, `main_complaints` e, `mstr_status` f WHERE x.`complaint_status`=f.`id` AND x.`ticket_number`=e.`ticket_number` AND x.`costcent`=d.`id` AND x.`bid`=c.`id` AND x.`gpid`=b.`id` AND x.`vid`=a.`id` AND x.`status`='1' AND x.`empid`='".$emp_id."' ORDER BY x.`id` DESC");
}

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	//$user_arr = array();  
	// While loop to fetch the records
	while($row = mysqli_fetch_object($sql))
	{
		$cmplntby = $row->empfname;
		$tkt_no = $row->ticket_number;
		$cmplnt = $row->complaint;
		$prjname = $row->pname;
		$location = $row->bname.', '.$row->gpname.', '.$row->vname;
		$actntkn = $row->wrkdtls;
		$status = $row->sname;
		$created_on = $row->created_on;
		
		$lineData = array($cmplntby,$tkt_no,$cmplnt,$prjname,$location,$actntkn,$status,$created_on);
		fputcsv($file,$lineData);

	}

fclose($file); 

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv;"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();

  } else { 
?>
<script type="text/javascript">location.href="sitereports.php?msg=404"</script>
<?php }
}
?>