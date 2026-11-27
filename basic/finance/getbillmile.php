<?php include("../config.php"); ?>
<?php
	if(isset($_POST['projectnm'])) {

		$prjid = mysqli_real_escape_string($con, $_POST['projectnm']);

	  $sql = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `project_id`= '$prjid' ORDER BY `sub_bms` ASC");

	  if(mysqli_num_rows($sql) > 0) {
	    echo "<option value=''>--- Select Billing Milestone ---</option>";
	    while($row = mysqli_fetch_object($sql)) {
	      echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
	    }
	  }

	  else {
	  	echo "<option value=''>No Billing Milestone Found</option>";
	  }
	}
?>