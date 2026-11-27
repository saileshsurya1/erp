<?php include("../config.php"); ?>
<?php
	if(isset($_POST['vname'])) {

		$vndrid = mysqli_real_escape_string($con, $_POST['vname']);
		$sql = "SELECT * FROM `fin_tds_vendor` WHERE `vendor_id`=".$vndrid;
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
			echo "<option value=''>--- Pick Financial Year ---</option>";
    	while ($row = mysqli_fetch_object($res)) {
    		echo "<option value='".$row->finyear."'>".$row->finyear."</option>";
    	}
	  }
	} 
	else {
		header('location: mngtds.php');
	}
?>