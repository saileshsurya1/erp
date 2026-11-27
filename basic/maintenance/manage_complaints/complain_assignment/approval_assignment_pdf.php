<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

// Clear any previous output
while (ob_get_level()) {
    ob_end_clean();
}

$mpdf = new mPDF('c', 'A4-L', '7', 'Arial', 10, 10, 10, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 align="center">CMC Complaint Assignment Approval List</h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$sessionid = $_SESSION['ERP_SESS_ID'];

// Get filter parameters
$menuid = isset($_REQUEST['menuid']) ? $_REQUEST['menuid'] : '';
$org_id = isset($_REQUEST['org_id']) ? $_REQUEST['org_id'] : '';
$prj_id = isset($_REQUEST['p_id']) ? $_REQUEST['p_id'] : '';
$subprj_id = isset($_REQUEST['sub_id']) ? $_REQUEST['sub_id'] : '';
$assign_id = isset($_REQUEST['assign_id']) ? $_REQUEST['assign_id'] : '';
$created_id = isset($_REQUEST['created_id']) ? $_REQUEST['created_id'] : '';
$from_dt = isset($_REQUEST['from_dt']) ? $_REQUEST['from_dt'] : '';
$to_dt = isset($_REQUEST['to_dt']) ? $_REQUEST['to_dt'] : '';
$sts = isset($_REQUEST['sts']) ? $_REQUEST['sts'] : '';
$searchall = isset($_REQUEST['searchall']) && $_REQUEST['searchall'] != 'undefined' ? trim($_REQUEST['searchall']) : '';
$tab_listdata = isset($_REQUEST['tab_listdata']) ? $_REQUEST['tab_listdata'] : '';

// Start buffering for HTML content
ob_start();
?>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;font-family: Arial;width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Sl.no</th>
                        <th class="text-center">Assignment ID</th>
                        <th class="text-center">Organisation Name</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Sub Project Name</th>
                        <th class="text-center">Assigned To</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Created Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status With</th>
                        <th class="text-center">Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $wherecon = "";
                    $wherecon1 = "";

                    // Table configuration
                    $table = "main_comp_assignment_history";
                    $fieldname = "assign_id";
                    $refcolmn = "status";
                    $stage_nm = "apvl_stage";
                    $getfield_id = "approve_by";
                    $group_id_nm = "group_id";
                    $stagenocol = "apvl_stage";
                    $statuscol = "status";
                    $main_table_nm = 'main_comp_assignment';
                    $main_table_stat_nm = 'status';
                    $main_table_stg_nm = 'apprv_stage';
                    $tblid = 'id';
                    $getfield = "remark";

                    // Organisation Filter
                    if ($org_id != "" && $org_id != "null") {
                        $wherecon .= "AND m.orgnn_id='$org_id' ";
                    }

                    // Project and Sub Project Filter
                    if ($prj_id != "" && $prj_id != "null") {
                        $wherecon .= "AND m.prj_id='$prj_id' ";
                    }

                    if ($subprj_id != "" && $subprj_id != "null") {
                        $wherecon .= "AND m.subprj_id='$subprj_id' ";
                    }

                    // Created By Filter
                    if ($created_id != "") {
                        $wherecon .= "AND m.created_by='$created_id' ";
                    }

                    // Assigned To Filter
                    if ($assign_id != "") {
                        $wherecon .= "AND m.assign_to='$assign_id' ";
                    }

                    // Status Filter
                    if ($sts != '') {
                        if ($sts == '0') {
                            $wherecon .= " AND m.status IN ('0','2')";
                        } else {
                            $wherecon .= " AND m.status='" . $sts . "'";
                        }
                    }

                    // Date Range Filter
                    if ($from_dt != '' && $to_dt != '') {
                        $fdt = date('Y-m-d', strtotime($from_dt));
                        $tdt = date('Y-m-d', strtotime($to_dt));
                        $wherecon .= " AND date(m.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
                    }

                    // Search Filter
                    if ($searchall != '') {
                        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                        $is_date = false;

                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $searchall);
                            if ($date !== false) {
                                $searchall1 = $date->format('Y-m-d');
                                $wherecon .= " AND date(m.created_on) = '" . $searchall1 . "'";
                                $is_date = true;
                                break;
                            }
                        }

                        if (!$is_date) {
                            $wherecon .= " AND (
                                p.pname LIKE '%$searchall%' OR 
                                sp.spname LIKE '%$searchall%' OR 
                                e.fullname LIKE '%$searchall%' OR
                                c.fullname LIKE '%$searchall%' OR
                                o.organisation LIKE '%$searchall%' OR
                                m.id LIKE '%$searchall%'
                            )";
                        }
                    }

                    // Tab-specific conditions - SAME AS EXCEL
                    if ($tab_listdata == "recheck_tab") {
                        $wherecon1 .= " AND m.`status` ='3' AND h.`approve_by`='$sessionid' ";
                    } else if ($tab_listdata == "hold_tab") {
                        $wherecon1 .= " AND m.`status` ='4' AND h.`approve_by`='$sessionid' ";
                    } else {
                        // Default pending logic - SAME AS EXCEL
                        if($menuid != '') {
                            $sql = "SELECT s.id as mainparentid, s.menu_id as menuid, m.id as detailstableid, m.is_parallel, m.stage_no as stage_no, 
                                           d.id as employeetableid, d.emp_id as employeeid, m.min_amt, m.max_amt 
                                    FROM module_approval_matrix s 
                                    RIGHT JOIN module_approval_matrix_details m ON s.id = m.parent_id 
                                    INNER JOIN module_approval_employee_details d ON d.parent_id = m.id 
                                    WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                            $res = mysqli_query($con, $sql);
                            $stage_details = mysqli_fetch_object($res);
                            
                            if ($stage_details) {
                                $stage_no = $stage_details->stage_no;
                                $prllel_id = $stage_details->is_parallel;
                                $min_amnt = $stage_details->min_amt;
                                $max_amnt = $stage_details->max_amt;
                                $totalapprovalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

                                if ($stage_no == 0) {
                                    if ($prllel_id == '1') {
                                        $stagevalue = $totalapprovalstage - 1;
                                        $wherecon1 .= " AND m.`status` IN ('0','2') AND (m.apprv_stage = '" . $stagevalue . "' OR m.apprv_stage < '" . $stagevalue . "')";
                                    } else {
                                        $wherecon1 .= " AND m.`status` IN ('0','2') ";
                                    }
                                } else {
                                    if ($prllel_id == '1') {
                                        $stagevalue = $stage_no - 1;
                                        $stageval = $totalapprovalstage - 1;
                                        $wherecon1 .= " AND m.`status` IN ('0','2') AND (m.apprv_stage = '" . $stagevalue . "' OR m.apprv_stage = '" . $stageval . "')";
                                    } else {
                                        $wherecon1 .= " AND m.`status` IN ('0','2') ";
                                    }
                                }
                            } else {
                                $wherecon1 .= " AND m.`status` IN ('0','2') ";
                            }
                        } else {
                            $wherecon1 .= " AND m.`status` IN ('0','2') ";
                        }
                    }

                    $test = "SELECT 
                                m.id,
                                m.prj_id,
                                m.subprj_id,
                                m.assign_to,
                                m.created_by,
                                m.created_on,
                                m.status,
                                m.apprv_stage,
                                m.orgnn_id,
                                p.pname,
                                sp.spname,
                                o.organisation,
                                e.fullname as assigned_emp,
                                c.fullname as created_by_name
                             FROM main_comp_assignment m
                             LEFT JOIN prj_project p ON m.prj_id = p.id
                             LEFT JOIN prj_subproject sp ON m.subprj_id = sp.id
                             LEFT JOIN prj_organisation o ON m.orgnn_id = o.id
                             LEFT JOIN mstr_emp e ON m.assign_to = e.id
                             LEFT JOIN mstr_emp c ON m.created_by = c.id
                             LEFT JOIN main_comp_assignment_history h ON m.id = h.assign_id
                             WHERE 1=1 $wherecon $wherecon1
                             GROUP BY m.id 
                             ORDER BY m.id DESC";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }

                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id = $fetchp->id;
                            $prj_id_val = $fetchp->prj_id;
                            $subprj_id_val = $fetchp->subprj_id;
                            $prj_nm = $fetchp->pname ? $fetchp->pname : '-';
                            $subprj_nm = $fetchp->spname ? $fetchp->spname : '-';
                            $organisation = $fetchp->organisation ? $fetchp->organisation : 'N/A';
                            $assigned_emp = $fetchp->assigned_emp ? $fetchp->assigned_emp : '-';
                            $created_by = $fetchp->created_by;
                            $created_by_name = $fetchp->created_by_name ? $fetchp->created_by_name : '-';
                            $approve_status = $fetchp->status;
                            $apprv_stage = $fetchp->apprv_stage;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                            $orgn_id = $fetchp->orgnn_id;

                            $request_amount = '';
                            $deptid = getdeptid($con, $created_by);

                            // Get status information
                            $where = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                            $hist_status = getDbResult($con, $statuscol, $table, $where);
                            $group_id = getDbResult($con, $group_id_nm, $table, $where);

                            // IMPORTANT: Skip the approver check for recheck and hold tabs - SAME AS EXCEL
                            $skip_approver_check = false;
                            if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                                $skip_approver_check = true;
                            }

                            if (!$skip_approver_check) {
                                $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                                $approver_array = explode(',', $employeeid);
                            } else {
                                $approver_array = array($sessionid); // Force approval check to pass
                            }

                            // Check if current user is approver - SAME LOGIC AS EXCEL
                            if (in_array($sessionid, $approver_array)) {
                                // Get status with information
                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                                } else {
                                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                                }

                                // Get status text
                                $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                                if (!$status || $status == '') {
                                    if ($approve_status == '0') {
                                        $status = 'Request Raised';
                                    } else if ($approve_status == '1') {
                                        $status = 'Approved';
                                    } else if ($approve_status == '2') {
                                        $status = 'Pending';
                                    } else if ($approve_status == '3') {
                                        $status = 'Recheck';
                                    } else if ($approve_status == '4') {
                                        $status = 'Hold';
                                    } else if ($approve_status == '6') {
                                        $status = 'Rejected';
                                    } else {
                                        $status = 'Unknown';
                                    }
                                }

                                // Get parallel stage remark
                                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);
                                
                                // Strip HTML tags for PDF
                                $data_clean = strip_tags($data);
                                $parallel_stageremark_clean = strip_tags($parallel_stageremark);
                                
                                if(empty($data_clean)) $data_clean = '-';
                                if(empty($parallel_stageremark_clean)) $parallel_stageremark_clean = '-';
                    ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $i; ?></td>
                                <td style="text-align:center;"><?php echo $main_id; ?></td>
                                <td><?php echo htmlspecialchars($organisation); ?></td>
                                <td><?php echo htmlspecialchars($prj_nm); ?></td>
                                <td><?php echo htmlspecialchars($subprj_nm); ?></td>
                                <td><?php echo htmlspecialchars($assigned_emp); ?></td>
                                <td><?php echo htmlspecialchars($created_by_name); ?></td>
                                <td style="text-align:center;"><?php echo $created_on; ?></td>
                                <td><?php echo htmlspecialchars($status); ?></td>
                                <td><?php echo htmlspecialchars($data_clean); ?></td>
                                <td><?php echo htmlspecialchars($parallel_stageremark_clean); ?></td>
                            </tr>
                    <?php
                                $i++;
                            }
                        }
                    }
                    
                    if($i == 1) {
                        echo '<tr><td colspan="11" style="text-align:center;">No Record Found</td></tr>';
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

// Convert encoding
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
                font-size: 8px;
            }
            th, td {
                border: 1px solid black;
                padding: 4px;
                text-align: left;
            }
            th {
                background-color: #bce8f1;
                font-weight: bold;
                text-align: center;
            }
        </style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);

// Force download and then close the window
$filename = 'CMC_Complaint_Assignment_Approval_' . date('Y-m-d_H-i-s') . '.pdf';
$mpdf->Output($filename, 'D');

// Add script to close window after download starts
echo '<script type="text/javascript">
    setTimeout(function() {
        window.close();
    }, 500);
</script>';

exit();
?>