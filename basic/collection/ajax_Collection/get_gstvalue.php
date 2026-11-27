<?php require_once('../../config.php'); ?>

<?php

if ( $_POST['tax_amnt']!='' ) 

{

	$tax_amnt = $_POST['tax_amnt'];



	if(isset($_REQUEST['igst_val']))

	{

		$igst_id = $_REQUEST['igst_val'];



		//echo $igst_id;

		$sql_igst = mysqli_query($con,"SELECT `intstrate` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output' AND id='$igst_id' ");

		$fetch_igst = mysqli_fetch_object($sql_igst);



		$igst_value = $fetch_igst->intstrate;



		$gst_value = ($tax_amnt * $igst_value / 100) ;

		$gst_value = number_format((float)$gst_value, 2, '.', '');



		echo $gst_value.'*'.$igst_value;

	}



	if(isset($_REQUEST['cgst_val']) )

	{

		

		$cgst_id = $_REQUEST['cgst_val'];



		$sql_cgst = mysqli_query($con,"SELECT `id`,`intstrate` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output' AND id='$cgst_id' ");

		$fetch_cgst = mysqli_fetch_object($sql_cgst);



		$cgst_value = ( $sql_cgst->num_rows>0 ) ? $fetch_cgst->intstrate : 0 ;



		$sql_sgst = mysqli_query($con,"SELECT * FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output' AND intstrate='$cgst_value' ");		

		$fetch_sgst = mysqli_fetch_object($sql_sgst);



		$sgst_id = $fetch_sgst->id;

		$sgst_value = ( $sql_sgst->num_rows>0 ) ? $fetch_sgst->intstrate : 0 ;



		$gst_value = ($tax_amnt * ($cgst_value + $sgst_value) / 100) ;//gst value

		$gst_value =  number_format((float)$gst_value, 2, '.', '');

		$CS = $cgst_value + $sgst_value;



		echo $gst_value.'*'.$sgst_id.'*'.$CS;

	}

	

}

else

{

	echo 0;

}

?>