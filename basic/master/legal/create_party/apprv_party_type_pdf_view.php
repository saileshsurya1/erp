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
        <h2 colspan="16" align="center">Approve Party</h2>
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
                        <th class="text-center" id="party_type">Party Type</th>
                        <th class="text-center" id="party_name">Party Name</th>
                        <th class="text-center" id="rspnsble_prsn">Responsible Person</th>
                        <th class="text-center" id="gvtId_no">Govt. Id No.</th>
                        <th class="text-center" id="phone_no">Phone No.</th>
                        <th class="text-center" id="prty_email_id">Email Id</th>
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
                    
                    $party_type = isset($_GET['party_type']) ? mysqli_real_escape_string($con, $_GET['party_type']) : '';
                    $party_name = isset($_GET['party_name']) ? mysqli_real_escape_string($con, $_GET['party_name']) : '';
                    $rspnsble_prsn = isset($_GET['rspnsble_prsn']) ? mysqli_real_escape_string($con, $_GET['rspnsble_prsn']) : '';
                    $gvtId_no = isset($_GET['gvtId_no']) ? mysqli_real_escape_string($con, $_GET['gvtId_no']) : '';
                    $phone_no = isset($_GET['phone_no']) ? mysqli_real_escape_string($con, $_GET['phone_no']) : '';
                    $prty_email_id = isset($_GET['prty_email_id']) ? mysqli_real_escape_string($con, $_GET['prty_email_id']) : '';
                    $fullname = isset($_GET['fullname']) ? mysqli_real_escape_string($con, $_GET['fullname']) : '';
                    $status = isset($_GET['status']) ? mysqli_real_escape_string($con, $_GET['status']) : '';
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';


                    $query = "";
                    $query1 = "";

                    if (!empty($party_type)) {
                        $query .= " AND z.`party_type` LIKE '%$party_type%'";
                    }
                    if (!empty($party_name)) {
                        $query .= " AND x.`party_name` LIKE '%$party_name%'";
                    }
                    if (!empty($rspnsble_prsn)) {
                        $query .= " AND x.`rspnsble_prsn` LIKE '%$rspnsble_prsn%'";
                    }
                    if (!empty($gvtId_no)) {
                        $query .= " AND x.`gvtId_no` LIKE '%$gvtId_no%'";
                    }
                    if (!empty($phone_no)) {
                        $query .= " AND x.`phone_no` LIKE '%$phone_no%'";
                    }
                    if (!empty($prty_email_id)) {
                        $query .= " AND x.`prty_email_id` LIKE '%$prty_email_id%'";
                    }
                    if (!empty($fullname)) {
                        $query .= " AND x.`created_by` LIKE '%$fullname%'";
                    }
                    if (!empty($status)) {
                        $query .= " AND x.`status` LIKE '%$status%'";
                    }
                    if (!empty($altbsurch)) {
                        $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR z.`party_type` LIKE '%$altbsurch%' OR x.`gvtId_no` LIKE '%$altbsurch%' OR x.`party_name` LIKE '%$altbsurch%' OR x.`rspnsble_prsn` LIKE '%$altbsurch%' OR y.`fullname` LIKE '%$altbsurch%' OR x.`phone_no` LIKE '%$altbsurch%' OR x.`prty_email_id` LIKE '%$altbsurch%' OR x.`status` LIKE '%$altbsurch%')";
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

                    if ($tabid == '0') {
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.party_type FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` WHERE (x.`status` = '2' OR x.`status` = '0') $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT x.*, y.`fullname` as raiser, z.party_type, d.`check_status`, d.`crt_prty_id` FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` LEFT JOIN `leg_create_party_history_dtls` as d on x.`id` = d.`crt_prty_id` WHERE x.`status` = '" . $tabid . "' AND d.`check_status` = '" . $tabid . "' AND d.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }

                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "master/legal/create_party/approve_party_type.php?create_type=pending";
                        $menuid = getMenuById($con, $url);

                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dtntm = explode(" ", $dt1);
                        $stat = $fetch->status;
                        $stage_no = $fetch->stage_no;
                        $table = "leg_create_party_history_dtls";
                        $fieldname = "crt_prty_id";
                        $refid = $fetch->id;
                        $refcolmn = "check_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount = '';
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                        if ($stat == 0) {
                            $status = 'Request Raised';
                        } else {
                            $getfield = "remarks";
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                        } else {
                            $data = statuswithother($con, 'leg_create_party_history_dtls', 'crt_prty_id', $refid, $stat, 'created_by');
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($empId, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->party_type) ? $fetch->party_type : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->rspnsble_prsn) ? $fetch->rspnsble_prsn : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->gvtId_no) ? $fetch->gvtId_no : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->phone_no) ? $fetch->phone_no : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->prty_email_id) ? $fetch->prty_email_id : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo $status; ?></td>
                                    <td class="text-center"><?php echo $data; ?></td>
                                <?php $i++;
                                }
                            } else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->party_type) ? $fetch->party_type : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->party_name) ? $fetch->party_name : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->rspnsble_prsn) ? $fetch->rspnsble_prsn : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->gvtId_no) ? $fetch->gvtId_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->phone_no) ? $fetch->phone_no : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->prty_email_id) ? $fetch->prty_email_id : 'Not Available'); ?></td>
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
$mpdf->Output('Party_approval.pdf', 'D');
exit;

?>