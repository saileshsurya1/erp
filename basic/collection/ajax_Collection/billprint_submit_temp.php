<?php
require_once('../../auth.php');
require_once('../../config.php');

// echo "<pre>";print_r($_POST);exit;
$sessionid = $_SESSION['ERP_SESS_ID'];
$project_id = $_POST['project_id'];
$subproject_id = $_POST['subproject_id'];
$bill_against = $_POST['bill_against'];
$bill_from = $_POST['billing_frm'];

if ( $_POST['uniq_id_further'] !='' ) {
	$unique = $_POST['uniq_id_further'];
}else{
	$dlt_amt_dtls = $con->prepare("DELETE FROM prj_amt_details_temp WHERE project_id='".$project_id."' AND sub_proj_id='".$subproject_id."' AND billing_from='".$bill_from."'");

	$dlt_amt_dtls->execute();

	$dlt_amt_dtls1 = $con->prepare("DELETE FROM prj_billprint_request_temp WHERE project_id='".$project_id."' AND sub_proj_id='".$subproject_id."' AND billing_from='".$bill_from."'");

	$dlt_amt_dtls1->execute();

	$unique = date("YmdHis");
}

if ( ($bill_against == '1' || $bill_against == '2') && isset($_POST['checked_BM']) ) {

	foreach ( $_POST['checked_BM'] as $key => $checked_BM_value ) {
		$BM_id = $checked_BM_value['BM_id'];
		$BM_desc = addslashes(html_entity_decode($checked_BM_value['BM_desc']));
		$BM_total_unit = $checked_BM_value['BM_total_unit'];
		$BM_rate = $checked_BM_value['BM_rate'];
		$BM_igst = $checked_BM_value['BM_igst'];
		$BM_cgst = $checked_BM_value['BM_cgst'];
		$BM_sgst = $checked_BM_value['BM_sgst'];
		$BM_gst_val = $checked_BM_value['BM_gst_val'];
		$BM_amount = $checked_BM_value['BM_amount'];
		$Basic_raise_id = $checked_BM_value['Basic_raise_id'];

		$get_bill_percent = mysqli_query($con,"SELECT billing_per FROM prj_bms_billing WHERE id='".$Basic_raise_id."' ");
		$res_bill_percent = mysqli_fetch_object($get_bill_percent);

		$bill_percent = $res_bill_percent->billing_per;

		$collec_amt_temp = mysqli_query($con,"INSERT INTO prj_amt_details_temp(bms_id, unique_id, bms_desc, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_id, project_id, sub_proj_id, bill_against, billing_from, basic_percent, created_by) VALUES('".$BM_id."', '".$unique."', '".$BM_desc."', '".$BM_total_unit."', '".$BM_rate."', '".$BM_igst."', '".$BM_cgst."', '".$BM_sgst."', '".$BM_gst_val."', '".$BM_amount."', '".$Basic_raise_id."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$bill_percent."', '".$sessionid."' ) ");
	}

	if ($collec_amt_temp) {

		foreach ( $_POST['checked_req_detl'] as $key => $checked_req_detl ) {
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
			$basic_raise_id = $checked_req_detl["basic_raise_id"];

			$get_bill_percent = mysqli_query($con,"SELECT billing_per FROM prj_bms_billing WHERE id='".$basic_raise_id."' ");
			$res_bill_percent = mysqli_fetch_object($get_bill_percent);
			$bill_percent = $res_bill_percent->billing_per;

			$coll_bill_req_temp = mysqli_query($con,"INSERT INTO prj_billprint_request_temp(bms_id, dist, block, gp, village, habitate, total_site, value, bill_unit, unique_id, project_id, sub_proj_id, bill_against, billing_from, basic_raise_id, basic_percent, created_by)VALUES('".$bmsid."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitname."', '".$quantity."', '".$work_supply_val."', '".$bill_unit."', '".$unique."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$basic_raise_id."', '".$bill_percent."', '".$sessionid."') ");
		}
	}

	if ( $collec_amt_temp && $coll_bill_req_temp ) {
		echo json_encode($unique);
	}else{
		echo json_encode(2);
	}
}

if ( $bill_against == '3' && isset($_POST['checked_trail']) ) {

	foreach ( $_POST['checked_trail'] as $key => $checked_trail ){
		// echo "<pre>";
		// print_r($checked_trail);
		$distid = $checked_trail["dist_trail"];
		$blockid = $checked_trail["block_trial"];
		$gpid = $checked_trail["gp_trial"];
		$vllgid = $checked_trail["village_trial"];
		$habitate = $checked_trail["habitate_trial"];
		$rate_trial = $checked_trail["rate_trial"];
		$entered_unit = $checked_trail["entered_unit"];
		$tax_amount = $checked_trail["tax_amount_trail"];
		$igst = $checked_trail["igst_trial"];
		$cgst = $checked_trail["cgst_trial"];
		$sgst = $checked_trail["sgst_trial"];
		$gst_val = $checked_trail["gst_val_trial"];
		$amount = $checked_trail["amount_trial"];
		$basic_raise_prcnt = $checked_trail['basic_raise_prcnt'];

		$trial_temp = mysqli_query($con,"INSERT INTO prj_amt_trial_details_temp(unique_id, dist, block, gp, village, habitate, total_unit, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt, project_id, sub_proj_id, bill_against, billing_from, created_by) VALUES('".$unique."', '".$distid."', '".$blockid."', '".$gpid."', '".$vllgid."', '".$habitate."', '".$entered_unit."', '".$rate_trial."', '".$igst."', '".$cgst."', '".$sgst."', '".$gst_val."', '".$amount."', '".$basic_raise_prcnt."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$sessionid."')");
	}

	if ( $trial_temp ) {
		echo json_encode($unique);
	}else{
		echo json_encode(2);
	}
}
?>

