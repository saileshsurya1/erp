<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$action = $_REQUEST['action'];

if ($action == "approval_sitereport_ajax") {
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
    $output  = "";
    $output1 = "";
    $wherecon  = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $menuid              = $_POST['menuid'];
    $org_id              = $_POST['orgid'];
    $prj_id              = $_POST['p_id'];
    $subprj_id           = $_POST['sub_id'];
    $ticket_num          = $_POST['ticket_num'];
    // ✅ NEW filter params
    $report_id_search    = trim($_POST['report_id_search']);
    $reported_by_search  = trim($_POST['reported_by_search']);
    $created_id          = $_POST['created_id'];
    $from_dt             = $_POST['from_dt'];
    $to_dt               = $_POST['to_dt'];
    $sts                 = $_POST['sts'];
    $tab_listdata        = $_POST['tab_listdata'];
    $pg_type             = $_POST['pg_type'];

    // History table config
    $table              = "main_sitereports_history";
    $fieldname          = "sitereport_id";
    $refcolmn           = "status";
    $stage_nm           = "apvl_stage";
    $getfield_id        = "approve_by";
    $group_id_nm        = "group_id";
    $stagenocol         = "apvl_stage";
    $statuscol          = "status";
    $main_table_nm      = 'main_sitereports';
    $main_table_stat_nm = 'apprv_status';
    $main_table_stg_nm  = 'apprv_stage';
    $tblid              = 'id';
    $getfield           = "remark";

    // ── Build WHERE conditions ──────────────────────────────────────────────
    if ($org_id != "" && $org_id != "null") {
        $wherecon .= " AND m.orgid = '$org_id'";
    }
    if ($prj_id != "" && $prj_id != "null") {
        $wherecon .= " AND m.costcent='$prj_id' ";
    }
    if ($subprj_id != "" && $subprj_id != "null") {
        $wherecon .= " AND m.sub_proj='$subprj_id' ";
    }
    if ($ticket_num != "" && $ticket_num != "null") {
        $wherecon .= " AND m.ticket_number='$ticket_num' ";
    }
    // ✅ NEW: Report ID text search
    if ($report_id_search != '') {
        $wherecon .= " AND m.unique_id LIKE '%" . mysqli_real_escape_string($con, $report_id_search) . "%' ";
    }
    // ✅ NEW: Reported By name text search (searches empfname and mstr_emp.fullname)
    if ($reported_by_search != '') {
        $esc = mysqli_real_escape_string($con, $reported_by_search);
        $wherecon .= " AND (m.empfname LIKE '%$esc%' OR e.fullname LIKE '%$esc%') ";
    }
    if ($created_id != "") {
        $wherecon .= " AND m.empid='$created_id' ";
    }
    if ($sts != '') {
        if ($sts == '0') {
            $wherecon .= " AND m.apprv_status IN ('0','2')";
        } else {
            $wherecon .= " AND m.apprv_status='" . $sts . "'";
        }
    }
    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(m.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }

    // Tab-specific conditions
    if ($tab_listdata == "recheck_tab") {
        $wherecon1 .= " AND m.`apprv_status`='3' AND h.`approve_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {
        $wherecon1 .= " AND m.`apprv_status`='4' AND h.`approve_by`='$sessionid' ";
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
            $stage_no  = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt  = $stage_details->min_amt;
            $max_amnt  = $stage_details->max_amt;
            $totalapprovalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

            if ($stage_no == 0) {
                if ($prllel_id == '1') {
                    $stagevalue = $totalapprovalstage - 1;
                    $wherecon1 .= " AND m.`apprv_status` IN ('0','2') AND (m.apprv_stage = '" . $stagevalue . "' OR m.apprv_stage < '" . $stagevalue . "')";
                } else {
                    $wherecon1 .= " AND m.`apprv_status` IN ('0','2') ";
                }
            } else {
                if ($prllel_id == '1') {
                    $stagevalue = $stage_no - 1;
                    $stageval   = $totalapprovalstage - 1;
                    $wherecon1 .= " AND m.`apprv_status` IN ('0','2') AND (m.apprv_stage = '" . $stagevalue . "' OR m.apprv_stage = '" . $stageval . "')";
                } else {
                    $wherecon1 .= " AND m.`apprv_status` IN ('0','2') ";
                }
            }
        } else {
            $wherecon1 .= " AND m.`apprv_status` IN ('0','2') ";
        }
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];
    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY m.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    // ✅ Added LEFT JOIN mstr_emp e so reported_by_search works
    $test = "SELECT
                m.id,
                m.unique_id,
                m.ticket_number,
                m.costcent,
                m.sub_proj,
                m.empid,
                m.empfname,
                m.created_on,
                m.apprv_status,
                m.apprv_stage,
                m.complaint_id,
                m.orgid,
                p.pname,
                sp.spname,
                a.organisation,
                e.fullname AS reporter_fullname
             FROM main_sitereports m
             LEFT JOIN prj_project       p  ON m.costcent = p.id
             LEFT JOIN prj_subproject    sp ON m.sub_proj = sp.id
             LEFT JOIN prj_organisation  a  ON m.orgid    = a.id
             LEFT JOIN mstr_emp          e  ON m.empid    = e.id
             LEFT JOIN main_sitereports_history h ON m.id = h.sitereport_id
             WHERE m.status = '1'
               AND m.complaint_status = '5'
               $wherecon
               $wherecon1
             GROUP BY m.id $order_by";

    $result1    = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $mArray     = [];

    // ── Helper: build status badge vars ────────────────────────────────────
    function getStatusVars($approve_status) {
        switch ($approve_status) {
            case '0': case '2':
                return ['badgepending',  '#fbb10f3d', '#cf8e09',    '#e8a807'];
            case '1':
                return ['badgeapproved', '#4ee1043d', '#419f0f',    'primary'];
            case '6':
                return ['badgecancelled','#f5c0cd',   '#ed063ed6',  'red'];
            case '4':
                return ['badgereview',   '#e7e7ff',   '#696cff',    'blue'];
            case '3':
                return ['badgereview',   '#ffbe93',   '#a74402',    '#fc5603'];
            default:
                return ['badgepending',  '#e7e7ff',   '#696cff',    '#696cff'];
        }
    }

    // ── PENDING MODE ────────────────────────────────────────────────────────
    if ($pg_type == 'pending') {
        if ($total_data > 0) {
            $i = $start + 1;

            while ($fetchp = mysqli_fetch_object($result1)) {
                $main_id        = $fetchp->id;
                $prj_id_r       = $fetchp->costcent;
                $subprj_id_r    = $fetchp->sub_proj;
                $prj_nm         = $fetchp->pname;
                $organisation   = $fetchp->organisation;   // ✅ always set
                $subprj_nm      = $fetchp->spname;
                $approve_status = $fetchp->apprv_status;
                $apprv_stage    = $fetchp->apprv_stage;
                $created_on     = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                $created_by     = $fetchp->empid;
                $orgn_id        = 0;
                $request_amount = '';
                $deptid         = getdeptid($con, $created_by);

                $where    = "$fieldname = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                $employeeid     = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id_r, $subprj_id_r, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                $approver_array = explode(',', $employeeid);

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_r, $subprj_id_r, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                }

                list($badgeClass, $bgColor, $fontColor, $color1) = getStatusVars($approve_status);

                $status               = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);

                if (in_array($sessionid, $approver_array)) {
                    $view_button = '<a href="view_sitereport_approve.php?id=' . $main_id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>';

                    $mArray[] = array(
                        'id'                   => $main_id,
                        'unique_id'            => $fetchp->unique_id,
                        'ticket_number'        => $fetchp->ticket_number,
                        'organisation'         => $organisation,
                        'project_name'         => $prj_nm,
                        'subprj_nm'            => $subprj_nm,
                        'reported_by'          => htmlspecialchars($fetchp->empfname),
                        'created_on'           => $created_on,
                        'status'               => '<span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span>',
                        'data'                 => '<font color="' . $color1 . '">' . $data . '</font>',
                        'parallel_stageremark' => '<font color="#fc032d">' . $parallel_stageremark . '</font>',
                        'actions'              => $view_button,
                    );
                    $i++;
                }
            }

            $total_filtered = count($mArray);

            if ($total_filtered == 0) {
                $output .= '<tr><td class="text-center" colspan="12" style="color: red; font-weight: bold;">No Records Found</td></tr>';
            } else {
                $sl = 1;
                // ✅ Apply pagination slice on the filtered array
                $slice = array_slice($mArray, $start, $limit);
                foreach ($slice as $sArray) {
                    $output .= '<tr>';
                    $output .= '<td class="text-center">' . $sl . '</td>';
                    $output .= '<td class="text-center">' . $sArray['unique_id'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['ticket_number'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['organisation'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['project_name'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['subprj_nm'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['reported_by'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['created_on'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['status'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['data'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['parallel_stageremark'] . '</td>';
                    $output .= '<td class="text-center">' . $sArray['actions'] . '</td>';
                    $output .= '</tr>';
                    $sl++;
                }
            }

        } else {
            $output .= '<tr><td class="text-center" colspan="12" style="color: red; font-weight: bold;">No Records Found</td></tr>';
            $total_filtered = 0;
        }

    // ── ALL / RECHECK / HOLD MODE ───────────────────────────────────────────
    } else {
        if ($total_data > 0) {
            $i = 1;

            while ($fetchp = mysqli_fetch_object($result1)) {
                $main_id        = $fetchp->id;
                $prj_id_r       = $fetchp->costcent;
                $subprj_id_r    = $fetchp->sub_proj;
                $prj_nm         = $fetchp->pname;
                $organisation   = $fetchp->organisation;   // ✅ always set
                $subprj_nm      = $fetchp->spname;
                $approve_status = $fetchp->apprv_status;
                $apprv_stage    = $fetchp->apprv_stage;
                $created_by     = $fetchp->empid;
                $created_on     = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
                $orgn_id        = 0;
                $request_amount = '';
                $deptid         = getdeptid($con, $created_by);

                $where    = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_r, $subprj_id_r, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                }

                list($badgeClass, $bgColor, $fontColor, $color1) = getStatusVars($approve_status);

                $status               = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);

                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">' . $fetchp->unique_id . '</td>';
                $output .= '<td class="text-center">' . $fetchp->ticket_number . '</td>';
                $output .= '<td class="text-center">' . $organisation . '</td>';   // ✅ fixed
                $output .= '<td class="text-center">' . $prj_nm . '</td>';
                $output .= '<td class="text-center">' . $subprj_nm . '</td>';
                $output .= '<td class="text-center">' . htmlspecialchars($fetchp->empfname) . '</td>';
                $output .= '<td class="text-center">' . $created_on . '</td>';
                $output .= '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
                $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                $output .= '<td class="text-center"><font color="#fc032d">' . $parallel_stageremark . '</font></td>';
                $output .= '<td class="text-center">';
                $output .= '<a href="view_sitereport_approve.php?id=' . $main_id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
                $output .= '</td></tr>';
                $i++;
            }

            $total_filtered = $total_data;

        } else {
            $output .= '<tr><td class="text-center" colspan="12">No Records Found</td></tr>';
            $total_filtered = 0;
        }
    }

    // ── Pagination ──────────────────────────────────────────────────────────
    $end    = $start + $limit;
    $string = "Showing " . ($start + 1) . " to " . min($end, $total_filtered) . " of " . $total_filtered . " entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links   = ceil($total_filtered / $limit);
    $sr_flink      = '';
    $sa_llink      = '';
    $previous_link = '';
    $next_link     = '';
    $page_link     = '';
    $range         = 2;
    $page_array    = [];

    if ($total_links > ($range * 2)) {
        if ($page < $range + 1) {
            for ($count = 1; $count <= ($range * 2); $count++) $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - $range;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) $page_array[] = $count;
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - $range; $count <= $page + $range; $count++) $page_array[] = $count;
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) $page_array[] = $count;
    }

    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $sr_flink      = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $sr_flink      = '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }

            $next_id = $page_array[$count] + 1;
            if ($next_id > $total_links) {
                $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                $sa_llink  = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                $sa_llink  = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $total_links . '" onClick="navPage(' . $total_links . ')">Last</a></li>';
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

    $response["tbl"]    = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>