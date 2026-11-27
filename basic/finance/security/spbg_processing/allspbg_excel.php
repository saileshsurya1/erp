<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'spbg_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "SPBG Id", "Organisation", "Prepared By", "Prepared Date", "Return Date", "Date", "Amount", "Department", "State", "Tender", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngspbg") {
	$url = "finance/security/spbg_processing/allspbg.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;
        $status = '';

        while ($fetch = mysqli_fetch_object($statement)) {

            $stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->spbgpreprd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));
			$dt2 = $fetch->return_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dtr = date($datefomat, strtotime($dt2));
			$dt3 = $fetch->spbgd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dtd = date($datefomat, strtotime($dt3));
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

            $data = array($i, "SPBG" . $fetch->id, $fetch->orgn, $fetch->raiser, $dts, $dtr, $dtd, $fetch->spbg_amnt, $fetch->dptmnt, $fetch->stte, $fetch->tndrnm, $status, $data);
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
