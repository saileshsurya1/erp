<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['cby'])!='' && isset($_GET['date1'])!='' && isset($_GET['date2'])!='' && isset($_GET['ato'])!='' && isset($_GET['tno'])!='') {
	$cby = $_GET['cby'];
	$ato = $_GET['ato'];
	$tno = $_GET['tno'];
	$date1 = date("Y-m-d", strtotime($_GET['date1']));    
	$date2 = date("Y-m-d", strtotime($_GET['date2']));

	$filename = "all_complaints_sheet.csv";
	// file creation
	$file = fopen($filename,"w");

	// Set column headers
	$lineData = array("Ticket Number","Complaint From","Assigned To","Project Name","Complaint Details","Status","Registered Date","Expected Closing Date","Completed Date");
	fputcsv($file,$lineData);

	//Mysql query to get records from database.
	//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

	if(isset($_GET['search'])) {
		$sql = mysqli_query($con,"SELECT x.*,y.pname,z.sname FROM `main_complaints` x, `prj_project` y, `mstr_status` z WHERE x.`costcent`= y.`id` AND x.`complaint_status`= z.`id` AND x.`status`='1' ORDER BY x.`id` DESC"); 
	}
	else {
		$sql = mysqli_query($con,"SELECT x.*,y.pname,z.sname FROM `main_complaints` x, `prj_project` y, `mstr_status` z WHERE x.`costcent`= y.`id` AND x.`complaint_status`= z.`id` AND x.`status`='1' AND x.`complaintby_id`='".$cby."' ORDER BY x.`id` DESC");
	}

	// Return the number of rows in result set
  	$count=mysqli_num_rows($sql);
  	if($count > 0) {
		// $user_arr = array();  
		// While loop to fetch the records
		while($row = mysqli_fetch_object($sql)) {
			$tkt_no = $row->ticket_number;
			$cmplntby = $row->complaint_by;

			//////
			$fch = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`=y.`id` AND x.`ticket_number` = '".$row->ticket_number."' AND x.`cmplnt_assignedto` != ".$row->complaintby_id);

			$i = 1;
			while ($fdtls = mysqli_fetch_object($fch)) {
				$assigns[] = '('.$i.') '.$fdtls->fullname;
				$i++;
			}
			$fullname = implode("  ", $assigns); // Implode with comma value and insert into the column.
			//////

			$prjname = $row->pname;
			$cmplnt = $row->complaint;
			$status = $row->sname;
			$created_on = $row->created_on;
			$closingdt = $row->closedt;

			//////
			if ($row->complaint_status == 5) {
				$cmpltqr = mysqli_query($con, "SELECT * FROM `main_sitereports` WHERE `ticket_number`= '".$row->ticket_number."' AND `complaint_status`='5'");
				$fthcdt = mysqli_fetch_object($cmpltqr);
				// $cmpltdt = date("Y-m-d", strtotime($fthcdt->created_on));
			}
			else {
				$cmpltdt = "Task is not completed yet";
			}			
			//////
			
			$lineData = array($tkt_no,$cmplntby,$fullname,$prjname,$cmplnt,$status,$created_on,$closingdt); //,$cmpltdt
			fputcsv($file,$lineData);
			
			// Emptying an Array be start a new loop.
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
  <script type="text/javascript">location.href="allcomplaints_report.php?msg=404"</script>
<?php }
}
?>