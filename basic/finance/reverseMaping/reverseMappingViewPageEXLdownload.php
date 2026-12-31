<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
	session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
	$qry = "SELECT $fieldname FROM $table WHERE $where ";
	$result = $con->query($qry);
	if ($result->num_rows > 0) {
		while ($row = $result->fetch_assoc()) {
			$fieldname = $row[$fieldname];
		}
		return $fieldname;
	}
}

$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['payrq']) && isset($_GET['allpay']) && isset($_GET['revmpId'])) {
	$payrqId = $_GET['payrq'];
	$allpayid = $_GET['allpay'];
	$revmpId_get = $_GET['revmpId'];
} else {
	echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}

$headtype = shownamefromidAlt($con, 'othrhead', 'fin_payment_request_others', "payreq_id='$payrqId'");
if ($headtype == '2') {
	$sub_table = 'prj_vendor';
	$columnNm = 'vendor_name';
	$toShow = 'Vendor Name';
	$toShow2 = 'Job Order No.';
} elseif ($headtype == '1') {
	$sub_table = 'prj_supplier';
	$columnNm = 'supplier_name';
	$toShow = 'Supplier Name';
	$toShow2 = 'PO Number';
} elseif ($headtype == '73') {
	$sub_table = 'prj_creditor';
	$columnNm = 'companynm';
	$toShow = 'Rent Vendor';
	$toShow2 = 'Rent EMI Code';
} elseif ($headtype == '160') {
	$sub_table = 'prj_optr_master';
	$columnNm = 'operatorname';
	$toShow = 'Operator Name';
	$toShow2 = 'Operator EMI Code';
}

$vnqr = mysqli_query($con, "SELECT x.*, y.*, a.organisation, b.pname, c.spname, d.fullname, e.subtypenm, f.$columnNm FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN $sub_table f ON (y.prtclr = f.id) LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id WHERE x.payreq_status = '1' AND y.othrhead='$headtype' AND x.id ='$allpayid'  AND x.pay_request_id = '$payrqId'");

$fthvndrs = mysqli_fetch_object($vnqr);

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="Reverse_Mapping_Details.csv"');

$output = fopen('php://output', 'w');

// Header Section
fputcsv($output, ["Other Payment Request Details"]);
fputcsv($output, ["Payment Request No.", "Request Amount", "Request By", "Created On", "Organisation Name", "Project Name", "Sub-Project Name"]);
fputcsv($output, [$fthvndrs->pr_num, $fthvndrs->payreq_amt, $fthvndrs->fullname, date('d-m-Y', strtotime($fthvndrs->payreq_dt)), $fthvndrs->organisation ?: 'Not Available', $fthvndrs->pname, $fthvndrs->spname]);
fputcsv($output, ["PFR Responsible Person", "PFR Completion Time", "Head Name", "Particular Name"]);
fputcsv($output, [shownamefromidAlt($con, "fullname", "mstr_emp", "id={$fthvndrs->res_person}"), date('d-m-Y', strtotime($fthvndrs->pfr_comp_time)), $fthvndrs->subtypenm, $fthvndrs->$columnNm]);
fputcsv($output, []);

// Approval Trail
fputcsv($output, ["Approval Trail - Other Payment Request"]);
fputcsv($output, ["Sl.NO", "Stage Remark", "Action By", "Message/Instructions", "Date", "Time"]);
$i = 1;
$msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payrqId' ORDER BY x.id ASC");
while ($getmsg = mysqli_fetch_object($msgqr)) {
	$date = date('d-m-Y', strtotime($getmsg->created_on));
	$time = date('h:i A', strtotime($getmsg->created_on));
	fputcsv($output, [$i++, $getmsg->stage_remark ?: 'Not Available', $getmsg->fullname, $getmsg->reqaprvlmsg, $date, $time]);
}
fputcsv($output, []);

// Reverse Mapping Details
$sqlREvmap = mysqli_query($con, "SELECT x.*, d.fullname, f.$columnNm FROM `fin_reversMappingsp` x LEFT JOIN $sub_table f ON (x.prtclrId = f.id) LEFT JOIN mstr_emp d ON x.createdBy = d.id WHERE x.id='$revmpId_get' AND x.allpayid = '$allpayid' AND x.payrqId ='$payrqId'");
$rowRevmap = mysqli_fetch_object($sqlREvmap);
fputcsv($output, ["Reverse Mapping Details"]);
fputcsv($output, ["Request No.", "Created By", "Created On", "Reverse Mapping Amount", "$toShow"]);
fputcsv($output, [$rowRevmap->revmap_pr_num, $rowRevmap->fullname, date("d-m-Y H:i:s", strtotime($rowRevmap->createdDt)), $rowRevmap->payreq_amt, $rowRevmap->$columnNm]);
fputcsv($output, []);
$isRequired = $rowRevmap->isRequired;
if ($isRequired != '0') {
	$headers = ["$toShow2", "$toShow2 Value", "Total Paid", "Total Inprocess", "Balance"];
	if ($headtype == '73' || $headtype == '160') {
		$headers[] = "Payment Type";
	}
	$headers[] = "Request Amount";
	fputcsv($output, $headers);

	$sqlDetls = mysqli_query($con, "SELECT * FROM `fin_reversMapping_dtlsp` WHERE revmapId ='$revmpId_get'");
	$totalMappingAmount = 0;
	while ($rowRevmapdtls = mysqli_fetch_object($sqlDetls)) {
		$PaymentType = ($rowRevmapdtls->rentEmiType == '1') ? 'Full' : 'Partial';
		$totalMappingAmount += $rowRevmapdtls->mapping_amount;
		$rowData = [
			$rowRevmapdtls->mapto_no,
			$rowRevmapdtls->mapto_no_value,
			$rowRevmapdtls->mapto_no_totpaid_value,
			$rowRevmapdtls->mapto_no_tot_inproces,
			$rowRevmapdtls->mapto_no_Cl_blnc
		];

		if ($headtype == '73' || $headtype == '160') {
			$rowData[] = $PaymentType;
		}

		$rowData[] = $rowRevmapdtls->mapping_amount;

		fputcsv($output, $rowData);
	}
	fputcsv($output, ["Grand Total Mapping Amount", "", "", "", "", $totalMappingAmount]);
	fputcsv($output, []);
}
fputcsv($output, ["Reverse Mapping Approval Trail"]);
fputcsv($output, ["Sl.NO", "Stage Remark", "Action By", "Message/Instructions", "Date", "Time", "IP Address"]);
$i = 1;
$revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_reversMappingsp_history` x, `mstr_emp` y WHERE x.`CreatedBy`=y.`id` AND x.`revmapId`='$rowRevmap->id' ORDER BY x.id ASC");
while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
	$date = date('d-m-Y', strtotime($row89->createdDt));
	$time = date('h:i A', strtotime($row89->createdDt));
	fputcsv($output, [$i++, $row89->remark ?: 'Not Available', $row89->fullname, $row89->descp, $date, $time, $row89->ip_address]);
}

fclose($output);
exit();
