<?php

include("../../config.php");

	$unq = $_POST['unqd'];
	$created_on = date('Y-m-d H:i:s');
	$chk_cnt = count($_POST['sbvl']);

	for($i = 0; $i < $chk_cnt;  $i++)
	  {
	  	$bms_supply = $_POST['sbsp'][$i];
	  	$bms_work = $_POST['sbvl'][$i];
	  	$work = $_POST['work'][$i];
	  	$vendor_uom = $_POST['vendor_uom'][$i];
	  	$vendor_height = $_POST['vendor_height'][$i];
	  	$vendor_length = $_POST['vendor_length'][$i];
	  	$vendor_width = $_POST['vendor_width'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST["vendor_total"][$i];
		//$vendor_prcnt = $_POST['vendor_prcnt'][$i];

		$sql = mysqli_query($con,"INSERT INTO `prj_bom_lbr_temp`(`unique_id`, `bms_work`, `bms_supply`, `work`, `vendor_uom`, `vendor_height`, `vendor_length`, `vendor_width`, `vendor_qty`, `vendor_rate`, `vendor_total`, `created_on`) VALUES ('$unq','$bms_work','$bms_supply','$work','$vendor_uom', '$vendor_height', '$vendor_length', '$vendor_width', '$vendor_qty', '$vendor_rate', '$vendor_total', '$created_on')");
		
		}


?>