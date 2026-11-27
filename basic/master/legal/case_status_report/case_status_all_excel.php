<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'case_report_status_all_excel.csv';
$file = fopen($filename, 'w');

$column_headers = array("Sl.No.", "Case Number", "Case Id", "Registration Date", "Case Type", "Section", "State", "Court", "Assigned Lawyer", "Pationer Id", "Pationer Name", "1st Hearing Date", "Case Description", "Last Followup By", "Last Followup DT", "Party Name", "Party Type", "Party Responsible Person", "Party Phone No.", "Party Email Id", "Party Address", "Witness Name", "Witness Type", "Witness Phone Number", "Witness Email ID", "Witness Address", "Case Year", "Created By", "Created On", "Case Status", "Other Details Name", "Other Descriptions");
fputcsv($file, $column_headers);

$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

if ($pageName == "cs_status") {
    $url = "master/legal/case_followup/case_fllwup_list.php";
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

            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $dtntm = explode(" ", $dt);

            $rgdt = $fetch->regd_date;
            $dateformat = getdateformat($con);
            $dtsrgdt = $rgdt && strtotime($rgdt) ? date($dateformat, strtotime($rgdt)) : "Not Available";

            $dth = $fetch->hearing_date;
            $dateformat = getdateformat($con);
            $hrngdt = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";

            // $query = mysqli_query($con, "SELECT x.*, a.`party_name`, a.`crt_phone_no`, a.`respn_prsn`, a.crt_addrss AS prtyaddrss, a.crt_email_id AS prtymailid, b.party_type FROM `leg_create_case_dtl` x LEFT JOIN `leg_create_case_party` a ON a.`create_ref_id` = x.`id` LEFT JOIN leg_create_party h ON a.party_id = h.id LEFT JOIN `leg_party_type` b ON h.prty_type = b.`id` WHERE x.id = '$refid' AND h.`status` = '1' ORDER BY x.`created_on`");
            // $fetchp = mysqli_fetch_object($query);
            
            $query = mysqli_query($con, "SELECT x.*,
                    GROUP_CONCAT(DISTINCT a.party_name SEPARATOR ', ') AS party_name,
                    GROUP_CONCAT(DISTINCT a.crt_phone_no SEPARATOR ', ') AS crt_phone_no,
                    GROUP_CONCAT(DISTINCT a.respn_prsn SEPARATOR ', ') AS respn_prsn,
                    GROUP_CONCAT(DISTINCT a.crt_addrss SEPARATOR ', ') AS prtyaddrss,
                    GROUP_CONCAT(DISTINCT a.crt_email_id SEPARATOR ', ') AS prtymailid,
                    GROUP_CONCAT(DISTINCT b.party_type SEPARATOR ', ') AS party_type
                FROM leg_create_case_dtl x
                LEFT JOIN leg_create_case_party a ON a.create_ref_id = x.id
                LEFT JOIN leg_create_party h ON a.party_id = h.id
                LEFT JOIN leg_party_type b ON h.prty_type = b.id
                WHERE x.id = '$refid' 
                  AND h.status = '1'
                GROUP BY x.id
                ORDER BY x.created_on
            ");
            $fetchp = mysqli_fetch_object($query);


            // Fetch Case Status
            $getId = mysqli_query($con, "SELECT `id` FROM `leg_case_followup_dtls` WHERE `cs_fllwup_no`='$refid' ORDER BY id DESC LIMIT 1");
            $fetchId = mysqli_fetch_object($getId);

            $result4 = mysqli_query($con, "SELECT DISTINCT x.`case_status`, y.`created_on` FROM leg_case_fllwup_outcome x LEFT JOIN leg_case_followup_dtls a ON a.`id` = x.`cs_fllwup_ref_id` LEFT JOIN leg_create_case_dtl y ON a.`cs_fllwup_no` = y.`id` WHERE x.`cs_fllwup_ref_id`= '$fetchId->id' ORDER BY y.`created_on` DESC LIMIT 1");
            $casefllwup = mysqli_fetch_object($result4);
            $casefllwup = $casefllwup->case_status;
            if ($casefllwup == '') {
                $casefllwup = 'Not Available';
            }
            $query3 = mysqli_query($con, "SELECT x.id, e.dtls_name, e.descript FROM `leg_create_case_dtl` x LEFT JOIN `leg_dtls_desc` e ON e.`create_ref_id` = x.`id` WHERE x.id = '$refid' ORDER BY x.created_on DESC");
            $fetchd = mysqli_fetch_object($query3);
            
            $data = array($i, $fetch->case_no, $fetch->case_id, $dtsrgdt, $fetch->case_type, $fetch->section_name, $fetch->sname, $fetch->court_name, $fetch->lawyer_name, $fetch->petner_id, $fetch->petner_name, $hrngdt, $fetch->case_desc, getAllemployeedetails($con, $fetch->fllwupBy, true), $finalDate, $fetch->prtynm, $fetchp->party_type, $fetch->prtyrspns, $fetch->prtyphno, $fetch->prtymailid, $fetch->prtyaddrss, $fetch->witnesses, $fetch->witnssType, $fetch->witnsphno, $fetch->wtnss_email, $fetch->wtnssAddrss, $fetch->case_year, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $casefllwup, $fetchd->dtls_name, $fetchd->descript);
            fputcsv($file, $data);
            $i++;
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
readfile($filename);
unlink($filename);
exit();
