<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_court_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Court Type", "Comments", "Created By", "Created On");
fputcsv($file, $column_headers);

$sql_fetch = "SELECT x.`id`, x.`lawyer_type`, x.`comments`, x.`created_by`, x.`created_on`, y.`fullname` as raiser FROM `leg_lawyer_type` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id AND x.`id`=" . $id;

$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dt1 = $fetch->created_on;
        $datefomat = getdateformat($con); // D-M-Y
        $dts = date($datefomat, strtotime($dt1));
        $dtntm = explode(" ", $dt1);
        $data = array($i, $fetch->lawyer_type, $fetch->comments, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1]);
        fputcsv($file, $data);
        $i++;
    }
}

fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/vnd.ms-excel");
readfile($filename);
unlink($filename);
exit();
