<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_dpr']))
{
	$emp_id = $_POST['emp_id'];

	$filename = "dpr_sheet.csv";
	// file creation
	$file = fopen($filename,"w");

	// Set column headers
	$lineData = array("DPR Date", "DPR By", "State", "District", "Block", "Gram Panchayat", "Village", "Work Details");
	fputcsv($file,$lineData);

	//Mysql query to get records from database.
	//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

	if($emp_id == 'All') { 
		$sql = mysqli_query($con, "SELECT x.*,a.sname,b.dname,c.bname,d.gpname,e.vname,f.fullname FROM `main_dpr` x, `main_state` a, `main_district` b, `main_block` c, `main_gp` d, `main_village` e, `mstr_emp` f WHERE x.`sid`=a.`id` AND x.`did`=b.`id` AND x.`bid`=c.`id` AND x.`gpid`=d.`id` AND x.`vid`=e.`id` AND x.`created_by`=f.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
	}
	else {
		$sql = mysqli_query($con, "SELECT x.*,a.sname,b.dname,c.bname,d.gpname,e.vname,f.fullname FROM `main_dpr` x, `main_state` a, `main_district` b, `main_block` c, `main_gp` d, `main_village` e, `mstr_emp` f WHERE x.`sid`=a.`id` AND x.`did`=b.`id` AND x.`bid`=c.`id` AND x.`gpid`=d.`id` AND x.`vid`=e.`id` AND x.`created_by`=f.`id` AND x.`status`='1' AND x.`created_by`='$emp_id' ORDER BY x.`id` DESC");
	}

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	//$user_arr = array();
	// While loop to fetch the records
	while($row = mysqli_fetch_object($sql))
	{
		$dprdt = $row->created_on;
		$dprby = $row->fullname;
		$state = $row->sname;
		$district = $row->dname;
		$block = $row->bname;
		$gp = $row->gpname;
		$village = $row->vname;
		$work_details = $row->workdtls;
		
		$lineData = array($dprdt,$dprby,$state,$district,$block,$gp,$village,$work_details);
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
<script type="text/javascript">location.href="alldpr.php?msg=404"</script>
<?php }
}
?>