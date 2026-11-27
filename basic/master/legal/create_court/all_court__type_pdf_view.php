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
        <h2 colspan="16" align="center">All Court Type</h2>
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
                        <th class="text-center" id="sl_no">Sl No.</th>
                        <th class="text-center" id="crt_type">Court Type</th>
                        <th class="text-center" id="court_name">Court Name</th>
                        <th class="text-center" id="state">State</th>
                        <th class="text-center" id="district">District</th>
                        <th class="text-center" id="phone_no">Phone No.</th>
                        <th class="text-center" id="email_id">Email Id</th>
                        <th class="text-center" id="fullnme">Created By</th>
                        <th class="text-center" id="from_date">Created On</th>
                        <th class="text-center" id="stts">Status</th>
                        <th class="text-center" id="status_details">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tabid = $_GET['tabid'];
                    $tabid_q = $_GET['id'];
                    $empId = $_SESSION['ERP_SESS_ID'];
                    $sessionid = $_GET['empid'];
                    $statusMapping = array(
                        '1' => 'Approve',
                        '0' => 'Pending',
                        '2' => 'Pending',
                        '3' => 'Recheck',
                        '6' => 'Reject',
                        '4' => 'Hold'
                    );
                    // CONDITION
                    $crt_type = isset($_GET['crt_type']) ? mysqli_real_escape_string($con, $_GET['crt_type']) : '';
                    $court_name = isset($_GET['court_name']) ? mysqli_real_escape_string($con, $_GET['court_name']) : '';
                    $state = isset($_GET['state']) ? mysqli_real_escape_string($con, $_GET['state']) : '';
                    $district = isset($_GET['district']) ? mysqli_real_escape_string($con, $_GET['district']) : '';
                    $phone_no = isset($_GET['phone_no']) ? mysqli_real_escape_string($con, $_GET['phone_no']) : '';
                    $email_id = isset($_GET['email_id']) ? mysqli_real_escape_string($con, $_GET['email_id']) : '';
                    $address = isset($_GET['address']) ? mysqli_real_escape_string($con, $_GET['address']) : '';
                    $fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
                    $status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';

                    $query = "";
                    $query1 = "";

                    if (!empty($crt_type)) {
                        $query .= " AND z.`court_type` LIKE '%$crt_type%'";
                    }
                    if (!empty($court_name)) {
                        $query .= " AND x.`court_name` LIKE '%$court_name%'";
                    }
                    if (!empty($state)) {
                        $query .= " AND x.`state` LIKE '%$state%'";
                    }
                    if (!empty($district)) {
                        $query .= " AND x.`district` LIKE '%$district%'";
                    }

                    if (!empty($email_id)) {
                        $query .= " AND x.`email_id` LIKE '%$email_id%'";
                    }
                    if (!empty($fullname)) {
                        $query .= " AND x.`created_by` LIKE '%$fullname%'";
                    }
                    if (!empty($status)) {
                        if ($status == 2) {
                            $query .= " AND (x.status = '0' OR x.status = '2')";
                        } else {
                            $query .= " AND x.status = '" . $status . "'";
                        }
                    }
                    if (!empty($altbsurch)) {
                        $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR z.`court_type` LIKE '%$altbsurch%' OR x.`court_name` LIKE '%$altbsurch%' OR a.`sname` LIKE '%$altbsurch%' OR b.`distname` LIKE '%$altbsurch%' OR x.`email_id` LIKE '%$altbsurch%' OR y.`fullname` LIKE '%$altbsurch%' OR x.`phone_no` LIKE '%$altbsurch%' OR x.`status` LIKE '%$altbsurch%' OR x.`email_id` LIKE '%$altbsurch%')";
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
                        echo "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE 1=1 $query $query1 $dates ORDER BY x.`id` DESC";
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE 1=1 $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '0') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE (x.`status` = '2' OR x.`status` = '0') $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname`, d.`check_status`,d.`created_by`, d.`crt_court_id` FROM `leg_create_court` as x LEFT JOIN `mstr_emp` AS y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` LEFT JOIN `leg_create_court_history_dtls` as d on x.id = d.`crt_court_id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '" . $tabid . "' AND d.`check_status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }


                    $i = 1;

                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "master/legal/create_court/approve_court_type.php?court_type=pending";
                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dtntm = explode(" ", $dt1);
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "leg_create_court_history_dtls";
                        $fieldname = "crt_court_id";
                        $refid = $fetch->id;
                        $refcolmn = "check_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount = '';
                        $dtlsapprovercol = "created_by";
                        $tblid = "id";
                        $hstg_nm = "stage_no";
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
                            $data = statuswithother($con, 'leg_create_court_history_dtls', 'crt_court_id', $refid, $stat, 'created_by', 'check_status');
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($empId, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->court_type) ? $fetch->court_type : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->sname) ? $fetch->sname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->distname) ? $fetch->distname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->phone_no) ? $fetch->phone_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->email_id) ? $fetch->email_id : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo $status; ?></td>
                                <td class="text-center"><?php echo $data; ?></td>
                                <?php $i++;
                                }
                            } else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->court_type) ? $fetch->court_type : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->court_name) ? $fetch->court_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->sname) ? $fetch->sname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->distname) ? $fetch->distname : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->phone_no) ? $fetch->phone_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->email_id) ? $fetch->email_id : 'Not Available'); ?></td>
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
$mpdf->Output('All_Party_type.pdf', 'D');
exit;

?>