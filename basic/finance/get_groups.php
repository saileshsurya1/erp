<?php include("../config.php"); ?>

<?php
  if (isset($_POST['headid'])) {

		$headid = mysqli_real_escape_string($con, $_POST['headid']);
    $gthd = mysqli_query($con, "SELECT * FROM `fin_grouping_group` WHERE `headid`='$headid' AND `status`='1'");

    if (mysqli_num_rows($gthd) > 0) {
    	echo "<option value=''>Pick A Group</option>";
	    while ($fthhd = mysqli_fetch_object($gthd)) {
	    	echo "<option value='".$fthhd->id."'>".$fthhd->groupnm."</option>";
	    }
    }
    else {
    	echo "<option value=''>No Groups Found</option>";
    }
  }

?>