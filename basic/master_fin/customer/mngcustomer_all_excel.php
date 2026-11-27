<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'Manage_customer_All.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Bene ID." ,"Primary Contact", "Company Name", "Type", "Sub Type", "Customer Work Phone", "customer phone number", "GST Treatment", "Created By", "Created On", "Customer Type", "Customer Email", "Designation", "Department", "Website", "Place Of Supply", "Tax Preference", "GSTIN / UIN", "PAN", "TAN", "Exemption Reason", "Billing Attention", "Billing Country", "Billing Address", "Billing City", "Billing State", "Billing Zip", "Billing Phone", "Billing Fax", "Shipping Attention", "Shipping Country", "Shipping Address", "Shipping City", "Shipping State", "Shipping Zip Code", "Shipping Phone", "Shipping Fax", "Lead Status", "Status", "Status Details");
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

			$hstg_nm = "stage_no";
			$dtlsapprovercol = "created_by";
			$orgn_id = "";
			$group_id_nm = "";
			$group_id = "";

			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
			$approver_array[] = $employeeid;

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

			if ($cust_type == 'pending') {
				$approver_values = explode(',', $approver_array[0]);
				if (in_array($sessionid, $approver_values)) {
					$data = array($i, "ERPCUS_" . $refid, $fetch->prmcontnm, $fetch->typenm, $fetch->companynm, $fetch->subtypenm, $fetch->workph, $fetch->mobileno, $fetch->gsttreat, getAllemployeedetails($con, $fetch->created_by, true), $dts, $fetch->cstmrtype, $fetch->cusmail, $fetch->dsgntn, $fetch->dprtmnt, $fetch->website, $fetch->supplyplace, $fetch->taxprefer, $fetch->gstin, $fetch->pan, $fetch->tan, $fetch->exmrsn, $fetch->bilattn, $fetch->bilcntry, $fetch->biladd, $fetch->bilcity, $fetch->bilstte, $fetch->bilzip, $fetch->bilphone, $fetch->bilfax, $fetch->shpattn, $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shpstte, $fetch->shpzip,  $fetch->shpphone, $fetch->shpfax, $leadBTN, $status, $data);
					fputcsv($file, $data);
					$i++;
				}
			} else {
				$data = array($i, "ERPCUS_" . $refid, $fetch->prmcontnm, $fetch->typenm, $fetch->companynm, $fetch->subtypenm, $fetch->workph, $fetch->mobileno, $fetch->gsttreat, getAllemployeedetails($con, $fetch->created_by, true), $dts, $fetch->cstmrtype, $fetch->cusmail, $fetch->dsgntn, $fetch->dprtmnt, $fetch->website, $fetch->supplyplace, $fetch->taxprefer, $fetch->gstin, $fetch->pan, $fetch->tan, $fetch->exmrsn, $fetch->bilattn, $fetch->bilcntry, $fetch->biladd, $fetch->bilcity, $fetch->bilstte, $fetch->bilzip, $fetch->bilphone, $fetch->bilfax, $fetch->shpattn, $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shpstte, $fetch->shpzip,  $fetch->shpphone, $fetch->shpfax, $leadBTN, $status, $data);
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
