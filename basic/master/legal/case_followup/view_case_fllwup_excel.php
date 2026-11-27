<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_case_follow-up_Excel.xls';
$file = fopen($filename, 'w');

// Column headers
$column_headers = array(
    "Sl.No.", "Case No", "Case Id", "Registration Date", "Case Year", "Case Type", "Section Name", "State Name",
    "Court", "Assign Lawyer", "Pationer Id", "Pationer Name", "1st Hearing Date", "Created By", "Created On",
    "Party Name", "Party Type", "Responsible Person", "Party Phone Number", "Party Email Id", "Party Address",
    "Witness Name", "Witness Type", "Witness Phone Number", "Witness Email Id", "Witness Address", "Dependent", 
    "Dependent Names", "Dependent Ph. No", "Dependent Email Id", "Dependent Address", "Other Details Name", "Other Descriptions"
);
fputcsv($file, $column_headers);

// Main query
$sql_fetch ="SELECT 
    x.*,
    t.case_type,
    m.fullname,
    s.court_type,
    l.lawyer_name,
    p.sname AS state_name,
    d.court_name,
    e.dtls_name, 
    e.descript,

    -- ✅ Party details (unique)
    GROUP_CONCAT(DISTINCT a.party_name SEPARATOR ', ') AS party_names,
    GROUP_CONCAT(DISTINCT b.party_type SEPARATOR ', ') AS party_types,
    GROUP_CONCAT(DISTINCT a.respn_prsn SEPARATOR ', ') AS respn_prsns,
    GROUP_CONCAT(DISTINCT a.crt_phone_no SEPARATOR ', ') AS prty_phones,
    GROUP_CONCAT(DISTINCT a.crt_email_id SEPARATOR ', ') AS prty_emails,
    GROUP_CONCAT(DISTINCT a.crt_addrss SEPARATOR ', ') AS prty_addresses,

    -- ✅ Witness details (unique)
    GROUP_CONCAT(DISTINCT f.wtnss_name SEPARATOR ', ') AS witness_names,
    GROUP_CONCAT(DISTINCT m2.witness_type SEPARATOR ', ') AS witness_types,
    GROUP_CONCAT(DISTINCT f.wtnss_ph_no SEPARATOR ', ') AS witness_phones,
    GROUP_CONCAT(DISTINCT f.wtnss_email_id SEPARATOR ', ') AS witness_emails,
    GROUP_CONCAT(DISTINCT f.wtnss_addrss SEPARATOR ', ') AS witness_addresses,

    -- ✅ Dependent details (unique)
    GROUP_CONCAT(DISTINCT c.dependent SEPARATOR ', ') AS dependents,
    GROUP_CONCAT(DISTINCT c.depdant_name SEPARATOR ', ') AS depdant_names,
    GROUP_CONCAT(DISTINCT c.phone_no SEPARATOR ', ') AS phone_nos,
    GROUP_CONCAT(DISTINCT c.crt_email_id SEPARATOR ', ') AS crt_email_ids,
    GROUP_CONCAT(DISTINCT c.crt_addrss SEPARATOR ', ') AS crt_addrsss

FROM `leg_create_case_dtl` x
LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id`
LEFT JOIN `leg_court_type` s ON x.`court_id` = s.`id`
LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id`
LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id`
LEFT JOIN `prj_state` p ON x.`state_id` = p.`id`
LEFT JOIN `leg_create_court` d ON x.`court_id` = d.`id` AND d.`status` ='1' 
LEFT JOIN `leg_create_case_party` a ON a.`create_ref_id` = x.`id`
LEFT JOIN `leg_create_party` h ON a.`party_id` = h.`id`
LEFT JOIN `leg_party_type` b ON h.`prty_type` = b.`id`
LEFT JOIN `leg_crt_witness` g ON g.`cs_no` = x.`id` AND g.`status` = '1'
LEFT JOIN `leg_crt_witness_dtls` f ON f.`wtnss_dtls_id` = g.`id`
LEFT JOIN `leg_witness_type` m2 ON f.`wtnss_type` = m2.`id`
LEFT JOIN `leg_depend_dtl` c ON c.`create_ref_id` = x.`id`
LEFT JOIN `leg_dtls_desc` e ON e.`create_ref_id` = x.`id`
WHERE x.`id` = '$id'
GROUP BY x.`id`
ORDER BY x.`id` DESC";
$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {

        $datefomat = getdateformat($con); // Ex: 'd-m-Y'
        $regd_dts = $fetch->regd_date ? date($datefomat, strtotime($fetch->regd_date)) : "";

        $dth = $fetch->hearing_date;
        $dateformat = getdateformat($con);
        $dthrng = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";

        $dt = $fetch->created_on;
        $datefomat = getdateformat($con);
        $dts = $dt ? date($datefomat, strtotime($dt)) : "";
        $dtntm = $dt ? explode(" ", $dt) : ["", ""];

        // collect witness data
        $witnessNames   = !empty($fetch->wtnss_name)     ? [$fetch->wtnss_name] : [];
        $witnessTypes   = !empty($fetch->witness_type)   ? [$fetch->witness_type] : [];
        $phoneNumbers   = !empty($fetch->wtnss_ph_no)    ? [$fetch->wtnss_ph_no] : [];
        $emailIds       = !empty($fetch->wtnss_email_id) ? [$fetch->wtnss_email_id] : [];
        $addresses      = !empty($fetch->wtnss_addrss)   ? [$fetch->wtnss_addrss] : [];

        $data = array(
            $i,
            $fetch->case_no,
            $fetch->case_id,
            $regd_dts,
            $fetch->case_year,
            $fetch->case_type,
            $fetch->section_name,
            $fetch->state_name,           // alias: state_name
            $fetch->court_name,
            $fetch->lawyer_name,
            $fetch->petner_id,
            $fetch->petner_name,
            $dthrng,
            getAllemployeedetails($con, $fetch->created_by, true),
            $dts . " " . $dtntm[1],
            $fetch->party_names,
            $fetch->party_types,
            $fetch->respn_prsns,
            $fetch->prty_phones,
            $fetch->prty_emails,
            $fetch->prty_addresses,
            $fetch->witness_names,
            $fetch->witness_types,
            $fetch->witness_phones,
            $fetch->witness_emails,
            $fetch->witness_addresses,
            $fetch->dependents,
            $fetch->depdant_names,
            $fetch->phone_nos,
            $fetch->crt_email_ids,
            $fetch->crt_addrsss,
            $fetch->dtls_name,
            $fetch->descript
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
