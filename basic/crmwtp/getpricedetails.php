<?php include("../config.php"); ?>

<?php
	if(isset($_POST['su_id'])) {
		$su_id = $_POST['su_id'];
	  	$sql = "SELECT x.* FROM `crmwtp_price_list` x WHERE x.`status` = '1' AND x.`category_id`='$su_id' order by x.id desc   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
echo  json_encode(array('type' => $row->type,'percent'=>$row->percent,'offer_hikeby'=>$row->offer_hikeby ));
	  
	}
?>