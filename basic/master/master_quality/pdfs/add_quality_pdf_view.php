<?php
ob_start();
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
        <h2 colspan="16" align="center">Add Quality</h2>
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
                        <th class="text-center">Quality</th>
                        <th class="text-center">Minimum Amount</th>
                        <th class="text-center">Maximum Amount</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Created On</th>
                        <th class="text-center">Description</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $quality_type = $_GET['quality_type'];
                    if ($quality_type == 'approve') {
                        $tabid = '1';
                    } else if ($quality_type == 'pending') {
                        $tabid = '0';
                    } else if ($quality_type == 'reject') {
                        $tabid = '6';
                    } else if ($quality_type == 'hold') {
                        $tabid = '4';
                    } else if ($quality_type == 'recheck') {
                        $tabid = '3';
                    } else {
                        $tabid = '10';
                    }
                    //echo $tabid; exit;
                    $tabid_q = $_GET['id'];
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
                        $quality = mysqli_real_escape_string($con, $_GET['quality']); // Prevent SQL-Injection
                        $min_amount = mysqli_real_escape_string($con, $_GET['min_amount']);
                        $max_amount = mysqli_real_escape_string($con, $_GET['max_amount']);
                        $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
                        $description = mysqli_real_escape_string($con, $_GET['description']);
                        $status =  mysqli_real_escape_string($con, $_GET['status']);
                        $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

                        if ($quality != '') {
                            $query .= " AND x.`policy` LIKE '%$policy%'";
                        }
                        if ($min_amount != '') {
                            $query .= " AND x.`min_amount` LIKE '%$min_amount%'";
                        }
                        if ($max_amount != '') {
                            $query .= " AND x.`max_amount` LIKE '%$max_amount%'";
                        }
                        if ($fullname != '') {
                            $query .= " AND x.`created_by` LIKE '%$fullname%'";
                        }
                        if ($description != '') {
                            $query .= " AND x.`description` LIKE '%$description%'";
                        }
                        if ($status != '') {
                            $query .= " AND x.`status` LIKE '%$status%'";
                        }
                        if ($altbsurch != '') {
                            $query1 .= " AND (x.`quality` LIKE '%$altbsurch%' OR x.`min_amount` LIKE '%$altbsurch%' OR x.`max_amount` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%' OR x.`description` LIKE '%$altbsurch%' OR x.`status` LIKE '%$altbsurch%')";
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
                            $result = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.description, x.`stage_no`, x.`status`, m.fullname as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`created_by`= '" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC ");
                        } else if ($tabid == '4') {
                            $result = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, m.`fullname` as raiser, m.`fullname` as approver, d.`quality_id`, d.`check_status` FROM `fin_quality_details` as x LEFT JOIN `fin_quality_history_details` as d on x.id = d.`quality_id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.id WHERE x.`status` = '4' AND d.`check_status` = '4' AND x.`created_by` ='" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                        } else if ($tabid == '6') {
                            $result = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.description, x.`stage_no`, x.`status`, m.fullname as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                        } else if ($tabid == '3') {
                            $result = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.description, x.`stage_no`, x.`status`, m.fullname as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                        } else if ($tabid == '1') {
                            $result = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.description, x.`stage_no`, x.`status`, m.fullname as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '" . $tabid . "' AND x.`created_by`= '" . $sessionid . "' $query $query1 $dates ORDER BY x.`id` DESC");
                        }

                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }


                    $i = 1;

                    while ($fetch = mysqli_fetch_object($result)) {

                        $url = "master/master_quality/quality_approval.php?quality_type=pending";
                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $menuid = getMenuById($con, $url);
                        $stat = ($fetch->status != '') ? $fetch->status : '';
                        $stage_no = $fetch->stage_no;
                        $table = "fin_quality_history_details";
                        $fieldname = "quality_id";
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
                            $data = statuswithother($con, 'fin_quality_history_details', 'quality_id', $fetch->id, $stat, 'created_by');
                            $color1 = 'color:Green';
                        }
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            if (in_array($sessionid, $approver_values) && $tabid == 0) { { ?>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->quality) ? $fetch->quality : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->min_amount) ? $fetch->min_amount : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->max_amount) ? $fetch->max_amount : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->description) ? $fetch->description : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo $status; ?></td>
                                    <td class="text-center"><?php echo $data; ?></td>
                                <?php $i++;
                                }
                            } else if ($tabid == 3 || $tabid == 4 || $tabid == 6 || $tabid == 1 || $tabid == 10) { ?>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->quality) ? $fetch->quality : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->min_amount) ? $fetch->min_amount : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->max_amount) ? $fetch->max_amount : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->raiser) ? $fetch->raiser : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->description) ? $fetch->description : 'Not Available'); ?></td>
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
$mpdf->Output('Add_Quality_type.pdf', 'D');
exit;

?>