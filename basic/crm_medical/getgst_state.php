<?php include("../config.php"); ?>

<?php
	if(isset($_POST['custmrad_id'])) {
		$customeradid = $_POST['custmrad_id'];
	  	$sql = "SELECT x.* FROM `pur_address` x WHERE x.`status` = '1' AND x.`id`='$customeradid'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  $row->sid;
	  
	}
?>