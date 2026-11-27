<?php
require_once('../../auth.php');
require_once('../../config.php');

/*echo "<pre>";
print_r($_POST);exit;*/
if ( isset($_POST['bill_type']) && $_POST['bill_type'] == 'PI') 
{
	if(isset($_POST['old_rec']) && $_POST['old_rec']=='old_rec'){

		if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
		{

			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_details WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $_POST['bill_agnst'] == '3' ) 
		{
			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_trial_details WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $dlt_temp_row->execute() ) 
		{
			echo json_encode($_POST['uniq_id']);
		}
		else
		{
			echo json_encode(2);
		}

	}else{

		if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
		{

			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $_POST['bill_agnst'] == '3' ) 
		{
			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $dlt_temp_row->execute() ) 
		{
			echo json_encode($_POST['uniq_id']);
		}
		else
		{
			echo json_encode(2);
		}
		
	}
}


if ( isset($_POST['bill_type']) && $_POST['bill_type'] == 'EI') 
{
	if(isset($_POST['old_rec']) && $_POST['old_rec']=='old_rec'){

		if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
		{

			$dlt_row=$con->prepare("DELETE FROM prj_amt_details_ei WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $_POST['bill_agnst'] == '3' ) 
		{
			$dlt_row=$con->prepare("DELETE FROM prj_amt_trial_details_ei WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."'");
		}

		if ( $dlt_row->execute() ) 
		{
			echo json_encode($_POST['uniq_id']);
		}
		else
		{
			echo json_encode(2);
		}

	}else{

		if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
		{

			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $_POST['bill_agnst'] == '3' ) 
		{
			$dlt_temp_row=$con->prepare("DELETE FROM prj_amt_trial_details_temp WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
		}

		if ( $dlt_temp_row->execute() ) 
		{
			echo json_encode($_POST['uniq_id']);
		}
		else
		{
			echo json_encode(2);
		}
		
	}
}
?>