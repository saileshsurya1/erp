<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'case_type_view_excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Case Type", "Comments", "Created By", "Created On");
fputcsv($file, $column_headers);

$sql = "SELECT c.*, e.fullname FROM leg_case_type c INNER JOIN mstr_emp e ON c.created_by = e.id WHERE c.id = $id";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dts = date('d-m-Y h:i A', strtotime($fetch->created_on));
        $data = array($i, $fetch->case_type, $fetch->comment, getAllemployeedetails($con, $fetch->created_by, true), $dts);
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
