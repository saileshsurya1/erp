<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('<div style="text-align: center; font-weight: 600;"><h2 colspan="16" align="center">Case Follow-up</h2></div>');
$mpdf->setFooter('{PAGENO}');

$tabid = $_GET['tabid'];
$tabid_q = $_GET['id'];
$empId = $_SESSION['ERP_SESS_ID'];
$sessionid = $_GET['empid'];
// CONDITION
$cs_no = isset($_GET['cs_no']) ? mysqli_real_escape_string($con, $_GET['cs_no']) : '';
$cs_id = isset($_GET['cs_id']) ? mysqli_real_escape_string($con, $_GET['cs_id']) : '';
$case_type = isset($_GET['case_type']) ? mysqli_real_escape_string($con, $_GET['case_type']) : '';
$cs_court = isset($_GET['cs_court']) ? mysqli_real_escape_string($con, $_GET['cs_court']) : '';
$party_name = isset($_GET['party_name']) ? mysqli_real_escape_string($con, $_GET['party_name']) : '';
$sectn_nm = isset($_GET['sectn_nm']) ? mysqli_real_escape_string($con, $_GET['sectn_nm']) : '';
$cs_state = isset($_GET['cs_state']) ? mysqli_real_escape_string($con, $_GET['cs_state']) : '';
$lawyer_name = isset($_GET['lawyer_name']) ? mysqli_real_escape_string($con, $_GET['lawyer_name']) : '';
$wtnss_name = isset($_GET['wtnss_name']) ? mysqli_real_escape_string($con, $_GET['wtnss_name']) : '';
$fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
$status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
$altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';
$query = ""; // Ensure $query is defined before usage
$query1 = "";
if (!empty($cs_no)) {
    $query .= " AND x.`case_no` LIKE '%$cs_no%'";
}
if (!empty($cs_id)) {
    $query .= " AND x.`case_id` LIKE '%$cs_id%'";
}
if (!empty($case_type)) {
    $query .= " AND c.`case_type` LIKE '%$case_type%'";
}
if (!empty($cs_court)) {
    $query .= " AND d.`court_name` LIKE '%$cs_court%'";
}
if (!empty($sectn_nm)) {
    $query .= " AND x.`section_name` LIKE '%$sectn_nm%'";
}
if (!empty($cs_state)) {
    $query .= " AND b.`sname` LIKE '%$cs_state%'";
}
if (!empty($party_name)) {
    $query .= " AND g.`party_name` LIKE '%$party_name%'";
}
if (!empty($lawyer_name)) {
    $query .= " AND f.`lawyer_name` LIKE '%$lawyer_name%'";
}
if (!empty($wtnss_name)) {
    $query .= " AND i.`wtnss_name` LIKE '%$wtnss_name%'";
}
if (!empty($fullname)) {
    $query .= " AND x.`created_by` LIKE '%$fullname%'";
}
if (!empty($status)) {
    $query .= " AND x.`status` LIKE '%$status%'";
}

if (!empty($altbsurch)) {
    $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%$altbsurch%' OR x.`case_no` LIKE '%$altbsurch%' OR x.`case_id` LIKE '%$altbsurch%' OR x.`section_name` LIKE '%$altbsurch%' OR x.`case_desc` LIKE '%$altbsurch%' OR b.`sname` LIKE '%$altbsurch%' OR DATE_FORMAT(x.`regd_date`, '%d-%m-%Y') LIKE '%$altbsurch%' OR DATE_FORMAT(x.`hearing_date`, '%d-%m-%Y') LIKE '%$altbsurch%' OR x.`assign_lawyer_id` LIKE '%$altbsurch%' OR c.`case_type` LIKE '%$altbsurch%' OR g.`party_name` LIKE '%$altbsurch%' OR i.`wtnss_name` LIKE '%$altbsurch%' OR d.`court_name` LIKE '%$altbsurch%' OR y.`fullname` LIKE '%$altbsurch%' OR f.`lawyer_name` LIKE '%$altbsurch%' OR DATE_FORMAT(k.`created_on`, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%')";
}
// Date filter
$date1 = date("Y-m-d", strtotime($_GET['fdt']));
$date2 = date("Y-m-d", strtotime($_GET['tdt']));

if (!empty($_GET['fdt']) && !empty($_GET['tdt'])) {
    $dates = " AND ((DATE(x.`regd_date`) BETWEEN '$date1' AND '$date2') OR (DATE(x.`hearing_date`) BETWEEN '$date1' AND '$date2') OR (DATE(k.`created_on`) BETWEEN '$date1' AND '$date2'))";
} elseif (!empty($_GET['fdt'])) {
    $dates = " AND ((DATE(x.`regd_date`) = '$date1') OR (DATE(x.`hearing_date`) = '$date1') OR (DATE(k.`created_on`) = '$date1'))";
} elseif (!empty($_GET['tdt'])) {
    $dates = " AND ((DATE(x.`regd_date`) = '$date2') OR (DATE(x.`hearing_date`) = '$date2') OR (DATE(k.`created_on`) = '$date2'))";
} else {
    $dates = "";
}

$result = mysqli_query($con, "SELECT x.*, y.fullname AS raiser, b.id AS stid, b.sname, c.id AS cstpid, c.case_type, d.id AS crtid, d.court_name, GROUP_CONCAT(DISTINCT g.phone_no SEPARATOR ', ') AS prtyphno, GROUP_CONCAT(DISTINCT g.party_name SEPARATOR ', ') AS prtynm, GROUP_CONCAT(DISTINCT g.rspnsble_prsn SEPARATOR ', ') AS prtyrspns, GROUP_CONCAT(DISTINCT g.prty_email_id SEPARATOR ', ') AS prtymailid, GROUP_CONCAT(DISTINCT g.prty_addrss SEPARATOR ', ') AS prtyaddrss, GROUP_CONCAT(DISTINCT i.wtnss_name SEPARATOR ', ') AS witnesses, GROUP_CONCAT(DISTINCT j.`witness_type` SEPARATOR ', ') AS witnssType, GROUP_CONCAT(DISTINCT i.wtnss_ph_no SEPARATOR ', ') AS witnsphno, GROUP_CONCAT(DISTINCT i.wtnss_email_id SEPARATOR ', ') AS wtnss_email, GROUP_CONCAT(DISTINCT i.wtnss_addrss SEPARATOR ', ') AS wtnssAddrss, f.id AS lawyer_id, f.lawyer_name, k.id AS mainId, k.created_by as fllwupBy, k.`created_on` AS fllwupdt, q.case_status FROM leg_create_case_dtl x LEFT JOIN (SELECT cs_fllwup_no, MAX(id) AS latest_fup_id FROM leg_case_followup_dtls GROUP BY cs_fllwup_no) latest_k ON x.id = latest_k.cs_fllwup_no LEFT JOIN leg_case_followup_dtls k ON k.id = latest_k.latest_fup_id LEFT JOIN mstr_emp y ON k.created_by = y.id LEFT JOIN prj_state b ON x.state_id = b.id LEFT JOIN leg_case_type c ON x.case_typ_id = c.id LEFT JOIN leg_create_court d ON x.court_id = d.id LEFT JOIN leg_create_case_party e ON e.create_ref_id = x.id LEFT JOIN leg_create_party g ON e.party_id = g.id LEFT JOIN leg_crt_witness h ON h.cs_no = x.id LEFT JOIN leg_crt_witness_dtls i ON i.wtnss_dtls_id = h.id LEFT JOIN `leg_witness_type` j ON i.`wtnss_type` = j.`id` LEFT JOIN leg_create_lawyer f ON x.assign_lawyer_id = f.id LEFT JOIN leg_case_fllwup_outcome q ON k.id = q.cs_fllwup_ref_id WHERE x.`approve_status` = '1' $query $query1 $dates GROUP BY x.id ORDER BY x.created_on DESC");

$total_results = mysqli_num_rows($result);
if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
}

$html = '<div id="page_print"><div id="print_body"><div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial;">
                <thead>
                    <tr>
                        <th class="text-center">Sl No.</th>
                        <th class="text-center">Case Number</th>
                        <th class="text-center">Case Id</th>
                        <th class="text-center">Registration Date</th>
                        <th class="text-center">Case Type</th>
                        <th class="text-center">Section</th>
                        <th class="text-center">State</th>
                        <th class="text-center">Court</th>
                        <th class="text-center">Party</th>
                        <th class="text-center">Assigned Lawyer</th>
                        <th class="text-center">Witness In This Case</th>
                        <th class="text-center">1st Hearing Date</th>
                        <th class="text-center">Case Description</th>
                        <th class="text-center">Last Followup By</th>
                        <th class="text-center">Last Followup Date</th>
                        <th class="text-center">Case Status</th>
                    </tr>
                </thead>
                <tbody>';

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $case_status_badge = "Not Available";
    $refid = $fetch->id;

    $rawDate = $fetch->fllwupdt; // or whichever column you’re formatting

    if (!empty($rawDate) && $rawDate != "0000-00-00 00:00:00" && $rawDate != "1970-01-01 00:00:00") {
        $dts   = date("d-m-y", strtotime($rawDate));
        $dtntm = explode(" ", date("d-m-y H:i:s", strtotime($rawDate)));
        $finalDate = $dts . " " . $dtntm[1];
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

    // Fetch Case Status
    $getId = mysqli_query($con, "SELECT `id` FROM `leg_case_followup_dtls` WHERE `cs_fllwup_no`='$refid' ORDER BY id DESC LIMIT 1");
    $fetchId = mysqli_fetch_object($getId);
    $result4 = mysqli_query($con, "SELECT DISTINCT x.`case_status` FROM leg_case_fllwup_outcome x LEFT JOIN leg_case_followup_dtls a ON a.`id` = x.`cs_fllwup_ref_id` LEFT JOIN leg_create_case_dtl y ON a.`cs_fllwup_no` = y.`id` WHERE x.`cs_fllwup_ref_id`= '$fetchId->id' ORDER BY y.id DESC LIMIT 1");
    $casefllwup = mysqli_fetch_object($result4);

    if (!empty($casefllwup->case_status)) {
        $case_status_badge = $casefllwup->case_status;
    }

    $html .= "<tr>
                <td class='text-center'>$i</td>
                <td class='text-center'>" . (!empty($fetch->case_no) ? $fetch->case_no : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->case_id) ? $fetch->case_id : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($dtsrgdt) ? $dtsrgdt : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->case_type) ? $fetch->case_type : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->section_name) ? $fetch->section_name : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->sname) ? $fetch->sname : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->prtynm) ? $fetch->prtynm : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($fetch->witnesses) ? $fetch->witnesses : 'Not Available') . "</td>
                <td class='text-center'>" . (!empty($hrngdt) ? $hrngdt : 'Not Available') . "</td>';
                <td class='text-center'>" . (!empty($fetch->case_desc) ? $fetch->case_desc : 'Not Available') . "</td>';
                <td class='text-center'>" . (!empty(getAllemployeedetails($con, $fetch->fllwupBy, true)) ? getAllemployeedetails($con, $fetch->fllwupBy, true) : 'Not Available') . "</td>';
                <td class='text-center'>" . (!empty($finalDate) ? $finalDate : 'Not Available') . "</td>';
                <td class='text-center'>" . $case_status_badge . "</td>
            </tr>";
    $i++;
}

$html .= "</tbody></table></div></div></div>";

$mpdf->WriteHTML($html, 2);
$mpdf->Output('Case_followup.pdf', 'D');
exit;
