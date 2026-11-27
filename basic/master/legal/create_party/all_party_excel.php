<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'party_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Party Type", "Party Name", "Responsible Person", "Govt. Id No", "Phone No", "Email Id", "Created By", "Creation Date", "Status", "Status Details");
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

			$data = array($i, $fetch->party_type, $fetch->party_name, $fetch->rspnsble_prsn, $fetch->gvtId_no, $fetch->phone_no, $fetch->prty_email_id, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);
			fputcsv($file, $data);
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
