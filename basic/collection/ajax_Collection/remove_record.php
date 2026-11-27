<?php
require_once('../../auth.php');
require_once('../../config.php');

// echo "<pre>";
// print_r($_POST);

if ( $_POST['type'] == 'new_temp' || $_POST['type'] == 'old_temp' ) 
{
	if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
	{

		$dlt_temp_billPreq=$con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$_POST['uniq_id']."'  AND bill_against='".$_POST['bill_agnst']."' AND bms_id='".$_POST['bmsid']."' ");
		$dlt_temp_billPreq->execute();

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

if ( $_POST['type'] == 'real_rec') 
{
	if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
	{

		$dlt_billPreq=$con->prepare("DELETE FROM prj_billprint_request WHERE unique_id='".$_POST['uniq_id']."'  AND bill_against='".$_POST['bill_agnst']."' AND bms_id='".$_POST['bmsid']."' ");
		$dlt_billPreq->execute();

		$dlt_row=$con->prepare("DELETE FROM prj_amt_details WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
	}

	if ( $_POST['bill_agnst'] == '3' ) 
	{
		$dlt_row=$con->prepare("DELETE FROM prj_amt_trial_details WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
	}

	if ( $dlt_row->execute() ) 
	{
		echo json_encode($_POST['uniq_id']);
	}
	else
	{
		echo json_encode(2);
	}
}

if ( $_POST['type'] == 'EI') 
{
	if ( $_POST['bill_agnst'] == '1' || $_POST['bill_agnst'] == '2' ) 
	{

		$dlt_billPreq=$con->prepare("DELETE FROM prj_billprint_request_ei WHERE unique_id='".$_POST['uniq_id']."'  AND bill_against='".$_POST['bill_agnst']."' AND bms_id='".$_POST['bmsid']."' ");
		$dlt_billPreq->execute();

		$dlt_row=$con->prepare("DELETE FROM prj_amt_details_ei WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
	}

	if ( $_POST['bill_agnst'] == '3' ) 
	{
		$dlt_row=$con->prepare("DELETE FROM prj_amt_trial_details_ei WHERE unique_id='".$_POST['uniq_id']."' AND id='".$_POST['temp_row_id']."' AND bill_against='".$_POST['bill_agnst']."'");
	}

	if ( $dlt_row->execute() ) 
	{
		echo json_encode($_POST['uniq_id']);
	}
	else
	{
		echo json_encode(2);
	}
}
?>