<?php include("../config.php"); ?>
<?php
	if(isset($_POST['org'])) {

		$orgid = mysqli_real_escape_string($con, $_POST['org']);

		$sql = "SELECT x.*,y.sname FROM `pur_address` x, `prj_state` y WHERE x.`sid`=y.`id` AND x.`addrss_type`='Billing Address' AND x.`org_id`='$orgid' AND y.`status`='1' GROUP BY x.`sid`";
		$res = mysqli_query($con, $sql);
		if(mysqli_num_rows($res) > 0) {
			echo "<option value=''>--- Pick A State --- </option>";
    	while($row = mysqli_fetch_object($res)) {
      	echo "<option value='".$row->sid."'>".$row->sname."</option>";
    	}
  	}
  	else {
  		echo "<option value=''>No Bill State Found</option>";
  	}
	}
?>