<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'mngcustomer_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Bene ID.", "Primary Contact", "Company Name", "Sub Type", "Customer Work Phone", "GST Treatment", "GSTIN / UIN", "Created By", "Created On", "Lead Status", "Status", "Status Details");
// santosh
$maxApprover    = getmaxapprover($con, "fin_customers_history_details", "created_by", "fin_cust_id", "act_status", "stage_no");
$column_headers = array_merge($column_headers, getApprovalCsvHeaders($maxApprover));
// end
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$cust_type = $_POST['cust_type'];
$_SESSION['pgNum'] = $page;
$_SESSION['cust_type'] = $cust_type;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngcustomer") {
	$url = "master_fin/customer/mngcustomer.php";
	$menuid = getMenuById($con, $url);

	if ($total_data > 0) {
		$i = 1;
		// santosh new modification
		$maxStage = getmaxStage($con, "fin_customers_history_details", "stage_no");
		// end santosh
		while ($fetch = mysqli_fetch_object($statement)) {

			$stat = $fetch->cust_status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->created_on;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));
			$table = "fin_customers_history_details";
			$fieldname = "fin_cust_id";
			$refid = $fetch->id;
			$refcolmn = "act_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$project_id = '';
			$subproj_id = '';
			$request_amount = '';
			$approver_array = [];
			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
			$approver_array[] = $employeeid;

			$hstg_nm = "stage_no";
			$dtlsapprovercol = "created_by";
			$orgn_id = "";
			$group_id_nm = "";
			$group_id = "";

			if ($stat == 0) {
				$status = 'Request Raised';
				$color = 'color:orange';
			} else {
				$getfield = "remarks";
				$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
				$color = 'color:green';
			}
			if ($stat == 0 || $stat == 2) {
				$data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refcolmn, $dtlsapprovercol, 'id', $refid, $hstg_nm, $orgn_id, $group_id_nm, $group_id, 'fin_customers', 'cust_status', 'stage_no');
				$color1 = 'color:Red';
			} else {
				$data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
				$color1 = 'color:Green';
			}

			//used for lead status
			$get_leadStat = mysqli_query($con, "SELECT `contact` FROM `customer_login` WHERE `contact`='$fetch->workph'");
			$lead_cunt = mysqli_num_rows($get_leadStat);
			if ($fetch->cust_status == 1) {
				if ($lead_cunt > 0) {
					$leadBTN = "Linked";
				} else {
					$leadBTN = 'Link to lead';
				}
			} else {
				$leadBTN = "Not Yet Approved";
			}

			// santosh new modification
			$approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'created_at', $refid);
			$approvalData   = getApprovalCsvData($approver_array, $maxApprover);
			// end

			if ($cust_type == 'pending') {
				$approver_values = explode(',', $approver_array[0]);
				if (in_array($sessionid, $approver_values)) {
					$data = array($i, "ERPCUS_" . $refid, $fetch->prmcontnm, $fetch->companynm, $fetch->subtypenm, $fetch->workph, $fetch->gsttreat, $fetch->gstin, getAllemployeedetails($con, $fetch->created_by, true), $dts, $leadBTN, $status, $data);
					$data = array_merge($data, $approvalData);
					fputcsv($file, $data);
					$i++;
				}
			} else {
				$data = array($i, "ERPCUS_" . $refid, $fetch->prmcontnm, $fetch->companynm, $fetch->subtypenm, $fetch->workph, $fetch->gsttreat, $fetch->gstin, getAllemployeedetails($con, $fetch->created_by, true), $dts, $leadBTN, $status, $data);
				$data = array_merge($data, $approvalData);
				fputcsv($file, $data);
				$i++;
			}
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
