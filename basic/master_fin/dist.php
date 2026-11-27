<?php include("../config.php"); ?>
<?php
	if(isset($_POST['sid'])) {
		
	  $sql = "SELECT * FROM main_district WHERE sid=".mysqli_real_escape_string($con, $_POST['sid'])." ORDER BY `dname` ASC";
	  $res = mysqli_query($con, $sql);
	  if(mysqli_num_rows($res) > 0) {
	    echo "<option value=''>Choose District</option>";
	    while($row = mysqli_fetch_object($res)) {
	      echo "<option value='".$row->id."'>".$row->dname."</option>";
	    }
	  }
	} 
	else {
	  header('location: add_block.php');
	}
?>