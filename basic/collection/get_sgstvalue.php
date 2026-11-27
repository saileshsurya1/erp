<?php 
require_once('../config.php'); 
if(isset($_REQUEST['cgst']))
  {
	$cgst = $_REQUEST['cgst'];
	
	//echo $igst_id;
 $sql_cgst = "SELECT `intstrate` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output' AND id='$cgst'";
	$res = mysqli_query($con,$sql_cgst);
	$fetch_cgst = mysqli_fetch_object($res);
	$csgt_value = $fetch_cgst->intstrate;
	//echo $isgt_value;

	$sql_cgsts = "SELECT `id` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output' AND intstrate='$csgt_value'";
	$ress = mysqli_query($con,$sql_cgsts);
	$fetch_cgsts = mysqli_fetch_object($ress);
	echo $sgst_value = $fetch_cgsts->id;
	
  }

?>
