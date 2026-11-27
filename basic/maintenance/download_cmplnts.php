<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['smtdown_cmp'])) {
	$emp_id = $_POST['emp_id'];

	$filename = "all_complaints_sheet.csv";
	// file creation
	$file = fopen($filename,"w");

	// Set column headers
	$lineData = array("Ticket Number","Complaint From","Assigned To","Project Name","Subproject Name","Complaint Details","Complaint Type","Ageing","Status","Registered Date","Expected Closing Date","Completed Date");
	fputcsv($file,$lineData);

	//Mysql query to get records from database.
	//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

	if($emp_id == 'ALL') {
		$sql = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.spname,b.cname FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` a ,`main_complain_mstr` b WHERE x.`costcent`= y.`id` AND x.`complaint_status`= z.`id` AND x.`sub_proj`=a.`id` AND x.`cid`= b.`id` AND x.`status`='1' ORDER BY x.`id` DESC"); 
	}
	else {
		$sql = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.spname,b.cname FROM `main_complaints` x, `prj_project` y, `mstr_status` z ,`prj_subproject` a,`main_complain_mstr` b,`main_complaints_assigned_to` c WHERE x.`costcent`= y.`id` AND x.`sub_proj`=a.`id` AND x.`complaint_status`= z.`id` AND x.`cid`= b.`id` AND x.ticket_number=c.ticket_number AND x.`status`='1' AND c.`cmplnt_assignedto`='".$emp_id."'  ORDER BY x.`id` DESC");
	}

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0) {
		// $user_arr = array();  
		// While loop to fetch the records
		while($row = mysqli_fetch_object($sql)) {
			$tkt_no = $row->ticket_number;
			$cmplntby = $row->complaint_by;
			$fch = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`=y.`id` AND x.`ticket_number` = '".$row->ticket_number."' AND x.`cmplnt_assignedto` != ".$row->complaintby_id);

			$i = 1;
			while ($fdtls = mysqli_fetch_object($fch)) {
				$assigns[] = '('.$i.') '.$fdtls->fullname;
				$i++;
			}
			$fullname = implode("  ", $assigns); // Implode with comma value and insert into the column.
			

			$prjname = $row->pname;
			$sprjname = $row->spname;
			$cmplnt = $row->complaint;
			$cmplnttp = $row->cname;
			$ageing = $row->clsdur;
			$status = $row->sname;
			$created_on = $row->created_on;
			$closingdt = $row->closedt;

			if ($row->complaint_status == 5) {
				$cmpltqr = mysqli_query($con, "SELECT * FROM `main_sitereports` WHERE `ticket_number`= '".$row->ticket_number."' AND `complaint_status`='5'");
				$fthcdt = mysqli_fetch_object($cmpltqr);
				$cmpltdt = date("Y-m-d", strtotime($fthcdt->created_on));
			}
			else {
				$cmpltdt = "Task is not completed yet";
			}			
			
			
			$lineData = array($tkt_no,$cmplntby,$fullname,$prjname,$sprjname,$cmplnt,$cmplnttp,$ageing,$status,$created_on,$closingdt,$cmpltdt);
			fputcsv($file,$lineData);
			
			// Emptying an Array before start a new loop.
			unset($assigns);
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
  <script type="text/javascript">location.href="complaints.php?msg=404"</script>
<?php }
}
?>