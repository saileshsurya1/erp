<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $action = $_REQUEST['action'];

    if ($action == "user_sitereport_ajax") {

        $limit = $_POST['limit'];
        $page  = 1;

        if (isset($_POST['page']) && $_POST['page'] != '') {
            if ($_POST['page'] > 1) {
                $start = (($_POST['page'] - 1) * $limit);
                $page  = $_POST['page'];
            } else {
                $start = 0;
            }
        } else if (isset($_SESSION['pgNum'])) {
            if ($_POST['start'] == 0) {
                $start = 0;
            } else {
                $start = (($_SESSION['pgNum'] - 1) * $limit);
                $page  = $_SESSION['pgNum'];
            }
        } else {
            $start = 0;
        }

        $response = array();
        $_SESSION['maxRow'] = $limit;
        $_SESSION['pgNum']  = $page;

        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $output       = "";
        $output1      = "";
        $wherecon     = "";

        $menuid       = $_POST['menuid'];
        $org_id       = $_POST['orgid'];
        $prj_id       = $_POST['p_id'];
        $subprj_id    = $_POST['sub_id'];
        $ticket_num   = $_POST['ticket_num'];
        $report_id    = $_POST['report_id'];        // NEW
        $reported_by  = $_POST['reported_by'];      // NEW
        $comp_status  = $_POST['comp_status'];
        $from_dt      = $_POST['from_dt'];
        $to_dt        = $_POST['to_dt'];
        $sts          = $_POST['sts'];
        $searchall    = trim($_POST['searchall']);
        $tab_listdata = $_POST['tab_listdata'];

        // ── Filters ──────────────────────────────────────────────────────────
        if ($org_id != "" && $org_id != "null") {
            $wherecon .= " AND x.orgid = '$org_id'";
        }
        if ($prj_id != "" && $prj_id != "null") {
            $wherecon .= " AND x.costcent = '$prj_id'";
        }
        if ($subprj_id != "" && $subprj_id != "null") {
            $wherecon .= " AND x.sub_proj = '$subprj_id'";
        }
        if ($ticket_num != "" && $ticket_num != "null") {
            $wherecon .= " AND x.ticket_number = '$ticket_num'";
        }
        // NEW: Report ID filter
        if ($report_id != "" && $report_id != "null") {
            $wherecon .= " AND x.unique_id = '" . mysqli_real_escape_string($con, $report_id) . "'";
        }
        // NEW: Reported By filter
        if ($reported_by != "" && $reported_by != "null") {
            $wherecon .= " AND x.empid = '" . mysqli_real_escape_string($con, $reported_by) . "'";
        }
        if ($comp_status != "" && $comp_status != "null") {
            $wherecon .= " AND x.complaint_status = '$comp_status'";
        }

        // Approval status filter
        if ($sts != '') {
            if ($sts == '0') {
                $wherecon .= " AND x.apprv_status IN ('0','2')";
            } else {
                $wherecon .= " AND x.apprv_status = '$sts'";
            }
        }

        // Date range filter
        if ($from_dt != '' && $to_dt != '') {
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
        }

        // Search filter
        if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon  .= " AND DATE(x.created_on) = '$searchall1'";
                    $is_date    = true;
                    break;
                }
            }
            if (!$is_date) {
                $searchall_esc = mysqli_real_escape_string($con, $searchall);
                $wherecon .= " AND (
                    a.organisation   LIKE '%$searchall_esc%' OR
                    x.unique_id      LIKE '%$searchall_esc%' OR
                    x.ticket_number  LIKE '%$searchall_esc%' OR
                    x.empfname       LIKE '%$searchall_esc%' OR
                    y.pname          LIKE '%$searchall_esc%' OR
                    z.spname         LIKE '%$searchall_esc%' OR
                    s.sname          LIKE '%$searchall_esc%' OR
                    x.wrkdtls        LIKE '%$searchall_esc%'
                )";
            }
        }

        // Tab-specific approval status filter
        $wherecon2 = "";
        if ($tab_listdata == "approval_tab") {
            $wherecon2 = " AND x.apprv_status = '1' AND x.empid = '$sessionid'";
        } else if ($tab_listdata == "pending_tab") {
            $wherecon2 = " AND x.apprv_status IN ('0','2') AND x.empid = '$sessionid'";
        } else if ($tab_listdata == "recheck_tab") {
            $wherecon2 = " AND x.apprv_status = '3' AND x.empid = '$sessionid'";
        } else if ($tab_listdata == "reject_tab") {
            $wherecon2 = " AND x.apprv_status = '6' AND x.empid = '$sessionid'";
        } else if ($tab_listdata == "hold_tab") {
            $wherecon2 = " AND x.apprv_status = '4' AND x.empid = '$sessionid'";
        } else {
            $wherecon2 = "AND x.empid = '$sessionid'";
        }

        // ── Sorting ───────────────────────────────────────────────────────────
        $col = $_POST['col'];
        $ord = $_POST['ord'];
        if ($col == "" && $ord == "desc") {
            $order_by = "ORDER BY x.id DESC";
        } else {
            $order_by = "ORDER BY " . $col . ' ' . $ord;
        }

        // ── Main Query ────────────────────────────────────────────────────────
        $test = "SELECT
                    x.*,
                    y.pname,
                    z.spname,
                    s.sname AS complaint_status_name,
                    a.organisation
                FROM main_sitereports x
                LEFT JOIN prj_project     y ON x.costcent         = y.id
                LEFT JOIN prj_subproject  z ON x.sub_proj         = z.id
                LEFT JOIN prj_organisation a ON x.orgid           = a.id
                LEFT JOIN mstr_status     s ON x.complaint_status = s.id
                WHERE x.status = '1' AND x.complaint_status = '5'
                $wherecon
                $wherecon2
                $order_by";

        $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
        $result1      = mysqli_query($con, $test);
        $total_data   = mysqli_num_rows($result1);
        $result       = mysqli_query($con, $filter_query);

        // ── Build Table Rows ──────────────────────────────────────────────────
        if ($total_data > 0) {
            $i = $start + 1;
            while ($fetchp = mysqli_fetch_object($result)) {

                $main_id        = $fetchp->id;
                $prj_nm         = $fetchp->pname    ? $fetchp->pname    : 'N/A';
                $subprj_nm      = $fetchp->spname   ? $fetchp->spname   : 'N/A';
                $comp_stat_nm   = $fetchp->complaint_status_name ? $fetchp->complaint_status_name : 'N/A';
                $approve_status = $fetchp->apprv_status;
                $stage_no       = $fetchp->apprv_stage;
                $created_by     = $fetchp->empid;
                $created_on     = date('d-m-Y H:i:s', strtotime($fetchp->created_on));

                // Approval matrix config
                $histrytable       = "main_sitereports_history";
                $history_fornid    = "sitereport_id";
                $histry_apvlid     = "approve_by";
                $histry_act_status = "status";
                $histry_remrk      = "remark";
                $stagenocol        = "apvl_stage";
                $request_amount    = "";
                $main_id_name      = "id";
                $group_id_nm       = "group_id";

                $where       = "$history_fornid = '$main_id' ORDER BY id DESC LIMIT 1";
                $hist_status = getDbResult($con, $histry_act_status, $histrytable, $where);
                $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);

                $main_table_nm      = 'main_sitereports';
                $main_table_stat_nm = "apprv_status";
                $main_table_stg_nm  = 'apprv_stage';

                $deptid  = getdeptid($con, $created_by);
                $orgn_id = 0;

                // ── Badge style ───────────────────────────────────────────────
                if ($approve_status == '0' || $approve_status == '2') {
                    $data       = payliststatuswith($con, $menuid, $stage_no, $approve_status, $fetchp->costcent, $fetchp->sub_proj, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                    $labelcolor = 'style="color:#cf8e09"';
                    $style      = 'class="badgepending" style="--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                    if ($approve_status == '1') {
                        $labelcolor = 'style="color:#419f0f"';
                        $style      = 'style="--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    } elseif ($approve_status == '3') {
                        $labelcolor = 'style="color:#a74402"';
                        $style      = 'class="badgepending" style="--bg-clr:#ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    } elseif ($approve_status == '6') {
                        $labelcolor = 'style="color:#ed063ed6"';
                        $style      = 'class="badgecancelled" style="--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    } elseif ($approve_status == '4') {
                        $labelcolor = 'style="color:#696cff"';
                        $style      = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    } else {
                        $labelcolor = '';
                        $style      = '';
                    }
                }

                // ── Approval status label ─────────────────────────────────────
                if ($approve_status == '0') {
                    $stat       = 'Request Raised';
                    $labelcolor = 'style="color:#cf8e09"';
                } else {
                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                    if ($approve_status == 1)   { $style = 'style="--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"'; $labelcolor = 'style="color:#419f0f"'; }
                    if ($approve_status == 2)   { $style = 'class="badgepending" style="--bg-clr:#ffbe93;--font-clr-white-rglr:#a74402;--width100;"';   $labelcolor = 'style="color:#cf8e09"'; }
                    if ($approve_status == 3)   { $style = 'class="badgepending" style="--bg-clr:#ffbe93;--font-clr-white-rglr:#a74402;--width100;"';   $labelcolor = 'style="color:#a74402"'; }
                    if ($approve_status == '6') { $style = 'class="badgecancelled" style="--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"'; $labelcolor = 'style="color:#ed063ed6"'; }
                    if ($approve_status == '4') { $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';    $labelcolor = 'style="color:#696cff"'; }
                }
               if ($tab_listdata == "recheck_tab") {
                    $edit_html = (($approve_status == '3') && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91'))
                        ? '<a href="addsitereport.php?id=' . $fetchp->complaint_id . '&sub_proj=' . $fetchp->sub_proj . '&edit_id=' . $fetchp->unique_id . '"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>'
                        : '';
                } else {
                    $edit_html = (($sessionid == $created_by) && ($approve_status == '0') && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91'))
                        ? '<a href="addsitereport.php?id=' . $fetchp->complaint_id . '&sub_proj=' . $fetchp->sub_proj . '&edit_id=' . $fetchp->unique_id . '"><button type="button" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>'
                        : '';
                }
                // ── View button ───────────────────────────────────────────────
                $view_html = '<a href="view_sitereport_approve.php?id=' . $main_id . '"><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

                // ── Edit button (only pending/recheck owner) ──────────────────
                // FIX: $edit_html was undefined because the block was commented out.
                // Defined here always to prevent undefined variable notice.
               // $edit_html = '';

                // Stage remark
                $parallel_stageremark = getapprovalremark($con, $menuid, $histrytable, $main_id, $stage_no, $history_fornid, $stagenocol, $histry_act_status, $request_amount);

                $output .= '
                <tr>
                    <td>' . $i . '</td>
                    <td>' . $fetchp->unique_id . '</td>
                    <td>' . $fetchp->ticket_number . '</td>
                    <td>' . $fetchp->organisation . '</td>
                    <td>' . $prj_nm . '</td>
                    <td>' . $subprj_nm . '</td>
                    <td>' . htmlspecialchars($fetchp->empfname) . '</td>
                    <td>' . $created_on . '</td>
                    <td>' . $comp_stat_nm . '</td>
                    <td><span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span></td>
                    <td><span ' . $labelcolor . '><b>' . $data . '</b></span></td>
                    <td><font color="#fc032d">' . $parallel_stageremark . '</font></td>
                    <td>' . $view_html . ' ' . $edit_html . '</td>
                </tr>';
                $i++;
            }
        } else {
            $output .= '<tr><td colspan="13" style="color:red;"><center>Record Not Found</center></td></tr>';
        }

        // ── Pagination ────────────────────────────────────────────────────────
        $end    = ($start + $limit > $total_data) ? $total_data : $start + $limit;
        $string = "Showing " . ($start + 1) . " to " . $end . " of " . $total_data . " entries";

        $output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav><ul class="pagination">';

        $total_links   = ceil($total_data / $limit);
        $previous_link = '';
        $next_link     = '';
        $page_link     = '';
        $page_array    = array();

        if ($total_links > 4) {
            if ($page < 5) {
                for ($count = 1; $count <= 5; $count++) { $page_array[] = $count; }
                $page_array[] = '...';
                $page_array[] = $total_links;
            } else {
                $end_limit = $total_links - 5;
                if ($page > $end_limit) {
                    $page_array[] = 1; $page_array[] = '...';
                    for ($count = $end_limit; $count <= $total_links; $count++) { $page_array[] = $count; }
                } else {
                    $page_array[] = 1; $page_array[] = '...';
                    for ($count = $page - 1; $count <= $page + 1; $count++) { $page_array[] = $count; }
                    $page_array[] = '...'; $page_array[] = $total_links;
                }
            }
        } else {
            for ($count = 1; $count <= $total_links; $count++) { $page_array[] = $count; }
        }

        for ($count = 0; $count < count($page_array); $count++) {
            if ($page == $page_array[$count]) {
                $page_link .= '<li class="page-item active"><a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a></li>';
                $previous_id = $page_array[$count] - 1;
                $previous_link = ($previous_id > 0)
                    ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>'
                    : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
                $next_id = $page_array[$count] + 1;
                $next_link = ($next_id > $total_links)
                    ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>'
                    : '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            } else {
                if ($page_array[$count] == '...') {
                    $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                } else {
                    $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
                }
            }
        }

        $output1 .= $previous_link . $page_link . $next_link;
        $output1 .= '</ul></nav></div></div></div>';

        $response["tbl"]    = $output;
        $response["pgHtml"] = $output1;
        echo json_encode($response);
    }
?>