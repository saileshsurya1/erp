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
        <h2 colspan="16" align="center">ALL EMD</h2>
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
                        <th class="text-center" id="emd_id">EMD ID</th>
                        <th class="text-center" id="orgntn">Organisation</th>
                        <th class="text-center" id="emd_date">Prepared Date</th>
                        <th class="text-center" id="emd_date">Date</th>
                        <th class="text-center" id="emd_amount">Amount</th>
                        <th class="text-center" id="emd_tndrno">Tender No</th>
                        <th class="text-center" id="emd_state">State</th>
                        <th class="text-center" id="fullnme">Prepared By</th>
                        <th class="text-center" id="dprtmnt">Department</th>
                        <th class="text-center" id="status">Status</th>
                        <th class="text-center" id="status">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tabid = $_GET['tabid'];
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
                    // CONDITION
                    $claim_date = mysqli_real_escape_string($con, $_GET['claim_date']); // Prevent SQL-Injection
                    $orgnstion = mysqli_real_escape_string($con, $_GET['orgnstion']);
                    $emd_id = mysqli_real_escape_string($con, $_GET['emd_id']);
                    $numeric_id = str_replace('EMD', '', $emd_id);
                    $emd_amnt = mysqli_real_escape_string($con, $_GET['emd_amnt']);
                    $emd_tender_no = mysqli_real_escape_string($con, $_GET['emd_tender_no']);
                    $sname = mysqli_real_escape_string($con, $_GET['sname']);
                    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
                    $department = mysqli_real_escape_string($con, $_GET['department']);
                    $status =  mysqli_real_escape_string($con, $_GET['status']);
                    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);
                    $query = "";
                    $query1 = "";

                    if ($emd_id != '') {
                        $numeric_id = str_replace('EMD', '', $emd_id); // Extract the numeric part
                        $query .= " AND x.`id` = '" . $numeric_id . "' ";
                    }
                    if ($orgnstion != '') {
                        $query .= " AND x.`orgnstion` ='" . $orgnstion . "' ";
                    }
                    if ($emd_amnt != '') {
                        $query .= " AND x.`emd_amnt` ='" . $emd_amnt . "' ";
                    }
                    if ($emd_tender_no != '') {
                        $query .= " AND x.`emd_tender_no` = '" . $emd_tender_no . "'";
                    }
                    if ($sname != '') {
                        $query .= " AND x.`state_emd`  ='" . $sname . "'";
                    }
                    if ($fullname != '') {
                        $query .= " AND x.`created_by` = '" . $fullname . "'";
                    }
                    if ($department != '') {
                        $query .= " AND x.`dept_emd` = '" . $department . "'";
                    }
                    if ($status != '') {
                        if ($status == 2) {
                            $query .= " AND (x.status = '0' OR x.status = '2')";
                        } else {
                            $query .= " AND x.status = '" . $status . "'";
                        }
                    }
                    if ($altbsurch != '') {
                        // Check if the search term starts with 'EMD'
                        if (preg_match('/^EMD(\d+)/i', $altbsurch, $matches)) {
                            // Extract the numeric part after 'EMD'
                            $altbsurch = $matches[1];
                            $query1 .= " AND (x.`id` LIKE '%" . $altbsurch . "%')";
                        } else {
                            $query1 .= " AND (x.`emdpreprd_dt` LIKE '%" . $altbsurch . "%' OR x.`emdd_dt` LIKE '%" . $altbsurch . "%' OR o.`organisation` LIKE '%" . $altbsurch . "%' OR x.`id` LIKE '%" . $altbsurch . "%' OR x.`emd_amnt` LIKE '%" . $altbsurch . "%' OR t.`tndrnum` LIKE '%" . $altbsurch . "%' OR s.`sname` LIKE '%" . $altbsurch . "%' OR m.`fullname` LIKE '%" . $altbsurch . "%' OR f.`department` LIKE '%" . $altbsurch . "%' OR x.`status` LIKE '%" . $altbsurch . "%')";
                        }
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
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE 1=1 $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '4') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, d.`emd_id`, d.`check_status`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` LEFT JOIN `fin_emd_enquiry_msgs` as d on x.`id` = d.`emd_id` WHERE x.`status` = '" . $tabid . "' AND d.`check_status` = '" . $tabid . "' AND d.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '0') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '6') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '3') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    } else if ($tabid == '1') {
                        $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.`totl_amnt`, x.`emdpreprd_dt`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $empId . "' $query $query1 $dates ORDER BY x.`id` DESC");
                    }

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }

                    $i = 1;

                    while ($fetch = mysqli_fetch_object($result)) {
                        $url = "finance/security/emd_processing/allemd.php";
                        $dt1 = $fetch->emdd_dt;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt1));
                        $dt = $fetch->emdpreprd_dt;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts2 = date($datefomat, strtotime($dt));
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "fin_emd_enquiry_msgs";
                        $fieldname = "emd_id";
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
                            $data = statuswithother($con, 'fin_emd_enquiry_msgs', 'emd_id', $refid, $stat, 'created_by');
                            $color1 = 'color:Green';
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($empId, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo (!empty("EMD" . $fetch->id) ? "EMD" . $fetch->id : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts2 : 'Not Available') ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available'); ?></td>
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
                                <td class="text-center"><?php echo (!empty("EMD" . $fetch->id) ? "EMD" . $fetch->id : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->orgn) ? $fetch->orgn : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts2 : 'Not Available') ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->emd_amnt) ? $fetch->emd_amnt : 'Not Available'); ?></td>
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
$mpdf->Output('All_Emd.pdf', 'D');
exit;
?>