<?php include("../config.php"); ?>

<?php
  if (isset($_POST['subgrpid'])) {

		$subgrpid = mysqli_real_escape_string($con, $_POST['subgrpid']);
    $gttype = mysqli_query($con, "SELECT * FROM `fin_grouping_type` WHERE `subgrpid`='$subgrpid' AND `status`='1'");

    if (mysqli_num_rows($gttype) > 0) {
    	echo "<option value=''>Pick A Type</option>";
	    while ($fthtyp = mysqli_fetch_object($gttype)) {
	    	echo "<option value='".$fthtyp->id."'>".$fthtyp->typenm."</option>";
	    }
    }
    else {
    	echo "<option value=''>No Types Found</option>";
    }
  }

?>