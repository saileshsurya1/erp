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
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="16" align="center">My Witness</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center">Sl No.</th>
                        <th class="text-center">Case Number</th>
                        <th class="text-center">Case Id</th>
                        <th class="text-center">Case Type</th>
                        <th class="text-center">State</th>
                        <th class="text-center">Court</th>
                        <th class="text-center">Party Name</th>
                        <th class="text-center">Registration Date</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Created On</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tabid = $_GET['tabid'];
                    $tabid_q = $_GET['id'];
                    $empId = $_SESSION['ERP_SESS_ID'];
                    $sessionid = $_GET['empid'];
                    // CONDITION
                    $cs_no = isset($_GET['cs_no']) ? mysqli_real_escape_string($con, $_GET['cs_no']) : '';
                    $cs_id = isset($_GET['cs_id']) ? mysqli_real_escape_string($con, $_GET['cs_id']) : '';
                    $cs_tp = isset($_GET['cs_tp']) ? mysqli_real_escape_string($con, $_GET['cs_tp']) : '';
                    $cs_state = isset($_GET['cs_state']) ? mysqli_real_escape_string($con, $_GET['cs_state']) : '';
                    $prty_nm = isset($_GET['prty_nm']) ? mysqli_real_escape_string($con, $_GET['prty_nm']) : '';
                    $cs_court = isset($_GET['cs_court']) ? mysqli_real_escape_string($con, $_GET['cs_court']) : '';
                    $fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
                    $status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';
                    $query = "";
                    $query1 = "";
                    if (!empty($cs_no)) {
                        $query .= " AND x.`cs_no` LIKE '%$cs_no%'";
                    }
                    if (!empty($cs_id)) {
                        $query .= " AND x.`cs_no` LIKE '%$cs_id%'";
                    }
                    if (!empty($cs_tp)) {
                        $query .= " AND a.`case_typ_id` LIKE '%$cs_tp%'";
                    }
                    if (!empty($cs_state)) {
                        $query .= " AND a.`state_id` LIKE '%$cs_state%'";
                    }
                    if (!empty($prty_nm)) {
                        $query .= " AND x.`party_nm` LIKE '%$prty_nm%'";
                    }
                    if (!empty($cs_court)) {
                        $query .= " AND d.`id` = '$cs_court'";
                    }
                    if (!empty($fullname)) {
                        $query .= " AND x.`created_by` LIKE '%$fullname%'";
                    }
                    if (!empty($status)) {
                        $query .= " AND x.`status` LIKE '%$status%'";
                    }
                    if (!empty($altbsurch)) {
                        $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR a.`case_no` LIKE '%$altbsurch%' OR a.`case_id` LIKE '%$altbsurch%' OR a.`case_typ_id` LIKE '%$altbsurch%' OR b.`sname` LIKE '%$altbsurch%' OR a.`court_id` LIKE '%$altbsurch%' OR DATE_FORMAT(a.`regd_date`, '%d-%m-%Y') LIKE '%$altbsurch%' OR a.`assign_lawyer_id` LIKE '%$altbsurch%' OR b.`sname` LIKE '%$altbsurch%' OR c.`case_type` LIKE '%$altbsurch%' OR d.`court_name` LIKE '%$altbsurch%' OR e.`party_name` LIKE '%$altbsurch%' OR y.`fullname` LIKE '%$altbsurch%' OR x.`status` LIKE '%$altbsurch%')";
                    }

                    // Date filter
                    $date1 = date("Y-m-d", strtotime($_GET['fdt']));
                    $date2 = date("Y-m-d", strtotime($_GET['tdt']));

                    if (!empty($_GET['fdt']) && !empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2'";
                    } elseif (!empty($_GET['fdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date1'";
                    } elseif (!empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date2'";
                    } else {
                        $dates = "";
                    }
                    if ($tabid == '10') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name`, g.`crt_wtnss_id`, g.`check_status` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` LEFT JOIN `leg_crt_wtnss_history_dtls` as g on x.`id` = g.`crt_wtnss_id` WHERE x.`status` = '" . $tabid . "' AND g.`check_status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    $total_results = mysqli_num_rows($result);
                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }

                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dtntm = explode(" ", $dt1);
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "leg_crt_wtnss_history_dtls";
                        $fieldname = "crt_wtnss_id";
                        $refid = $fetch->id;
                        $refcolmn = "check_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount = '';
                        $hstg_nm = "stage_no";
                        $dtlsapprovercol = "created_by";
                        $tblid = "id";
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                        if ($stat == 0) {
                            $status = 'Request Raised';
                        } else {
                            $getfield = "remarks";
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                        } else {
                            $data = statuswithother($con, 'leg_crt_wtnss_history_dtls', 'crt_wtnss_id', $refid, $stat, 'created_by', 'check_status');
                        }
                    ?>
                        <tr>
                            <?php
                            if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->case_no) ? $fetch->case_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->case_id) ? $fetch->case_id : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->case_type) ? $fetch->case_type : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->sname) ? $fetch->sname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->regd_date) ? $fetch->regd_date : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo $status; ?></td>
                                <td class="text-center"><?php echo $data; ?></td>
                            <?php $i++;
                            }
                            ?>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
    }
    th {
        background-color: #f9f9f9
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('my_witness.pdf', 'D');
exit;

?>