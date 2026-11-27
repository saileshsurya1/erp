<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_court_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Case Id", "Case No", "Case Type", "State", "Court", "Registration Date", "Party Name", "Party Type", "Responsible Person", "Party Phone Number", "Party Email Id", "Party Address", "Witness Type", "Witness Name", "Phone Number", "Email Id", "Address", "Created By", "Created On");
fputcsv($file, $column_headers);

$sql_fetch = "SELECT f.id AS witness_id, f.cs_no, f.party_nm, mcase.case_id, mcase.case_no, mcase.regd_date, ct.case_type, st.sname AS state_name, crt.court_name, p.party_name, p.rspnsble_prsn, p.phone_no, p.prty_email_id, p.prty_addrss, pt.party_type, GROUP_CONCAT(DISTINCT wtype.witness_type SEPARATOR ', ') AS witness_types, GROUP_CONCAT(DISTINCT dtls.wtnss_name SEPARATOR ', ') AS witness_names, GROUP_CONCAT(DISTINCT dtls.wtnss_ph_no SEPARATOR ', ') AS witness_phones, GROUP_CONCAT(DISTINCT dtls.wtnss_email_id SEPARATOR ', ') AS witness_emails, GROUP_CONCAT(DISTINCT dtls.wtnss_addrss SEPARATOR ', ') AS witness_addresses, GROUP_CONCAT(DISTINCT emp.fullname SEPARATOR ', ') AS created_by_names, GROUP_CONCAT(DISTINCT dtls.attachment SEPARATOR ', ') AS attachments FROM leg_crt_witness AS f LEFT JOIN leg_create_case_dtl AS mcase ON f.cs_no = mcase.id LEFT JOIN leg_case_type AS ct ON mcase.case_typ_id = ct.id LEFT JOIN prj_state AS st ON mcase.state_id = st.id LEFT JOIN leg_create_court AS crt ON mcase.court_id = crt.id LEFT JOIN leg_create_party AS p ON f.party_nm = p.id LEFT JOIN leg_party_type AS pt ON p.prty_type = pt.id LEFT JOIN leg_crt_witness_dtls AS dtls ON f.id = dtls.wtnss_dtls_id LEFT JOIN leg_witness_type AS wtype ON dtls.wtnss_type = wtype.id LEFT JOIN mstr_emp AS emp ON dtls.created_by = emp.id WHERE f.id = $id GROUP BY f.id";

$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {

        $datefomat = getdateformat($con); // Ex: 'd-m-Y'
        $regd_dts = date($datefomat, strtotime($fetch->regd_date));
        
        $dt = $wtnss_dtls->created_on;
        $datefomat = getdateformat($con);
        $dts = date($datefomat, strtotime($dt));
        $dtntm = explode(" ", $dt);

        $data = array($i, $fetch->case_id, $fetch->case_no, $fetch->case_type, $fetch->state_name, $fetch->court_name, $regd_dts, $fetch->party_name, $fetch->party_type, $fetch->rspnsble_prsn, $fetch->phone_no, $fetch->prty_email_id, $fetch->prty_addrss, $fetch->witness_types, $fetch->witness_names, $fetch->witness_phones, $fetch->witness_emails, $fetch->witness_addresses, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1]);
        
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
