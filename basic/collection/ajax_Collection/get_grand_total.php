<?php
require_once('../../auth.php');
require_once('../../config.php');

if(isset($_POST['checked_CMC']))
  {
  	$total_basic=0;
	$total_gst=0;
	$total_amount=0;
	foreach ( $_POST['checked_CMC'] as $key => $checked_cmc_value ) 
	{
		$total_unit = $checked_cmc_value['total_unit'];
		$rate = $checked_cmc_value['rate'];
		$gst_val = $checked_cmc_value['gst_val'];
		$basic_amount = $checked_cmc_value['basic_amount'];
		$amount = $checked_cmc_value['amount'];
		$habitate = $checked_cmc_value['habitate'];

		$total_basic_val=$basic_amount;
		$total_basic=$total_basic+$total_basic_val;

		$total_gst_val=$gst_val;
		$total_gst=$total_gst+$total_gst_val;

		$total_amt_val=$amount;
		$total_amount=$total_amount+$total_amt_val;
	}

	echo $total_basic.'*'.$total_gst.'*'.$total_amount;
	
  }
?>

