<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', 'A4-L', '7', 'Arial', 10, 10, 10, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 align="center">My CMC Complaint Assignment List</h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
$sessionid = $_SESSION['ERP_SESS_ID'];

$menuid = $_REQUEST['menuid'];
$prj_id = $_REQUEST['p_id'];
$subprj_id = $_REQUEST['sub_id'];
$assign_id = $_REQUEST['assign_id'];
$created_id = $_REQUEST['created_id'];
$from_dt = $_REQUEST['from_dt'];
$to_dt = $_REQUEST['to_dt'];
$sts = $_REQUEST['sts'];
$searchall = trim($_REQUEST['searchall']);
$tab_listdata = $_REQUEST['tab_listdata'];
$org_id = $_REQUEST['org_id'];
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
                        <th class="text-center">Parallel Stage Remark</th>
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
                    $group_id_nm = "";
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

                    // Tab-specific conditions
                    if ($tab_listdata == "recheck_tab") {
                        $wherecon1 .= " AND m.`status` ='3' AND m.`created_by`='$sessionid' ";
                    } else if ($tab_listdata == "hold_tab") {
                        $wherecon1 .= " AND m.`status` ='4' AND m.`created_by`='$sessionid' ";
                    } else if ($tab_listdata == "pending_tab") {
                        $wherecon1 .= " AND m.`status` IN ('0','2') AND m.`created_by`='$sessionid' ";
                    } else if ($tab_listdata == "approval_tab") {
                        $wherecon1 .= " AND m.`status` = '1' AND m.`created_by`='$sessionid' ";
                    } else if ($tab_listdata == "reject_tab") {
                        $wherecon1 .= " AND m.`status` = '6' AND m.`created_by`='$sessionid'";
                    } else {
                         $wherecon1 .= " AND m.`created_by`='$sessionid'";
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
                            $prj_nm = $fetchp->pname;
                            $subprj_nm = $fetchp->spname;
                            $organisation = $fetchp->organisation;
                            $assigned_emp = $fetchp->assigned_emp;
                            $created_by = $fetchp->created_by;
                            $created_by_name = $fetchp->created_by_name;
                            $approve_status = $fetchp->status;
                            $apprv_stage = $fetchp->apprv_stage;
                            $created_on = date('d-m-Y', strtotime($fetchp->created_on));

                            $request_amount = '';
                            $deptid = getdeptid($con, $created_by);
                            $orgnid = '';
                            $group_id = '';

                            // Get status information
                            $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                            $where = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                            $hist_status = getDbResult($con, $statuscol, $table, $where);

                            $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgnid, $group_id_nm, $group_id);
                            $approver_array = explode(',', $employeeid);

                            // Check if current user is approver or if showing all records
                            $show_record = false;
                            
                            if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                                $show_record = in_array($sessionid, $approver_array);
                            } else if ($tab_listdata == "pending_tab" || $tab_listdata == "approval_tab" || $tab_listdata == "reject_tab" || $tab_listdata == "") {
                                // For All, Pending, Approved, Rejected tabs - show all records
                                $show_record = true;
                            } else {
                                $show_record = in_array($sessionid, $approver_array);
                            }

                            if ($show_record) {
                                // Get status with information
                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgnid, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                                } else {
                                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                                }

                                // Get status text
                                if ($approve_status == '0') {
                                    $stat = 'Request Raised';
                                } else {
                                    $stat = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                                }

                                // Get parallel stage remark
                                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);
                                
                                // Strip HTML tags for PDF
                                $data_clean = strip_tags($data);
                                $parallel_stageremark_clean = strip_tags($parallel_stageremark);
                    ?>
                            <tr>
                                <td style="text-align:center;"><?php echo $i; ?></td>
                                <td style="text-align:center;"><?php echo $main_id; ?></td>
                                <td><?php echo $organisation; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo $assigned_emp; ?></td>
                                <td><?php echo $created_by_name; ?></td>
                                <td style="text-align:center;"><?php echo $created_on; ?></td>
                                <td><?php echo $stat; ?></td>
                                <td><?php echo $data_clean; ?></td>
                                <td><?php echo $parallel_stageremark_clean; ?></td>
                            </tr>
                    <?php
                                $i++;
                            }
                        }
                    } else {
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
$mpdf->Output('My_CMC_Complaint_Assignment_' . date('Y-m-d_H-i-s') . '.pdf', 'D');
?>