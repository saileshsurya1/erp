<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_party_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Party Type", "Comments", "Created By", "Created On");
fputcsv($file, $column_headers);

$sql = "SELECT x.*, y.`fullname` as raiser FROM `leg_party_type` x 
        INNER JOIN `mstr_emp` y ON x.`created_by` = y.id 
        WHERE x.`id` = $id";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dt1 = $fetch->created_on;
        $datefomat = getdateformat($con); // D-M-Y
        $dts = date($datefomat, strtotime($dt1));
        $data = array($i, $fetch->party_type, $fetch->comments, getAllemployeedetails($con, $fetch->created_by, true), $dts);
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
