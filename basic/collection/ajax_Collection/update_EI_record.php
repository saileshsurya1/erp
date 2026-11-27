<?php
require_once('../../auth.php');
require_once('../../config.php');

// echo "<pre>";
// print_r($_POST);exit;

$uniq_id = $_POST['uniq_id'];
$amt_row_id  = $_POST['temp_row_id'];
$bill_against = $_POST['bill_against_id'];
$bmsid = $_POST['bmsid'];
$proj_id = $_POST['proj_id'];
$sp_id = $_POST['sp_id'];

$rate = $_POST['rate'];
$tot_unt = $_POST['total_unit'];
$igst = $_POST['igst'];
$cgst = $_POST['cgst'];
$sgst = $_POST['sgst'];
$gst_val = $_POST['gst_val'];
$amount = $_POST['amount'];
$req_basic_pay = $_POST['req_basic_pay'];
$req_gst_pay = $_POST['req_gst_pay'];

$rcvd_amount = $_POST['rcvd_amount'];
$deduct_amount = $_POST['deduct_amount'];

$updt_bpr_ei = mysqli_query($con, "UPDATE `prj_billprint_ei` SET `approve_status`='0', `rcvd_amt`='".$rcvd_amount."', `deduct_amt`='".$deduct_amount."' WHERE `unique_id`='".$uniq_id."' ");

if ( $bill_against == '1' || $bill_against == '2' ) 
{
	$updt_amtdet_ei = mysqli_query($con, "UPDATE `prj_amt_details_ei` SET `total_unit`='".$tot_unt."', `rate`='".$rate."', `igst`='".$igst."', `cgst`='".$cgst."', `sgst`='".$sgst."', `gst_val`='".$gst_val."', `amount`='".$amount."', `basic_req_prcnt`='".$req_basic_pay."', `gst_req_prcnt`='".$req_gst_pay."' WHERE `id`='".$amt_row_id ."' AND `unique_id`='".$uniq_id."' AND `bill_against`='".$bill_against."' ");

	$dlt_ei_billPreq=$con->prepare("DELETE FROM `prj_billprint_request_ei` WHERE unique_id='".$uniq_id."' AND bill_against='".$bill_against."' AND bms_id='".$bmsid."' ");
	$dlt_ei_billPreq->execute();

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
		$complete_date = $checked_req_detl["complete_date"];
		$work_supply_val = $checked_req_detl["work_supply_val"];
		$bill_unit = $checked_req_detl["bill_unit"];

		$coll_bill_req_ei = mysqli_query($con,"INSERT INTO prj_billprint_request_ei(bms_id, dist, block, gp, village, habitate, total_site, work_complete_date, value, bill_unit, unique_id, bill_against)VALUES('".$bmsid."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$complete_date."', '".$work_supply_val."', '".$bill_unit."', '".$uniq_id."', '".$bill_against."') ");
	}

	if ( $updt_amtdet_ei && $coll_bill_req_ei ) 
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
	$updt_trial_ei = mysqli_query($con, "UPDATE `prj_amt_trial_details_ei` SET `habitate`='".$bmsid."', `total_unit`='".$tot_unt."', `rate`='".$rate."', `igst`='".$igst."', `cgst`='".$cgst."', `sgst`='".$sgst."', `gst_val`='".$gst_val."', `amount`='".$amount."', `basic_req_prcnt`='".$req_basic_pay."', `gst_req_prcnt`='".$req_gst_pay."' WHERE `id`='".$amt_row_id ."' AND `unique_id`='".$uniq_id."' AND `bill_against`='".$bill_against."' ");

	if ( $updt_trial_ei ) 
	{
		echo json_encode($uniq_id);
	}
	else
	{
		echo json_encode(2);
	}
}
?>