<?php include("../../config.php"); ?>


<?php
	if(isset($_POST['matid'])) {
		$matid = $_POST['matid'];
		//$transpt = $_POST['transpt'];
		//$distns = $_POST['distns'];
		$sql2 = "SELECT x.* FROM `crmwtp_product_details` x WHERE x.`status` = '1' AND x.`id`='$matid' order by x.id desc   ";
		$res2 = mysqli_query($con, $sql2);
		$row2 = mysqli_fetch_object($res2);

	   	//$sql = "SELECT y.* FROM `rtl_price_list` x,rtl_price_list_details y WHERE x.`status` = '1' AND x.`request_status`='3' AND x.`id`=y.`price_request_id` AND y.`material_id`='$matid'  order by x.id desc   ";
		//$res = mysqli_query($con, $sql);
		//$row = mysqli_fetch_object($res);
	// 	$rate='';
	// 	$minrate='';
	// 	if(mysqli_num_rows($res)>0){
	// 	if($transpt==1)
	// 	{
	// 		if($distns<=200){
	// 			$minrate =	$row->for_rate1st_transport;
	// 			$rate =	$row->offer_rate1st_transport;
	// 		}
	// 		if($distns<=400 and $distns>200){
	// 			$minrate =	$row->for_rate2nd_transport;
	// 			$rate =	$row->offer_rate2nd_transport;
	// 		}
	// 		if($distns<=600 and $distns>400){
	// 			$minrate =	$row->for_rate3rd_transport;
	// 			$rate =	$row->offer_rate3rd_transport;
	// 		}
	// 		if($distns<=800 and $distns>600){
	// 			$minrate =	$row->for_rate4th_transport;
	// 			$rate =	$row->offer_rate4th_transport;
	// 		}
			
	// 	}
	// 	else if($transpt==2)
	// 	{
	// 			$minrate =	$row->crate;
	// 			$rate =	$row->offer_rate;
			
			
	// 	}
	// }
		
//echo  json_encode(array('uom' => $row2->uom,'hsn'=>$row2->hsn,'rate'=>$rate,'minrate'=>$minrate ));
	  echo  json_encode(array('uom' => $row2->uom,'hsn'=>$row2->hsn));
	}
?>