<?php include("../config.php"); ?>

<?php
	if(isset($_POST['invoice_id'])) {
		$invoice_id = $_POST['invoice_id'];
	  	$sql = "SELECT SUM(dispatch_qty) as total_qty FROM `crmwtp_dispatch_items` x WHERE x.`status` = '1' AND x.`dispatch_id`='$invoice_id'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  json_encode(array('dispatch_qty' => $row->total_qty));
	  
	}
?>