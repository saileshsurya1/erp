<?php
require_once('../../auth.php');
require_once('../../config.php');

/*echo "<pre>";print_r($_POST);exit;*/
$sessionid = $_SESSION['ERP_SESS_ID'];
$uniq_id = $_POST['uniq_id'];
$temp_row_id = $_POST['temp_row_id'];
$bill_against = $_POST['bill_against_id'];
$bmsid = $_POST['bmsid'];
$proj_id = $_POST['proj_id'];
$sp_id = $_POST['sp_id'];
$bill_frm = $_POST['bill_frm'];

$rate = $_POST['rate'];
$tot_unt = $_POST['total_unit'];
$igst = $_POST['igst'];
$cgst = $_POST['cgst'];
$sgst = $_POST['sgst'];
$gst_val = $_POST['gst_val'];
$amount = $_POST['amount'];

$basic_raise_id = $_POST['basic_raise'];

$get_bill_percent = mysqli_query($con,"SELECT billing_per FROM prj_bms_billing WHERE id='".$basic_raise_id."' ");
$res_bill_percent = mysqli_fetch_object($get_bill_percent);

$bill_percent = $res_bill_percent->billing_per;


if ( $bill_against == '1' || $bill_against == '2' ) 
{
	$updt_amtdet_temp = mysqli_query($con, "UPDATE `prj_amt_details_temp` SET `total_unit`='".$tot_unt."', `rate`='".$rate."', `igst`='".$igst."', `cgst`='".$cgst."', `sgst`='".$sgst."', `gst_val`='".$gst_val."', `amount`='".$amount."', `basic_raise_id`='".$basic_raise_id."' WHERE `id`='".$temp_row_id."' AND `unique_id`='".$uniq_id."' AND `bill_against`='".$bill_against."' ");

	$dlt_temp_billPreq=$con->prepare("DELETE FROM `prj_billprint_request_temp` WHERE unique_id='".$uniq_id."' AND bill_against='".$bill_against."' AND bms_id='".$bmsid."' AND project_id='".$proj_id."' AND sub_proj_id='".$sp_id."' ");
	$dlt_temp_billPreq->execute();

	foreach ( $_POST['checked_req_detl'] as $key => $checked_req_detl ) 
	{
		// echo "<pre>";
		// print_r($value);

		$distid = $checked_req_detl["dist_id"];
		$blockid = $checked_req_detl["block_id"];
		$gpid = $checked_req_detl["gpid"];
		$vllgid = $checked_req_detl["vllgid"];
		$habitname = $checked_req_detl["habitname"];
		$bmsid = $checked_req_detl["bmsid"];
		$quantity = $checked_req_detl["quantity"];
		$work_supply_val = $checked_req_detl["work_supply_val"];
		$bill_unit = $checked_req_detl["bill_unit"];

		$coll_bill_req_temp = mysqli_query($con,"INSERT INTO prj_billprint_request_temp(bms_id, dist, block, gp, village, habitate, total_site, value, bill_unit, unique_id, basic_raise_id, basic_percent, project_id, sub_proj_id, bill_against, billing_from, created_by)VALUES('".$bmsid."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$work_supply_val."', '".$bill_unit."', '".$uniq_id."', '".$basic_raise_id."', '".$bill_percent."', '".$proj_id."', '".$sp_id."', '".$bill_against."', '".$bill_frm."', '".$sessionid."') ");
	}

	if ( $updt_amtdet_temp && $coll_bill_req_temp ) 
	{
		echo json_encode($uniq_id);
	}
	else
	{
		echo json_encode(2);
	}

}

if ( $bill_against == '3' )
{
	$updt_trial_temp = mysqli_query($con, "UPDATE `prj_amt_trial_details_temp` SET `habitate`='".$bmsid."', `total_unit`='".$tot_unt."', `rate`='".$rate."', `igst`='".$igst."', `cgst`='".$cgst."', `sgst`='".$sgst."', `gst_val`='".$gst_val."', `amount`='".$amount."', `basic_raise_prcnt`='".$basic_raise_id."' WHERE `id`='".$temp_row_id."' AND `unique_id`='".$uniq_id."' AND `bill_against`='".$bill_against."' ");

	if ( $updt_trial_temp ) 
	{
		echo json_encode($uniq_id);
	}
	else
	{
		echo json_encode(2);
	}
}
?>