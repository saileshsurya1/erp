<?php include("config.php"); ?>
<?php
	if(isset($_POST['bnkname'])) {

		$bnkid = mysqli_real_escape_string($con, $_POST['bnkname']);
		$sql = "SELECT x.*,y.`lname` FROM `tend_bank` x, `tend_location` y WHERE x.`location` = y.`id` and x.`id`=".$bnkid;
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
	    	while($row = mysqli_fetch_object($res)) {
	      		echo $row->ifsc.'-'.$row->lname;
	    	}
	  	}
	} 
	else {
		header('location: addloan.php');
	}
?>