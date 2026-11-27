<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['jo'])) {
		$jo = $_POST['jo'];
	  	$sql = "SELECT SUM(y.total) as ttlvl FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.`jon` = '$jo' AND x.`uniqval` = y.`uniqcode`";
	  	$res = mysqli_query($con, $sql);
	    $row = mysqli_fetch_object($res);
	    echo $row->ttlvl;	
	} 
?>

<?php
	if(isset($_POST['po'])) {
		$po = $_POST['po'];
	  	$sql = "SELECT * FROM `prj_po_order` WHERE `po_no` = '$po'";
	  	$res = mysqli_query($con, $sql);
	  	$row = mysqli_fetch_object($res);
	  	echo $row->total_sum_all;
	} 
?>