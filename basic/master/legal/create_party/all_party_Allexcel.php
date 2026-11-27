<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'party_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Party Type", "Party Name", "Responsible Person", "Govt. Id No", "Phone No", "Email Id", "Address", "Created By", "Creation Date", "Party Description", "Is he our exting party", "Creditor Type", "Creditor Name", "Status", "Status Details");

$hist_table = "leg_create_party_history_dtls";
$hist_ref = "crt_prty_id";
$hist_status = "check_status";
$hist_stage = "stage_no";
$hist_action_by = "created_by";

$maxApprover = getmaxapprover($con, $hist_table, $hist_action_by, $hist_ref, $hist_status, $hist_stage);
$approvalHeading = getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers, $approvalHeading);

fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "crt_prty") {
	$url = "master/legal/create_party/approve_party_type.php?create_type=pending";
	$menuid = getMenuById($con, $url);

	if ($total_data > 0) {
		$i = 1;

		$tender = '';
		$status = '';

		while ($fetch = mysqli_fetch_object($statement)) {
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->created_on;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));
			$dtntm = explode(" ", $dt1);
			if ($dt == '') {
				$dtc = "Not available";
			} else {
				$dts = date($datefomat, strtotime($dt));
			}
			$histry_dtls = "leg_create_party_history_dtls";
			$refcol_nm = "crt_prty_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$project_id = '';
			$subproj_id = '';
			$request_amount = '';
			$tblid = "id";
			$approver_array = [];
			$dtlsapprovercol = "created_by";
			$hstg_nm = "stage_no";

			if ($stat == 0) {
				$status = 'Request Raised';
				$color = 'color:orange';
			} else {
				$getfield = "remarks";
				$status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $refcolmn);
				$color = 'color:green';
			}
			if ($stat == 0 || $stat == 2) {
				$data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
				$color1 = 'color:Red';
			} else {
				$data = statuswithother($con, 'leg_create_party_history_dtls', 'crt_prty_id', $refid, $stat, 'created_by', 'check_status');
				$color1 = 'color:Green';
			}
			if ($fetch->existing_prty == 'yes') {
				$sql = mysqli_query($con, "SELECT x.`id`, x.`creditor_type`, y.`subtypenm` FROM `leg_create_party` x INNER JOIN `fin_grouping_subtype` y ON x.`creditor_type` = y.`id` WHERE x.`id` = $refid");
				$qry = mysqli_fetch_object($sql);
				$crdtr_type = $qry->subtypenm;
			} else {
				$crdtr_type = 'Not Available';
			}

			if ($crdtr_type == 'MATERIAL SUPPLIER') {
				$party_query = mysqli_query($con, "SELECT x.`id`, x.`creditor_type`, y.`supplier_name` FROM `leg_create_party` AS x LEFT JOIN `prj_supplier` y ON x.`creditor_type` = y.`id` WHERE x.`id` = $refid");
				$fthplc = mysqli_fetch_object($party_query);
				$crdtr_nm = $fthplc->supplier_name;
			} elseif ($type == 'WORK VENDOR') {
				$party_query = mysqli_query($con, "SELECT x.`id`, x.`creditor_type`, y.`vendor_name` FROM `leg_create_party` AS x LEFT JOIN `prj_vendor` y ON x.`creditor_type` = y.`id` WHERE x.`id` = $refid");
				$fthplc = mysqli_fetch_object($party_query);
				$crdtr_nm = $fthplc->vendor_name;
			} elseif ($type == 'TRANSPORTER') {
				$party_query = mysqli_query($con, "SELECT x.`id`, x.`creditor_type`, y.`transport_person` FROM `leg_create_party` AS x LEFT JOIN `prj_transport` y ON x.`creditor_type` = y.`id` WHERE x.`id` = $refid");
				$fthplc = mysqli_fetch_object($party_query);
				$crdtr_nm = $fthplc->transport_person;
			} else {
				$party_query = mysqli_query($con, "SELECT x.`id`, x.`creditor_type`, y.`prmcontact` FROM `leg_create_party` AS x LEFT JOIN `prj_creditor` y ON x.`creditor_type` = y.`id` WHERE x.`id` = $refid");
				$fthplc = mysqli_fetch_object($party_query);
				$crdtr_nm = $fthplc->prmcontact;
			}

			$lineData = array($i, $fetch->party_type, $fetch->party_name, $fetch->rspnsble_prsn, $fetch->gvtId_no, $fetch->phone_no, $fetch->prty_email_id, $fetch->prty_addrss, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $fetch->prty_dscrption, $fetch->existing_prty, $crdtr_type, $crdtr_nm, $status, $data);

			$approver_delay_array = getApprover_delay($con, $hist_table, $hist_ref, $hist_status, $hist_stage, $hist_action_by, 'created_on', $refid);
			$approvalData = getApprovalCsvData($approver_delay_array, $maxApprover);
			$lineData = array_merge($lineData, $approvalData);

			fputcsv($file, $lineData);
			$i++;
		}
	}
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();