<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['prid']) and isset($_POST['sp_id'])) {
		$prid = $_POST['prid'];
		$sp_id = $_POST['sp_id'];
	  	$sql = "SELECT  x.* FROM `prj_organisation` x, `prj_order_details` y, `prj_order` z WHERE x.`id`=z.`orgn_name` AND y.`unique_id` = z.`unique_id` AND z.`project_name` = '$prid' AND y.`sp_name`='$sp_id' AND x.`status` = '1' ";
	  	$res = mysqli_query($con, $sql);
	  	if(mysqli_num_rows($res) > 0) {
	    	//echo "<option value=''>Select Project</option>";
	    	while($row = mysqli_fetch_object($res)) { 
	      		echo "<option value='".$row->id."'>".$row->organisation."</option>";
	    	}
	  	}
	} 
?>