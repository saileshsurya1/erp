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
        <h2 colspan="16" align="center">Add Lawyer</h2>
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
                        <th class="text-center" id="lawyer_name">Lawyer Name</th>
                        <th class="text-center" id="lawyer_type">Lawyer Type</th>
                        <th class="text-center" id="licence_no">Licence Number</th>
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
                    $lawyer_name = isset($_GET['lawyer_name']) ? mysqli_real_escape_string($con, $_GET['lawyer_name']) : '';
                    $lawyer_type = isset($_GET['lawyer_type']) ? mysqli_real_escape_string($con, $_GET['lawyer_type']) : '';
                    $licence_no = isset($_GET['licence_no']) ? mysqli_real_escape_string($con, $_GET['licence_no']) : '';
                    $phone_no = isset($_GET['phone_no']) ? mysqli_real_escape_string($con, $_GET['phone_no']) : '';
                    $email_id = isset($_GET['email_id']) ? mysqli_real_escape_string($con, $_GET['email_id']) : '';
                    $fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
                    $status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';

                    $query = "";
                    $query1 = "";

                    if (!empty($lawyer_name)) {
                        $query .= " AND x.`lawyer_name` LIKE '%$lawyer_name%'";
                    }
                    if (!empty($lawyer_type)) {
                        $query .= " AND z.`lawyer_type` LIKE '%$lawyer_type%'";
                    }
                    if (!empty($licence_no)) {
                        $query .= " AND x.`licence_no` LIKE '%$licence_no%'";
                    }
                    if (!empty($phone_no)) {
                        $query .= " AND x.`phone_no` LIKE '%$phone_no%'";
                    }
                    if (!empty($email_id)) {
                        $query .= " AND x.`email_id` LIKE '%$email_id%'";
                    }
                    if (!empty($fullname)) {
                        $query .= " AND x.`created_by` LIKE '%$fullname%'";
                    }
                    if (!empty($status)) {
                        $query .= " AND x.`status` LIKE '%$status%'";
                    }
                    if (!empty($altbsurch)) {
                        $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR x.`lawyer_name` LIKE '%$altbsurch%' OR z.`lawyer_type` LIKE '%$altbsurch%' OR x.`licence_no` LIKE '%$altbsurch%' OR x.`email_id` LIKE '%$altbsurch%' OR y.`fullname` LIKE '%$altbsurch%' OR x.`phone_no` LIKE '%$altbsurch%' OR x.`status` LIKE '%$altbsurch%')";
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
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.lawyer_type FROM `leg_create_lawyer` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_lawyer_type` z ON x.`lawyer_type` = z.`id` WHERE x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT DISTINCT x.*, y.`fullname` as raiser, z.lawyer_type, d.`check_status`,d.`created_by`, d.`crt_lawyr_id` FROM `leg_create_lawyer` as x LEFT JOIN `mstr_emp` AS y ON x.`created_by` = y.`id` LEFT JOIN `leg_lawyer_type` z ON x.`lawyer_type` = z.`id` LEFT JOIN `leg_lawyer_history_dtls` as d on x.id = d.`crt_lawyr_id` WHERE x.`created_by`= '" . $empId . "' AND x.`status` = '" . $tabid . "' AND d.`check_status` = '" . $tabid . "' AND d.`created_by` ='" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.lawyer_type FROM `leg_create_lawyer` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_lawyer_type` z ON x.`lawyer_type` = z.`id` WHERE x.`created_by`= '" . $empId . "' AND x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.lawyer_type FROM `leg_create_lawyer` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_lawyer_type` z ON x.`lawyer_type` = z.`id` WHERE x.`created_by`= '" . $empId . "' AND x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.lawyer_type FROM `leg_create_lawyer` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_lawyer_type` z ON x.`lawyer_type` = z.`id` WHERE x.`created_by`= '" . $empId . "' AND x.`status` = '" . $tabid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }
                
                    $i = 1;

                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending";
                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dtntm = explode(" ", $dt1);
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "leg_lawyer_history_dtls";
                        $fieldname = "crt_lawyr_id";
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
                            $data = statuswithother($con, 'leg_lawyer_history_dtls', 'crt_lawyr_id', $refid, $stat, 'created_by', 'check_status');
                        }
                    ?>
                        <tr>
                            <?php
                            if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->lawyer_name) ? $fetch->lawyer_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->lawyer_type) ? $fetch->lawyer_type : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->licence_no) ? $fetch->licence_no : 'Not Available'); ?></td>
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
$mpdf->Output('my_lawyer_type.pdf', 'D');
exit;

?>