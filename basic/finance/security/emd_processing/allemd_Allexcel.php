<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'allemd_Allexcel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "EMD Id", "Organisation", "Prepared Date", "Date", "Amount", "State", "Prepared By", "Department", "Tender", "Status", "Status Details", "Security Type", "Amount", "Amount Used", "Total Amount Used");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$emd_type = $_POST['emd_type'];
$_SESSION['emd_type'] = $emd_type;
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngemd") {
	$url = "finance/security/emd_processing/allemd.php";
	$menuid = getMenuById($con, $url);

	if ($total_data > 0) {
		$i = 1;

		$tender = '';
		$status = '';

		while ($fetch = mysqli_fetch_object($statement)) {
			$stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->emdpreprd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));
			$dt2 = $fetch->emdd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dtd = date($datefomat, strtotime($dt2));
			$table = "fin_emd_enquiry_msgs";
			$fieldname = "emd_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$project_id = '';
			$subproj_id = '';
			$request_amount = '';
			$approver_array = [];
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
				$data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
				$color1 = 'color:Red';
			} else {
				$data = statuswithother($con, 'fin_emd_enquiry_msgs', 'emd_id', $fetch->id, $stat, 'created_by');
				$color1 = 'color:Green';
			}

			$slctapnd = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$fetch->id'");
			$fetchbgap = mysqli_fetch_object($slctapnd);
			$ammount = $fetchbgap->amtfd_emd;
			
			if ($emd_type == 'pending') {
				$approver_values = explode(',', $approver_array[0]);
				if (in_array($sessionid, $approver_values)) {
					$data = array($i, "EMD" . $fetch->id, $fetch->orgn, $dts, $dtd, $fetch->emd_amnt, $fetch->stte, $fetch->raiser, $fetch->dptmnt, $fetch->tndrnm, $status, $data, $fetchbgap->secrytpe, $ammount, $fetch->emd_amnt, $fetch->totl_amnt);
					fputcsv($file, $data);
					$i++;
				}
			} else {
				$data = array($i, "EMD" . $fetch->id, $fetch->orgn, $dts, $dtd, $fetch->emd_amnt, $fetch->stte, $fetch->raiser, $fetch->dptmnt, $fetch->tndrnm, $status, $data, $fetchbgap->secrytpe, $ammount, $fetch->emd_amnt, $fetch->totl_amnt);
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
