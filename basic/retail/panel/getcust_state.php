<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['custmr_id'])) {
		$customerid = $_POST['custmr_id'];
	  	$sql_fetch = mysqli_query($con,"SELECT x.* FROM `fin_customers` x WHERE  x.`status`='1'  AND x.`cust_status`='1' AND x.`id`=".$customerid);

		$fetch = mysqli_fetch_object($sql_fetch);

		echo  $fetch->bilstate;
	  
	}
?>