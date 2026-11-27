<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$action = $_REQUEST['action'];

if ($action == "approval_assignment_ajax") {
    $limit = $_POST['limit'];
    $page = 1;
    
    if ($_POST['page']) {
        if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        } else {
            $start = 0;
        }
    } else if (isset($_SESSION['pgNum'])) {
        if ($_POST['start'] == 0) {
            $start = 0;
        } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    } else {
        $start = 0;
    }

    $response = array();
    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $menuid = $_POST['menuid'];
    $org_id = $_POST['org_id'];
    $prj_id = $_POST['p_id'];
    $subprj_id = $_POST['sub_id'];
    $assign_id = $_POST['assign_id'];
    $created_id = $_POST['created_id'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $sts = $_POST['sts'];
    $searchall = trim($_POST['searchall']);
    $tab_listdata = $_POST['tab_listdata'];
    $pg_type = $_POST['pg_type'];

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

    // Build WHERE conditions
    if ($org_id != "" && $org_id != "null") {
        $wherecon .= "AND m.orgnn_id='$org_id' ";
    }
    
    if ($prj_id != "" && $prj_id != "null") {
        $wherecon .= "AND m.prj_id='$prj_id' ";
    }
    
    if ($subprj_id != "" && $subprj_id != "null") {
        $wherecon .= "AND m.subprj_id='$subprj_id' ";
    }

    if ($created_id != "") {
        $wherecon .= "AND m.created_by='$created_id' ";
    }
    
    if ($assign_id != "") {
        $wherecon .= "AND m.assign_to='$assign_id' ";
    }

    if ($sts != '') {
        if ($sts == '0') {
            $wherecon .= " AND m.status IN ('0','2')";
        } else {
            $wherecon .= " AND m.status='" . $sts . "'";
        }
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(m.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }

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
                o.organisation LIKE '%$searchall%' OR 
                e.fullname LIKE '%$searchall%' OR
                c.fullname LIKE '%$searchall%' OR
                m.id LIKE '%$searchall%'
            )";
        }
    }

    // Tab-specific conditions
    if ($tab_listdata == "recheck_tab") {
        $wherecon1 .= " AND m.`status` ='3' AND h.`approve_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {
        $wherecon1 .= " AND m.`status` ='4' AND h.`approve_by`='$sessionid' ";
    } else {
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
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY m.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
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
             GROUP BY m.id $order_by";

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $mArray = [];

    if ($pg_type == 'pending') {
        if ($total_data > 0) {
            $i = $start + 1;
            $result1 = mysqli_query($con, $test);

            while ($fetchp = mysqli_fetch_object($result1)) {
                $main_id = $fetchp->id;
                $prj_id = $fetchp->prj_id;
                $subprj_id = $fetchp->subprj_id;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $organisation = $fetchp->organisation ? $fetchp->organisation : "N/A";
                $assigned_emp = getemployeedetails($con, $fetchp->assign_to);
                $created_by_name =  getemployeedetails($con, $fetchp->created_by);
                //$created_by_name = $fetchp->created_by_name;
                $approve_status = $fetchp->status;
                $apprv_stage = $fetchp->apprv_stage;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                $orgn_id = $fetchp->orgnn_id;
                
               
                $request_amount = '';
                $deptid = getdeptid($con, $created_by);
                
                if ($orgn_id != '') {
                    $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $orgn_id");
                    $fetch_orgn = mysqli_fetch_object($orgn_sql);
                    $organ = $fetch_orgn->organisation;
                } else {
                    $organ = "Organisation Not Available";
                }

                $where = "$fieldname = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $group_id = getDbResult($con, $group_id_nm, $table, $where);
                
                $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                $approver_array = explode(',', $employeeid);

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $badgeClass = 'badgepending';
                    $bgColor = '#fbb10f3d';
                    $fontColor = '#cf8e09';
                    $color1 = '#e8a807';
                } elseif ($approve_status == '1') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgeapproved';
                    $bgColor = '#4ee1043d';
                    $fontColor = '#419f0f';
                    $color1 = 'primary';
                } elseif ($approve_status == '6') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgecancelled';
                    $bgColor = '#f5c0cd';
                    $fontColor = '#ed063ed6';
                    $color1 = 'red';
                } elseif ($approve_status == '4') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#e7e7ff';
                    $fontColor = '#696cff';
                    $color1 = 'blue';
                } elseif ($approve_status == '3') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#ffbe93';
                    $fontColor = '#a74402';
                    $color1 = '#fc5603';
                }

                $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);

                if (in_array($sessionid, $approver_array)) {
                    if (($approve_status == '0' || $approve_status == '3') && $created_by == $sessionid && ($hist_status != '99' && $hist_status != '92')) {
                        $edit_button = '<a href="add_comp_assignment.php?id=' . $main_id . '" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>';
                    } else {
                        $edit_button = '';
                    }

                    $view_button = '<a href="view_comp_assignment_approve.php?id=' . $main_id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                    $mArray[] = array(
                        'sl' => $i,
                        'id' => $main_id,
                        'organisation' => $organisation,
                        'project_name' => $prj_nm,
                        'subprj_nm' => $subprj_nm,
                        'assigned_emp' => $assigned_emp,
                        'created_by' => $created_by_name,
                        'created_on' => $created_on,
                        'status' => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                        'data' => '<font color="' . $color1 . '">' . $data . '</font>',
                        'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                        'actions' =>$view_button
                    );
                    $i++;
                }
            }

            // Generate output rows
            $total_data = count($mArray);
            $l = $start + 1;
            for ($a = $start; $a < min($start + $limit, $total_data); $a++) {
                $sArray = $mArray[$a];
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $l . '</td>';
                $output .= '<td class="text-center">' . $sArray['id'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['organisation'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['project_name'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['subprj_nm'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['assigned_emp'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['created_by'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['created_on'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                $output .= '</tr>';
                $l++;
            }
        } else {
            $output .= '<tr><td class="text-center" colspan="12">No Records Found</td></tr>';
        }
    } else {
        if ($total_data > 0) {
            $i = $start + 1;
            $result1 = mysqli_query($con, $test);

            while ($fetchp = mysqli_fetch_object($result1)) {
                $main_id = $fetchp->id;
                $prj_id = $fetchp->prj_id;
                $subprj_id = $fetchp->subprj_id;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $assigned_emp = $fetchp->assigned_emp;
                $organisation = $fetchp->organisation ? $fetchp->organisation : "N/A";
                $created_by = $fetchp->created_by;
                $created_by_name = $fetchp->created_by_name;
                $approve_status = $fetchp->status;
                $apprv_stage = $fetchp->apprv_stage;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                $orgn_id = $fetchp->orgnn_id;
                
                $request_amount = '';
                $deptid = getdeptid($con, $created_by);
                
                if ($orgn_id != '') {
                    $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $orgn_id");
                    $fetch_orgn = mysqli_fetch_object($orgn_sql);
                    $organ = $fetch_orgn->organisation;
                } else {
                    $organ = "Organisation Not Available";
                }

                $where = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                $hist_status = getDbResult($con, $statuscol, $table, $where);
                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $badgeClass = 'badgepending';
                    $bgColor = '#fbb10f3d';
                    $fontColor = '#cf8e09';
                    $color1 = '#e8a807';
                } elseif ($approve_status == '1') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgeapproved';
                    $bgColor = '#4ee1043d';
                    $fontColor = '#419f0f';
                    $color1 = 'primary';
                } elseif ($approve_status == '6') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgecancelled';
                    $bgColor = '#f5c0cd';
                    $fontColor = '#ed063ed6';
                    $color1 = 'red';
                } elseif ($approve_status == '4') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#e7e7ff';
                    $fontColor = '#696cff';
                    $color1 = 'blue';
                } elseif ($approve_status == '3') {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                    $badgeClass = 'badgereview';
                    $bgColor = '#ffbe93';
                    $fontColor = '#a74402';
                    $color1 = '#fc5603';
                }

                $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);

                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $main_id . '</td>';
                $output .= '<td class="text-center">' . $organisation . '</td>';
                $output .= '<td class="text-center">' . $prj_nm . '</td>';
                $output .= '<td class="text-center">' . $subprj_nm . '</td>';
                $output .= '<td class="text-center">' . $assigned_emp . '</td>';
                $output .= '<td class="text-center">' . $created_by_name . '</td>';
                $output .= '<td class="text-center">' . $created_on . '</td>';
                $output .= '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
                $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                $output .= '<td class="text-center"><font color="#fc032d">' . $parallel_stageremark . '</font></td>';
                $output .= '<td class="text-center">';
                
                $output .= '<a href="view_comp_assignment_approve.php?id=' . $main_id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i><b>View</b></a>';
                $output .= '</td></tr>';
                $i++;
            }
        } else {
            $output .= '<tr><td class="text-center" colspan="12">No Records Found</td></tr>';
        }
    }

    // Pagination
    if ($pg_type == 'pending') {
        $end = $limit * $page;
        $string = "Showing " . $start . " to " . $end . " of " . count($mArray) . " entries";
        $total_data = count($mArray);
    } else {
        $end = $limit * $page;
        $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
    }

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $sr_flink = '';
    $sa_llink = '';
    $previous_link = '';
    $next_link = '';
    $page_link = '';
    $range = 2;

    if ($total_links > ($range * 2)) {
        if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - $range; $count <= $page + $range; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
        }
    }

    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '
            <li class="page-item active">
                <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
            </li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $sr_flink = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $total_links . '" onClick="navPage(' . $total_links . ')">Last</a></li>';
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
    $output1 .= '</ul></nav></div></div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    $response["testOuput"] = count($mArray);
    
    echo json_encode($response);
}
?>