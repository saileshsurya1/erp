<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_create_case_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array(
    "Sl.No.", "Case No", "Case Id", "Registration Date", "Case Type", "Case Year", 
    "Section Name", "State Name", "Court", "Pationer Id", "Pationer Name", "Assign Lawyer", 
    "1st Hearing Date", "Created By", "Created On", "Case Description", 
    "Party Name", "Party Type", "Responsible Person", "Party Phone Number", "Email Id", "Address", 
    "Dependent", "Dependent Name", "Dependent Phone No", "Dependent Email Id", "Dependent Address", 
    "Other Details", "Description", "Remark"
);
fputcsv($file, $column_headers);

$sql_fetch = "SELECT x.*, t.case_type, m.fullname, s.court_name, l.lawyer_name, p.sname, party.party_name, party.party_type, party.respn_prsn, party.crt_phone_no, party.crt_email_id, party.crt_addrss, dep.dependent, dep.depdant_name, dep.phone_no, dep.dpnd_mail, dep.dpnd_addrss, oth.dtls_name, oth.descript FROM leg_create_case_dtl x LEFT JOIN leg_case_type t ON x.case_typ_id = t.id LEFT JOIN leg_create_court s ON x.court_id = s.id LEFT JOIN leg_create_lawyer l ON x.assign_lawyer_id = l.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN prj_state p ON x.state_id = p.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(party_name SEPARATOR ', ') AS party_name, GROUP_CONCAT(party_type SEPARATOR ', ') AS party_type, GROUP_CONCAT(respn_prsn SEPARATOR ', ') AS respn_prsn, GROUP_CONCAT(crt_phone_no SEPARATOR ', ') AS crt_phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS crt_email_id, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS crt_addrss FROM leg_create_case_party GROUP BY create_ref_id) AS party ON party.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dependent SEPARATOR ', ') AS dependent, GROUP_CONCAT(depdant_name SEPARATOR ', ') AS depdant_name, GROUP_CONCAT(phone_no SEPARATOR ', ') AS phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS dpnd_mail, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS dpnd_addrss FROM leg_depend_dtl GROUP BY create_ref_id) AS dep ON dep.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dtls_name SEPARATOR ', ') AS dtls_name, GROUP_CONCAT(descript SEPARATOR ', ') AS descript FROM leg_dtls_desc GROUP BY create_ref_id) AS oth ON oth.create_ref_id = x.id WHERE x.id = '$id'";

$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {

        $datefomat = getdateformat($con);
        $regd_dts = date($datefomat, strtotime($fetch->regd_date));
        $hrng_dt = date($datefomat, strtotime($fetch->hearing_date));

        $dt = $fetch->created_on;
        $dts = date($datefomat, strtotime($dt));
        $dtntm = explode(" ", $dt);

        $data = array(
            $i,
            $fetch->case_no,
            $fetch->case_id,
            $regd_dts,
            $fetch->case_type,
            $fetch->case_year,
            $fetch->section_name,
            $fetch->sname,
            $fetch->court_name,
            $fetch->petner_id,
            $fetch->petner_name,
            $fetch->lawyer_name,
            $hrng_dt,
            getAllemployeedetails($con, $fetch->created_by, true),
            $dts . " " . $dtntm[1],
            $fetch->case_desc,

            // Party details
            $fetch->party_name,
            $fetch->party_type,
            $fetch->respn_prsn,
            $fetch->crt_phone_no,
            $fetch->crt_email_id,
            $fetch->crt_addrss,

            // Dependent details
            $fetch->dependent,
            $fetch->depdant_name,
            $fetch->phone_no,
            $fetch->dpnd_mail,
            $fetch->dpnd_addrss,

            // Other details
            $fetch->dtls_name,
            $fetch->descript,

            $fetch->remark
        );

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
?>
