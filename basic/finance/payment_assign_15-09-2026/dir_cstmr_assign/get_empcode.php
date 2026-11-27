<?php include("../../../config.php"); ?>
<?php
	if(isset($_POST['empnm'])) {

		$emplid = mysqli_real_escape_string($con, $_POST['empnm']);

	    //$sql = mysqli_query($con, "SELECT * FROM `hr_assign_department` WHERE `empname_id`= '$emplid'");
	    $sql = mysqli_query($con, "SELECT * FROM tbl_dc_customer WHERE id = '$emplid'");

	  if(mysqli_num_rows($sql) > 0) {
	    $fchecd = mysqli_fetch_object($sql);
	    echo $fchecd->id;
	  }

	  else {
	  	echo "Employee Code Not Found";
	  }
	}
?>