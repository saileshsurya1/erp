<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['dwnld_pbg'])) {
	// $emp_id = $_POST['emp_id'];

	$filename = "all_pbgwork_sheet.csv";
	// file creation
	$file = fopen($filename,"w");

	// Set column headers
	$lineData = array("#", "Organisation","Issued To","State","In Shape of","BG Amount","FD Amount Against BG","Purpose","DD/FD/BG No.","FD No. Against BG","Bank","Prepare Date","Expiry Date","Remarks");
	fputcsv($file,$lineData);

	//Mysql query to get records from database.
	//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

	$sql = mysqli_query($con, "SELECT x.*, y.bnkname, z.organisation, a.sname FROM `fin_pbgwork` x, `fin_bank` y, `prj_organisation` z, `prj_state` a WHERE x.`bnkname`=y.`id` AND x.`orgname`=z.`id` AND x.`state`=a.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0) {
		// $user_arr = array();  
		// While loop to fetch the records
		$i = 1;
		while($row = mysqli_fetch_object($sql)) {
			$organisation = $row->organisation;
			$issuedto = $row->issuedto;
			$sname = $row->sname;
			$inshapeof = $row->inshapeof;
			$bgamnt = $row->bgamnt;
			$fdagnstbg = $row->fdagnstbg;
			$purpose = $row->purpose;
			$ddfdbgno = $row->ddfdbgno;
			$fdnoagstbg = $row->fdnoagstbg;
			$bnkname = $row->bnkname;
			$preparedt = $row->preparedt;
			$expiredt = $row->expiredt;
			$remarks = $row->remarks;
			
			$lineData = array($i, $organisation, $issuedto, $sname, $inshapeof, $bgamnt, $fdagnstbg, $purpose, $ddfdbgno, $fdnoagstbg, $bnkname, $preparedt, $expiredt, $remarks);
			fputcsv($file,$lineData);

			$i++;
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
  <script type="text/javascript">location.href="mngpbgwork.php?msg=404"</script>
<?php }
}
?>