<?php session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
require_once('function.php');
ob_start();
// Initialize mPDF
$mpdf = new mPDF(
    'c',        // mode - default ''
    'A4-L',     // format - A4, for example, default ''
    10,         // font size - default 0
    'Calibri',  // default font family
    10,         // margin_left
    10,         // margin right
    10,         // margin top
    10,         // margin bottom
    5,          // margin header
    5,          // margin footer
    'L'         // L - landscape, P - portrait
);
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
?>
</style>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <h2 align="center">Manual Attendance Report Lists</h2>
            <hr>
            <table border="1" style="border-collapse: collapse; font-family: Arial;" cellpadding="8">
                <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>Type</th>
                        <th>Applied Date</th>
                        <th>Raised By</th>
                        <th>Department</th>
                        <th>Organization</th>
                        <th>Reporting Authority</th>
                        <th>IN/OUT Time</th>
                        <th>IN/OUT Bio Time</th>
                        <th>Created On</th>
                        <th>User Message</th>
                        <th>Status Details</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET['tab'])) {
                        $tab = $_GET['tab'];
                    }
                    if (isset($_GET['action'])) {
                        $action = $_GET['action'];
                    }
                    if (isset($_GET['query']) && isset($_GET['tab']) && $_GET['tab'] == 'pending_tab') {
                        $query = $_GET['query'];
                        $newfrmDate = $_GET['fromDate'] ? $_GET['fromDate'] : '';
                        $newtoDate = $_GET['toDate'] ? $_GET['toDate'] : '';
                        $creator = $_GET['creator'] ? $_GET['creator'] : '';
                        $dept = $_GET['dept'] ? $_GET['dept'] : '';
                        $searchorg = $_GET['searchorg'] ? $_GET['searchorg'] : '';
                        $search_input_all = $_GET['search_input_all'] ? $_GET['search_input_all'] : '';

                        if ($newfrmDate && $newtoDate) {
                            $query .= " AND m.pdate BETWEEN '$newfrmDate' AND '$newtoDate'";
                        } elseif ($newfrmDate) {
                            $query .= " AND m.pdate LIKE '%$newfrmDate%'";
                        } elseif ($newtoDate) {
                            $query .= " AND m.pdate LIKE '%$newtoDate%'";
                        }

                        if ($dept) {
                            $query .= " AND x.dept='$dept'";
                        }

                        if ($creator) {
                            $query .= " AND m.mstr_emp_id='$creator'";
                        }

                        if ($searchorg) {
                            $query .= " AND p.id='$searchorg'";
                        }

                        if ($search_input_all) {
                            $query .= " AND (DATE_FORMAT(m.pdate, '%d-%m-%Y') LIKE '%$search_input_all%' OR y.fullname LIKE '%$search_input_all%' OR z.dept_name LIKE '%$search_input_all%' OR p.`organisation` LIKE '%$search_input_all%')";
                        }
                        $query .= " ORDER BY m.created_on DESC";
                        $result = mysqli_query($con, $query);

                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                            $url = "hr/attendance/hr_attendance_aprvl.php";
                            $menuid = getMenuById($con, $url);
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $stat = $stage_no = $refid = '';
                            $empid = $fetch->mstr_emp_id;

                            if ($fetch->in_status == '2' && ($fetch->out_status == '2')) {
                                if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')) {
                                    $refid = '"' . $fetch->refout . '"';
                                    $stat = $fetch->out_app_status;
                                    $stage_no = $fetch->out_stage;
                                    $bio_time = ($bio_data->p_out_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_out_time)) : '00:00:00';
                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT `message` FROM `hr_att_aprvl_history` WHERE `mstr_id` = '$empid' AND `pdate` = '$fetch->pdate' AND `typ` = 'out' LIMIT 1"));
                                    $msg = $ftch_msg->message;
                                } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')) {
                                    $refid = '"' . $fetch->refin . '"';
                                    $stat = $fetch->in_app_status;
                                    $stage_no = $fetch->in_stage;
                                    $bio_time = ($bio_data->p_in_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_in_time)) : '00:00:00';
                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT `message` FROM `hr_att_aprvl_history` WHERE `mstr_id` = '$empid' AND `pdate` = '$fetch->pdate' AND `typ` = 'in' LIMIT 1"));
                                    $msg = $ftch_msg->message;
                                }
                            } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                                $refid = '"' . $fetch->refin . '"';
                                $stat = $fetch->in_app_status;
                                $stage_no = $fetch->in_stage;
                                $bio_time = ($bio_data->p_in_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_in_time)) : '00:00:00';
                                // Fetch message
                                $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT `message` FROM `hr_att_aprvl_history` WHERE `mstr_id` = '$empid' AND `pdate` = '$fetch->pdate' AND `typ` = 'in' LIMIT 1"));
                                $msg = $ftch_msg->message;
                            } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                                $refid = '"' . $fetch->refout . '"';
                                $stat = $fetch->out_app_status;
                                $stage_no = $fetch->out_stage;
                                $bio_time = ($bio_data->p_out_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_out_time)) : '00:00:00';
                                // Fetch message
                                $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT `message` FROM `hr_att_aprvl_history` WHERE `mstr_id` = '$empid' AND `pdate` = '$fetch->pdate' AND `typ` = 'out' LIMIT 1"));
                                $msg = $ftch_msg->message;
                            }

                            $table = "hr_att_aprvl_history";
                            $fieldname = "refid";
                            $refcolmn = "aprvl_status";
                            $getfield = "remark";
                            $deptid = getdeptid($con, $empid);

                            $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' :
                                getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));

                            $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                            if ($fetch->in_status == '2' && ($fetch->out_status == '2')) {
                                if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')) {
                                    $type = 'OUT';
                                    $att_type = $type;
                                    $created_on = date('d-m-Y', strtotime($fetch->pdate));
                                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                                } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')) {
                                    $type = 'IN';
                                    $att_type = $type;
                                    $created_on = date('d-m-Y', strtotime($fetch->pdate));
                                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                                }
                            } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                                $type = 'IN';
                                $att_type = $type;
                                $created_on = date('d-m-Y', strtotime($fetch->pdate));
                                $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                            } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                                $type = 'OUT';
                                $att_type = $type;
                                $created_on = date('d-m-Y', strtotime($fetch->pdate));
                                $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                            }

                            $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
                            $created_by = $fetch->fullname;
                            $raftch = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                            $raftchrs = mysqli_fetch_object($raftch);
                            $reporting_person = $raftchrs->fullname;
                            $dept_name = $fetch->dept_name;
                            $organisation = $fetch->organisation;
                            $project_id = $subproj_id = $request_amount = '';
                            $approver_values = [];

                            $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                            $getapproval = mysqli_fetch_object($approval_sqry);
                            $parent_id = $getapproval->id;
                            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                            $empdtls = [];

                            if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                                // PEND WITH START FOR RA
                                $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
                                $emplid = [];
                                foreach ($splrsql as $value) {
                                    $emplid[] = $value['auth_emp_id'];
                                }

                                if (in_array(1, $emplid)) {
                                    array_push($emplid, 42);
                                    $employeeid = implode(",", $emplid);
                                    $approver_values = explode(',', $employeeid);
                                } else {
                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                    $approver_array[] = $employeeid;
                                    $approver_values = explode(',', $approver_array[0]);
                                }

                                // PEND WITH END FOR RA
                            } elseif (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                $approver_array[] = $employeeid;
                                $approver_values = explode(',', $approver_array[0]);
                            } else {
                                $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = 0");
                                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                                $dtlsparentid = $getapprovaldtls->id;
                                $employeeid = [];
                                if ($getapprovaldtls->emp_type == 'IN') {

                                    $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

                                    $emplid = array();

                                    while ($row = mysqli_fetch_object($approval_empdtls)) {
                                        $emplid[] = $row->emp_id;
                                    }

                                    $employeeid[] = implode(",", $emplid);
                                } else {
                                    $employeeid[] = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id = '', $subproj_id = '', $deptid, $empid);
                                }
                                if ($getapprovaldtls->emp_type == 'RA') {

                                    if (in_array(1, $employeeid)) {
                                        array_push($employeeid, 42);
                                    }
                                    $employees = implode(",", $employeeid);
                                    $approver_values = explode(',', $employees);
                                } else {
                                    $employees = implode(",", $employeeid);
                                    $approver_values = explode(',', $employees);
                                }
                            }
                            if (in_array($sessionid, $approver_values)) {
                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $type; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $created_by; ?></td>
                                    <td><?php echo $dept_name; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $reporting_person; ?></td>
                                    <td><?php echo $applied_time; ?></td>
                                    <td><?php echo $bio_time; ?></td>
                                    <td><?php echo $entry_time; ?></td>
                                    <td><?php echo $msg; ?></td>
                                    <td><?php echo $data; ?></td>
                                    <td><?php echo $status; ?></td>
                                </tr>
                                <?php
                            }
                        }
                    } elseif (isset($_GET['query']) && isset($_GET['tab']) && $_GET['tab'] != 'pending_tab') {
                        $query = $_GET['query'];
                        if ($action) {
                            $newfrmDate = $_GET['fromDate'] ? $_GET['fromDate'] : '';
                            $newtoDate = $_GET['toDate'] ? $_GET['toDate'] : '';
                            $creator = $_GET['creator'] ? $_GET['creator'] : '';
                            $dept = $_GET['dept'] ? $_GET['dept'] : '';
                            $searchorg = $_GET['searchorg'] ? $_GET['searchorg'] : '';
                            $search_input_all = $_GET['search_input_all'] ? $_GET['search_input_all'] : '';

                            if ($newfrmDate && $newtoDate) {
                                $query .= " AND m.pdate BETWEEN '$newfrmDate' AND '$newtoDate'";
                            } elseif ($newfrmDate) {
                                $query .= " AND m.pdate LIKE '%$newfrmDate%'";
                            } elseif ($newtoDate) {
                                $query .= " AND m.pdate LIKE '%$newtoDate%'";
                            }

                            if ($dept) {
                                $query .= " AND x.dept='$dept'";
                            }

                            if ($creator) {
                                $query .= " AND m.mstr_emp_id='$creator'";
                            }

                            if ($searchorg) {
                                $query .= " AND p.id='$searchorg'";
                            }

                            if ($search_input_all) {
                                $query .= " AND (DATE_FORMAT(m.pdate, '%d-%m-%Y') LIKE '%$search_input_all%' OR y.fullname LIKE '%$search_input_all%' OR z.dept_name LIKE '%$search_input_all%' OR p.`organisation` LIKE '%$search_input_all%')";
                            }
                        } else {
                            $todayDate = new DateTime();
                            $firstDay = new DateTime('first day of -6 months');
                            $newFromDate = $firstDay->format('Y-m-d');
                            $newToDate = $todayDate->format('Y-m-d');
                            $query .= " AND m.pdate BETWEEN '$newFromDate' AND '$newToDate'";
                        }
                        $query .= " ORDER BY m.created_on DESC";
                        $result = mysqli_query($con, $query);

                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                            $url = "hr/attendance/hr_attendance_aprvl.php";
                            $menuid = getMenuById($con, $url);
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $empid = $fetch->mstr_emp_id;
                            $deptid = getdeptid($con, $empid);
                            $table = "hr_att_aprvl_history";
                            $fieldname = "refid";
                            $refcolmn = "aprvl_status";
                            $getfield = "remark";
                            $created_on = date('d-m-Y', strtotime($fetch->pdate));
                            $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
                            $created_by = $fetch->fullname;
                            $dept_name = $fetch->dept_name;
                            $organisation = $fetch->organisation;
                            $raftch = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` WHERE `id` = '$fetch->reporting_person'");
                            $raftchrs = mysqli_fetch_object($raftch);
                            $reporting_person = $raftchrs->fullname;

                            // Fetch bio data
                            $bio_query = mysqli_query($con, "SELECT `p_in_time`,`p_out_time` FROM `hr_attendance_mstr` WHERE `mstr_emp_id` = '$empid' AND `pdate` = '$fetch->pdate'");
                            $bio_data = mysqli_fetch_object($bio_query);

                            $statuses = [
                                'in' => ['status' => $fetch->in_status, 'app_status' => $fetch->in_app_status, 'stage' => $fetch->in_stage, 'time_field' => 'm_in_time', 'type' => 'IN', 'msg_field' => 'in', 'bio_time' => ($bio_data->p_in_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_in_time)) : '00:00:00'],
                                'out' => ['status' => $fetch->out_status, 'app_status' => $fetch->out_app_status, 'stage' => $fetch->out_stage, 'time_field' => 'm_out_time', 'type' => 'OUT', 'msg_field' => 'out', 'bio_time' => ($bio_data->p_out_time != '00:00:00') ? date('h:i:s A', strtotime($bio_data->p_out_time)) : '00:00:00']
                            ];

                            foreach ($statuses as $key => $status_data) {
                                if ($status_data['status'] == '2' && ($tab == "all_tab")) {
                                    $slno = $i;
                                    $stat = $status_data['app_status'];
                                    $stage_no = $status_data['stage'];
                                    $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                                    $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                                    $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';
                                    $bio_time = $status_data['bio_time'];

                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                                    $msg = $ftch_msg->message;

                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $status_data['type']; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><?php echo $dept_name; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $reporting_person; ?></td>
                                        <td><?php echo $applied_time; ?></td>
                                        <td><?php echo $bio_time; ?></td>
                                        <td><?php echo $entry_time; ?></td>
                                        <td><?php echo $msg; ?></td>
                                        <td><?php echo $data; ?></td>
                                        <td><?php echo $status; ?></td>
                                    </tr>
                                <?php }

                                if (($status_data['status'] == '2') && ($status_data['app_status'] == '1' || $status_data['app_status'] == '8') && ($tab == "aprv_tab")) {
                                    $slno = $i;
                                    $stat = $status_data['app_status'];
                                    $stage_no = $status_data['stage'];
                                    $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                                    $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                                    $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';
                                    $bio_time = $status_data['bio_time'];

                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                                    $msg = $ftch_msg->message;

                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $status_data['type']; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><?php echo $dept_name; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $reporting_person; ?></td>
                                        <td><?php echo $applied_time; ?></td>
                                        <td><?php echo $bio_time; ?></td>
                                        <td><?php echo $entry_time; ?></td>
                                        <td><?php echo $msg; ?></td>
                                        <td><?php echo $data; ?></td>
                                        <td><?php echo $status; ?></td>
                                    </tr>
                                <?php   }
                                if (($status_data['status'] == '2') && ($status_data['app_status'] == '3') && ($tab == "rchk_tab")) {
                                    $slno = $i;
                                    $stat = $status_data['app_status'];
                                    $stage_no = $status_data['stage'];
                                    $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                                    $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                                    $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';
                                    $bio_time = $status_data['bio_time'];

                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                                    $msg = $ftch_msg->message;

                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $status_data['type']; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><?php echo $dept_name; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $reporting_person; ?></td>
                                        <td><?php echo $applied_time; ?></td>
                                        <td><?php echo $bio_time; ?></td>
                                        <td><?php echo $entry_time; ?></td>
                                        <td><?php echo $msg; ?></td>
                                        <td><?php echo $data; ?></td>
                                        <td><?php echo $status; ?></td>
                                    </tr>
                                <?php }
                                if (($status_data['status'] == '2') && ($status_data['app_status'] == '4') && ($tab == "hold_tab")) {
                                    $slno = $i;
                                    $stat = $status_data['app_status'];
                                    $stage_no = $status_data['stage'];
                                    $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                                    $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                                    $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';
                                    $bio_time = $status_data['bio_time'];

                                    // Fetch message
                                    $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                                    $msg = $ftch_msg->message;

                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $status_data['type']; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><?php echo $dept_name; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $reporting_person; ?></td>
                                        <td><?php echo $applied_time; ?></td>
                                        <td><?php echo $bio_time; ?></td>
                                        <td><?php echo $entry_time; ?></td>
                                        <td><?php echo $msg; ?></td>
                                        <td><?php echo $data; ?></td>
                                        <td><?php echo $status; ?></td>
                                    </tr><?php }
                                        if (($status_data['status'] == '2') && ($status_data['app_status'] == '6') && ($tab == "cncl_tab")) {
                                            $slno = $i;
                                            $stat = $status_data['app_status'];
                                            $stage_no = $status_data['stage'];
                                            $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                                            $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                                            $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                                            $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';
                                            $bio_time = $status_data['bio_time'];

                                            // Fetch message
                                            $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                                            $msg = $ftch_msg->message;

                                            ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $status_data['type']; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><?php echo $dept_name; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $reporting_person; ?></td>
                                        <td><?php echo $applied_time; ?></td>
                                        <td><?php echo $bio_time; ?></td>
                                        <td><?php echo $entry_time; ?></td>
                                        <td><?php echo $msg; ?></td>
                                        <td><?php echo $data; ?></td>
                                        <td><?php echo $status; ?></td>
                                    </tr>
                    <?php   }
                                    }
                                }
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
        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }
</style>';
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="manual_attendance_report.pdf"');
header('Content-Transfer-Encoding: binary');
header('Accept-Ranges: bytes');
$mpdf->Output('manual_attendance_report.pdf', 'D');
exit;
?>