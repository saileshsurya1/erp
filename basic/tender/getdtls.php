<?php include("../config.php"); ?>
<?php
	if(isset($_POST['tndrnum1'])) {

		$tndrnum = mysqli_real_escape_string($con, $_POST['tndrnum1']);
	 	$sql = "SELECT * FROM `tend_searching` WHERE `tndrnum`='$tndrnum'";
	  	$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		
		$sql1 = "SELECT * FROM `tend_approve_tenders` WHERE `tend_num`='$tndrnum'";
	  	$res1 = mysqli_query($con, $sql1);
		$row1 = mysqli_fetch_object($res1);
		
		$sql2 = "SELECT w.*,x.department,y.sname,z.organisation FROM tend_techbid w, tend_department x, tend_state y, prj_organisation z WHERE w.tndorg=x.id AND w.state=y.id AND w.bidcmpny=z.id AND w.tndrnum='$tndrnum'";
	  	$res2 = mysqli_query($con, $sql2);
		$row2 = mysqli_fetch_object($res2);

	  	echo $row->tndrname.'#'.$row1->assign_date.'#'.$row1->trgcst_date.'#'.$row2->department.'#'.$row2->sname.'#'.$row2->onlstdt.'#'.$row2->offlstdt.'#'.$row2->organisation.'#'.$row2->tndvle;
	    	
	  	
	}
?>


