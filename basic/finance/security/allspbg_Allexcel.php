<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

$filename = 'allspbg_Allexcel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "SPBG Id", "Organisation", "Prepared By", "Prepared Date", "Return Date", "Amount", "Department", "State", "Tender", "Status", "Status Details", "Security Type", "Security No", "Amount", "Used Amount");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngspbg") {
	$url = "finance/security/allspbg.php";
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
			$table = "fin_spbg_enquiry_msgs";
			$fieldname = "spbg_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$project_id = '';
			$subproj_id = '';
			$request_amount = $fetch->spbg_amnt;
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
				$data = statuswithother($con, 'fin_spbg_enquiry_msgs', 'spbg_id', $fetch->id, $stat, 'created_by');
				$color1 = 'color:Green';
			}

			$slctapnd = mysqli_query($con, "SELECT * FROM `fin_spbgapndtls` WHERE `spbg_id`='$fetch->id'");
			$count_spbga = mysqli_num_rows($slctapnd);
			if ($count_spbga > 0) {
				while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
					$scrtytpe = $fetchbgap->secrytpe;
					if ($fetchbgap->secrytpe == 'FD') {
						$getdpr = mysqli_query($con, "SELECT `id`,`fd_no` FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
						$getnmdprts = mysqli_fetch_object($getdpr);
						$accno = $getnmdprts->fd_no;
					} elseif ($fetchbgap->secrytpe == 'BG') {
						$getdpr = mysqli_query($con, "SELECT `id`,`bgdoc_no` FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
						$getnmdprts = mysqli_fetch_object($getdpr);
						$accno = $getnmdprts->bgdoc_no;
					} elseif ($fetchbgap->secrytpe == 'DD') {
						$getdpr = mysqli_query($con, "SELECT `id`,`dd_no` FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
						$getnmdprts = mysqli_fetch_object($getdpr);
						$accno = $getnmdprts->dd_no;
					} elseif ($fetchbgap->secrytpe == 'TD' || $fetchbgap->secrytpe == 'TC' || $fetchbgap->secrytpe == 'RTGS' || $fetchbgap->secrytpe == 'Others') {
						$accno = $fetchbgap->docno_emd;
					}
					$ammount = $fetchbgap->amtfd_emd;

					if ($fetchbgap->secrytpe == 'FD') {
						$usedammount = $fetchbgap->fdamt_usdg;
					} else {
						$usedammount = $ammount;
					}
					if ($fetchbgap->secrytpe == 'FD') {
						$amount_remain = $fetchbgap->ramt_emd;
					} else {
						$amount_remain = 0.00;
					}
					$fin_fddDetails = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE `id` = '$fetchbgap->docno'");
					$fetchfdDetails = mysqli_fetch_assoc($fin_fddDetails);
				}
			}

			$data = array($i, "SPBG" . $fetch->id, $fetch->orgn, $fetch->raiser, $fetch->created_on, $fetch->return_dt, $fetch->spbg_amnt, $fetch->dptmnt, $fetch->stte, $fetch->tndrnm, $status, $data, $scrtytpe, $accno, $ammount, $usedammount);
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
