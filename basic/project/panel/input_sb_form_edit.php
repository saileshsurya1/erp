<?php

include("../../config.php");

	$unq = $_POST['unqd'];
	$created_on = date('Y-m-d H:i:s');
	$chk_cnt = count($_POST['sbvl']);
	$prj_nm = $_POST['prj_nm'];
	$spj_nm = $_POST['spj_nm'];

	for($i = 0; $i < $chk_cnt;  $i++)
	  {
	  	$bms_supply = $_POST['sbsp'][$i];
	  	$bms_work = $_POST['sbvl'][$i];
	  	$work = $_POST['work'][$i];
	  	$vendor_uom = $_POST['vendor_uom'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST["vendor_total"][$i];

		//$vendor_prcnt = $_POST['vendor_prcnt'][$i];

		$sql = mysqli_query($con,"INSERT INTO `prj_bom_labour`(`unique_id`, `sub_work_lbr`, `sub_work_supply`, `work`, `vendor_uom`, `vendor_qty`, `vendor_rate`, `vendor_total`, `project_id`, `sub_id`, `status`, `created_on`) VALUES ('$unq','$bms_work','$bms_supply','$work','$vendor_uom','$vendor_qty', '$vendor_rate', '$vendor_total', '$prj_nm', '$spj_nm', '1' ,'$created_on')");
		
		}


?>