<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'all_lawyer_allExcel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Court Type", "Created By", "Created On", "Comments");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

if ($pageName == "lawyer") {
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);

            $data = array($i, $fetch->lawyer_type, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $fetch->comments);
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
