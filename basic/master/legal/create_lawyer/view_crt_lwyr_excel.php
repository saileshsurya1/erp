<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_create_lawyer_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Lawyer Name", "Lawyer Type", "Licence Number", "Phone Number", "Email Id", "Bank Account Number", "IFSC Code", "Bank Name", "Created By", "Created On", "Bar Association Address", "Other Details");
fputcsv($file, $column_headers);

$sql_fetch = "SELECT x.*, y.`lawyer_type` AS lawyer_type_nm, z.`fullname` FROM `leg_create_lawyer` AS x LEFT JOIN `leg_lawyer_type` AS y ON x.`lawyer_type` = y.`id` LEFT JOIN `mstr_emp` AS z ON x.`created_by` = z.`id` WHERE x.`id`=" . $id;

$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dt1 = $fetch->created_on;
        $datefomat = getdateformat($con); // D-M-Y
        $dts = date($datefomat, strtotime($dt1));
        $dtntm = explode(" ", $dt1);
        $data = array($i, $fetch->lawyer_name, $fetch->lawyer_type_nm, $fetch->licence_no, $fetch->phone_no, $fetch->email_id, $fetch->bank_accnt_no, $fetch->ifsc_code, $fetch->bank_nm, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $fetch->bar_assoctn_addrss, $fetch->other_dtls);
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
