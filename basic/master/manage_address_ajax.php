<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');

$menulink_url = 'master/approve_mngaddress.php';
$menuid = getMenuById($con, $menulink_url);// provide menu id

$sessionid = $_SESSION['ERP_SESS_ID'];


$action = $_REQUEST['action'];

if ($action == "mngaddress") {
    $limit = $_POST['limit'];
    $page = isset($_POST['page']) && $_POST['page'] > 1 ? $_POST['page'] : 1;
    $start = ($page - 1) * $limit;

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $output = "";

    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $col = $_POST['col'] ?: "x.id";
    $ord = $_POST['ord'] ?: "desc";
    $searchall = trim($_POST['searchall']);
    $state = trim($_POST['state']);
    $tab_listdata = $_POST['tab_listdata'];
    $gst = $_POST['gst'];
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $org_id = $_POST['org_id'];
    $addrss_type = $_POST['addrss_type'];
    $page_name = $_POST['page_name'];
    $created_by = $_POST['created_by'];
    $unique_id = $_POST['unique_id'];




    $order_by = "ORDER BY $col $ord";
    $wherecon = "";
    $sts = $_POST['sts'];

    if ($page_name == "manage_address_user") {
        // For manage_address_user → filter only by sessionid
        $wherecon = "WHERE x.created_by = '$sessionid' ";
    } else {
        $wherecon = "WHERE 1=1 ";

    }

    if ($created_by !== "") {
        $wherecon19 .= "AND x.created_by = '$created_by'";
    }





    if ($gst !== "") {
        $wherecon .= "AND x.gst_no = '$gst'";
    }

    if ($sid !== "") {
        $wherecon .= "AND x.sid = '$sid'";
    }

    if ($unique_id !== "") {
        $wherecon .= "AND x.unique_id = '$unique_id'";
    }

    if ($did !== "") {
        $wherecon .= "AND x.did = '$did'";
    }

    if ($org_id !== "") {
        $wherecon .= "AND x.org_id = '$org_id'";
    }

    if ($addrss_type !== "") {
        $wherecon .= "AND x.addrss_type = '$addrss_type'";
    }



    if ($sts !== "") {
        // Use same logic as tab_listdata for mapping
        if ($sts == "0") { // Pending
            $wherecon .= " AND x.final_approval IN ('0','2') ";
        } else if ($sts == "1") { // Approved
            $wherecon .= " AND x.final_approval = '1' ";
        } else if ($sts == "3") { // Recheck
            $wherecon .= " AND x.final_approval = '3' ";
        } else if ($sts == "4") { // Hold
            $wherecon .= " AND x.final_approval = '4' ";
        } else if ($sts == "6") { // Rejected
            $wherecon .= " AND x.final_approval = '6' ";
        }
    }


    if (!empty($from_dt)) {
        $fdt = date('Y-m-d', strtotime($from_dt));
        // If to_dt is empty, use today's date as default
        $tdt = !empty($to_dt) ? date('Y-m-d', strtotime($to_dt)) : date('Y-m-d');
        $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
    }


    $wherecon1 = "";
    if ($tab_listdata == "approval_tab") {
        $wherecon1 .= " AND x.final_approval = '1' ";
    } else if ($tab_listdata == "pending_tab") {
        $wherecon1 .= " AND x.final_approval IN ('0','2') ";
    } else if ($tab_listdata == "recheck_tab") {
        $wherecon1 .= " AND x.final_approval = '3' ";
    } else if ($tab_listdata == "reject_tab") {
        $wherecon1 .= " AND x.final_approval = '6' ";
    } else if ($tab_listdata == "hold_tab") {
        $wherecon1 .= " AND x.final_approval = '4' ";
    } else {
        // No additional filter for other tabs
        $wherecon1 .= "";
    }
    $wherecon .= $wherecon1;


    if (!empty($searchall)) {
        $searchall = trim($searchall);
        $is_date = false;

        $formats = [
            'd-m-Y H:i', // e.g., "21-01-2024 17:00"
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'Y/m/d',
            'd/m/Y H:i',
            'Y-m-d H:i',
            'Y/m/d H:i:s'
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date && $date->format($format) === $searchall) {
                $likeDate = $date->format('Y-m-d');
                $wherecon .= " AND (x.created_on LIKE '%$likeDate%')";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $safeSearch = mysqli_real_escape_string($con, $searchall);
            $wherecon .= " AND (
            x.created_on LIKE '%$safeSearch%' OR
            x.addrss_type LIKE '%$safeSearch%' OR
            x.unique_id LIKE '%$safeSearch%' OR
            x.gst_no LIKE '%$safeSearch%' OR
            y.sname LIKE '%$safeSearch%' OR
            z.distname LIKE '%$safeSearch%' OR
            b.fullname LIKE '%$safeSearch%' OR
            a.organisation LIKE '%$safeSearch%'
            )";
        }
    }

    // Main Data Query with SQL_CALC_FOUND_ROWS for counting
    $query = "
    SELECT 
        x.*, 
        y.`sname`, 
        z.`distname`, 
        a.`organisation`,
        b.`fullname` AS fullname
    FROM `pur_address` x
    left JOIN `prj_state` y ON x.`sid` = y.`id`
    left JOIN `mstr_emp` b ON x.`created_by` = b.`id`
    left JOIN `prj_district` z ON x.`did` = z.`id`
    left JOIN `prj_organisation` a ON x.`org_id` = a.`id`
    $wherecon $wherecon19 $order_by
";




    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;



    $result = mysqli_query($con, $filter_query);

    // Get total count using FOUND_ROWS()
    // $res_total = mysqli_query($con, "SELECT FOUND_ROWS() AS total");
    // $total_data = mysqli_fetch_assoc($res_total)['total'];
    $res_total = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($res_total);

    if (mysqli_num_rows($result) > 0) {
        $i = $start + 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $main_id = $row['id'];
            $approve_status = $row['final_approval'];
            $stage_no = $row['approval_stage'];
            $created_on = $row['created_on'];
            $created_by = $row['created_by'];
            $approve_by_mn_tbl = $row['approved_by'];

            $stat = '';
            $labelcolor = '';
            $style = '';
            $data = '';

            $histrytable = "pur_address_approval_history"; //- history table 
            $history_fornid = "rel_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $request_amount = "";
            $main_id_name = 'id';
            $org = $row['org_id'];
            $prj_id = $row['prj_id'];
            $subprj_id = $row['subprj_id'];

            $deptid = getdeptid($con, $created_by);
            $table = "pur_address";//details table name

            $statuscol = "final_approval";// approved by column name in approval details table
            $stagecol = "approval_stage";
            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";

            $group_id = getDbResult($con, 'group_id', $histrytable, $where);

            if ($approve_status == '0' || $approve_status == '2') {
                //$data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $org);
                $data = payliststatuswith(
                    $con,
                    $menuid,
                    $stage_no,
                    $approve_status,
                    $prj_id,
                    $subprj_id,
                    $deptid,
                    $request_amount,
                    $created_by,
                    $histrytable,
                    $history_fornid,
                    $histry_apvlid,
                    $histry_act_status,
                    $main_id_name,
                    $main_id,
                    $stagenocol,
                    $org,
                    'group_id',
                    $group_id,
                    $table,
                    $statuscol,
                    $stagecol
                );

                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                // print_r($data);exit;
                if ($approve_status == '1') {
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if ($approve_status == '3') {
                    $labelcolor = 'style="color:#a74402"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if ($approve_status == '6') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                if ($approve_status == 1) {
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                    $labelcolor = 'style="color:#419f0f"';
                }
                if ($approve_status == 2) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if ($approve_status == 3) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#a74402"';
                }
                if ($approve_status == '6') {
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }


            // $checkcndn = mysqli_query($con, "SELECT status FROM `$histrytable` WHERE rel_id = $main_id");

            // $raiised_condn = "";
            // $valid_status = true; // assume all are valid (0 or 3) initially

            // while ($rowfsd = mysqli_fetch_assoc($checkcndn)) {
            //     if ($rowfsd['status'] != 0 && $rowfsd['status'] != 3) {
            //         $valid_status = false; // found an invalid status
            //         break;
            //     }
            // }

            // // ✅ Set raised condition accordingly
            // if ($valid_status) {
            //     $raiised_condn = ""; // all statuses are 0 or 3 → OK
            // } else {
            //     $raiised_condn = "invalid"; // some status other than 0 or 3 found
            // }

            // // ✅ Set raised condition accordingly
            // if ($only_zero) {
            //     $raiised_condn = ""; // all are 0, no approvals yet
            // } else {
            //     $raiised_condn = "not_zero"; // means 99, 93, 92 etc. found
            // }

            // $/
            // if(empty($approve_by_mn_tbl)){

            // }


            $action_html = '';

            if ($page_name == "manage_address_user") {

                if (
                    ($created_by == $sessionid && $approve_status == '0' && empty($approve_by_mn_tbl))
                ) {
                    $action_html .= '<a href="addaddress.php?id=' . $row['id'] . '" 
                class="btn btn-openid btn-xs mb-1 mr-1" 
                style="text-decoration:none;">
                <i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                } elseif ($created_by == $sessionid && $approve_status == '3') {
                    $action_html .= '<a href="addaddress.php?id=' . $row['id'] . '" 
                class="btn btn-openid btn-xs mb-1 mr-1" 
                style="text-decoration:none;">
                <i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                } elseif ($created_by == $sessionid && $approve_status == '2' && empty($approve_by_mn_tbl)) {
                    $action_html .= '<a href="addaddress.php?id=' . $row['id'] . '" 
                class="btn btn-openid btn-xs mb-1 mr-1" 
                style="text-decoration:none;">
                <i class="fa-solid fa-pen-to-square"></i> Edit</a>';
                }
            }

            $action_html .= '<a href="viewaddrss_details.php?id=' . $row['id'] . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a> ';


            $output .= '
            <tr>
                <td>' . $i . '</td>
                <td>' . date('d-m-Y h:i A', strtotime($row['created_on'])) . '</td>';

            // if ($page_name !== "manage_address_user") {
            $output .= '<td>' . $row['unique_id'] . '</td>';
            $output .= '<td>' . getAllemployeedetails($con, $row['created_by'], true) . '</td>';
            // }


            $output .= '
                <td>' . $row['organisation'] . '</td>
                <td>' . $row['addrss_type'] . '</td>
                <td>' . $row['sname'] . '</td>
                <td>' . $row['distname'] . '</td>
                <td>' . strtoupper($row['gst_no']) . '</td>
                <td><span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '">' . $stat . '</span></td>
                <td><span ' . $labelcolor . '">' . $data . '</span></td>
                <td nowrap>' . $action_html . '</td>
            </tr>';
            $i++;
        }
    } else {
        $output .= '<tr><td colspan="15" align="center">No Data Found</td></tr>';
    }




    // Pagination
    $end = min($start + $limit, $total_data);
    $string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

    $output1 = '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $page_array = [];
    $page_link = $previous_link = $next_link = '';

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++)
                $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        } elseif ($page > $total_links - 4) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $total_links - 4; $count <= $total_links; $count++)
                $page_array[] = $count;
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++)
                $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++)
            $page_array[] = $count;
    }

    foreach ($page_array as $p) {
        if ($page == $p) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
            $prev_id = $p - 1;
            $next_id = $p + 1;
            $previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            $next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
        } elseif ($p === '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } else {
            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
            </ul>
        </nav>
    </div>
</div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
    exit;
}



if ($action === "mngaddress_approval") {
    $page_name = $_POST['page_name'];

    if ($page_name != 'manage_address_approval') {

        exit();
    }

    $limit = $_POST['limit'];
    $page = isset($_POST['page']) && $_POST['page'] > 1 ? $_POST['page'] : 1;
    $start = ($page - 1) * $limit;

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $output = "";

    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $searchall = trim($_POST['searchall']);
    $state = trim($_POST['state']);
    $tab_listdata = $_POST['tab_listdata'];
    $gst = $_POST['gst'];
    $sid = $_POST['sid'];
    $did = $_POST['did'];
    $org_id = $_POST['org_id'];
    $addrss_type = $_POST['addrss_type'];
    $page_name = $_POST['page_name'];
    $created_by = $_POST['created_by'];
    $menuid = $_POST['menuid'];
    $unique_id = $_POST['unique_id'];

    $wherecon = "";
    $sts = $_POST['sts'];



    if ($created_by !== "") {
        $wherecon .= "AND x.created_by = '$created_by'";
    }

    if ($gst !== "") {
        $wherecon .= "AND x.gst_no = '$gst'";
    }

    if ($sid !== "") {
        $wherecon .= "AND x.sid = '$sid'";
    }
    if ($unique_id !== "") {
        $wherecon .= "AND x.unique_id = '$unique_id'";
    }

    if ($did !== "") {
        $wherecon .= "AND x.did = '$did'";
    }

    if ($org_id !== "") {
        $wherecon .= "AND x.org_id = '$org_id'";
    }

    if ($addrss_type !== "") {
        $wherecon .= "AND x.addrss_type = '$addrss_type'";
    }
    // echo $created_by;
    // exit;


    if ($sts !== "") {
        // Use same logic as tab_listdata for mapping
        if ($sts == "0") { // Pending
            $wherecon .= " AND x.final_approval IN ('0','2') ";
        } else if ($sts == "1") { // Approved
            $wherecon .= " AND x.final_approval = '1' ";
        } else if ($sts == "3") { // Recheck
            $wherecon .= " AND x.final_approval = '3' ";
        } else if ($sts == "4") { // Hold
            $wherecon .= " AND x.final_approval = '4' ";
        } else if ($sts == "6") { // Rejected
            $wherecon .= " AND x.final_approval = '6' ";
        }
    }


    if (!empty($from_dt)) {
        $fdt = date('Y-m-d', strtotime($from_dt));
        // If to_dt is empty, use today's date as default
        $tdt = !empty($to_dt) ? date('Y-m-d', strtotime($to_dt)) : date('Y-m-d');
        $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
    }





    if (!empty($searchall)) {
        $searchall = trim($searchall);
        $is_date = false;

        $formats = [
            'd-m-Y H:i', // e.g., "21-01-2024 17:00"
            'd-m-Y',
            'd/m/Y',
            'Y-m-d',
            'Y/m/d',
            'd/m/Y H:i',
            'Y-m-d H:i',
            'Y/m/d H:i:s'
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date && $date->format($format) === $searchall) {
                $likeDate = $date->format('Y-m-d');
                $wherecon .= " AND (x.created_on LIKE '%$likeDate%')";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $safeSearch = mysqli_real_escape_string($con, $searchall);
            $wherecon .= " AND (
            x.created_on LIKE '%$safeSearch%' OR
            x.addrss_type LIKE '%$safeSearch%' OR
            x.unique_id LIKE '%$safeSearch%' OR
            x.gst_no LIKE '%$safeSearch%' OR
            y.sname LIKE '%$safeSearch%' OR
            z.distname LIKE '%$safeSearch%' OR
            b.fullname LIKE '%$safeSearch%' OR
            a.organisation LIKE '%$safeSearch%'
            )";
        }
    }

    if ($tab_listdata == "recheck_tab") {
        // echo "dsadsd";
        $wherecon1 .= " AND x.`final_approval` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {
        //  echo "hold tab";
        $wherecon1 .= " AND x.`final_approval` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $sql = "SELECT s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d on d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        $prllel_id = $stage_details->is_parallel;
        $min_amnt = $stage_details->min_amt;
        $max_amnt = $stage_details->max_amt;
        $totalapprovalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

        if ($stage_no == 0) {
            if ($prllel_id == '1') {
                $stagevalue = $totalapprovalstage - 1;

                $wherecon1 .= " AND x.`final_approval` IN ('0','2') AND (x.approval_stage = '" . $stagevalue . "' OR x.approval_stage < '" . $stagevalue . "')";
            } else {
                $wherecon1 .= " AND x.`final_approval` IN ('0','2') ";
            }
        } else {
            if ($prllel_id == '1') {
                $stagevalue = $stage_no - 1;
                $stageval = $totalapprovalstage - 1;

                $wherecon1 .= " AND x.`final_approval` IN ('0','2') AND (x.approval_stage = '" . $stagevalue . "' OR x.approval_stage = '" . $stageval . "')";
            } else {
                $wherecon1 .= " AND x.`final_approval` IN ('0','2') ";
            }
        }
    }
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    // Main Data Query with SQL_CALC_FOUND_ROWS for counting
    $test = "
    SELECT 
        x.*, 
        y.`sname`, 
        z.`distname`, 
        a.`organisation`,
        b.`fullname` AS fullname
    FROM `pur_address` x
     JOIN `prj_state` y ON x.`sid` = y.`id`
     JOIN `mstr_emp` b ON x.`created_by` = b.`id`
     JOIN `prj_district` z ON x.`did` = z.`id`
     JOIN `prj_organisation` a ON x.`org_id` = a.`id`
    $wherecon $wherecon1 $order_by
    ";


    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;
    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        while ($row = mysqli_fetch_assoc($result1)) {

            $main_id = $row['id'];
            $approve_status = $row['final_approval'];
            $stage_no = $row['approval_stage'];
            $created_on = $row['created_on'];
            $created_by = $row['created_by'];
            //$fullname = $row['fullname'];
            $fullname = getAllemployeedetails($con, $row['created_by'], true);
            $organisation = $row['organisation'];
            $addrss_type = $row['addrss_type'];
            $sname = $row['sname'];
            $distname = $row['distname'];
            $gst_no = $row['gst_no'];
            $unique_id = $row['unique_id'];

            $stat = '';
            $labelcolor = '';
            $style = '';
            $data = '';

            $histrytable = "pur_address_approval_history"; //- history table 
            $history_fornid = "rel_id";
            //$maintbl_id = $main_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $request_amount = "";
            $main_id_name = 'id';
            $org = $row['org_id'];

            $prj_id = $row['prj_id'];
            $subprj_id = $row['subprj_id'];

            $deptid = getdeptid($con, $created_by);
            $table = "pur_address";//details table name

            $statuscol = "final_approval";// approved by column name in approval details table
            $stagecol = "approval_stage";
            $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";

            $group_id = getDbResult($con, 'group_id', $histrytable, $where);

            if ($approve_status == '0' || $approve_status == '2') {

                $data = payliststatuswith(
                    $con,
                    $menuid,
                    $stage_no,
                    $approve_status,
                    $prj_id,
                    $subprj_id,
                    $deptid,
                    $request_amount,
                    $created_by,
                    $histrytable,
                    $history_fornid,
                    $histry_apvlid,
                    $histry_act_status,
                    $main_id_name,
                    $main_id,
                    $stagenocol,
                    $org,
                    'group_id',
                    $group_id,
                    $table,
                    $statuscol,
                    $stagecol
                );

                $labelcolor = 'style="color:#cf8e09';
                $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
            } else {
                // echo "hehh-" . "$histrytable" . "hehh-" . " $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status";
                // exit;
                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                // print_r($data);exit;
                if ($approve_status == '1') {
                    $labelcolor = 'style="color:#419f0f"';
                    $style = 'style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100;" class="badgeapproved"';
                }
                if ($approve_status == '3') {
                    $labelcolor = 'style="color:#a74402"';
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                }
                if ($approve_status == '6') {
                    $labelcolor = 'style="color:#ed063ed6"';
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgepending" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }

            if ($approve_status == '0') {
                $stat = 'Request Raised';
                $labelcolor = 'style="color:#cf8e09';
            } else {
                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                if ($approve_status == 1) {
                    $style = 'class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;"';
                    $labelcolor = 'style="color:#4ee1043d"';
                }
                if ($approve_status == 2) {
                    $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
                    $labelcolor = 'style="color:#cf8e09';
                }
                if ($approve_status == 3) {
                    $style = 'class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;"';
                    $labelcolor = 'style="color:#a74402"';
                }
                if ($approve_status == '6') {
                    $style = 'class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;"';
                    $labelcolor = 'style="color:#ed063ed6"';
                }
                if ($approve_status == '4') {
                    $style = 'class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;"';
                    $labelcolor = 'style="color:#696cff"';
                }
            }
            $view_html = '<a href="viewaddrss.php?id=' . $row['id'] . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a> ';




            $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);

            $approvers_array = explode(',', $approver);


            if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                $all_data_arr[] = array(
                    "id" => $main_id,
                    "created_on" => $created_on,
                    "fullname" => $fullname,
                    "organisation" => $organisation,
                    "unique_id" => $unique_id,
                    "addrss_type" => $addrss_type,
                    "sname" => $sname,
                    "distname" => $distname,
                    "gst_no" => strtoupper($gst_no),
                    "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '">' . $stat . '</span>',
                    "data_all" => '<span ' . $labelcolor . '">' . $data . '</span>',
                    "action_html_all" => $view_html,
                );
                $i++;
            } else {
                if (in_array($sessionid, $approvers_array)) {

                    $all_data_arr[] = array(
                        "id" => $main_id,
                        "created_on" => $created_on,
                        "fullname" => $fullname,
                        "organisation" => $organisation,
                        "unique_id" => $unique_id,
                        "addrss_type" => $addrss_type,
                        "sname" => $sname,
                        "distname" => $distname,
                        "gst_no" => strtoupper($gst_no),
                        "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '">' . $stat . '</span>',
                        "data_all" => '<span ' . $labelcolor . '">' . $data . '</span>',
                        "action_html_all" => $view_html,
                    );
                    $i++;
                }
            }
        }
    }

    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($all_data_arr as $key => $value) {
            $sl++;
            if ($ke >= $start && $ke < $end) {
                $createdOnFormatted = '';
                if (!empty($value['created_on'])) {
                    $cleanDate = preg_replace('/\s(AM|PM)$/', '', $value['created_on']);
                    $timestamp = strtotime($cleanDate);
                    if ($timestamp && $timestamp != -1) {
                        $createdOnFormatted = date('d-m-Y h:i A', $timestamp);
                    }
                }

                $output .= '
            <tr>
                <td>' . $sl . '</td>
                <td>' . $createdOnFormatted . '</td>
                <td>' . $value['unique_id'] . '</td>
                <td>' . $value['fullname'] . '</td>
                <td>' . $value['organisation'] . '</td>
                <td>' . $value['addrss_type'] . '</td>
                <td>' . $value['sname'] . '</td>
                <td>' . $value['distname'] . '</td>
                <td>' . $value['gst_no'] . '</td>
                <td class="text-center">' . $value['status_all'] . '</td>
                <td>' . $value['data_all'] . '</td>
                <td class="text-center" nowrap>' . $value['action_html_all'] . '</td>
            </tr>';
            }
            $ke++;
        }
        if ($sl == 0) {
            $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    //echo $table_data;
    //echo $count_num ;
    //changes end here  $total_data 

    //$end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $sl . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($sl / $limit);
    $previous_link = '';
    $next_link = '';
    $page_link = '';

    //echo $total_links;

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - 1; $count <= $page + 1; $count++) {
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
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $previous_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Previous</a>
                                </li>
                              ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Next</a>
                                </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>';
            } else {
                $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                </ul>
            </nav>
        </div>
    </div>
</div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);



}
?>