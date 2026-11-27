<?php include("../config.php"); ?>
<?php
	if(isset($_POST['nbfcnm'])) {

		$nbfcid = mysqli_real_escape_string($con, $_POST['nbfcnm']);
		$sql = "SELECT x.*,y.`lname` FROM `fin_nbfc` x, `fin_location` y WHERE x.`locatn` = y.`id` and x.`id`=".$nbfcid;
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
	    	while($row = mysqli_fetch_object($res)) {
	      		echo $row->lname;
	    	}
	  	}
	}
	else {
		header('location: addloan.php');
	}
?>