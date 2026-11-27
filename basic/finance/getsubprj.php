<?php include("../config.php"); ?>
<?php
	if(isset($_POST['projectnm'])) {

		$prjid = mysqli_real_escape_string($con, $_POST['projectnm']);

	  $sql = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `pid`= '$prjid' ORDER BY `spname` ASC");

	  if(mysqli_num_rows($sql) > 0) {
	    echo "<option value=''>--- Select Sub-Project ---</option>";
	    while($row = mysqli_fetch_object($sql)) {
	      echo "<option value='".$row->id."'>".$row->spname."</option>";
	    }
	  }

	  else {
	  	echo "<option value=''>No Sub-Project Found</option>";
	  }
	}
?>