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
        <h2 colspan="16" align="center">ALL CPBG</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr>
                        <th class="text-center" id="sl_no">Sl No.</th>
                        <th class="text-center" id="cpbg_no">CPBG ID</th>
                        <th class="text-center" id="orgntn">Organisation</th>
                        <th class="text-center" id="cpbg_date">Prepared Date</th>
                        <th class="text-center" id="rtrndt">Returnable Date</th>
                        <th class="text-center" id="cpbg_amount">Amount</th>
                        <th class="text-center" id="cpbg_tndrno">Tender No</th>
                        <th class="text-center" id="cpbg_state">State</th>
                        <th class="text-center" id="fullnme">Prepared By</th>
                        <th class="text-center" id="dprtmnt">Department</th>
                        <th class="text-center" id="status">Status</th>
                        <th class="text-center" id="status">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tabid_q = $_GET['id'];
                    $sessionid = $_GET['empid'];
                    $empId = $_SESSION['ERP_SESS_ID'];
                    $statusMapping = array(
                        '1' => 'Approve',
                        '0' => 'Pending',
                        '2' => 'Pending',
                        '3' => 'Recheck',
                        '6' => 'Reject',
                        '4' => 'Hold'
                    );

                    // Initialize variables
                    $query = "";
                    $query1 = "";
                    $dates = "";
                    // Check for cpbg_type and set the tabid accordingly
                    $cpbg_type = $_GET['cpbg_type'];
                    if ($cpbg_type == 'approve') {
                        $tabid = '1';
                    } else if ($cpbg_type == 'pending') {
                        $tabid = '0';
                    } else if ($cpbg_type == 'reject') {
                        $tabid = '6';
                    } else if ($cpbg_type == 'hold') {
                        $tabid = '4';
                    } else if ($cpbg_type == 'recheck') {
                        $tabid = '3';
                    } else {
                        $tabid = '10';
                    }

                    // SQL-injection prevention
                    $orgnstion = mysqli_real_escape_string($con, $_GET['orgnstion']);
                    $cpbg_id = mysqli_real_escape_string($con, $_GET['cpbg_id']);
                    $numeric_id = str_replace('CPBG', '', $cpbg_id);
                    $cpbg_amnt = mysqli_real_escape_string($con, $_GET['cpbg_amnt']);
                    $cpbg_tender_no = mysqli_real_escape_string($con, $_GET['cpbg_tender_no']);
                    $sname = mysqli_real_escape_string($con, $_GET['sname']);
                    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
                    $department = mysqli_real_escape_string($con, $_GET['department']);
                    $status = mysqli_real_escape_string($con, $_GET['status']);
                    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

                    // Combine filters based on parameters
                    if ($orgnstion != '') {
                        $query .= " AND x.orgnstion = '$orgnstion'";
                    }
                    if ($cpbg_id != '') {
                        $numeric_id = str_replace('CPBG', '', $cpbg_id); // Extract the numeric part
                        $query .= " AND x.`id` = '" . $numeric_id . "' ";
                    }
                    if ($cpbg_amnt != '') {
                        $query .= " AND x.cpbg_amnt = '$cpbg_amnt'";
                    }
                    if ($cpbg_tender_no != '') {
                        $query .= " AND x.cpbg_tender_no = '$cpbg_tender_no'";
                    }
                    if ($sname != '') {
                        $query .= " AND x.state_cpbg = '$sname'";
                    }
                    if ($fullname != '') {
                        $query .= " AND x.created_by = '$fullname'";
                    }
                    if ($department != '') {
                        $query .= " AND x.dept_cpbg = '$department'";
                    }
                    if ($status != '') {
                        if ($status == 2) {
                            $query .= " AND (x.status = '0' OR x.status = '2')";
                        } else {
                            $query .= " AND x.status = '$status'";
                        }
                    }
                    if ($altbsurch != '') {
                        if (preg_match('/^CPBG(\d+)/i', $altbsurch, $matches)) {
                            $numeric_id = $matches[1];
                            $query1 .= " AND (x.`id` LIKE '%" . $numeric_id . "%')";
                        } else {
                            $query1 .= " AND (x.`cpbgd_dt` LIKE '%" . $altbsurch . "%' OR x.`return_dt` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%' OR CAST(x.`id` AS CHAR) LIKE '%" . $altbsurch . "%' OR x.`cpbg_amnt` LIKE '%" . $altbsurch . "%' OR t.`tndrnum` LIKE '%" . $altbsurch . "%' OR s.`sname` LIKE '%" . $altbsurch . "%' OR m.`fullname` LIKE '%" . $altbsurch . "%' OR f.`department` LIKE '%" . $altbsurch . "%' OR x.`status` LIKE '%" . $altbsurch . "%')";
                        }
                    }

                    // Date filter
                    $date1 = !empty($_GET['fdt']) ? date("Y-m-d", strtotime($_GET['fdt'])) : '';
                    $date2 = !empty($_GET['tdt']) ? date("Y-m-d", strtotime($_GET['tdt'])) : '';

                    if (!empty($date1) && !empty($date2)) {
                        $dates = " AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2'";
                    } elseif (!empty($date1)) {
                        $dates = " AND DATE(x.`created_on`) = '$date1'";
                    } elseif (!empty($date2)) {
                        $dates = " AND DATE(x.`created_on`) = '$date2'";
                    }
                    if ($tabid == '10') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE 1=1 $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, d.`cpbg_id`, d.`check_status`, m.`fullname` as raiser, emp.`fullname` as approver, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x LEFT JOIN `fin_cpbg_enquiry_msgs` d ON x.id = d.cpbg_id LEFT JOIN `mstr_emp` m ON m.`id` = x.`created_by` LEFT JOIN `mstr_emp` emp ON emp.`id` = d.`created_by` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND d.`check_status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '0') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }
                    //echo "SELECT x.`id`, x.`cpbgpreprd_dt`, x.`cpbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`cpbg_amnt`, x.`cpbg_tender_no`, x.`state_cpbg`, x.`created_by`, x.`dept_cpbg`, x.`status`, x.`stage_no`, x.`totl_amnt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_cpbgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_cpbg` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_cpbg` = f.`id` LEFT JOIN `tend_searching` t ON x.`cpbg_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') ORDER BY x.`id` DESC";exit;

                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "finance/security/cpbg_processing/allcpbg.php";
                        $dt1 = $fetch->cpbgd_dt;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dt = $fetch->return_dt;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts2 = date($datefomat, strtotime($dt));
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "fin_cpbg_enquiry_msgs";
                        $fieldname = "cpbg_id";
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
                            $color = 'color:orange';
                        } else {
                            $getfield = "remarks";
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            $color = 'color:green';
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                            $color1 = 'color:Red';
                        } else {
                            $data = statuswithother($con, 'fin_cpbg_enquiry_msgs', 'cpbg_id', $fetch->id, $stat, 'created_by');
                            $color1 = 'color:Green';
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($empId, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo (!empty("CPBG" . $fetch->id) ? "CPBG" . $fetch->id : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available') ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts2 : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->cpbg_amnt) ? $fetch->cpbg_amnt : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->stte) ? $fetch->stte : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo $status; ?></td>
                                    <td class="text-center"><?php echo $data ?></td>;
                                <?php $i++;
                                }
                            } else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty("CPBG" . $fetch->id) ? "CPBG" . $fetch->id : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available') ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts2 : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->cpbg_amnt) ? $fetch->cpbg_amnt : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->tndrnm) ? $fetch->tndrnm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->stte) ? $fetch->stte : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->dptmnt) ? $fetch->dptmnt : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo $status; ?></td>
                                <td class="text-center"><?php echo $data ?></td>;
                            <?php $i++;
                            }
                            ?>
                        </tr>
                    <?php
                    }
                    ?>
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
$mpdf->Output('All_CPBG.pdf', 'D');
exit;

?>