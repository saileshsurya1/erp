<?php require_once('../config.php'); ?>
<?php
if(isset($_REQUEST['igst_val']))
{
	$igst_id = $_REQUEST['igst_val'];
	$total_unit = $_REQUEST['tunit'];
	$rate = $_REQUEST['rate_vlu'];
	//echo $igst_id;
	$sql_igst = "SELECT `intstrate` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output' AND id='$igst_id'";
	$res = mysqli_query($con,$sql_igst);
	$fetch_igst = mysqli_fetch_object($res);
	$isgt_value = $fetch_igst->intstrate;
	//echo $isgt_value;
	$gst_value = $rate * $total_unit * $isgt_value / 100;
	//echo $gst_value;
	$gst_value =  round($gst_value,2);
	$amount = ($total_unit * $rate) + $gst_value;
	//echo $amount;
	echo $gst_value.'*'.$amount;
  }

if(isset($_REQUEST['cgst_val']) )
{
	
	$cgst_id = $_REQUEST['cgst_val'];
    $sql = "SELECT `intstrate` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output' AND id='$cgst_id'";
	$get_res = mysqli_query($con,$sql);
	$fetch_rescgst = mysqli_fetch_object($get_res);
	$cgstvalue = $fetch_rescgst->intstrate;
	//echo $isgt_value;

	$sql_sgstsid = "SELECT `id` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output' AND intstrate='$cgstvalue'";
	$get_ress = mysqli_query($con,$sql_sgstsid);
	$fetch_ressgsts = mysqli_fetch_object($get_ress);
	 $sgst_value = $fetch_ressgsts->id;




	$sgst_id = $sgst_value;
	$total_unit = $_REQUEST['tunit'];
	$rate = $_REQUEST['rate_vlu'];

	$sql_cgst = "SELECT intstrate FROM fin_gst_slab WHERE taxtyp='Central' AND iotyp='Output' AND id='$cgst_id'";
	$res1 = mysqli_query($con,$sql_cgst);
	$fetch_cgst = mysqli_fetch_object($res1);//cgst value
	if(isset($fetch_cgst->intstrate))
	{
	$cgst_value = $fetch_cgst->intstrate;//getting cgst value
  }else{
	$cgst_value = 0;
}
$sql_sgst = "SELECT intstrate FROM fin_gst_slab WHERE taxtyp='State' AND iotyp='Output' AND id='$sgst_id'";
	$res2 = mysqli_query($con,$sql_sgst);
	$fetch_sgst = mysqli_fetch_object($res2);//sgst value
	if(isset($fetch_sgst->intstrate)){

		$sgst_value = $fetch_sgst->intstrate;//getting sgst value
	}else{
		$sgst_value = 0;
	}
	
	$total_unit = $_REQUEST['tunit'];
	$rate = $_REQUEST['rate_vlu'];
	$gst_value = $rate * $total_unit * ($cgst_value + $sgst_value) / 100;//gst value
	$gst_value =  round($gst_value,2);
	$amount = ($total_unit * $rate) + $gst_value;//getting amount
	echo $gst_value.'*'.$amount.'*'.$sgst_id;
}
?>