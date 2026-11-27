<?php include("../../config.php"); ?>

<?php
	if(isset($_POST['customer'])) {
		$customer = $_POST['customer'];
	  	$sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1'  AND x.`id`='$customer'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo json_encode(array('address' => $row->biladd,'gstin'=>$row->gstin,'title'=>$row->prmcontnm ,'cell'=>$row->workph,'email'=>$row->cusmail));
	  
	}

?>