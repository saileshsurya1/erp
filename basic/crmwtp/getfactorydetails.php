<?php include("../config.php"); ?>

<?php
	if(isset($_POST['factory'])) {
		$factory = $_POST['factory'];
	  	$sql = "SELECT x.* FROM `crmwtp_factory` x WHERE x.`status` = '1' AND x.`id`='$factory'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  json_encode(array('factory_contact' => $row->contact_person,'factory_cell'=>$row->cell ));
	  
	}
?>