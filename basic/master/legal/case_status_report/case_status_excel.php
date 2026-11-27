<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'case_report_status_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Case Number", "Case Id", "Registration Date", "Case Type", "Section", "State", "Court", "Party Name", "Assigned Lawyer", "Witness In This Case", "1st Hearing Date", "Case Description", "Last Followup By", "Last Followup DT", "Case Status");
fputcsv($file, $column_headers);

$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "cs_status") {
	$url = "master/legal/case_status_report/case_status_reprt.php";
	$menuid = getMenuById($con, $url);

	if ($total_data > 0) {
		$i = 1;

		while ($fetch = mysqli_fetch_object($statement)) {
			$refid = $fetch->id;

			$rawDate = $fetch->fllwupdt; // or whichever column you’re formatting

            if (!empty($rawDate) && $rawDate != "0000-00-00 00:00:00" && $rawDate != "1970-01-01 00:00:00") {
                $dts1   = date("d-m-y", strtotime($rawDate));
                $dtntm1 = explode(" ", date("d-m-y H:i:s", strtotime($rawDate)));
                $finalDate = $dts1 . " " . $dtntm1[1];
            } else {
                $finalDate = "Not Available";
            }

			$rgdt = $fetch->regd_date;
			$dateformat = getdateformat($con);
			$dtsrgdt = $rgdt && strtotime($rgdt) ? date($dateformat, strtotime($rgdt)) : "Not Available";

			$dth = $fetch->hearing_date;
			$dateformat = getdateformat($con);
			$hrngdt = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";
			
			// Fetch Case Status
			$getId = mysqli_query($con, "SELECT `id` FROM `leg_case_followup_dtls` WHERE `cs_fllwup_no`='$refid' ORDER BY id DESC LIMIT 1");
			$fetchId = mysqli_fetch_object($getId);
			$result4 = mysqli_query($con, "SELECT DISTINCT x.`case_status` FROM leg_case_fllwup_outcome x LEFT JOIN leg_case_followup_dtls a ON a.`id` = x.`cs_fllwup_ref_id` LEFT JOIN leg_create_case_dtl y ON a.`cs_fllwup_no` = y.`id` WHERE x.`cs_fllwup_ref_id`= '$fetchId->id' ORDER BY y.id DESC LIMIT 1");
			$casefllwup = mysqli_fetch_object($result4);
			$casefllwup = $casefllwup->case_status;
			if ($casefllwup == '') {
				$casefllwup = 'Not Available';
			}
			$data = array($i, $fetch->case_no, $fetch->case_id, $dtsrgdt, $fetch->case_type, $fetch->section_name, $fetch->sname, $fetch->court_name, $fetch->prtynm, $fetch->lawyer_name, $fetch->witnesses, $hrngdt, $fetch->case_desc, getAllemployeedetails($con, $fetch->fllwupBy, true), $finalDate, $casefllwup);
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
