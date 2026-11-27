<?php include("../config.php"); ?>
<?php
	if(isset($_POST['vendor_id'])) {

		$vndrid = mysqli_real_escape_string($con, $_POST['vendor_id']);
		$sql = "SELECT * FROM `prj_vendor` WHERE `id`=".$vndrid;
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
    	$row = mysqli_fetch_object($res);
      echo $row->vendor_pan;
	  }
	} 
	else {
		header('location: addtds.php');
	}
?>