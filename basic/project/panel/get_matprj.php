<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['vndrid'])) {
		$vndrid = $_POST['vndrid'];
	  	$sql = "SELECT DISTINCT y.* FROM `prj_vendor_assign` x, `prj_project` y, `prj_order` z WHERE x.`vendor_id`=$vndrid AND x.`project_id` = z.`id` AND z.`project_name` = y.`id` AND x.`status` = '1' ";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	echo "<option value=''>Select Project</option>";
	    	while($row = mysqli_fetch_object($res)) {
	      		echo "<option value='".$row->id."'>".$row->pname."</option>";
	    	}
	  	}
	} 
?>