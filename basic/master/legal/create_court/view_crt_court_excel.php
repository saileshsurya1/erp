<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_create_court_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Court Type", "Court Name", "State Name", "District Name", "Phone Number", "Email Id", "Address", "Court Description", "Created By", "Created On");
fputcsv($file, $column_headers);

$sql_fetch = "SELECT lc.*, ct.court_type, st.sname AS state_name, dt.distname AS district_name, emp.fullname AS created_by_name FROM leg_create_court lc LEFT JOIN leg_court_type ct ON ct.id = lc.crt_court_type LEFT JOIN prj_state st ON st.id = lc.state LEFT JOIN prj_district dt ON dt.id = lc.district LEFT JOIN mstr_emp emp ON emp.id = lc.created_by WHERE lc.id = $id";


$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dt1 = $fetch->created_on;
        $datefomat = getdateformat($con); // D-M-Y
        $dts = date($datefomat, strtotime($dt1));
        $data = array($i, $fetch->court_type, $fetch->court_name, $fetch->state_name, $fetch->district_name, $fetch->phone_no, $fetch->email_id, $fetch->address, $fetch->crt_dscrption, getAllemployeedetails($con, $fetch->created_by, true), $dts);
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
