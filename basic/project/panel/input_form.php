<?php

include("../../config.php");

$drct = $_POST['drct'];
//echo $drct;

if($drct != 'Direct'){

	$chk_cnt = count($_POST['choose_mat']);

	$unq = $_POST['unq'];
	$invc_no = $_POST['invc_no'];
	$created_on = date('Y-m-d H:i:s');

	for($i = 0; $i < $chk_cnt;  $i++)
	  {
	  	$cnt_mat = $_POST['choose_mat'][$i];
	  	$mat_id = $_POST['mat_id'][$i];
		$inv_qty = $_POST['inv_qty'][$i];
		$returned_qty = $_POST['returned_qty'][$i];
		$uom = $_POST["uom"][$i];

		$sql = mysqli_query($con,"INSERT INTO `prj_suplr_mat_temp`(`unique_id`, `invc_no`, `material_id`, `uom`, `inv_qty`, `rtrn_qty`, `created_on`) VALUES ('$unq','$invc_no','$mat_id','$uom','$inv_qty','$returned_qty','$created_on')");
		
		}
}else{
	$chk_cnt = count($_POST['choose_mat']);
	$unq = $_POST['unq'];
	$invc_no = $_POST['invc_no'];

	for($i = 0; $i < $chk_cnt;  $i++)
	  {
	  	$cnt_mat = $_POST['choose_mat'][$i];
	  	$mat_id = $_POST['mat_id'][$i];
		$inv_qty = $_POST['inv_qty'][$i];
		$returned_qty = $_POST['returned_qty'][$i];
		$uom = $_POST["uom"][$i];

		$sql = mysqli_query($con,"INSERT INTO `prj_suplr_rtrn_dtls`(`unique_id`, `invc_no`, `material_name`, `uom`, `invc_qty`, `rtrn_qty`) VALUES ('$unq','$invc_no','$mat_id','$uom','$inv_qty','$returned_qty')");
		
		}
}
?>